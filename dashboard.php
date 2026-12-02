
<?php
session_start();
include("db.php");

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

/* Student Name */
$student_name = trim($_SESSION['student_name'] ?? "Student");

/* Remove an accidentally repeated identical name */
$student_name = preg_replace(
    '/\b(\p{L}+)\s+\1\b/iu',
    '$1',
    $student_name
);

/* Count Courses */
$course_query = mysqli_query($conn, "SELECT * FROM courses");

if (!$course_query) {
    die("Courses Database Error: " . mysqli_error($conn));
}
$course_count = mysqli_num_rows($course_query);

/* Count Study Materials */
$material_query = mysqli_query($conn, "SELECT * FROM materials");

if (!$material_query) {
    die("Materials Database Error: " . mysqli_error($conn));
}
$material_count = mysqli_num_rows($material_query);

/* Count Quiz Attempts for logged-in student */
$result_query = mysqli_query(
    $conn,
    "SELECT * FROM results WHERE student_id='" .
    mysqli_real_escape_string($conn, (string)$student_id) . "'"
);

if (!$result_query) {
    die("Results Database Error: " . mysqli_error($conn));
}
$result_count = mysqli_num_rows($result_query);

/* Count Feedback for logged-in student */
$feedback_query = mysqli_query(
    $conn,
    "SELECT * FROM feedback WHERE student_id='" .
    mysqli_real_escape_string($conn, (string)$student_id) . "'"
);

if (!$feedback_query) {
    die("Feedback Database Error: " . mysqli_error($conn));
}
$feedback_count = mysqli_num_rows($feedback_query);

/* Latest Announcements */
$announcement = mysqli_query(
    $conn,
    "SELECT * FROM announcements ORDER BY id DESC LIMIT 5"
);

