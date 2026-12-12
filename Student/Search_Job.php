<?php 
ob_start(); 
session_start(); // Ensure session is started to access session variables

// Redirect to login if session variable 'rno' is not set
if (!isset($_SESSION['rno'])) {
    header("location:index.php");
    exit(); // Prevent further script execution
}

// Check if company email and image are passed through the query string
if (isset($_GET['email']) && isset($_GET['img'])) {
    // Store email and image in session for later use
    $_SESSION['company_email'] = $_GET['email'];
    $_SESSION['company_img'] = $_GET['img'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Job</title>
    <script src="jquery-3.7.1.min.js"></script>
    <script>
        $(document).ready(function() {
            // Function to load all companies on page load
            function loadAllCompanies() {
                $.ajax({
                    url: 'job.php',
                    method: 'post',
                    data: { job_type: '' }, // Empty input for initial load
                    success: function(data) {
                        $("#result").html(data);
                    }
                });
            }

            // Call function on page load
            loadAllCompanies();

            // Search company by name
        $(document).ready(function() {
            $("#job_type").keyup(function() {
                var job_type = $("#job_type").val();
                $.ajax({
                    url: 'job.php',
                    method: 'post',
                    data: { job_type: job_type },
                    success: function(data) {
                        $("#result").html(data);
                    }
                });
            });
        });
    });
    </script>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .header-section {
            background-color: #343a40; /* Background color */
            color: black;
            padding: 20px;
            display: flex; /* Flexbox for side by side */
            align-items: center; /* Center items vertically */
            justify-content: space-between; /* Space between items */
        }

        .company-details {
            margin-right: 20px; /* Space between company details and search */
            padding: 10px;
            border: 1px solid #ddd;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            background-color: #e9ecef; /* Light grey background for details card */
            text-align: center;
        }

        .company-details img {
            width: 100px; /* Adjust image size */
            height: 100px; /* Adjust image size */
            border-radius: 10px;
            margin-bottom: 15px;
        }

        .search-bar {
            display: flex; /* Flexbox for aligning items */
            align-items: center; /* Center items vertically */
            background-color: #ffffff; /* White background for search bar */
            border-radius: 5px; /* Rounded corners */
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2); /* Subtle shadow */
            padding: 10px; /* Padding around the input */
            width: 100%; /* Full width */
            max-width: 600px; /* Max width for large screens */
        }

        .search-bar h2 {
            margin: 0; /* Remove default margin */
            color: #007bff; /* Blue color for heading */
            font-size: 24px; /* Font size for heading */
            font-weight: 600; /* Bold font */
        }

        .search-bar input[type="text"] {
            flex-grow: 1; /* Allow input to take up available space */
            padding: 15px; /* Padding inside input */
            font-size: 18px; /* Font size for input */
            border: 1px solid #ccc; /* Border around input */
            border-radius: 5px; /* Rounded corners for input */
            margin-left: 10px; /* Space between heading and input */
            transition: border 0.3s; /* Transition for border color */
        }

        .search-bar input[type="text"]:focus {
            border-color: #007bff; /* Change border color on focus */
            outline: none; /* Remove default outline */
        }

        .container {
            width: 80%;
            margin: 20px auto; /* Add margin for spacing */
            padding: 20px; /* Add padding */
            text-align: center;
        }

        #result {
            margin-top: 20px;
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
        }
    </style>
</head>
<body>
<?php 
require "header.php";
?>

    <div class="header-section">
        <?php if (isset($_SESSION['company_email']) && isset($_SESSION['company_img'])): ?>
            <div class="company-details">
                <img src='images/<?php echo ($_SESSION['company_img']); ?>' alt='Company Image'>
                <p><strong>Email:</strong> <?php echo ($_SESSION['company_email']); ?></p>
            </div>
        <?php else: ?>
            <p>No company details available. Please make sure to set them correctly.</p>
        <?php endif; ?>
        
        <div class="search-bar">
            <h2>Search Job</h2>
            <input type="text" name="job_type" id="job_type" placeholder="Enter job name here">
        </div>
    </div>
    
    <div class="container">
        <div id="result"></div>
    </div>
    <footer class="footer-custom">
    <div class="container">
        <p>&copy; 2024 CarrierCruze. All Rights Reserved.</p>
    </div>
</footer>
</body>
</html>
