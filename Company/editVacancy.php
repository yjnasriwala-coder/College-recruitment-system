<?php
ob_start();
session_start();
if (!isset($_SESSION['email'])) {
    header("location:index.php");
    exit();
}

require 'db.php';

// Get the vacancy ID from the URL
$vacancy_id = isset($_GET['vacancy_id']) ? $_GET['vacancy_id'] : 0;

if ($vacancy_id == 0) {
    echo "Invalid Vacancy ID.";
    exit();
}

// Fetch vacancy details
$query = "SELECT * FROM vacancy WHERE vacancy_id = $vacancy_id";
$res = mysqli_query($mysql, $query);

if (mysqli_num_rows($res) == 0) {
    echo "Vacancy not found.";
    exit();
}

$row = mysqli_fetch_assoc($res);

// Handle form submission for updating vacancy
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Fetch form values from $_REQUEST to avoid undefined index errors
    $company_name = isset($_REQUEST['company_name']) ? $_REQUEST['company_name'] : '';
    $job_title = isset($_REQUEST['job_title']) ? $_REQUEST['job_title'] : '';
    $salary = isset($_REQUEST['salary']) ? $_REQUEST['salary'] : '';
    $location = isset($_REQUEST['location']) ? $_REQUEST['location'] : '';
    $deadline = isset($_REQUEST['deadline']) ? $_REQUEST['deadline'] : '';
    $bond = isset($_REQUEST['bond']) ? $_REQUEST['bond'] : '';
    $degree = isset($_REQUEST['degree_e']) ? $_REQUEST['degree_e'] : '';
    $age = isset($_REQUEST['age_e']) ? $_REQUEST['age_e'] : '';

    // Construct the update query
    $update_query = "
        UPDATE vacancy 
        SET 
            company_name = '$company_name', 
            job_title = '$job_title', 
            salary = '$salary', 
            location = '$location', 
            deadline = '$deadline', 
            bond = '$bond', 
            degree_e = '$degree', 
            age_e = '$age' 
        WHERE vacancy_id = $vacancy_id";

    // Execute the update query
    if (mysqli_query($mysql, $update_query)) {
        // Redirect to vacancy.php after successful update
        header("Location: vacancy.php");
        exit();
    } else {
        echo "Failed to update vacancy: " . mysqli_error($mysql);
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Vacancy - CarrierCruze</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #e6f2ff;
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
        }
        h2 {
            color: #003366;
            text-align: center;
            margin-bottom: 30px;
        }
        form {
            max-width: 600px;
            margin: 0 auto;
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .form-group label {
            font-weight: bold;
            color: #003366;
        }
        .form-control {
            border-radius: 8px;
            border: 1px solid #003366;
            padding: 10px;
        }
        .form-control:focus {
            border-color: #004080;
            box-shadow: 0 0 5px rgba(0, 64, 128, 0.3);
        }
        .btn-primary {
            background-color: #003366;
            border-color: #003366;
            border-radius: 8px;
            padding: 10px 20px;
            width: 100%;
        }
        .btn-primary:hover {
            background-color: #004080;
            border-color: #004080;
        }
        footer {
            background-color: #003366;
            color: white;
            text-align: center;
            padding: 10px;
            margin-top: 30px;
        }
    </style>
</head>
<body>
<?php
require "header.php";
?><br><br>
<div class="content">
    <h2><center>Edit Vacancy</h2><br><br>
    <form action="" method="POST">
        <div class="form-group">
            <label for="company_name">Company Name</label>
            <input type="text" name="company_name" class="form-control" value="<?php echo $row['company_name']; ?>" required>
        </div>
        <div class="form-group">
            <label for="job_title">Job Title</label>
            <input type="text" name="job_title" class="form-control" value="<?php echo $row['job_title']; ?>" required>
        </div>
        <div class="form-group">
            <label for="salary">Salary</label>
            <input type="text" name="salary" class="form-control" value="<?php echo $row['salary']; ?>" required>
        </div>
        <div class="form-group">
            <label for="location">Location</label>
            <input type="text" name="location" class="form-control" value="<?php echo $row['location']; ?>" required>
        </div>
        <div class="form-group">
            <label for="deadline">Deadline</label>
            <input type="date" name="deadline" class="form-control" value="<?php echo $row['deadline']; ?>" required>
        </div>
        <div class="form-group">
            <label for="bond">Bond (years)</label>
            <input type="number" name="bond" class="form-control" value="<?php echo $row['bond']; ?>" required>
        </div>
        <div class="form-group">
            <label for="degree_e">Degree</label>
            <input type="text" name="degree_e" class="form-control" value="<?php echo $row['degree_e']; ?>" required>
        </div>
        <div class="form-group">
            <label for="age_e">Max Age</label>
            <input type="number" name="age_e" class="form-control" value="<?php echo $row['age_e']; ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Update Vacancy</button>
    </form>
</div>
<footer class="footer-custom">
    <div class="container">
        <p>&copy; 2024 CarrierCruze. All Rights Reserved.</p>
    </div>
</footer>
</body>
</html>
