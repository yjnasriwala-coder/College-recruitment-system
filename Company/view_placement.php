<?php
ob_start();
session_start();
if (!isset($_SESSION['email'])) {
    header("location:index.php");
    exit(); // Prevent further script execution
}
require 'db.php';

// Get the logged-in company's email
$loggedInEmail = $_SESSION['email'];

// Update the query to filter by the logged-in company's email
$q = "SELECT company_name, COUNT(fname) AS student_count 
      FROM applyjob 
      WHERE company_name = (SELECT company_name FROM companies WHERE email = '$loggedInEmail') 
      GROUP BY company_name";

$res = mysqli_query($mysql, $q) or die("Query Failed !!" . mysqli_error($mysql));
$nor = mysqli_num_rows($res);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Company & Student Count</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        html, body {
            margin: 0;
            padding: 0;
            height: 100%;
            width: 100%;
            background-color: #f8f9fa;
        }
        .container {
            width: 100%;
            padding: 0;
        }
        .table-custom {
            width: 80%;
            margin: 20px auto;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            overflow: hidden;
        }
        .table thead {
            background-color: #007bff;
            color: white;
            font-weight: bold;
        }
        .table th, .table td {
            text-align: center;
            padding: 15px;
        }
        .table tbody tr:nth-child(odd) {
            background-color: #f2f2f2;
        }
        .table tbody tr:hover {
            background-color: #e0e0e0;
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
            font-weight: bold;
        }
        .btn-details {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            font-size: 1em;
        }
        footer {
            background-color: #343a40;
            color: white;
            padding: 10px 0;
            text-align: center;
        }
    </style>
</head>
<body>
    <?php
    require "header.php";
    ?>
    <div class="container">
        <br><br>
        <h2>Company and Student Count</h2>
        <br><br>
        <?php
        if ($nor > 0) {
            echo "<div class='table-responsive'>";
            echo "<table class='table table-bordered table-custom'>";
            echo "<thead>
                    <tr>
                        <th>Company Name</th>
                        <th>Student Count</th>
                        <th>Actions</th>
                    </tr>
                  </thead>";
            echo "<tbody>";
            while ($r = mysqli_fetch_array($res)) {
                echo "<tr>
                        <td><b>" . ($r['company_name']) . "</b></td>
                        <td><b>" . ($r['student_count']) . "</b></td>
                        <td><a href='view.php?company_name=" . urlencode($r['company_name']) . "' class='btn-details'>View Details</a></td>
                      </tr>";
            }
            echo "</tbody>";
            echo "</table>";
            echo "</div>";
        } else {
            echo "<p>No data available.</p>";
        }
        ?>
    </div>
    <br><br>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <footer class="footer-custom">
        <div class="container">
            <p>&copy; 2024 CarrierCruze. All Rights Reserved.</p>
        </div>
    </footer>
</body>
</html>