<?php
// Start the session and output buffering
session_start();
ob_start(); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Company Login</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #6e8efb, #a777e3); /* Gradient background */
            min-height: 100vh; /* Full viewport height */
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Arial', sans-serif;
        }

        /* Login Card Styles */
        .login-card {
            background-color: #ffffff;
            border: none;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 450px;
            padding: 30px;
        }

        .login-card h2 {
            color: #6e8efb;
            text-align: center;
            margin-bottom: 20px;
        }

        .login-card label {
            color: #a777e3;
            font-weight: bold;
        }

        .login-card input[type="email"],
        .login-card input[type="password"] {
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 12px 15px;
            margin-bottom: 15px;
            width: 100%;
        }

        .login-card input[type="submit"] {
            background-color: #6e8efb;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 12px 15px;
            width: 100%;
            transition: background-color 0.3s;
        }

        .login-card input[type="submit"]:hover {
            background-color: #a777e3;
        }

        .login-card a {
            color: #6e8efb;
            display: block;
            text-align: center;
            margin-top: 10px;
        }

        .remember {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }

        .remember input[type="checkbox"] {
            margin-right: 10px;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <h2>Company Login</h2>
        
        <?php
        if (isset($_REQUEST['signin'])) {
            $email = $_REQUEST['email'];
            $pwd = $_REQUEST['pwd'];
            $_SESSION['email'] = $email;

            require 'db.php'; // Ensure this file contains your DB connection setup

            $sql = "SELECT * FROM companies WHERE email='$email' AND pwd='$pwd'";
            $res = $mysql->query($sql);
            $nor = $res->num_rows;
            if ($nor == 1) {
                if (isset($_REQUEST['remember'])) {
                    setcookie('email', $email, time() + 15 * 24 * 60 * 60);
                    setcookie('pwd', $pwd, time() + 15 * 24 * 60 * 60);
                }
                header("Location: welcome.php");
                exit();
            } else {
                echo "<h5 class='text-danger text-center'>Email and Password are not found</h5>";
            }
        }
        ?>

        <form action="" method="post">
            <label for="email">Email</label>
            <input type="email" name="email" pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}" 
                   value="<?php if(isset($_COOKIE['email'])) echo $_COOKIE['email'];?>" 
                   placeholder="Enter Email" required>

            <label for="password">Password</label>
            <input type="password" name="pwd" value="<?php if(isset($_COOKIE['pwd'])) echo $_COOKIE['pwd'];?>" placeholder="Enter Password" required>

            <div class="remember">
                <input type="checkbox" name="remember" id="remember">
                <label for="remember">Remember Me</label>
            </div>

            <input type="submit" value="SIGN IN" name="signin">
            <a href="forgot.php">Forgot Password?</a>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>