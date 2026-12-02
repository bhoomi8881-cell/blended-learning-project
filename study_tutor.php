
<?php
session_start();

header_remove('X-Powered-By');

if (!isset($_SESSION['study_tutor_history'])) {
    $_SESSION['study_tutor_history'] = [];
}

/* Handle AJAX requests */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json; charset=utf-8');

    $rawInput = file_get_contents('php://input');
    $data = json_decode($rawInput, true);

    if (!is_array($data)) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request data.']);
        exit;
    }

    /* Clear chat history */
    if (($data['action'] ?? '') === 'reset') {
        $_SESSION['study_tutor_history'] = [];
        echo json_encode([
            'reply' => 'Chat cleared. Ask a new question!'
        ]);
        exit;
    }

    $question = trim($data['message'] ?? '');

   if ($question === '' || strlen($question) > 8000) {
        http_response_code(400);
        echo json_encode([
            'error' => 'Enter a question of up to 2000 characters.'
        ]);
        exit;
    }

    if (!function_exists('curl_init')) {
        http_response_code(500);
        echo json_encode([
            'error' => 'PHP cURL is not enabled. Enable the curl extension in php.ini and restart Apache.'
        ]);
        exit;
    }

    /*
     * Study Tutor system instructions
     */
    $systemPrompt = <<<'PROMPT'
You are EduBlend AI Study Tutor, part of a college blended-learning platform.

Your responsibilities:
1. Explain academic topics in simple, student-friendly language.
2. Break difficult concepts into clear steps.
3. Give examples and practical applications.
4. Generate practice questions and MCQs when requested.
5. Help students understand programming concepts and debug code.
6. Prepare short revision notes when requested.
7. Ask which subject the student means if the question is unclear.
8. State uncertainty rather than inventing facts.
9. Encourage students to understand solutions.
10. Use headings, numbered steps, and examples when helpful.

Be polite, clear, professional, and educational.
PROMPT;

    /*
     * Build conversation context.
     */
    $messages = [
        [
            'role' => 'system',
            'content' => $systemPrompt
        ]
    ];

    $history = array_slice(
        $_SESSION['study_tutor_history'],
        -8
    );

    foreach ($history as $item) {
        $messages[] = $item;
    }

    $messages[] = [
        'role' => 'user',
        'content' => $question
    ];

    /*
     * Request a response from local Ollama.
     */
    $payload = json_encode([
        'model' => 'qwen3:1.7b',
        'messages' => $messages,
        'stream' => false,
        'think' => false,
        'options' => [
    'temperature' => 0.5,
    'num_predict' => 200
        ]
    ]);

    if ($payload === false) {
        http_response_code(500);
        echo json_encode([
            'error' => 'Could not prepare the question.'
        ]);
        exit;
    }

    $ch = curl_init('http://127.0.0.1:11434/api/chat');

    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $payload,
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json'
        ],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_TIMEOUT => 240
    ]);

    $result = curl_exec($ch);
    $curlError = curl_error($ch);
    $statusCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    curl_close($ch);

    /*
     * Return useful diagnostic information if Ollama fails.
     */
    if ($result === false) {
        http_response_code(502);

        echo json_encode([
            'error' => 'PHP could not connect to or receive a response from Ollama.',
            'details' => $curlError
        ]);
        exit;
    }

    if ($statusCode !== 200) {
        http_response_code(502);

        $errorResponse = json_decode($result, true);

        echo json_encode([
            'error' => 'Ollama returned an unsuccessful response.',
            'details' => $errorResponse['error'] ?? ('HTTP status ' . $statusCode)
        ]);
        exit;
    }

    $response = json_decode($result, true);
    $reply = trim($response['message']['content'] ?? '');

    if ($reply === '') {
        http_response_code(502);

        echo json_encode([
            'error' => 'Ollama returned an empty answer. Please try a shorter question or check the model response.'
        ]);
        exit;
    }

    /*
     * Save successful messages to the session.
     */
    $_SESSION['study_tutor_history'][] = [
        'role' => 'user',
        'content' => $question
    ];

    $_SESSION['study_tutor_history'][] = [
        'role' => 'assistant',
        'content' => $reply
    ];

    $_SESSION['study_tutor_history'] = array_slice(
        $_SESSION['study_tutor_history'],
        -8
    );

    echo json_encode(
        ['reply' => $reply],
        JSON_UNESCAPED_UNICODE
    );
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>EduBlend AI Study Tutor</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f2f5fb;
    color: #202a44;
}

.container {
    width: min(900px, 94%);
    margin: 30px auto;
    background: white;
    border-radius: 16px;
    box-shadow: 0 5px 24px rgba(24, 38, 74, 0.08);
    overflow: hidden;
}

.header {
    background: #3049a4;
    color: white;
    padding: 22px;
}

.header h1 {
    margin: 0 0 8px;
    font-size: 24px;
}

.header p {
    margin: 0;
    line-height: 1.5;
}

