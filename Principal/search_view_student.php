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
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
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

        /* Navbar Styles */
        .navbar {
            background-color: darkblue; /* Navbar background color */
        }

        .navbar .nav-link {
            color: white; /* Navbar link color */
        }

        .navbar .nav-link:hover {
            color: #FFD700; /* Hover color for links */
        }

        /* Input Styles */
        input {
            font-size: 15px;
            width: 100%; /* Full width */
            padding: 10px;
        }

        /* Table Styles */
        table {
            width: 100%; /* Full width */
            border-collapse: collapse; /* Remove gaps between cells */
            margin: 20px 0; /* Add margin for spacing */
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
             /* Subtle shadow effect */
        }

        th, td {
            padding: 15px; /* Increased padding for better spacing */
            text-align: center; /* Center text in cells */
            border: 1px solid #ddd;
             /* Light border for cells */
        }

        th {
            background-color: indigo ; /* Header background color */
            color: white; /* Header text color */
        }

        td {
            background-color: #f9f9f9; /* Light background for data cells */
            transition: background-color 0.3s; /* Smooth transition for hover effect */
        }

        td:hover {
            background-color: #e0e0e0;
            /* Background color on hover */
        }
        
    </style>
</head>
<body>
<?php
  require "header.php";
  ?>

    <!-- Main Content -->
    <main class="container my-5">
        <form action="" method="post">
            <table>
                <tr>
                    <th colspan="2">Search Students</th>
                </tr>
                <tr>
                    <td>
                        <input type="text" name="id" id="id" placeholder="Enter ID here">
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <div id="result"></div>
                    </td>
                </tr>
            </table>
        </form>

        <script>
        $(document).ready(function() {
            // Function to load all companies on page load
            function loadAllCompanies() {
                $.ajax({
                    url: 'student.php',
                    method: 'post',
                    data: { id: '' }, // Empty input for initial load
                    success: function(data) {
                        $("#result").html(data);
                    }
                });
            }

            // Call function on page load
            loadAllCompanies();

            // Search company by name
            $("#id").keyup(function() {
                var id= $("#id").val();
                $.ajax({
                    url: 'student.php',
                    method: 'post',
                    data: { id: id},
                    success: function(data) {
                        $("#result").html(data);
                    }
                });
            });
        });
    </script>
    </main>

    <!-- Footer -->
    <footer class="footer-custom">
    <div class="container">
        <p>&copy; 2024 CarrierCruze. All Rights Reserved.</p>
    </div>
</footer>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>