<?php
ob_start();
session_start(); // Start the session

// Check if session variable 'rno' is set, if not redirect
if (!isset($_SESSION['rno'])) {
    header("location:index.php");
    exit(); // Exit the script to prevent further execution
}

// Validate and set session variables if request parameters are present
if (isset($_REQUEST['rno'], $_REQUEST['fname'], $_REQUEST['lname'], $_REQUEST['email'], $_REQUEST['Req'], $_REQUEST['company_name'], $_REQUEST['job_type'])) {
    $_SESSION['rno'] = $_REQUEST['rno'];
    $_SESSION['fname'] = $_REQUEST['fname'];
    $_SESSION['lname'] = $_REQUEST['lname'];
    $_SESSION['email'] = $_REQUEST['email'];
    $_SESSION['Req'] = $_REQUEST['Req'];
    $_SESSION['company_name'] = $_REQUEST['company_name']; // Set session for company_name
    $_SESSION['job_type'] = $_REQUEST['job_type']; // Set session for job_type

} elseif (!isset($_SESSION['rno'])) {
    echo "<h2 align='center'>Not found in session</h2>";
    exit;
}

// Assign session variables to local variables for easier access
$rno = $_SESSION['rno'] ?? "";
$fname = $_SESSION['fname'] ?? "";
$lname = $_SESSION['lname'] ?? "";
$email = $_SESSION['email'] ?? "";
$Req = $_SESSION['Req'] ?? "";
$company_name = $_SESSION['company_name'] ?? "";
$job_type = $_GET['job_type'];
$company_name_db = $_SESSION['company_name_db'] ?? "";
require 'db.php'; // Include database connection

// Retrieve data from the student table
$q = "SELECT fname, lname, email, course FROM student WHERE rollno='$rno'";
$res = mysqli_query($mysql, $q);
$nor = mysqli_num_rows($res);

if ($nor == 1) {
    $row = mysqli_fetch_assoc($res);
    $fname = $row['fname'];
    $lname = $row['lname'];
    $email = $row['email'];
    $Req = $row['course']; // Assuming 'course' refers to 'Req'
} else {
    $fname = "";
    $lname = "";
    $email = "";
    $Req = "";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Application</title>
    <style>
        /* Your existing styles */
        table {
            width: 60%;
            border-collapse: collapse;
            margin: 20px auto;
        }
        table th, table td {
            padding: 20px;
            text-align: left;
            font-size: 22px;
            color: black;
        }
        table tr:nth-child(3n+1) {
            background-color: #f2f2f2; /* Light Purple */
        }
        table tr:nth-child(3n+2), table tr:nth-child(3n) {
            background-color: #cccccc; /* Purple */
        }
        table tr {
            height: 70px; /* Bigger row height */
        }
        input[type="text"], input[type="number"], input[type="email"], input[type="date"], select, input[type="file"], input[type="password"] {
            width: 100%; /* Full width for textboxes */
            padding: 15px;
            font-size: 20px;
            box-sizing: border-box;
            border-radius: 5px;
            border: 2px solid black;
        }
        input[type="submit"] {
            background-color: #cccccc;
            color: black;
            font-size: 22px;
            padding: 15px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #f2f2f2; /* Darker purple on hover */
        }
        .header-custom {
            background-color: #343a40;
            color: white;
            text-align: center;
            padding: 1rem 0;
        }
        .header-custom h5 {
            margin: 0;
            font-size: 2em;
        }
        .header-custom h4 {
            margin: 0;
            font-size: 1.5em;
        }
        .footer-custom {
            background-color: #343a40; /* Dark background for footer */
            padding: 1rem 0; /* Padding for footer */
            color: white; /* Set footer text color to white */
            text-align: center; /* Center text */
        }
    </style>
</head>
<body>
<?php
// Include header.php at the top of the body
require 'header.php'; // or use include 'header.php'; if the file is not critical for execution
?>
<form method="POST" enctype="multipart/form-data">
    <table align='center' cellspacing=10 cellpadding=10 border=5>
        <br><br><h1 align='center'>Job Apply Here!!</h1>
        <tr>
            <td><label for="Cimg">Add Image</label></td>
            <td><input type="file" id="Cimg" name="Cimg" required></td>
        </tr>
        <tr>
            <td>Roll No</td>
            <td><input type="text" name="rno" value="<?php echo $rno; ?>" readonly></td>
        </tr>
        <tr>
            <td>First Name</td>
            <td><input type="text" name="fname" value="<?php echo $fname; ?>" readonly></td>
        </tr>
        <tr>
            <td>Last Name</td>
            <td><input type="text" name="lname" value="<?php echo $lname; ?>" readonly></td>
        </tr>
        <tr>
            <td>E-mail</td>
            <td><input type="email" name="email" value="<?php echo $email; ?>" readonly></td>
        </tr>
        <tr>
            <td><label>Courses</label></td>
            <td>
                <select name="Req" readonly>
                    <option selected disabled>---Select---</option>
                    <?php
                    $type = array('BBA', 'BCA', 'BCOM', 'MCOM');
                    foreach ($type as $c) {
                        echo "<option value='$c' " . ($Req == $c ? 'selected' : '') . ">$c</option>";
                    }
                    ?>
                </select>
            </td>
        </tr>
        <tr>
            <td><label for="company_name">Company Name</label></td>
            <td><input type="text" id="company_name" name="company_name" value="<?php echo $company_name_db; ?>" readonly></td>
        </tr>
        <tr>
            <td><label>Job Type</label></td>
            <td><input type="text" id="job_type" name="job_type" value="<?php echo $job_type; ?>" readonly></td>
        </tr>
        <tr>
            <td colspan=2 align='center'>
                <input type="submit" value="Submit" name="submit">
            </td>
        </tr>
    </table>
</form>
<footer class="footer-custom">
    <div class="container">
        <p>&copy; 2024 CarrierCruze. All Rights Reserved.</p>
    </div>
</footer>
</body>
</html>

<?php
if (isset($_POST['submit'])) {
    // Assign values from session to local variables
    $rno = $_SESSION['rno'];
    $fname = $_SESSION['fname'];
    $lname = $_SESSION['lname'];
    $email = $_SESSION['email'];
    $Req = $_SESSION['Req'];
    $company_name = $_SESSION['company_name']; // Correctly set from session
    $job_type = $_SESSION['job_type']; // Correctly set from session
    $Cimg = $_FILES['Cimg']['name'];
    $tmp_name = $_FILES['Cimg']['tmp_name'];
    $dor = date('Y-m-d'); // Date of application

    require 'db.php'; // Include database connection

    // Insert query with column names
    $q = "INSERT INTO applyjob (img, rollno, fname, lname, email, course, company_name, job_type, date) 
          VALUES ('$Cimg','$rno','$fname','$lname', '$email', '$Req', '$company_name', '$job_type','$dor')";
    
    if (mysqli_query($mysql, $q)) {
        // Move uploaded file to the desired directory
        if (move_uploaded_file($tmp_name, "images/" . $Cimg)) {
            // Redirect after successful registration
            header("Location: welcome.php");
            exit(); // Ensure to exit after redirection
        } else {
            echo "<script>setTimeout(function() { alert('Image upload failed.')}, 100);</script>";
        }
    } else {
        // Display error if the insert query fails
        echo "<script>setTimeout(function() { alert('Error: " . mysqli_error($mysql) . "')}, 100);</script>";
    }
}
?>
