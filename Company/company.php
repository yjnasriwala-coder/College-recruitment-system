<?php 
ob_start();
session_start(); 
// if (!isset($_SESSION['email'])) {
//     header("location:index.php");
//     exit();
// }
$email = isset($_SESSION['email']) ? $_SESSION['email'] : null;
require 'db.php';
if ($email) {
    $q = "SELECT * FROM cprofile WHERE email='$email'";
    $res = mysqli_query($mysql, $q);
    $nor = mysqli_num_rows($res);
    if ($nor == 1) {
        $row = mysqli_fetch_assoc($res); // Fixed missing semicolon
        $company_name = $row['company_name'];
        $phone_number = $row['phone_number'];
        $website = $row['website'];
        $location = $row['location'];
        $about = $row['about'];
        $founded_year = $row['founded_year'];
        $logo = $row['logo'];
    } else {
        die ("<h2 align='center'>Company data not found</h2>".mysqli_error($mysql));
        exit;
    }
} else {
    echo "<h2 align='center'>Email not found in session</h2>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Company Profile</title>
    <style>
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
        input[type="text"], input[type="email"], input[type="file"] {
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
        <br><br><h1 align='center'>Company Details</h1><br><br>
        <tr>
            <td>Company Name</td>
            <td><input type="text" name="company_name" value="<?php echo $company_name; ?>" readonly></td>
        </tr>
        <tr>
            <td>Email</td>
            <td><input type="email" name="email" value="<?php echo $email; ?>" readonly></td>
        </tr>
        <tr>
            <td>Phone Number</td>
            <td><input type="text" name="phone_number" value="<?php echo $phone_number; ?>" readonly></td>
        </tr>
        <tr>
            <td>Website</td>
            <td><input type="text" name="website" value="<?php echo $website; ?>" readonly></td>
        </tr>
        <tr>
            <td>Location</td>
            <td><input type="text" name="location" value="<?php echo $location; ?>" readonly></td>
        </tr>
        <tr>
            <td>About Company</td>
            <td><input type="text" name="about" value="<?php echo $about; ?>" readonly></td>
        </tr>
        <tr>
            <td>Founded Year</td>
            <td><input type="text" name="founded_year" value="<?php echo $founded_year; ?>" readonly></td>
        </tr>
        <tr>
            <td>Company Logo</td>
            <td><img src="<?php echo $logo; ?>" alt="Company Logo" width="100" height="100"></td>
        </tr>
        <tr>
            <td colspan=2 align='center'>
                <input type="button" value="Update" onclick="window.location.href='updateCompany.php?email=<?php echo $email; ?>';">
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
