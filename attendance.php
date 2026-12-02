
<?php
session_start();
require_once("db.php");

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = (int) $_SESSION['student_id'];

$sql = "SELECT attendance_date, status
        FROM attendance
        WHERE student_id = ?
        ORDER BY attendance_date DESC";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Unable to prepare attendance query: " . htmlspecialchars(mysqli_error($conn)));
}

mysqli_stmt_bind_param($stmt, "i", $student_id);

if (!mysqli_stmt_execute($stmt)) {
    die("Unable to load attendance records.");
}

$result = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Attendance Record</title>

<style>
* { box-sizing: border-box; }

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #eef2f7;
    color: #222;
}

.header {
    background: #0d47a1;
    color: white;
    text-align: center;
    padding: 20px;
    font-size: 28px;
    font-weight: bold;
}

.container {
    width: 94%;
    max-width: 1200px;
    margin: 30px auto;
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0,0,0,.15);
    overflow-x: auto;
}

h2 {
    text-align: center;
    color: #0d47a1;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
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

.present {
    color: green;
    font-weight: bold;
}

.absent {
    color: red;
    font-weight: bold;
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

.debug {
    text-align: center;
    color: #666;
    font-size: 13px;
    margin-top: 12px;
}
</style>
</head>

<body>
<div class="header">📅 Attendance Record</div>

<div class="container">
    <h2>My Attendance</h2>

    <table>
        <tr>
            <th>Date</th>
            <th>Status</th>
        </tr>

        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td>
                        <?php
                        $date = $row['attendance_date'];
                        echo htmlspecialchars(
                            date('d-m-Y', strtotime($date))
                        );
                        ?>
                    </td>
                    <td>
                        <?php if (strcasecmp($row['status'], 'Present') === 0): ?>
                            <span class="present">✅ Present</span>
                        <?php elseif (strcasecmp($row['status'], 'Absent') === 0): ?>
                            <span class="absent">❌ Absent</span>
                        <?php else: ?>
                            <?= htmlspecialchars($row['status']) ?>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="2" class="no-data">
                    No attendance records available for this account.
                </td>
            </tr>
        <?php endif; ?>
    </table>

    <p class="debug">
        Logged-in student ID: <?= $student_id ?>
    </p>

    <a class="back" href="dashboard.php">← Back to Dashboard</a>
</div>
</body>
</html>
<?php
mysqli_stmt_close($stmt);
?>