.toolbar {
    padding: 12px 20px;
    border-bottom: 1px solid #e5e8f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}

button {
    cursor: pointer;
    font-size: 14px;
}

#clearBtn {
    padding: 9px 12px;
    background: white;
    border: 1px solid #cdd4e5;
    border-radius: 8px;
    color: #3049a4;
}

#clearBtn:hover {
    background: #f2f5ff;
}

#chat {
    height: 420px;
    overflow-y: auto;
    padding: 20px;
}

.message {
    padding: 12px 15px;
    border-radius: 12px;
    margin: 12px 0;
    max-width: 85%;
    white-space: pre-wrap;
    overflow-wrap: anywhere;
    line-height: 1.6;
}

.bot {
    background: #edf1ff;
    margin-right: auto;
}

.user {
    background: #3049a4;
    color: white;
    margin-left: auto;
}

.composer {
    display: flex;
    gap: 10px;
    padding: 16px;
    border-top: 1px solid #e5e8f0;
}

#question {
    flex: 1;
    min-width: 0;
    padding: 13px;
    border: 1px solid #ccd3e3;
    border-radius: 9px;
    font-size: 15px;
}

#question:focus {
    outline: none;
    border-color: #3049a4;
}

#sendBtn {
    padding: 12px 20px;
    background: #3049a4;
    color: white;
    border: 0;
    border-radius: 9px;
}

#sendBtn:disabled {
    opacity: 0.6;
    cursor: wait;
}

.examples {
    padding: 0 20px 20px;
    color: #606b82;
    font-size: 14px;
    line-height: 1.6;
}

@media (max-width: 500px) {
    .container {
        margin: 12px auto;
    }

    .composer {
        flex-wrap: wrap;
    }

    #question {
        flex-basis: 100%;
    }

    #sendBtn {
        width: 100%;
    }

    .message {
        max-width: 95%;
    }
}
</style>
</head>

<body>

<div class="container">

    <header class="header">
        <h1>🎓 EduBlend AI Study Tutor</h1>
        <p>Your personal assistant for learning, practice and revision.</p>
    </header>

    <div class="toolbar">
        <span>Powered by Qwen3 1.7B · Ollama</span>
        <button id="clearBtn" type="button">Clear chat</button>
    </div>

    <main id="chat" aria-live="polite">
        <div class="message bot">Hello! I'm your AI Study Tutor.

Ask me to explain a topic, solve an example step by step, create MCQs, or prepare revision notes.</div>
    </main>

    <div class="examples">
        Try: "Explain DBMS normalization" or
        "Give me 5 Python practice questions."
    </div>

    <form id="chatForm" class="composer">
        <input
            id="question"
            type="text"
            placeholder="Ask your study question..."
            maxlength="2000"
            autocomplete="off"
            required
        >

        <button id="sendBtn" type="submit">Send</button>
    </form>

</div>

<script>
const chat = document.getElementById('chat');
const form = document.getElementById('chatForm');
const question = document.getElementById('question');
const sendBtn = document.getElementById('sendBtn');
const clearBtn = document.getElementById('clearBtn');

function addMessage(text, type) {
    const div = document.createElement('div');
    div.className = 'message ' + type;
    div.textContent = text;
    chat.appendChild(div);
    chat.scrollTop = chat.scrollHeight;
    return div;
}

async function sendRequest(body) {
    const response = await fetch('study_tutor.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(body)
    });

    const text = await response.text();

    let data;

    try {
        data = JSON.parse(text);
    } catch (error) {
        throw new Error(
            'The server did not return valid JSON. Check PHP errors and Apache logs.'
        );
    }

    if (!response.ok) {
        let message = data.error || 'The request failed.';

        if (data.details) {
            message += '\nDetails: ' + data.details;
        }

        throw new Error(message);
    }

    return data;
}

form.addEventListener('submit', async function(event) {
    event.preventDefault();

    const message = question.value.trim();

    if (!message || sendBtn.disabled) {
        return;
    }

    addMessage(message, 'user');
    question.value = '';

    sendBtn.disabled = true;
    clearBtn.disabled = true;

    const waiting = addMessage(
        'Thinking... Please wait while the AI prepares your answer.',
        'bot'
    );

    try {
        const data = await sendRequest({
            message: message
        });

        waiting.remove();
        addMessage(data.reply, 'bot');

    } catch (error) {
        waiting.remove();

        addMessage(
            'Tutor error: ' + error.message,
            'bot'
        );

        console.error('EduBlend Study Tutor:', error);

    } finally {
        sendBtn.disabled = false;
        clearBtn.disabled = false;
        question.focus();
    }
});

clearBtn.addEventListener('click', async function() {
    if (sendBtn.disabled) {
        return;
    }

    clearBtn.disabled = true;

    try {
        const data = await sendRequest({
            action: 'reset'
        });

        chat.replaceChildren();
        addMessage(data.reply, 'bot');

    } catch (error) {
        addMessage(
            'Could not clear chat: ' + error.message,
            'bot'
        );

    } finally {
        clearBtn.disabled = false;
    }
});
</script>

</body>
</html>
