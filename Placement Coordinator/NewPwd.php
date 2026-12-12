<?php
// Start the session at the very beginning
session_start();
ob_start(); // Start output buffering to handle any output

if (isset($_REQUEST['email'])) {
    $_SESSION['email'] = $_REQUEST['email'];
} elseif (!isset($_SESSION['email'])) {
    echo "<h2 align='center'>No email found in session</h2>";
    exit;
}

$email = $_SESSION['email'];
require 'db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh; /* Make the page take full height */
            margin: 0;
            background: linear-gradient(135deg, #667eea, #764ba2); /* Gradient background */
            font-family: 'Arial', sans-serif;
        }

        .card {
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1); /* Soft shadow */
            padding: 40px; /* Increase padding for a spacious feel */
            width: 400px;
            text-align: center;
            animation: fadeIn 0.6s ease-in-out;
        }

        @keyframes fadeIn {
            0% {
                opacity: 0;
                transform: translateY(20px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        h2 {
            color: #333;
            font-size: 24px;
            margin-bottom: 30px;
        }

        label {
            font-size: 14px;
            color: #666;
        }

        input[type="password"] {
            width: 100%;
            padding: 12px;
            margin: 10px 0 20px 0;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
        }

        input[type="submit"], button {
            width: 100%;
            padding: 12px;
            background-color: #667eea;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        input[type="submit"]:hover, button:hover {
            background-color: #5a67d8;
        }

        .card .alert {
            font-size: 14px;
            color: #e53e3e;
            margin-bottom: 20px;
        }

        .error-message {
            font-size: 14px;
            color: #e53e3e;
            margin-top: 10px;
        }
    </style>
</head>
<body>

    <!-- Main Content -->
    <div class="card">
        <form action="" method="post">
            <h2>Reset your Password</h2>
            <div class="form-group">
                <label for="password">New Password</label>
                <input type="password" id="password" name="pwd" required>
            </div>
            <div class="form-group">
                <label for="confirmPassword">Confirm Password</label>
                <input type="password" id="confirmPassword" name="cpwd" required>
            </div>
            <button type="submit" name="submit">Submit</button>
        </form>

        <?php
        if (isset($_POST['submit'])) {
            $pwd = $_POST['pwd'];
            $cpwd = $_POST['cpwd'];

            if (!empty($pwd) && !empty($cpwd)) {
                if ($pwd === $cpwd) {
                    $q = "UPDATE tbladmin SET APassword='$pwd', ACPassword='$cpwd' WHERE AEmail='$email'";
                    if (mysqli_query($mysql, $q)) {
                        header("Location: index.php");
                        exit();
                    } else {
                        die("Something went wrong with the connection: " . mysqli_error($mysql));
                    }
                } else {
                    echo "<p class='error-message'>Passwords do not match. Please try again.</p>";
                }
            } else {
                echo "<p class='error-message'>Please enter both password and confirm password.</p>";
            }
        }
        ?>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
