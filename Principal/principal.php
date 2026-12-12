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
            min-height: 100vh;
            font-family: Arial, sans-serif;
            background-color: whitesmoke;
        }

        header {
            background-color: #007bff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            text-align: center;
        }

        footer {
            background-color: #343a40;
            margin-top: auto;
        }

        .navbar {
            background-color: darkblue;
        }

        .navbar .nav-link {
            color: white;
        }

        .navbar .nav-link:hover {
            color: #FFD700;
        }

        .dropdown-item:hover {
            background-color: #495057;
            color: white;
        }

        .logo {
            max-width: 100px;
            margin-right: 20px; 
        }

        .navbar-nav {
            margin-left: auto;
            margin-right: auto;
        }

        /* Card Styles */
        .card {
            margin-top: 20px;
            border-radius: 20px;
            background-color: lightgray;
            padding: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .card:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }

        .card img {
            border-radius: 10px;
            width: 100px;
            height: 100px; /* Square profile image */
            transition: transform 0.3s;
        }

        .card img:hover {
            transform: scale(1.1);
        }

        .card-body {
            text-align: center;
        }

        .card-title {
            font-weight: bold;
            font-size: 1.2rem;
            transition: color 0.3s;
        }

        .card-title:hover {
            color: #007bff;
        }

        .card-text {
            margin-bottom: 10px;
        }

        .btn-primary {
            background-color: #007bff;
            border: none;
            transition: background-color 0.3s, transform 0.3s;
        }

        .btn-primary:hover {
            background-color: #0056b3;
            transform: scale(1.05);
        }

        @media (max-width: 768px) {
            .card {
                font-size: 14px;
            }

            .card img {
                width: 80px;
                height: 80px;
            }
        }

        /* Centering the card */
        .centered-card {
            display: flex;
            justify-content: center;
        }

        .card-container {
            max-width: 600px; /* Limiting width of the card */
        }
    </style>
</head>
<body>
<?php
require "header.php";
?>

<!-- Main Content -->
<main class="container my-5">
    <h2 class="text-center"><b><u>Principal Information</u></b></h2>
    <div class="centered-card">
        <?php
        require 'db.php';
        $q = "SELECT * FROM principal";
        $res = mysqli_query($mysql, $q) or die("Something went wrong: " . mysqli_error($mysql));
        
        if ($r = mysqli_fetch_array($res)) {
            echo "<div class='card-container'>
                    <div class='card'>
                        <div class='card-body'>
                            <img src='images/{$r[1]}' alt='Principal Image'>
                            <h5 class='card-title mt-3'>{$r[2]}</h5>
                            <p class='card-text'><strong>Email: </strong>{$r[3]}</p>
                            <p class='card-text'><strong>Designation: </strong>{$r[4]}</p>
                            <p class='card-text'><strong>Qualification: </strong>{$r[5]}</p>
                            <p class='card-text'><strong>Experience: </strong>{$r[6]} years</p>
                            <a href='updateprofile.php?id={$r[0]}' class='btn btn-primary'>Update Profile</a>
                        </div>
                    </div>
                  </div>";
        }
        ?>
    </div>
</main>

<footer class="footer-custom">
    <div class="container">
        <p>&copy; 2024 CarrierCruze. All Rights Reserved.</p>
    </div>
</footer>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