if (!$announcement) {
    die("Announcement Database Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Blended Learning Portal</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, Helvetica, sans-serif;
}

body {
    background: #f4f7fc;
}

.header {
    background: #0D47A1;
    padding: 18px 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: white;
    box-shadow: 0 5px 15px rgba(0,0,0,.2);
}

.logo h2 { font-size: 30px; }
.logo p { font-size: 14px; margin-top: 5px; opacity: .9; }

.buttons a {
    text-decoration: none;
    color: white;
    padding: 10px 18px;
    background: #1565C0;
    border-radius: 8px;
    margin-left: 10px;
}

.buttons a:hover { background: #1976D2; }

.welcome {
    width: 92%;
    margin: 30px auto;
    background: white;
    padding: 30px;
    border-radius: 15px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 8px 20px rgba(0,0,0,.08);
}

.welcome h1 {
    color: #0D47A1;
    margin-bottom: 10px;
}

.welcome p {
    color: #555;
    font-size: 17px;
    margin-top: 5px;
}

.stats {
    width: 92%;
    margin: auto;
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
}

.stat {
    background: white;
    padding: 25px;
    text-align: center;
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,.08);
    transition: .3s;
}

.stat:hover { transform: translateY(-5px); }
.stat h1 { font-size: 42px; color: #0D47A1; margin-bottom: 8px; }
.stat p { font-size: 17px; font-weight: bold; color: #555; }

.cards {
    width: 92%;
    margin: 35px auto;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
    gap: 20px;
}

.card {
    background: white;
    padding: 30px;
    border-radius: 15px;
    text-align: center;
    box-shadow: 0 8px 20px rgba(0,0,0,.08);
    transition: .3s;
}

.card:hover { transform: translateY(-8px); }
.card h2 { margin: 15px 0; color: #0D47A1; }
.card p { color: #555; }

.card a {
    display: inline-block;
    margin-top: 15px;
    padding: 12px 20px;
    background: #1565C0;
    color: white;
    text-decoration: none;
    border-radius: 8px;
}

.card a:hover { background: #0D47A1; }
.icon { font-size: 45px; }

.announcements {
    width: 92%;
    margin: 20px auto;
    background: white;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,.08);
}

.announcements h2 { color: #0D47A1; margin-bottom: 20px; }

.announcement {
    padding: 15px;
    border-left: 5px solid #1565C0;
    background: #f8f9fa;
    margin-bottom: 15px;
    border-radius: 8px;
}

.announcement h3 { color: #0D47A1; }
.announcement p { margin-top: 8px; color: #555; }

footer {
    margin-top: 40px;
    background: #0D47A1;
    color: white;
    text-align: center;
    padding: 20px;
}

@media (max-width: 800px) {
    .header {
        padding: 18px 20px;
        flex-direction: column;
        gap: 15px;
        text-align: center;
    }

    .stats { grid-template-columns: repeat(2, 1fr); }

    .welcome {
        flex-direction: column;
        text-align: center;
        gap: 20px;
    }
}

@media (max-width: 500px) {
    .stats { grid-template-columns: 1fr; }
    .welcome, .cards { width: 94%; }
}
</style>
</head>

<body>

<!-- HEADER -->
<div class="header">
    <div class="logo">
        <h2>🎓 Blended Learning Portal</h2>
        <p>Artificial Intelligence &amp; Cloud Computing</p>
    </div>

    <div class="buttons">
        <a href="logout.php">🚪 Logout</a>
    </div>
</div>

<!-- WELCOME -->
<div class="welcome">
    <div>
        <h1>
            Welcome, <?php echo htmlspecialchars($student_name, ENT_QUOTES, 'UTF-8'); ?> 👋
        </h1>
        <p>Learn Anytime, Anywhere.</p>
        <p>🗓️ <?php echo date("l, d F Y"); ?></p>
    </div>

    <div>
        <?php if (file_exists("images/logo.png")) { ?>
            <img src="images/logo.png" width="120" alt="Portal logo">
        <?php } ?>
    </div>
</div>

<!-- STATISTICS -->
<div class="stats">
    <div class="stat">
        <h1><?php echo $course_count; ?></h1>
        <p>📚 Courses</p>
    </div>

    <div class="stat">
        <h1><?php echo $material_count; ?></h1>
        <p>📄 Materials</p>
    </div>

    <div class="stat">
        <h1><?php echo $result_count; ?></h1>
        <p>📝 Quiz Attempts</p>
    </div>

    <div class="stat">
        <h1><?php echo $feedback_count; ?></h1>
        <p>💬 Feedback</p>
    </div>
</div>

<!-- MAIN CARDS -->
<div class="cards">

    <div class="card">
        <div class="icon">📚</div>
        <h2>Courses</h2>
        <p>View all available courses.</p>
        <a href="courses.php">Open</a>
    </div>

    <div class="card">
        <div class="icon">📄</div>
        <h2>Study Materials</h2>
        <p>Download notes, PDFs and resources.</p>
        <a href="materials.php">Open</a>
    </div>

    <div class="card">
        <div class="icon">📝</div>
        <h2>Online Quiz</h2>
        <p>Attempt quizzes and improve your knowledge.</p>
        <a href="quiz.php">Start Quiz</a>
    </div>

    <div class="card">
        <div class="icon">📊</div>
        <h2>Quiz Results</h2>
        <p>Check your previous quiz scores.</p>
        <a href="results.php">View Results</a>
    </div>

    <div class="card">
        <div class="icon">📈</div>
        <h2>Progress</h2>
        <p>Track your learning performance.</p>
        <a href="progress.php">View Progress</a>
    </div>

    <div class="card">
        <div class="icon">🤖</div>
        <h2>AI Assistant</h2>
        <p>Ask questions using the AI chatbot.</p>
        <a href="chatbot.php">Open</a>
    </div>

    <div class="card">
        <div class="icon">📅</div>
        <h2>Timetable</h2>
        <p>View your weekly class schedule.</p>
        <a href="timetable.php">View</a>
    </div>

    <div class="card">
        <div class="icon">✅</div>
        <h2>Attendance</h2>
        <p>View your attendance record.</p>
        <a href="attendance.php">Open</a>
    </div>

    <div class="card">
        <div class="icon">🎓</div>
        <h2>AI Study Tutor</h2>
        <p>Learn concepts, practise questions, and prepare revision notes with AI.</p>
        <a href="study_tutor.php">Open</a>
    </div>

    <div class="card">
        <div class="icon">📊</div>
        <h2>Marks</h2>
        <p>View your subject marks.</p>
        <a href="marks.php">Open</a>
    </div>

    <div class="card">
        <div class="icon">🎓</div>
        <h2>Certificate</h2>
        <p>Download completion certificate.</p>
        <a href="certificate.php">Open</a>
    </div>

    <div class="card">
        <div class="icon">💬</div>
        <h2>Feedback</h2>
        <p>Send feedback to faculty.</p>
        <a href="feedback.php">Open</a>
    </div>

    <div class="card">
        <div class="icon">👤</div>
        <h2>My Profile</h2>
        <p>View and manage your profile.</p>
        <a href="profile.php">Open</a>
    </div>

</div>

<!-- ANNOUNCEMENTS -->
<div class="announcements">
    <h2>📢 Latest Announcements</h2>

    <?php if (mysqli_num_rows($announcement) > 0) { ?>

        <?php while ($row = mysqli_fetch_assoc($announcement)) { ?>
            <div class="announcement">
                <h3>
                    <?php echo htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8'); ?>
                </h3>
                <p>
                    <?php echo htmlspecialchars($row['message'], ENT_QUOTES, 'UTF-8'); ?>
                </p>
            </div>
        <?php } ?>

    <?php } else { ?>
        <p>No announcements available.</p>
    <?php } ?>
</div>

<!-- FOOTER -->
<footer>
    <h3>Blended Learning Portal</h3>
    <p style="margin-top:8px;">Artificial Intelligence &amp; Cloud Computing</p>
    <p style="margin-top:8px;">
        © <?php echo date("Y"); ?> All Rights Reserved
    </p>
</footer>

</body>
</html>
