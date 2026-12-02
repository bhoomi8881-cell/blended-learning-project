<?php
session_start();
include("db.php");

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

$sql = "SELECT * FROM results
        WHERE student_id = '$student_id'
        ORDER BY id DESC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Database Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>

<title>My Progress</title>

<style>

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #eef2f7;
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
    width: 85%;
    margin: 40px auto;
    background: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0,0,0,0.2);
}

h2 {
    text-align: center;
    color: #0d47a1;
}

.card {
    display: inline-block;
    width: 28%;
    margin: 1%;
    padding: 20px;
    background: #f5f7fa;
    border-radius: 10px;
    text-align: center;
}

.card h3 {
    margin: 0;
    color: #0d47a1;
}

.card p {
    font-size: 25px;
    font-weight: bold;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 30px;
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

.back {
    display: inline-block;
    margin-top: 25px;
    padding: 10px 20px;
    background: #0d47a1;
    color: white;
    text-decoration: none;
    border-radius: 5px;
}

.no-data {
    text-align: center;
    color: #777;
    padding: 20px;
}

</style>

</head>

<body>

<div class="header">
    📈 My Progress
</div>

<div class="container">

<h2>Quiz Progress</h2>

<?php

$total_quizzes = mysqli_num_rows($result);
$total_score = 0;
$total_marks = 0;

$rows = [];

while ($row = mysqli_fetch_assoc($result)) {

    $rows[] = $row;

    $total_score += $row['score'];
    $total_marks += $row['total'];
}

if ($total_marks > 0) {
    $overall_percentage = ($total_score / $total_marks) * 100;
} else {
    $overall_percentage = 0;
}

?>

<div class="card">
    <h3>Total Quizzes</h3>
    <p><?php echo $total_quizzes; ?></p>
</div>

<div class="card">
    <h3>Total Score</h3>
    <p><?php echo $total_score; ?>/<?php echo $total_marks; ?></p>
</div>

<div class="card">
    <h3>Overall</h3>
    <p><?php echo number_format($overall_percentage, 2); ?>%</p>
</div>

<table>

<tr>
    <th>Quiz ID</th>
    <th>Score</th>
    <th>Total</th>
    <th>Percentage</th>
</tr>

<?php

if ($total_quizzes > 0) {

    foreach ($rows as $row) {

        if ($row['total'] > 0) {
            $percentage = ($row['score'] / $row['total']) * 100;
        } else {
            $percentage = 0;
        }

?>

<tr>

<td><?php echo htmlspecialchars($row['id']); ?></td>

<td><?php echo htmlspecialchars($row['score']); ?></td>

<td><?php echo htmlspecialchars($row['total']); ?></td>

<td><?php echo number_format($percentage, 2); ?>%</td>

</tr>

<?php

    }

} else {

?>

<tr>
    <td colspan="4" class="no-data">
        No quiz progress available yet.
    </td>
</tr>

<?php

}

?>

</table>

<a class="back" href="dashboard.php">
    ← Back to Dashboard
</a>

</div>

</body>
</html>