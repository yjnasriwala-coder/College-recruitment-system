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
    <title>Search & View</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            font-family: Arial, sans-serif;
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
            color: white;
            text-align: center;
            padding: 10px 0;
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

        .logo {
            max-width: 100px;
            margin-right: 20px;
        }

        .navbar-nav {
            margin-left: auto;
            margin-right: auto;
        }

        .dropdown-item:hover {
            background-color: #495057; /* Dropdown item hover color */
            color: white; /* Ensure dropdown text color remains white on hover */
        }
        /* Custom styles for the h2 element */
        h2 {
    text-align: center; /* Center the text */
    color: black; /* Set text color */
    margin: 30px 0; /* Add vertical margins */
    font-size: 2em; /* Increase font size */
    font-weight: bold; /* Make the text bold */
    font-family: 'Arial Black', sans-serif; /* Use Arial Black font */
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2); /* Add a subtle shadow */
    padding: 10px; /* Add padding around the text */
    border-bottom: 2px solid #007bff; /* Add a bottom border with color */
    background-color: #f0f8ff; /* Light background color */
    border-radius: 5px; /* Rounded corners */
    transition: transform 0.3s; /* Transition effect for hover */
}

h2:hover {
    transform: scale(1.05); /* Slightly enlarge on hover */
    color: #007bff; /* Change color on hover */
}

    </style>
</head>
<body>
<?php
  require "header.php";
  ?>

    <main class="container my-5">
        <form action="" method="post" class="text-center"> <!-- Add text-center class -->
            <h2>Search Companies</h2>
            <div class="input-group justify-content-center"> <!-- Flexbox for centering -->
                <input type="text" name="company_name" id="company_name" placeholder="Enter company name here" class="form-control" style="max-width: 400px;">
            </div>
            <div id="result" class="mt-3"></div>
        </form>

        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script>
        $(document).ready(function() {
            // Function to load all companies on page load
            function loadAllCompanies() {
                $.ajax({
                    url: 'CSearch.php',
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
                    url: 'CSearch.php',
                    method: 'post',
                    data: { company_name: company_name },
                    success: function(data) {
                        $("#result").html(data);
                    }
                });
            });
        });
    </script>
        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    </main>
    <footer class="footer-custom">
    <div class="container">
        <p>&copy; 2024 CarrierCruze. All Rights Reserved.</p>
    </div>
</footer>
</body>
</html>
