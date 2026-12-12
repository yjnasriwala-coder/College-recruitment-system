<?php
session_start();
if (!isset($_SESSION['email'])) {
  header("Location: index.php");
  exit();
}

if (isset($_REQUEST['email'])) {
    $_SESSION['email'] = $_REQUEST['email'];
} elseif (!isset($_SESSION['email'])) {
    echo("<h2> not found session</h2>");
}

$email = $_SESSION['email'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css">
    <style>
        html, body {
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100%;
            background-color: #f0f0f0;
        }

        .profile-container {
            width: 100%;
            max-width: 600px;
            margin: 40px auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.1);
        }

        h2 {
            color: #333;
            margin-bottom: 20px;
        }

        .footer-custom {
            background-color: #343a40;
            color: white;
            padding: 10px 0;
            text-align: center;
            position: fixed;
            bottom: 0;
            width: 100%;
        }

        .btn-danger {
            padding: 10px 20px;
        }
    </style>
</head>
<body>
<?php
require "header.php";
?>
    <div class="profile-container text-center">
        <h2>Welcome, <?php echo $_SESSION['email']; ?></h2>
        <p>Your email: <?php echo $_SESSION['email']; ?></p>
        <a href="SignOut.php" class="btn btn-danger">Logout</a>
    </div>

    <footer class="footer-custom">
        <div class="container">
            <p>&copy; 2024 CarrierCruze. All Rights Reserved.</p>
        </div>
    </footer>
</body>
</html>
