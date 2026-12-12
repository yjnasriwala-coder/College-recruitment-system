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
    <title>Search Company</title>
    <script src="jquery-3.7.1.min.js"></script>
    <script>
        $(document).ready(function() {
            // Function to load all companies on page load
            function loadAllCompanies() {
                $.ajax({
                    url: 'companies.php',
                    method: 'post',
                    data: { company_name: '' }, // Empty input for initial load
                    success: function(data) {
                        $("#result").html(data);
                    }
                });
            }

            // Call function on page load
            loadAllCompanies();

            // Search company by name
            $("#company_name").keyup(function() {
                var company_name = $("#company_name").val();
                $.ajax({
                    url: 'companies.php',
                    method: 'post',
                    data: { company_name: company_name },
                    success: function(data) {
                        $("#result").html(data);
                    }
                });
            });
        });
    </script>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4; /* Light background color */
            margin: 0;
            padding: 0;
        }

        .header-section {
            background-color: #343a40; /* Header background color */
            color: white; /* Text color */
            padding: 20px; /* Padding for header */
            text-align: center; /* Center align the text */
        }

        h2 {
            margin: 0; /* Remove default margin */
            font-size: 36px; /* Font size for title */
        }

        .search-bar {
            width: 100%;
            max-width: 500px; /* Set max width for the search bar */
            margin: 20px auto; /* Center the search bar with top margin */
            position: relative;
            border-radius: 5px; /* Rounded corners for the search bar */
            padding: 10px; /* Padding around the search bar */
        }

        .search-bar input[type="text"] {
            width: calc(100% - 20px); /* Adjust width to fit inside the search bar */
            padding: 15px;
            font-size: 18px;
            border: none; /* Remove default border */
            border-radius: 5px; /* Rounded corners for input */
            color: #333; /* Input text color */
            transition: border 0.3s; /* Transition for border color */
        }

        #result {
            margin-top: 20px;
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
        }

        .company-card {
            width: 300px;
            margin: 15px;
            padding: 15px;
            border: 1px solid #ddd;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            background-color: #fff;
            text-align: center;
            transition: transform 0.3s ease;
        }

        .company-card:hover {
            transform: scale(1.05);
        }

        .company-card img {
            width: 100px;
            height: 100px;
            border-radius: 10px;
            margin-bottom: 15px;
        }

        .company-card h3 {
            font-size: 20px;
            color: #333;
            margin-bottom: 15px;
        }

        .company-card p {
            margin: 10px 0;
            font-size: 16px;
            color: #666;
            text-align: center;
        }

        .company-card a img {
            margin-top: 10px;
            width: 100px;
            height: 60px;
        }
    </style>
</head>
<body>
<?php
require 'header.php'; 
?>
    <div class="header-section">
        <h2>Search Companies</h2>
        <div class="search-bar">
            <input type="text" name="company_name" id="company_name" placeholder="Enter company name here">
        </div>
    </div>
    <div class="container">
        <div id="result"></div>
    </div><br><br>
    <footer class="footer-custom">
    <div class="container">
        <p>&copy; 2024 CarrierCruze. All Rights Reserved.</p>
    </div>
</footer>
</body>
</html>
