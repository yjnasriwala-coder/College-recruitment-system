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
    <title>Reset Password</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">
    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh; 
            font-family: 'Arial', sans-serif;
            background: linear-gradient(to right, #e0f7fa, #80deea); /* Gradient background */
        }

        header {
            background-color: #007bff; 
            color: white; 
            padding: 20px; 
            text-align: center; 
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            position: relative; /* Enable positioning for gradient */
        }

        footer {
            background-color: #343a40; 
            color: white; 
            text-align: center; 
            padding: 15px; 
            position: absolute; 
            bottom: 0; 
            width: 100%;
        }

        .invitation-card {
            background-color: #ffffff; 
            border-radius: 15px; 
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2); 
            padding: 40px; 
            margin: auto; 
            max-width: 500px; 
            margin-top: 100px; 
            transition: transform 0.3s; /* Transition effect */
        }

        .invitation-card:hover {
            transform: scale(1.02); /* Scale effect on hover */
        }

        .form-control {
            transition: border-color 0.3s; /* Transition for input focus */
        }

        .form-control:focus {
            border-color: #007bff; /* Change border color on focus */
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.5); /* Focus shadow */
        }

        .btn-custom {
            background-color: #007bff; 
            color: white; 
        }

        .btn-custom:hover {
            background-color: #0056b3; 
            transform: scale(1.05); /* Scale effect on hover */
        }

        .alert {
            margin-top: 20px; 
        }

        .password-icon {
            position: absolute;
            right: 15px;
            top: 38px;
            color: #007bff;
        }
    </style>
</head>
<body>

<header>
    <h1>CarrierCruze</h1>
    <p>Cruising Towards Success</p>
</header>

<main class="container">
    <div class="invitation-card">
        <h2 class="text-center">Reset Your Password</h2>
        <form action="" method="post">
            <div class="form-group position-relative">
                <label for="password">New Password</label>
                <input type="password" id="password" name="pwd" class="form-control" required>
                <i class="fas fa-lock password-icon"></i>
            </div>
            <div class="form-group position-relative">
                <label for="confirmPassword">Confirm Password</label>
                <input type="password" id="confirmPassword" name="cpwd" class="form-control" required>
                <i class="fas fa-lock password-icon"></i>
            </div>
            <button type="submit" class="btn btn-custom btn-block" name="submit">Submit</button>
        </form>

        <?php
        if (isset($_POST['submit'])) {
            $pwd = $_POST['pwd'];
            $cpwd = $_POST['cpwd'];

            if (!empty($pwd) && !empty($cpwd)) {
                if ($pwd === $cpwd) {
                    $q = "UPDATE principal SET pwd='$pwd' WHERE email='$email'";
                    if (mysqli_query($mysql, $q)) {
                        echo "<div class='alert alert-success'>Password changed successfully. Redirecting...</div>";
                        header("Refresh: 2; url=index.php");
                        exit();
                    } else {
                        echo "<div class='alert alert-danger'>Something went wrong: " . mysqli_error($mysql) . "</div>";
                    }
                } else {
                    echo "<div class='alert alert-danger'>Passwords do not match. Please try again.</div>";
                }
            } else {
                echo "<div class='alert alert-danger'>Please enter both password and confirm password.</div>";
            }
        }
        ?>
    </div>
</main>

<footer>
    <p>&copy; 2024 CarrierCruze. All Rights Reserved.</p>
</footer>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>