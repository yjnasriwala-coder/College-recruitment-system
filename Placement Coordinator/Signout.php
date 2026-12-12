<?php 
ob_start(); 
session_start(); // Ensure session is started to access session variables

// Check if the user clicked the logout button
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_destroy(); // Destroy the session
    header("location:index.php"); // Redirect to login after logging out
    exit(); // Prevent further script execution
}

// Redirect to login if session variable 'rno' is not set
// if (!isset($_SESSION['rno'])) {
//     header("location:index.php");
//     exit(); // Prevent further script execution
// }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f0f0f0;
            padding-top: 50px;
        }
        .profile-container {
            max-width: 600px;
            margin: auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
<?php 
require "header.php";
?>
    <div class="profile-container text-center">
        <h2>We're glad to have you here! Are you sure you want to log out?</h2>
        <a href="index.php" class="btn btn-danger">Logout</a>


        <a href="welcome.php" class="btn btn-primary" name="cancel">Cancel</a>
    </div>

    <footer class="footer-custom">
    <div class="container">
        <p>&copy; 2024 CarrierCruze. All Rights Reserved.</p>
    </div>
</footer>
</body>
</html>