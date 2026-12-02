
<?php
mysqli_report(MYSQLI_REPORT_OFF);
include("db.php");

$error = "";

if (isset($_POST['register'])) {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($name === '' || $email === '' || $password === '') {
        $error = "Please fill in all fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } else {

        // Check whether the email already exists
        $check = mysqli_prepare(
            $conn,
            "SELECT id FROM students WHERE email = ? LIMIT 1"
        );

        if (!$check) {
            $error = "Unable to check the email. Please try again.";
        } else {
            mysqli_stmt_bind_param($check, "s", $email);

            if (!mysqli_stmt_execute($check)) {
                $error = "Database error. Please try again.";
            } else {
                $checkResult = mysqli_stmt_get_result($check);

                if (mysqli_num_rows($checkResult) > 0) {
                    $error = "This email is already registered. Please log in.";
                }
            }

            mysqli_stmt_close($check);
        }

        // Register only if there is no error
        if ($error === "") {

            // Hash the password before storing it
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO students (name, email, password)
                 VALUES (?, ?, ?)"
            );

            if (!$stmt) {
                $error = "Unable to prepare registration. Please try again.";
            } else {
                mysqli_stmt_bind_param(
                    $stmt,
                    "sss",
                    $name,
                    $email,
                    $hashedPassword
                );

                if (mysqli_stmt_execute($stmt)) {
                    mysqli_stmt_close($stmt);
                    mysqli_close($conn);

                    header("Location: login.php?registered=1");
                    exit();
                } else {
                    $error = "Registration failed. Please try again.";
                }

                mysqli_stmt_close($stmt);
            }
        }
    }
}

if (isset($conn) && $conn instanceof mysqli) {
    mysqli_close($conn);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Registration</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    padding: 0;
    font-family: Arial, sans-serif;
}

.form-container {
    min-height: 100vh;
    background:
        linear-gradient(
            rgba(0,0,0,0.6),
            rgba(0,0,0,0.6)
        ),
        url('image/college.jpg');

    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;

    display: flex;
    justify-content: center;
    align-items: center;
    padding: 30px;
}

.form-box {
    background: white;
    width: 480px;
    max-width: 100%;
    padding: 40px;
    border-radius: 10px;
    box-shadow: 0 0 20px rgba(0,0,0,0.3);
}

.logo {
    width: 90px;
    height: auto;
    display: block;
    margin: 0 auto 15px;
}

h2 {
    text-align: center;
    color: #0d47a1;
    margin-bottom: 25px;
}

input {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 15px;
}

button {
    width: 100%;
    padding: 12px;
    background: #0d47a1;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 15px;
}

button:hover {
    background: #1565c0;
}

a {
    color: #0d47a1;
    text-decoration: none;
}

a:hover {
    text-decoration: underline;
}

.error {
    background: #ffebee;
    color: #c62828;
    padding: 12px;
    border-radius: 5px;
    margin-bottom: 15px;
    text-align: center;
}

.register-link {
    text-align: center;
    margin-top: 20px;
}
</style>
</head>

<body>

<div class="form-container">
    <div class="form-box">

        <img src="image/logo.jpg" class="logo" alt="College Logo">

        <h2>Student Registration</h2>

        <?php if ($error !== "") { ?>
            <div class="error">
                <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php } ?>

        <form method="POST" action="register.php">

            <input
                type="text"
                name="name"
                placeholder="Enter Full Name"
                maxlength="150"
                value="<?php echo htmlspecialchars($_POST['name'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                required
            >

            <input
                type="email"
                name="email"
                placeholder="Enter Email"
                maxlength="254"
                value="<?php echo htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                required
            >

            <input
                type="password"
                name="password"
                placeholder="Enter Password"
                minlength="8"
                required
            >

            <button type="submit" name="register" value="1">
                Register
            </button>

        </form>

        <div class="register-link">
            Already Registered?
            <a href="login.php">Login Here</a>
        </div>

    </div>
</div>

</body>
</html>
