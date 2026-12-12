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
    <title>Create Vacancy - CarrierCruze</title>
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
    <script>
        // JavaScript validation for the deadline date and bond
        function validateForm() {
            const deadlineInput = document.getElementById('deadline');
            const deadlineDate = new Date(deadlineInput.value);
            const today = new Date();

            // Remove the time part of the current date for accurate comparison
            today.setHours(0, 0, 0, 0);

            if (deadlineDate <= today) {
                alert("Please select a future date for the deadline.");
                return false; // Prevent form submission
            }

            // Bond validation
            const bondInput = document.getElementById('bond');
            if (bondInput.value <= 0) {
                alert("Bond must be at least 1 year.");
                return false; // Prevent form submission
            }

            return true; // Allow form submission if valid
        }
    </script>
</head>
<body>
<?php
require "header.php";
?><br><br>
<div class="content">
    <h2><center>Create New Vacancy</h2><br><br>
    <form action="createVacany.php" method="POST" onsubmit="return validateForm()">
        <div class="form-group">
            <label for="company_name">Company Name</label>
            <input type="text" name="company_name"  value="<?php echo $company_name; ?>" class="form-control"  required>
        </div>    
        <div class="form-group">
            <label for="job_title">Job Title</label>
            <input type="text" name="job_title" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="salary">Salary</label>
            <input type="number" name="salary" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="location">Location</label>
            <input type="text" name="location" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="deadline">Deadline</label>
            <input type="date" name="deadline" id="deadline" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="bond">Bond (years)</label>
            <input type="number" name="bond" id="bond" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="degree_e">Degree</label>
            <input type="text" name="degree_e" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="age_e">Max Age</label>
            <input type="number" name="age_e" class="form-control" required>
        </div>
        <button type="submit" name="submit" class="btn btn-primary">Create Vacancy</button>
    </form>
</div>
<footer class="footer-custom">
    <div class="container">
        <p>&copy; 2024 CarrierCruze. All Rights Reserved.</p>
    </div>
</footer>
</body>
</html>

<?php
require 'db.php';
if (isset($_REQUEST['submit'])) {
    $company_name = $_POST['company_name']; // Keep this line to display the company name
    $job_title = $_POST['job_title'];
    $salary = $_POST['salary'];
    $location = $_POST['location'];
    $deadline = $_POST['deadline'];
    $bond = $_POST['bond'];
    $degree_e = $_POST['degree_e'];
    $age_e = $_POST['age_e'];

    // Server-side validation for bond
    if ($bond < 1) {
        echo "Bond must be at least 1 year.";
        exit;
    }
    // Adjust the query to remove null and properly handle the primary key
    $query = "INSERT INTO vacancy (company_name, job_title, salary, location, deadline, bond, age_e, degree_e) 
              VALUES ('$company_name', '$job_title', '$salary', '$location', '$deadline', '$bond', '$age_e', '$degree_e')";

    $res = mysqli_query($mysql, $query);    
    if ($res) {
        // Display the company name after successful insertion
        echo "Vacancy created for company: " . $company_name;
        header("Location: vacancy.php");
        exit;
    } else {
        echo "Failed to create vacancy: " . mysqli_error($mysql);
    }
}
?>