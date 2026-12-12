<?php
ob_start();
session_start();
if (!isset($_SESSION['email'])) {
    header("location:index.php");
    exit(); // Prevent further script execution
}

require 'db.php';

// Check if 'company_name' is set in the query string
if (isset($_GET['company_name'])) {
    $company_name = urldecode($_GET['company_name']);

    // Directly include the variable in the query
    $q = "SELECT * FROM applyjob WHERE company_name = '$company_name'";
    $res = mysqli_query($mysql, $q) or die("Query Failed !!" . mysqli_error($mysql));
    $nor = mysqli_num_rows($res);
} else {
    die("Invalid request");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Details of <?php echo ($company_name); ?></title>

    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">

    <!-- <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
        }

        .container {
            margin-top: 50px;
            max-width: 1000px;
        }

        h2 {
            text-align: center;
            color: #333;
            font-weight: bold;
            margin-bottom: 40px;
        }

        .card {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }

        .table-custom {
            width: 100%;
            margin-top: 20px;
        }

        .table th, .table td {
            text-align: center;
            padding: 15px;
        }

        .table thead {
            background-color: #007bff;
            color: white;
        }

        .table tbody tr:nth-child(odd) {
            background-color: #f2f2f2;
        }

        .table tbody tr:hover {
            background-color: #e0e0e0;
        }

        .no-records {
            text-align: center;
            font-size: 1.2rem;
            color: #666;
            margin-top: 20px;
        }
    </style> -->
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
<?php require "header.php"; ?>
<div class="container"><br><br><br>
    <div class="card">
        <h2>Details of Students in <?php echo ($company_name); ?> Company</h2>
        <br><br>
        <?php
        if ($nor > 0) {
            echo "<div class='table-responsive'>";
            echo "<table class='table table-bordered table-custom'>";
            echo "<thead>
                    <tr>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Job Type</th>
                        <th>Email</th>
                    </tr>
                  </thead>";
            echo "<tbody>";
            while ($row = mysqli_fetch_array($res)) {
                echo "<tr>
                        <td>" . ($row['fname']) . "</td>
                        <td>" . ($row['lname']) . "</td>
                        <td>" . ($row['job_type']) . "</td>
                        <td>" . ($row['email']) . "</td>
                      </tr>";
            }
            echo "</tbody>";
            echo "</table>";
            echo "</div>";
        } else {
            echo "<p class='no-records'>No details found for this company.</p>";
        }
        // Close the connection
        mysqli_close($mysql);
        ?>
        <br><br>
    </div>
</div>
<br><br>
</body>
</html>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<footer class="footer-custom">
    <div class="container">
        <p>&copy; 2024 CarrierCruze. All Rights Reserved.</p>
    </div>
    </footer>