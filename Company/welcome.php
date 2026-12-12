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
        .content {
            padding: 20px;
            flex-grow: 1;
            text-align: center;
        }
        h1 {
            color: #003366;
        }
        .card-container {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            margin: 20px 0;
        }
        .card {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            margin: 10px;
            padding: 20px;
            text-align: center;
            width: 30%;
            transition: background-color 0.3s;
        }
        .card:hover {
            background-color: #f0f8ff;
        }
        .card h2 {
            font-size: 22px;
            color: #003366;
            margin-bottom: 15px;
        }
        .card p {
            color: #777;
            font-size: 16px;
            margin-bottom: 20px;
        }
        .card i {
            font-size: 40px;
            color: #003366;
            margin-bottom: 15px;
        }
        .cta-button {
            display: inline-block;
            padding: 10px 20px;
            background-color: #003366;
            color: white;
            border-radius: 5px;
            text-decoration: none;
            font-size: 16px;
            transition: background-color 0.3s;
        }
        .cta-button:hover {
            background-color: #004080;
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
<div class="content">
    <br><br><h1>Welcome, Company!</h1>
    <p>Manage your job postings, connect with students, and grow your talent pool.</p>
    <div class="card-container">
        <div class="card">
            <i class="fas fa-briefcase"></i>
            <h2>Post a Job</h2>
            <p>Reach out to potential candidates by posting job openings.</p>
            <a href="vacancy.php" class="cta-button">Post Now</a>
        </div>
        <div class="card">
            <i class="fas fa-user-tie"></i>
            <h2>View Applicants</h2>
            <p>Browse through student profiles and find the perfect match for your company.</p>
            <a href="view_placement.php" class="cta-button">View Placement Details</a>
        </div>
        <div class="card">
            <i class="fas fa-users"></i>
            <h2>Company Profile</h2>
            <p>Update your company details and make a great first impression.</p>
            <a href="company.php" class="cta-button">Update Profile</a>
        </div>
    </div>
</div>
<footer class="footer-custom">
    <div class="container">
        <p>&copy; 2024 CarrierCruze. All Rights Reserved.</p>
    </div>
</body>
</html>