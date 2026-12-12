<?php 
ob_start();
session_start(); 
if (!isset($_SESSION['email'])) {
    header("location:index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - CarrierCruze</title>
    <style>
        .card {
            background: #ffffff;
            padding: 20px;
            margin: 10px 0;
            border-radius: 8px;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
        }
        .card h2 {
            margin-top: 0;
            color: #333;
        }
        .card p {
            font-size: 16px;
            color: #555;
            margin: 5px 0;
        }
        .card .icon {
            font-size: 24px;
            color: #007bff;
            margin-right: 10px;
        }
    </style>
</head>
<body>
<?php
require "header.php";
?><br><br>
    <div class="container">
        <h1><center>Contact Us</h1><br><br>
        <div class="card">
            <h2>Email</h2>
            <p><span class="icon">✉️</span> carriercruze@gmail.com</p>
        </div>
        <div class="card">
            <h2>Mobile</h2>
            <p><span class="icon">📞</span> 9876545670 </p>
        </div>
        <div class="card">
            <h2>Address</h2>
            <p><span class="icon">🏠</span> 305, Western Arena, Near, Trinity Business Hub, Subhash Chandra Bose Marg, Adajan, Surat, Gujarat 395009</p>
        </div>
    </div><br>
    <footer class="footer-custom">
    <div class="container">
        <p>&copy; 2024 CarrierCruze. All Rights Reserved.</p>
    </div>
</body>
</html>