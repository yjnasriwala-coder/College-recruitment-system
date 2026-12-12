<?php
ob_start();
session_start();
    // Session and Email Check
    if (isset($_REQUEST['email'])) {
        $_SESSION['email'] = $_REQUEST['email'];
    } elseif (!isset($_SESSION['email'])) {
        echo "<h2>No email found in session</h2>";
        exit;
    }

    $email = $_SESSION['email'];

    // Database Connection
    require 'db.php';

    // Fetch Security Question
    $q = "SELECT company_name FROM companies WHERE email='$email'";
    $res = mysqli_query($mysql, $q);
    $nor = mysqli_num_rows($res);

    // Check if Security Question Exists
    $company_name = ($nor == 1) ? mysqli_fetch_assoc($res)['company_name'] : "";

    if (!$company_name) {
        echo "<h2>No security question found for this email.</h2>";
        exit;
    }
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
        table {
            width: 100%;
            background-color: #fff;
            border-collapse: collapse;
            margin: 20px 0;
        }
        th, td {
            text-align: center;
            padding: 15px;
            border: 1px solid #ddd;
        }
        th {
            background-color: #003366;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        .content {
            padding: 20px;
            flex-grow: 1;
        }
        .no-vacancies {
            text-align: center;
            color: red;
            font-size: 18px;
        }
        footer {
            background-color: #003366;
            color: white;
            text-align: center;
            padding: 10px;
            margin-top: auto;
        }
        .create-btn {
            margin-bottom: 20px;
            text-align: center;
        }
    </style>
</head>
<body>
<?php
require "header.php";
?>
<div class="content">
    <br><h2 class="text-center">Vacancies for <?php echo ($company_name); ?></h2><br>
    <div class="create-btn">
        <a href="createVacany.php" class="btn btn-primary">Create Vacancy</a><br>
    </div>
    
    <?php
    // Fetch vacancies from the database using the session's company name
    $q = "SELECT * FROM vacancy WHERE company_name = '$company_name'";
    $res = mysqli_query($mysql, $q);

    // Check if the query was successful
    if (!$res) {
        error_log("MySQL Error: " . mysqli_error($mysql)); // Log error for debugging
        echo "<div class='no-vacancies'>An error occurred while fetching vacancies. Please try again later.</div>";
        exit();
    }

    $nor = mysqli_num_rows($res);
    
    if ($nor > 0) {
        echo "<table class='table table-striped table-bordered'>";
        echo "<thead>
                <tr>
                    <th>Delete</th>
                    <th>Edit</th>
                    <th>Company Name</th>
                    <th>Job Title</th>
                    <th>Salary</th>
                    <th>Location</th>
                    <th>Deadline</th>
                    <th>Bond (years)</th>                    
                    <th>Degree</th>
                    <th>Max Age</th>
                </tr>
              </thead>";
        echo "<tbody>";
        while ($r = mysqli_fetch_array($res)) {
            echo "<tr>
                    <td>
                        <a href='deleteCompany.php?vacancy_id={$r['vacancy_id']}'>Delete</a>
                    </td>
                    <td>
                        <a href='editVacancy.php?vacancy_id={$r['vacancy_id']}'>Edit</a>
                    </td>
                    <td>{$r['company_name']}</td>
                    <td>{$r['job_title']}</td>
                    <td>{$r['salary']}</td>
                    <td>{$r['location']}</td>
                    <td>{$r['deadline']}</td>
                    <td>{$r['bond']}</td>
                    <td>{$r['degree_e']}</td>
                    <td>{$r['age_e']}</td>
                  </tr>";
        }
        echo "</tbody>";
        echo "</table>";
    } else {
        echo "<div class='no-vacancies'>No vacancies found for your company.</div>";
    }
    ?>
</div>
<footer class="footer-custom">
    <div class="container">
        <p>&copy; 2024 CarrierCruze. All Rights Reserved.</p>
    </div>
</footer>
</body>
</html>
