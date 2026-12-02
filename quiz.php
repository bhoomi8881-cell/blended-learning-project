
<?php
session_start();
include("db.php");

/* Check student login */
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = (int) $_SESSION['student_id'];
$score = 0;
$submitted = false;
$error = "";

/* Quiz questions and correct answers */
$questions = [
    1 => [
        "question" => "What does AI stand for?",
        "options" => [
            "A" => "Automated Internet",
            "B" => "Artificial Intelligence",
            "C" => "Advanced Interface",
            "D" => "None"
        ],
        "answer" => "B"
    ],
    2 => [
        "question" => "HTML is used for?",
        "options" => [
            "A" => "Web Pages",
            "B" => "Database",
            "C" => "Networking",
            "D" => "All"
        ],
        "answer" => "A"
    ],
    3 => [
        "question" => "CSS is used for?",
        "options" => [
            "A" => "Programming",
            "B" => "Database",
            "C" => "Styling Web Pages",
            "D" => "Security"
        ],
        "answer" => "C"
    ],
    4 => [
        "question" => "PHP is a?",
        "options" => [
            "A" => "Browser",
            "B" => "Database",
            "C" => "Operating System",
            "D" => "Server-side Language"
        ],
        "answer" => "D"
    ],
    5 => [
        "question" => "MySQL is a?",
        "options" => [
            "A" => "Browser",
            "B" => "Database",
            "C" => "Compiler",
            "D" => "Editor"
        ],
        "answer" => "B"
    ],
    6 => [
        "question" => "Cloud Computing provides?",
        "options" => [
            "A" => "Online Services",
            "B" => "Monitor",
            "C" => "Printer",
            "D" => "Keyboard"
        ],
        "answer" => "A"
    ],
    7 => [
        "question" => "Python is?",
        "options" => [
            "A" => "Database",
            "B" => "Browser",
            "C" => "Programming Language",
            "D" => "Operating System"
        ],
        "answer" => "C"
    ],
    8 => [
        "question" => "Java is?",
        "options" => [
            "A" => "Hardware",
            "B" => "Programming Language",
            "C" => "Browser",
            "D" => "Antivirus"
        ],
        "answer" => "B"
    ],
    9 => [
        "question" => "DBMS stands for?",
        "options" => [
            "A" => "Data Browser Management System",
            "B" => "Data Backup Management System",
            "C" => "Digital Base Management System",
            "D" => "Database Management System"
        ],
        "answer" => "D"
    ],
    10 => [
        "question" => "Which tag starts an HTML document?",
        "options" => [
            "A" => "<html>",
            "B" => "<body>",
            "C" => "<head>",
            "D" => "<title>"
        ],
        "answer" => "A"
    ]
];

