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
    <title>Student Search</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f7f9fc;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        header {
            background-color: #003366;
            color: white;
            padding: 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo {
            font-size: 36px;
            font-weight: bold;
        }
        .content {
            padding: 40px;
            flex-grow: 1;
        }
        .search-container {
            max-width: 1000px; /* Increased width for form */
            height: auto; /* Adjust height for responsiveness */
            margin: 80px auto;
            background-color: #fff;
            padding: 50px; /* Adjusted padding for larger form */
            border-radius: 16px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
        }
        h1 {
            font-size: 36px;
            text-align: center;
            margin-bottom: 40px;
            color: #007bff;
        }

        /* Form Styling */
        .form-label {
            font-size: 20px; /* Increased label font size */
            color: #333;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 10px;
        }
        .form-control {
            height: 60px; /* Increased height for input */
            width: 100%; /* Input takes full width */
            font-size: 20px; /* Larger font size for input */
            padding: 16px; /* Adjusted padding */
            border-radius: 10px; /* More rounded corners */
            border: 1px solid #ced4da;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }
        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 6px rgba(0, 123, 255, 0.5);
        }

        /* Table Styling */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
        }
        th, td {
            padding: 20px;
            text-align: left;
            font-size: 16px;
        }
        th {
            background-image: linear-gradient(45deg, #007bff, #0056b3);
            color: white;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 18px;
        }
        td {
            border-bottom: 1px solid #e0e0e0;
        }
        tr:last-child td {
            border-bottom: none;
        }
        tr:hover {
            background-color: #f1f1f1;
            transform: scale(1.02);
            transition: all 0.2s ease-in-out;
        }

        .footer {
            background-color: #003366;
            color: white;
            text-align: center;
            padding: 20px;
            font-size: 18px;
            margin-top: auto;
        }
    </style>
</head>
<body>
<?php
require "header.php";
?>
<div class="content">
    <div class="search-container">
        <h1>Search Students</h1>
        <div class="mb-3">
            <label for="studentSearch" class="form-label">Enter Course Name</label>
            <input type="text" id="studentSearch" class="form-control" placeholder="Start typing to search...">
        </div>
        <div id="result"></div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<script>
     $(document).ready(function() {
            // Function to load all students on page load
            function loadAllStudents() {
                $.ajax({
                    url: 'student_search.php',
                    method: 'post',
                    data: { course: '' }, // Empty input for initial load
                    success: function(data) {
                        $("#result").html(data);
                    }
                });
            }
            // Call function on page load
            loadAllStudents();
        $('#studentSearch').on('keyup', function() {
            let searchVal = $(this).val().trim();
            if (searchVal !== "") {
                $.ajax({
                    url: 'student_search.php',
                    method: 'GET',
                    data: { course: searchVal },
                    success: function(data) {
                        $('#result').html(data);
                    },
                    error: function() {
                        $('#result').html('<p class="text-danger">An error occurred while fetching the data.</p>');
                    }
                });
            } else {
                $('#result').html('');
            }   
        });
    });
</script>
<footer class="footer-custom">
    <div class="container">
        <p>&copy; 2024 CarrierCruze. All Rights Reserved.</p>
    </div>
</footer>
</body>
</html>