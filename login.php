
<?php
session_start();
require_once("db.php");

$error = "";

if (isset($_POST['login'])) {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = "Please enter your email and password.";
    } else {

        $stmt = mysqli_prepare(
            $conn,
            "SELECT id, name, email, password
             FROM students
             WHERE email = ?
             LIMIT 1"
        );

        if (!$stmt) {
            $error = "Unable to process login. Please try again.";
        } else {

            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);

            $result = mysqli_stmt_get_result($stmt);
            $row = mysqli_fetch_assoc($result);

            /*
             * Supports existing plain-text passwords and
             * passwords saved using PHP password_hash().
             */
            $passwordMatches = false;

            if ($row) {
                $storedPassword = $row['password'];

                if (password_verify($password, $storedPassword)) {
                    $passwordMatches = true;
                } elseif (hash_equals((string)$storedPassword, $password)) {
                    $passwordMatches = true;
                }
            }

            if ($row && $passwordMatches) {

                session_regenerate_id(true);

                $_SESSION['student_id'] = $row['id'];
                $_SESSION['student_name'] = $row['name'];
                $_SESSION['student_email'] = $row['email'];

                mysqli_stmt_close($stmt);

                header("Location: dashboard.php");
                exit();

            } else {
                $error = "Invalid Email or Password";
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

    <title>Student Login</title>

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
                    rgba(0, 0, 0, 0.6),
                    rgba(0, 0, 0, 0.6)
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
            width: 400px;
            max-width: 100%;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.3);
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
            padding: 13px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 15px;
        }

        input:focus {
            outline: none;
            border-color: #0d47a1;
        }

        button {
            width: 100%;
            padding: 13px;
            margin-top: 10px;
            background: #0d47a1;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background: #1565c0;
        }

        .register {
            text-align: center;
            margin-top: 20px;
            font-size: 16px;
        }

        a {
            color: #0d47a1;
            text-decoration: none;
            font-weight: bold;
        }

        a:hover {
            text-decoration: underline;
        }

        .error {
            background: #ffebee;
            color: #c62828;
            padding: 10px;
            border-radius: 5px;
            text-align: center;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

<div class="form-container">

    <div class="form-box">

        <img
            src="image/logo.jpg"
            class="logo"
            alt="College Logo"
        >

        <h2>Student Login</h2>

        <?php if ($error !== "") { ?>
            <div class="error">
                <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php } ?>

        <form method="POST" action="login.php">

            <input
                type="email"
                name="email"
                placeholder="Enter Email"
                autocomplete="email"
                required
            >

            <input
                type="password"
                name="password"
                placeholder="Enter Password"
                autocomplete="current-password"
                required
            >

            <button type="submit" name="login" value="1">
                Login
            </button>

        </form>

        <div class="register">
            New User?
            <a href="register.php">Register Here</a>
        </div>

    </div>

</div>

</body>
</html>
