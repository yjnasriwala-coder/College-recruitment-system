<?php
ob_start();
session_start();
if (!isset($_SESSION['rno'])) {
    header("location:index.php");
    exit(); // Prevent further script execution
}
require 'db.php'; // Connect to the database
$email = $_GET['email'];
$img = $_GET['img'];
$sid = $_GET['sid'];
$company_name = $_GET['company_name'];

// Prepare the query to get vacancies for the specific company
$q = "SELECT * FROM vacancy WHERE company_name = '$company_name'";
$res = mysqli_query($mysql, $q) or die("Query Failed!! " . mysqli_error($mysql));
$nor = mysqli_num_rows($res);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Company Dashboard - Vacancies</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Helvetica Neue', Arial, sans-serif;
            background-color: #f4f7f9;
            color: #333;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        .content {
            padding: 40px;
            flex-grow: 1;
        }
        h2 {
            font-size: 48px;
            font-weight: bold;
            margin-bottom: 40px;
        }
        table {
            margin-top: 30px;
            border-collapse: collapse;
            width: 100%;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            overflow: hidden;
        }
        th {
            background-color: #00509E;
            color: white;
            padding: 15px 20px;
            font-size: 1.25rem;
            text-align: left;
            font-weight: bold;
            border-bottom: 2px solid #ddd;
        }
        td {
            padding: 15px 20px;
            border-bottom: 1px solid #ddd;
            font-size: 1.1rem;
            color: #333;
            text-align: left;
        }
        tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        tbody tr:hover {
            background-color: #e6f2ff;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .btn-details {
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            font-size: 1rem;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s ease;
            border: none;
            box-shadow: 0 3px 6px rgba(0, 0, 0, 0.1);
        }
        .btn-details:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <?php require "header.php"; ?>
    <div class="content">
        <div class="container">
            <h2 class="text-center">Vacancies for <?php echo htmlspecialchars($company_name); ?></h2>

            <?php
            if ($nor > 0) {
                echo '<table class="table table-bordered table-hover">';
                echo '<thead>';
                echo '<tr>';
                echo '<th>Vacancy ID</th>';
                echo '<th>Job Title</th>';
                echo '<th>Salary</th>';
                echo '<th>Location</th>';
                echo '<th>Deadline</th>';
                echo '<th>Bond (years)</th>';
                echo '<th>Degree</th>';
                echo '<th>Max Age</th>';
                echo '<th>Actions</th>';
                echo '</tr>';
                echo '</thead>';
                echo '<tbody>';

                while ($r = mysqli_fetch_array($res)) {
                    echo '<tr>';
                    echo "<td>{$r['vacancy_id']}</td>";
                    echo "<td>{$r['job_title']}</td>";
                    echo "<td>{$r['salary']}</td>";
                    echo "<td>{$r['location']}</td>";
                    echo "<td>{$r['deadline']}</td>";
                    echo "<td>{$r['bond']}</td>";
                    echo "<td>{$r['degree_e']}</td>";
                    echo "<td>{$r['age_e']}</td>";
                    echo "<td><a href='Search_Job.php?company_name=" . urlencode($company_name) . "' class='btn-details'>Search Job</a></td>";
                    echo '</tr>';
                }
                echo '</tbody>';
                echo '</table>';
            } else {
                echo "<div class='no-vacancies'>No vacancies found for your company.</div>";
            }
            ?>
        </div>
    </div>
</body>
</html>
