<?php
session_start();
include("db.php");

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

$sql = "SELECT * FROM marks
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

<title>Student Marks</title>

<style>

body {
    font-family: Arial, sans-serif;
    background: #eef2f7;
    margin: 0;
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
    margin: 30px auto;
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0,0,0,0.2);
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

th,
td {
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
    margin-top: 20px;
    background: #0d47a1;
    color: white;
    padding: 10px 20px;
    text-decoration: none;
    border-radius: 5px;
}

.back:hover {
    background: #08306b;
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
    📊 Student Marks
</div>

<div class="container">

<h2>My Marks</h2>

<table>

<tr>
    <th>Subject</th>
    <th>Marks</th>
    <th>Total</th>
    <th>Percentage</th>
</tr>

<?php

if (mysqli_num_rows($result) > 0) {

    while ($row = mysqli_fetch_assoc($result)) {

        if ($row['total'] > 0) {
            $percentage = ($row['marks'] / $row['total']) * 100;
        } else {
            $percentage = 0;
        }

?>

<tr>

<td>
    <?php echo htmlspecialchars($row['subject']); ?>
</td>

<td>
    <?php echo htmlspecialchars($row['marks']); ?>
</td>

<td>
    <?php echo htmlspecialchars($row['total']); ?>
</td>

<td>
    <?php echo number_format($percentage, 2); ?>%
</td>

</tr>

<?php

    }

} else {

?>

<tr>
    <td colspan="4" class="no-data">
        No marks available yet.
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