<?php 
ob_start();
session_start(); // Start the session

if (!isset($_SESSION['rno'])) {
    header("location:index.php");
    exit(); // Exit the script to prevent further execution
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CarrierCruze - Recruitment System</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif; /* Set a default font */
            background-color: #f8f9fa; /* Light background color */
            margin: 0; /* Remove default margin */
            padding: 0; /* Remove default padding */
            height: 100vh; /* Full height */
        }

        .container {
            max-width: 1100px; /* Limit maximum width */
            margin: 0 auto; /* Center the container */
            padding: 20px; /* Add padding */
            text-align: center; /* Center content */
        }

        .header-section {
            margin-top: 50px; /* Add spacing at the top */
        }

        .logo {
            display: block;
            margin: 0 auto; /* Center the logo */
        }

        .footer-custom {
            background-color: #343a40; /* Dark footer background */
            color: white; /* White text color in footer */
            text-align: center; /* Center text */
            padding: 20px 0; /* Padding for the footer */
            position: relative;
            bottom: 0; /* Stick to bottom */
            width: 100%; /* Full width */
        }
    </style>
</head>
<body>

<?php
// Include header.php at the top of the body
require 'header.php'; // or use include 'header.php'; if the file is not critical for execution
?>

<div class="container header-section">
    <img src="images/book.webp" style="height: 500px; width: 1100px;" alt="Book Image" class="logo"/>
    
</div>

<footer class="footer-custom">
    <div class="container">
        <p>&copy; 2024 CarrierCruze. All Rights Reserved.</p>
    </div>
</footer>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script>
    // Change background to gray when dropdown item is clicked
    $(document).ready(function() {
        $('.dropdown-item').on('click', function() {
            // Remove active from all and add to the clicked item
            $('.dropdown-item').removeClass('active');
            $(this).addClass('active');
        });
    });
</script>

</body>
</html>
