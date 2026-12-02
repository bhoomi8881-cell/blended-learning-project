
<?php
session_start();
require_once("db.php");

/* Check student login */
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = (int) $_SESSION['student_id'];

/* Fetch results for the logged-in student */
$sql = "SELECT id, course_id, marks, grade, created_at
        FROM results
        WHERE student_id = ?
        ORDER BY id DESC";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Unable to prepare results query: " .
        htmlspecialchars(mysqli_error($conn)));
}

mysqli_stmt_bind_param($stmt, "i", $student_id);

if (!mysqli_stmt_execute($stmt)) {
    die("Unable to load quiz results.");
}

$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Quiz Results</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #eef2f7;
    color: #222;
}

.header {
    background: #0d47a1;
    color: white;
    padding: 20px;
    text-align: center;
    font-size: 28px;
    font-weight: bold;
}

.container {
    width: 90%;
    max-width: 1100px;
    margin: 35px auto;
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0,0,0,0.15);
    overflow-x: auto;
}

h2 {
    text-align: center;
    color: #0d47a1;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 25px;
}

th, td {
    border: 1px solid #ddd;
    padding: 12px;
    text-align: center;
}

th {
    background: #0d47a1;
    color: white;
}

tr:nth-child(even) {
    background: #f5f7fa;
}

.back {
    display: inline-block;
    margin-top: 25px;
    padding: 10px 20px;
    background: #0d47a1;
    color: white;
    text-decoration: none;
    border-radius: 5px;
}

.back:hover {
    background: #08306b;
}

.no-results {
    text-align: center;
    padding: 20px;
    color: #777;
}
</style>
</head>

<body>

<div class="header">
    📊 Quiz Results
</div>

<div class="container">

<h2>My Quiz Results</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Course ID</th>
        <th>Marks</th>
        <th>Grade</th>
        <th>Date</th>
    </tr>

    <?php if (mysqli_num_rows($result) > 0): ?>

        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td>
                    <?= htmlspecialchars((string)$row['id']) ?>
                </td>

                <td>
                    <?= htmlspecialchars((string)($row['course_id'] ?? 'N/A')) ?>
                </td>

                <td>
                    <?= htmlspecialchars((string)($row['marks'] ?? 'N/A')) ?>
                </td>

                <td>
                    <?= htmlspecialchars((string)($row['grade'] ?? 'N/A')) ?>
                </td>

                <td>
                    <?php
                    $date = $row['created_at'] ?? '';
                    echo $date !== ''
                        ? htmlspecialchars(date('d-m-Y', strtotime($date)))
                        : 'N/A';
                    ?>
                </td>
            </tr>
        <?php endwhile; ?>

    <?php else: ?>
        <tr>
            <td colspan="5" class="no-results">
                No quiz results available for this account yet.
            </td>
        </tr>
    <?php endif; ?>

</table>

<a class="back" href="dashboard.php">
    ← Back to Dashboard
</a>

</div>

</body>
</html>

<?php
mysqli_stmt_close($stmt);
?>
