
<?php
session_start();
include("db.php");

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch timetable entries for all students
$sql = "SELECT * FROM timetable
        ORDER BY FIELD(day,
        'Monday','Tuesday','Wednesday',
        'Thursday','Friday','Saturday','Sunday'),
        start_time";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Unable to load timetable: " . htmlspecialchars(mysqli_error($conn)));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Weekly Timetable</title>

<style>
* {
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #eef2f7;
    margin: 0;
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
    margin: 30px auto;
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0,0,0,.15);
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 600px;
}

th, td {
    border: 1px solid #ddd;
    padding: 14px 12px;
    text-align: center;
}

th {
    background: #0d47a1;
    color: white;
}

tr:nth-child(even) {
    background: #f7f9fd;
}

.empty {
    padding: 25px;
    text-align: center;
    color: #666;
}

.back {
    display: inline-block;
    margin-top: 20px;
    background: #0d47a1;
    color: white;
    text-decoration: none;
    padding: 11px 20px;
    border-radius: 5px;
}

.back:hover {
    background: #1565c0;
}

@media (max-width: 600px) {
    .container {
        width: 96%;
        padding: 12px;
    }

    .header {
        font-size: 23px;
    }
}
</style>
</head>

<body>

<div class="header">
    📅 Weekly Timetable
</div>

<div class="container">

<table>
    <thead>
        <tr>
            <th>Day</th>
            <th>Time</th>
            <th>Subject</th>
            <th>Room</th>
        </tr>
    </thead>

    <tbody>
    <?php if (mysqli_num_rows($result) > 0) { ?>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td>
                    <?= htmlspecialchars($row['day'] ?? '') ?>
                </td>

                <td>
                    <?php
                    $start = $row['start_time'] ?? '';
                    $end = $row['end_time'] ?? '';

                    if ($start !== '' && $end !== '') {
                        echo htmlspecialchars(
                            date('g:i A', strtotime($start)) .
                            ' - ' .
                            date('g:i A', strtotime($end))
                        );
                    } else {
                        echo 'Time not set';
                    }
                    ?>
                </td>

                <td>
                    <?= htmlspecialchars($row['subject'] ?? '') ?>
                </td>

                <td>
                    <?= htmlspecialchars($row['room'] ?? 'Not assigned') ?>
                </td>
            </tr>
        <?php } ?>

    <?php } else { ?>
        <tr>
            <td colspan="4" class="empty">
                No timetable entries available yet.
            </td>
        </tr>
    <?php } ?>
    </tbody>
</table>

<a class="back" href="dashboard.php">← Back to Dashboard</a>

</div>

</body>
</html>
