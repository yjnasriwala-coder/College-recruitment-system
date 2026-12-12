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
    <title>Change Password - CarrierCruze</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #007bff, #00d2ff); /* Gradient background */
        }

        .card {
            background-color: #ffffff;
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            padding: 40px;
            width: 100%;
            max-width: 500px;
            text-align: center;
        }

        .card h2 {
            color: #007bff;
            margin-bottom: 20px;
            font-size: 24px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            font-size: 16px;
            color: #333;
        }

        .form-control {
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #ddd;
            font-size: 16px;
        }

        .form-control:focus {
            border-color: #007bff;
            box-shadow: none;
        }

        button {
            background-color: #007bff;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            width: 100%;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #0056b3;
        }

        .alert {
            background-color: #ffc107;
            color: black;
            padding: 10px;
            border-radius: 5px;
            margin-top: 20px;
        }

        .success-alert {
            background-color: #28a745;
            color: white;
        }

        .error-alert {
            background-color: #dc3545;
            color: white;
        }
    </style>
</head>
<body>
    <!-- Main Content -->
    <div class="card">
        <form action="" method="post">
            <h2>Please Enter Your New Password</h2>
            <div class="form-group">
                <label for="password">New Password</label>
                <input type="password" id="password" name="pwd" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="confirmPassword">Confirm Password</label>
                <input type="password" id="confirmPassword" name="cpwd" class="form-control" required>
            </div>
            <button type="submit" name="submit">Submit</button>
        </form>

        <?php
        if (isset($_POST['submit'])) {
            $pwd = $_POST['pwd'];
            $cpwd = $_POST['cpwd'];

            if (!empty($pwd) && !empty($cpwd)) {
                if ($pwd === $cpwd) {
                    $q = "UPDATE companies SET pwd='$pwd' WHERE email='$email'";
                    if (mysqli_query($mysql, $q)) {
                        echo "<div class='alert success-alert'>Password changed successfully. Redirecting...</div>";
                        header("Refresh: 2; url=index.php");
                        exit();
                    } else {
                        echo "<div class='alert error-alert'>Something went wrong: " . mysqli_error($mysql) . "</div>";
                    }
                } else {
                    echo "<div class='alert error-alert'>Passwords do not match. Please try again.</div>";
                }
            } else {
                echo "<div class='alert error-alert'>Please enter both password and confirm password.</div>";
            }
        }
        ?>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
