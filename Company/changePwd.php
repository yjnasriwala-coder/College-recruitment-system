<?php 
ob_start();
session_start(); 
if (!isset($_SESSION['email'])) {
    header("location:index.php");
    exit();
}
require 'db.php';
if (isset($_POST['submit'])) {
    $currentPwd = $_POST['currentPassword'];
    $newPwd = $_POST['newPassword'];
    $confirmPwd = $_POST['confirmPassword'];

    if (!empty($newPwd) && !empty($confirmPwd)) {
        if ($newPwd === $confirmPwd) {
            $query = "UPDATE companies SET pwd=? WHERE pwd=?";
            $stmt = mysqli_prepare($mysql, $query);
            mysqli_stmt_bind_param($stmt, 'ss', $newPwd, $currentPwd);
            $execute = mysqli_stmt_execute($stmt);

            if ($execute) {
                header("Location: welcome.php");
                echo "<script>alert('Password successfully changed!');</script>";
                exit();
            } else {
                echo "<div class='alert alert-danger'>Something went wrong with the connection: " . mysqli_error($mysql) . "</div>";
            }
            mysqli_stmt_close($stmt);
        } else {
            echo "<div class='alert alert-danger'>Passwords do not match. Please try again.</div>";
        }
    } else {
        echo "<div class='alert alert-danger'>Please enter both new password and confirm password.</div>";
    }
}
ob_end_flush();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to CarrierCruze</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #e6f2ff;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        header {
            background-color: #003366;
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo {
            font-size: 24px;
            font-weight: bold;
        }
       
        main {
            padding: 20px;
            flex-grow: 1;
            text-align: center;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .card {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            padding: 40px;
            width: 100%;
            max-width: 500px;
        }
        h3 {
            font-size: 24px;
            color: #333;
            margin-bottom: 30px;
            font-weight: 600;
        }
        .form-label {
            font-weight: 500;
            color: #555;
        }
        .form-control {
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
            margin-bottom: 20px;
            font-size: 16px;
        }
        .form-control:focus {
            outline: none;
            border-color: #007bff;
            box-shadow: 0 0 8px rgba(0, 123, 255, 0.25);
        }
        .btn-custom {
            background-color: #007bff;
            color: white;
            padding: 12px 20px;
            font-size: 16px;
            border: none;
            border-radius: 8px;
            width: 100%;
            transition: background-color 0.3s;
        }
        .btn-custom:hover {
            background-color: #0056b3;
        }
        .footer {
            background-color: #003366;
            color: white;
            text-align: center;
            padding: 10px;
            position: relative;
        }
    </style>
</head>
<body>
<?php
require "header.php";
?>
<main class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <h3 class="text-center">Change Password</h3>
                <form method="POST">
                    <div class="mb-3">
                        <label for="currentPassword" class="form-label">Current Password</label>
                        <input type="password" class="form-control" id="currentPassword" name="currentPassword" required>
                    </div>
                    <div class="mb-3">
                        <label for="newPassword" class="form-label">New Password</label>
                        <input type="password" class="form-control" id="newPassword" name="newPassword" required>
                    </div>
                    <div class="mb-3">
                        <label for="confirmPassword" class="form-label">Confirm New Password</label>
                        <input type="password" class="form-control" id="confirmPassword" name="confirmPassword" required>
                    </div>
                    <button type="submit" name="submit" class="btn btn-custom">Update Password</button>
                </form>
            </div>
        </div>
    </div>
</main>
<footer class="footer-custom">
    <div class="container">
        <p>&copy; 2024 CarrierCruze. All Rights Reserved.</p>
    </div>
</body>
</html>