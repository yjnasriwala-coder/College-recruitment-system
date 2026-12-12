<?php
ob_start();
session_start();
if (!isset($_SESSION['email'])) {
    header("location:index.php");
    exit(); // Prevent further script execution
}
require 'db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Website</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh; /* Ensure body takes full viewport height */
            font-family: Arial, sans-serif;
            background-color: #f2f2f2; /* Fallback color */
        }
        header {
            background-color: #007bff; /* Header background color */
            display: flex; /* Use flexbox to align items */
            align-items: center; /* Center items vertically */
            justify-content: center; /* Center items horizontally */
            padding: 20px; /* Padding for better spacing */
            text-align: center; /* Center text */
        }
        footer {
            background-color: #343a40; /* Footer background color */
            margin-top: auto; /* Push the footer to the bottom */
        }
        .navbar {
            background-color: darkblue; /* Navbar background color */
        }

        .navbar .nav-link {
            color: white; /* Navbar link color */
        }

        .navbar .nav-link:hover {
            color: #FFD700; /* Hover color for links */
        }

        .dropdown-item:hover {
            background-color: #495057; /* Dropdown item hover color */
            color: white; /* Ensure dropdown text color remains white on hover */
        }

        /* Invitation Card Styles */
        .invitation-card {
            background-color: #ffffff;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 600px;
            padding: 40px;
            margin: auto; 
            text-align: center;
            display: flex;
            flex-direction: column; /* Arrange items in a column */
            align-items: center; /* Center items horizontally */
            justify-content: center; /* Center items vertically */
            background-image: url("images/login.avif");
        }

        input {
            font-size: 15px;
            width: 100%;
            padding: 10px;
        }
        table {
            width: 100%;
            margin: 0; 
        }
    </style>
</head>
<body>
    <header class="bg-dark text-white">
        <img src="images/logo.png" alt="Logo" class="logo mr-4" height="90"> <!-- Logo Image -->
        <div>
            <h1 class="text-white mb-2">CARRIERCRUZE</h1>
            <h5 class="text-light">Cruizing Towards Success...</h5>
        </div>
    </header>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
                <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link" href="view_place_info.php">View Placement Information</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">Contact Information</a></li>
                    <li class="nav-item"><a class="nav-link" href="search_view_student.php">Search Students</a></li>
                    <li class="nav-item"><a class="nav-link" href="search_view_company.php">Search Companies</a></li> 
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="adminDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">                 
                        </a>
                        <div class="dropdown-menu" aria-labelledby="adminDropdown">
                            <a class="dropdown-item" href="changePassword.php">Change Password</a>
                            <a class="dropdown-item" href="Signout.php">Sign out</a>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <main class="container my-5">
        <?php
        if (isset($_REQUEST['email'])) {
            $_SESSION['email'] = $_REQUEST['email'];
        } elseif (!isset($_SESSION['email'])) {
            echo "<h2 align='center'>No email found in session</h2>";
            exit;
        }
        $email = $_SESSION['email'];
        require 'db.php';
        $q = "SELECT sec_que FROM principal WHERE email='$email'";
        $res = mysqli_query($mysql, $q);
        $nor = mysqli_num_rows($res);
        $sec_que = ($nor == 1) ? mysqli_fetch_assoc($res)['sec_que'] : "";
        ?>
        <div class="invitation-card">
            <form action="" method="post">
                <h2>Please answer the Security Question!</h2>
                <div class="form-group">
                    <label>Email:</label>
                    <input type="email" name="email" class="form-control" value="<?php echo $email; ?>" readonly>
                </div>
                <div class="form-group">
                    <label>Security Question:</label>
                    <input type="text" name="sec_que" class="form-control" value="<?php echo $sec_que; ?>" readonly>
                </div>
                <div class="form-group">
                    <label>Answer:</label>
                    <input type="text" name="ans" class="form-control" placeholder="Enter Answer" required>
                </div>
                <button type="submit" class="btn btn-primary" name="submit">Submit</button>
            </form>
        </div>
        <?php
        if (isset($_POST['submit'])) {
            $ans = $_POST['ans'];
            $q = "SELECT sec_que FROM principal WHERE email='$email' AND ans='$ans'";
            $res = mysqli_query($mysql, $q);
            $nor = mysqli_num_rows($res);
            if ($nor == 1) { 
                header("Location: NewPwd.php");
                exit();
            } else {
                echo "<script>alert('Answer is wrong');</script>";
            }
        }
        ?>
    </main>
    <footer class="bg-dark text-white text-center py-3">
        <p>© 2024 Carriercruze. All rights reserved.</p>
    </footer>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>