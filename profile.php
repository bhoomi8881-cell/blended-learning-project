<?php
session_start();

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

include("db.php");

$id = $_SESSION['student_id'];

$sql = "SELECT * FROM students WHERE id='$id'";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Database Error: " . mysqli_error($conn));
}

if (mysqli_num_rows($result) == 0) {
    die("Student record not found.");
}

$row = mysqli_fetch_assoc($result);

/* Get student details */
$student_id = $row['id'];
$name = $row['name'];
$email = $row['email'];

/*
   These fields depend on your students table.
   If they exist, they will be displayed.
   Otherwise, default values are used.
*/
$department = isset($row['department'])
    ? $row['department']
    : "Computer Science Engineering";

$semester = isset($row['semester'])
    ? $row['semester']
    : "8th Semester";

$phone = isset($row['phone'])
    ? $row['phone']
    : "Not Available";

$project = "Blended Learning using AI & Cloud Computing";

$university = "Presidency University";
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Student Profile</title>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #eef2f7;
}

/* HEADER */

.header {
    background: #0d47a1;
    color: white;
    padding: 20px;
    text-align: center;
    font-size: 28px;
    font-weight: bold;
}

/* CONTAINER */

.container {
    width: 70%;
    margin: 40px auto;
    background: white;
    border-radius: 12px;
    box-shadow: 0 5px 15px rgba(0,0,0,.2);
    overflow: hidden;
}

/* PROFILE HEADER */

.profile-header {
    background: #1565c0;
    color: white;
    padding: 30px;
    text-align: center;
}

.profile-header img {
    width: 130px;
    height: 130px;
    border-radius: 50%;
    border: 4px solid white;
    object-fit: cover;
    margin-bottom: 15px;
}

.profile-header h2 {
    font-size: 30px;
    margin-bottom: 5px;
}

.profile-header p {
    font-size: 20px;
}

/* PROFILE BODY */

.profile-body {
    padding: 30px;
}

table {
    width: 100%;
    border-collapse: collapse;
}

table td {
    padding: 15px;
    border-bottom: 1px solid #ddd;
    font-size: 18px;
}

table td:first-child {
    font-weight: bold;
    color: #0d47a1;
    width: 35%;
}

/* BUTTONS */

.buttons {
    text-align: center;
    margin-top: 30px;
}

.buttons a {
    display: inline-block;
    margin: 8px;
    padding: 12px 25px;
    background: #0d47a1;
    color: white;
    text-decoration: none;
    border-radius: 5px;
}

.buttons a:hover {
    background: #1565c0;
}

</style>

</head>

<body>

<div class="header">
    👤 Student Profile
</div>


<div class="container">


<!-- PROFILE HEADER -->

<div class="profile-header">

    <img src="image/student.png" alt="Student Photo">

    <h2>
        <?php echo htmlspecialchars($name); ?>
    </h2>

    <p>
        <?php echo htmlspecialchars($department); ?>
    </p>

</div>


<!-- PROFILE DETAILS -->

<div class="profile-body">

<table>

<tr>

<td>
    Student ID
</td>

<td>
    <?php echo htmlspecialchars($student_id); ?>
</td>

</tr>


<tr>

<td>
    Name
</td>

<td>
    <?php echo htmlspecialchars($name); ?>
</td>

</tr>


<tr>

<td>
    Email
</td>

<td>
    <?php echo htmlspecialchars($email); ?>
</td>

</tr>


<tr>

<td>
    Department
</td>

<td>
    <?php echo htmlspecialchars($department); ?>
</td>

</tr>


<tr>

<td>
    Semester
</td>

<td>
    <?php echo htmlspecialchars($semester); ?>
</td>

</tr>


<tr>

<td>
    Phone
</td>

<td>
    <?php echo htmlspecialchars($phone); ?>
</td>

</tr>


<tr>

<td>
    Project
</td>

<td>
    <?php echo htmlspecialchars($project); ?>
</td>

</tr>


<tr>

<td>
    University
</td>

<td>
    <?php echo htmlspecialchars($university); ?>
</td>

</tr>

</table>


<!-- BUTTONS -->

<div class="buttons">

    <a href="dashboard.php">
        🏠 Dashboard
    </a>

    <a href="edit_profile.php">
        ✏️ Edit Profile
    </a>

    <a href="change_password.php">
        🔐 Change Password
    </a>

    <a href="logout.php">
        🚪 Logout
    </a>

</div>


</div>

</div>

</body>

</html>