/* Process quiz submission */
if ($_SERVER["REQUEST_METHOD"] === "POST" &&
    isset($_POST["submit_quiz"])) {

    $submitted = true;

    foreach ($questions as $number => $question) {
        $selected = $_POST["q" . $number] ?? "";

        if (
            is_string($selected) &&
            isset($question["options"][$selected]) &&
            $selected === $question["answer"]
        ) {
            $score++;
        }
    }

    $total_questions = count($questions);
    $percentage = ($score / $total_questions) * 100;

    if ($percentage >= 90) {
        $grade = "A+";
    } elseif ($percentage >= 80) {
        $grade = "A";
    } elseif ($percentage >= 70) {
        $grade = "B";
    } elseif ($percentage >= 60) {
        $grade = "C";
    } elseif ($percentage >= 40) {
        $grade = "D";
    } else {
        $grade = "F";
    }

    /*
     * The results table contains:
     * id, student_id, course_id, marks, grade, created_at
     *
     * Use the first available course ID because this quiz
     * is not linked to a specific course in the form.
     */
    $course_result = mysqli_query(
        $conn,
        "SELECT id FROM courses ORDER BY id ASC LIMIT 1"
    );

    if (!$course_result) {
        $error = "Could not find a course: " . mysqli_error($conn);
    } elseif (mysqli_num_rows($course_result) === 0) {
        $error = "Please add a course before submitting the quiz.";
    } else {
        $course_row = mysqli_fetch_assoc($course_result);
        $course_id = (int) $course_row["id"];

        $sql = "INSERT INTO results
                (student_id, course_id, marks, grade, created_at)
                VALUES (?, ?, ?, ?, NOW())";

        $stmt = mysqli_prepare($conn, $sql);

        if (!$stmt) {
            $error = "Could not prepare result: " . mysqli_error($conn);
        } else {
            mysqli_stmt_bind_param(
                $stmt,
                "iiis",
                $student_id,
                $course_id,
                $score,
                $grade
            );

            if (!mysqli_stmt_execute($stmt)) {
                $error = "Could not save quiz result: " .
                         mysqli_stmt_error($stmt);
            }

            mysqli_stmt_close($stmt);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Online Quiz</title>

<style>
* {
    box-sizing: border-box;
    font-family: Arial, Helvetica, sans-serif;
}

body {
    margin: 0;
    padding: 20px;
    background: #f4f7fc;
    color: #222;
}

.quiz-container {
    max-width: 1000px;
    margin: 20px auto;
    padding: 30px;
    background: white;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.12);
}

h2 {
    text-align: center;
    color: #0d47a1;
    margin-bottom: 30px;
}

.question {
    margin-bottom: 25px;
    padding-bottom: 15px;
    border-bottom: 1px solid #eee;
}

.question p {
    font-weight: bold;
    margin-bottom: 12px;
}

.option {
    display: block;
    margin: 8px 0;
    cursor: pointer;
}

.option input {
    margin-right: 8px;
}

button, .back-link {
    display: inline-block;
    padding: 12px 22px;
    background: #1565c0;
    color: white;
    border: none;
    border-radius: 6px;
    text-decoration: none;
    font-size: 16px;
    cursor: pointer;
}

button:hover, .back-link:hover {
    background: #0d47a1;
}

.result {
    text-align: center;
    padding: 20px;
    margin-bottom: 25px;
    background: #e8f5e9;
    border-radius: 8px;
}

.error {
    background: #ffebee;
    color: #b71c1c;
    padding: 15px;
    border-radius: 6px;
    margin-bottom: 20px;
}

.actions {
    text-align: center;
    margin-top: 25px;
}

@media (max-width: 600px) {
    body {
        padding: 8px;
    }

    .quiz-container {
        padding: 18px;
    }
}
</style>
</head>

<body>

<div class="quiz-container">

<h2>Online Quiz</h2>

<?php if ($error !== "") { ?>
    <div class="error">
        <?php echo htmlspecialchars($error, ENT_QUOTES, "UTF-8"); ?>
    </div>
<?php } ?>

<?php if ($submitted && $error === "") { ?>

    <div class="result">
        <h3>Quiz Submitted Successfully!</h3>

        <p>
            Your Score:
            <strong>
                <?php echo $score; ?> /
                <?php echo count($questions); ?>
            </strong>
        </p>

        <p>
            Percentage:
            <strong>
                <?php echo number_format(
                    ($score / count($questions)) * 100,
                    1
                ); ?>%
            </strong>
        </p>

        <p>
            Grade: <strong><?php echo htmlspecialchars($grade); ?></strong>
        </p>
    </div>

    <div class="actions">
        <a class="back-link" href="dashboard.php">Back to Dashboard</a>
        <a class="back-link" href="results.php">View Results</a>
    </div>

<?php } else { ?>

<form method="POST" action="">

    <?php foreach ($questions as $number => $question) { ?>

        <div class="question">

            <p>
                <?php echo $number . ". " .
                    htmlspecialchars($question["question"], ENT_QUOTES, "UTF-8"); ?>
            </p>

            <?php foreach ($question["options"] as $key => $option) { ?>

                <label class="option">
                    <input
                        type="radio"
                        name="q<?php echo $number; ?>"
                        value="<?php echo $key; ?>"
                        required
                    >

                    <?php echo htmlspecialchars($option, ENT_QUOTES, "UTF-8"); ?>
                </label>

            <?php } ?>

        </div>

    <?php } ?>

    <div class="actions">
        <button type="submit" name="submit_quiz" value="1">
            Submit Quiz
        </button>
    </div>

</form>

<?php } ?>

</div>

</body>
</html>
