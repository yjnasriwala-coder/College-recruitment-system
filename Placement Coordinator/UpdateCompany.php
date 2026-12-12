<?php 
session_start();
if (!isset($_SESSION['email'])) {
    header("location:index.php");
    exit();
}
require 'db.php'; 
$email = isset($_GET['email']) ? $_GET['email'] : $_SESSION['email'];
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $company_name = $_POST['company_name'];
    $phone_number = $_POST['phone_number'];
    $website = $_POST['website'];
    $location = $_POST['location'];
    $about = $_POST['about'];
    $founded_year = $_POST['founded_year'];

    // Handle file upload for company logo
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] == UPLOAD_ERR_OK) {
        $logo = 'uploads/' . basename($_FILES['logo']['name']);
        move_uploaded_file($_FILES['logo']['tmp_name'], $logo);
    } else {
        // If no new logo was uploaded, use the existing one
        $logo = $_POST['current_logo'];
    }

    // Update the company profile in the database
    $q = "UPDATE cprofile SET 
            company_name = '$company_name',
            phone_number = '$phone_number',
            website = '$website',
            location = '$location',
            about = '$about',
            founded_year = '$founded_year',
            logo = '$logo'
          WHERE email = '$email'";

    $res = mysqli_query($mysql, $q);

    if ($res) {
        echo "<script>setTimeout(function() { alert('Company details updated successfully!'); }, 100);</script>";

    } else {
        echo "<h3 align='center'>Error updating company details: " . mysqli_error($mysql) . "</h3>";
    }
}

// Fetch the current company information from the database
$q = "SELECT * FROM cprofile WHERE email='$email'";
$res = mysqli_query($mysql, $q);
if (mysqli_num_rows($res) == 1) {
    $row = mysqli_fetch_assoc($res);
    $company_name = $row['company_name'];
    $phone_number = $row['phone_number'];
    $website = $row['website'];
    $location = $row['location'];
    $about = $row['about'];
    $founded_year = $row['founded_year'];
    $logo = $row['logo'];
} else {
    echo "<h2 align='center'>Company data not found</h2>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Company Profile</title>
    <style>
        /* Table and form styling */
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
        table tr:nth-child(odd) {
            background-color: #f2f2f2;
        }
        table tr:nth-child(even) {
            background-color: #cccccc;
        }
        input[type="text"], input[type="email"], input[type="file"], input[type="number"] {
            width: 100%;
            padding: 15px;
            font-size: 20px;
            box-sizing: border-box;
            border-radius: 5px;
            border: 2px solid black;
        }
        input[type="submit"], input[type="button"] {
            background-color: #cccccc;
            color: black;
            font-size: 22px;
            padding: 15px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        input[type="submit"]:hover, input[type="button"]:hover {
            background-color: #f2f2f2;
        }
        .header-custom {
            background-color: #343a40;
            color: white;
            text-align: center;
            padding: 1rem 0;
        }
        .footer-custom {
            background-color: #343a40;
            color: white;
            text-align: center;
            padding: 1rem 0;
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
            text-align: center;
        }
        .footer {
            background-color: #003366;
            color: white;
            text-align: center;
            padding: 10px;
            position: relative;
        }
    </style>
</head>
<body>
<?php
require "header.php";
?>


<form method="POST" enctype="multipart/form-data">
    <table align='center' cellspacing=10 cellpadding=10 border=5>
    <br><br><h1 align='center'>Update Company Details</h1><br><br>
        <tr>
            <td>Company Name</td>
            <td><input type="text" name="company_name" value="<?php echo $company_name; ?>"></td>
        </tr>
        <tr>
            <td>Phone Number</td>
            <td><input type="text" name="phone_number" value="<?php echo $phone_number; ?>"></td>
        </tr>
        <tr>
            <td>Website</td>
            <td><input type="text" name="website" value="<?php echo $website; ?>"></td>
        </tr>
        <tr>
            <td>Location</td>
            <td><input type="text" name="location" value="<?php echo $location; ?>"></td>
        </tr>
        <tr>
            <td>About Company</td>
            <td><input type="text" name="about" value="<?php echo $about; ?>"></td>
        </tr>
        <tr>
            <td>Founded Year</td>
            <td><input type="number" name="founded_year" value="<?php echo $founded_year; ?>"></td>
        </tr>
        <tr>
            <td>Company Logo</td>
            <td>
                <img src="<?php echo $logo; ?>" alt="Company Logo" width="100" height="100"><br><br>
                <input type="file" name="logo"><br>
                <input type="hidden" name="current_logo" value="<?php echo $logo; ?>">
            </td>
        </tr>
        <tr>
            <td colspan=2 align='center'>
                <input type="submit" value="Update Details">
            </td>
        </tr>
    </table>
</form>
<footer class="footer-custom">
    <div class="container">
        <p>&copy; 2024 CarrierCruze. All Rights Reserved.</p>
    </div>
</body>
</html>