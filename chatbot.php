<?php

$model = "gemma4:e2b";
$ollama_url = "http://127.0.0.1:11434/api/chat";
$answer = "";
$error = "";
$response_time = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (isset($_POST["clear"])) {
        header("Location: chatbot.php");
        exit;
    }

    if (isset($_POST["question"])) {

        $question = trim($_POST["question"]);

        if ($question === "") {

            $error = "Please enter a question.";

        } else {

            $messages = [
                [
                    "role" => "system",
                    "content" => "You are EduBlend AI Learning Assistant. Help students with educational questions related to programming, computer science, artificial intelligence, cloud computing, databases, web development and academic topics. Give simple, clear and accurate explanations suitable for students."
                ],
                [
                    "role" => "user",
                    "content" => $question
                ]
            ];

            $data = [
                "model" => $model,
                "messages" => $messages,
                "stream" => false,
                "think" => false,
                "options" => [
                    "num_predict" => 150
                ]
            ];

            $json_data = json_encode($data);

            if ($json_data === false) {

                $error = "Failed to prepare the request.";

            } else {

                $ch = curl_init($ollama_url);

                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_POSTFIELDS, $json_data);

                curl_setopt($ch, CURLOPT_HTTPHEADER, [
                    "Content-Type: application/json"
                ]);

                curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
                curl_setopt($ch, CURLOPT_TIMEOUT, 120);

                $start_time = microtime(true);

                $response = curl_exec($ch);

                $end_time = microtime(true);

                $response_time = round($end_time - $start_time, 2);

                if ($response === false) {

                    $error = "Connection error: " . curl_error($ch);

                } else {

                    $result = json_decode($response, true);

                    if (isset($result["message"]["content"])) {

                        $answer = trim($result["message"]["content"]);

                    } elseif (isset($result["response"])) {

                        $answer = trim($result["response"]);

                    } elseif (isset($result["error"])) {

                        $error = "Ollama Error: " . $result["error"];

                    } else {

                        $error = "No response received from Ollama.";
                    }
                }

                curl_close($ch);
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>EduBlend AI Learning Assistant</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            color: #222;
        }

        header {
            background: #4f46e5;
            color: white;
            text-align: center;
            padding: 20px;
        }

        header h1 {
            margin: 0;
            font-size: 27px;
        }

        header p {
            margin: 7px 0 0;
            font-size: 14px;
        }

        .container {
            width: 90%;
            max-width: 900px;
            margin: 25px auto;
        }

        .info {
            background: white;
            padding: 16px 18px;
            border-radius: 10px;
            margin-bottom: 16px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .info p {
            margin: 5px 0;
        }

        .question-area {
            background: white;
            padding: 18px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        textarea {
            width: 100%;
            height: 110px;
            padding: 14px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 15px;
            resize: vertical;
            font-family: Arial, sans-serif;
        }

        textarea:focus {
            outline: none;
            border-color: #4f46e5;
        }

        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 12px;
            flex-wrap: wrap;
        }

        button,
        .back-button {
            border: none;
            padding: 11px 18px;
            border-radius: 7px;
            font-size: 14px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .ask-button {
            background: #4f46e5;
            color: white;
        }

        .clear-button {
            background: #dc2626;
            color: white;
        }

        .back-button {
            background: #16a34a;
            color: white;
        }

        button:hover,
        .back-button:hover {
            opacity: 0.9;
        }

        .error {
            background: #fee2e2;
            color: #b91c1c;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .answer {
            background: white;
            padding: 18px;
            margin-top: 18px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .answer-title {
            font-weight: bold;
            color: #4f46e5;
            margin-bottom: 10px;
        }

        .answer-text {
            line-height: 1.6;
            white-space: pre-wrap;
        }

        .response-time {
            margin-top: 12px;
            font-size: 13px;
            color: #666;
        }

        @media (max-width: 600px) {

            .container {
                width: 95%;
            }

            header h1 {
                font-size: 22px;
            }

            .buttons {
                flex-direction: column;
            }

            button,
            .back-button {
                width: 100%;
                text-align: center;
            }
        }

    </style>

</head>

<body>

<header>

    <h1>🤖 EduBlend AI Learning Assistant</h1>

    <p>Ask questions and learn with AI</p>

</header>

<div class="container">

    <div class="info">

        <p><strong>Model:</strong> Gemma 4 E2B</p>

        <p><strong>Platform:</strong> Ollama</p>

        <p><strong>Backend:</strong> PHP + Ollama API</p>

        <p><strong>Purpose:</strong> Educational AI Learning Assistant</p>

    </div>

    <?php if ($error !== "") { ?>

        <div class="error">

            <strong>Error:</strong>

            <?php echo htmlspecialchars($error); ?>

        </div>

    <?php } ?>

    <div class="question-area">

        <form method="POST">

            <textarea
                name="question"
                placeholder="Type your question here..."
                required
            ></textarea>

            <div class="buttons">

                <button
                    type="submit"
                    class="ask-button"
                >
                    🤖 Ask AI
                </button>

                <button
                    type="submit"
                    name="clear"
                    value="1"
                    class="clear-button"
                >
                    🗑 Clear
                </button>

                <a
                    href="dashboard.php"
                    class="back-button"
                >
                    ← Back to Dashboard
                </a>

            </div>

        </form>

    </div>

    <?php if ($answer !== "") { ?>

        <div class="answer">

            <div class="answer-title">
                🤖 EduBlend AI Response
            </div>

            <div class="answer-text">
                <?php echo htmlspecialchars($answer); ?>
            </div>

            <?php if ($response_time !== null) { ?>

                <div class="response-time">
                    Response Time:
                    <?php echo htmlspecialchars($response_time); ?>
                    seconds
                </div>

            <?php } ?>

        </div>

    <?php } ?>

</div>

</body>

</html>