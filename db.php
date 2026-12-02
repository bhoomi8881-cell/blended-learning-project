
<?php
$host = "127.0.0.1";
$user = "root";
$password = "";
$database = "blendedlearning";
$port = 3306;

$conn = mysqli_connect(
    $host,
    $user,
    $password,
    $database,
    $port
);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
