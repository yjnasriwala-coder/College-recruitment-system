<?php 
ob_start();
session_start(); // Start the session

if (!isset($_SESSION['rno'])) {
    header("location:index.php");
    exit(); // Exit the script to prevent further execution
}
if (isset($_REQUEST['rno'])) {
    $_SESSION['rno'] = $_REQUEST['rno'];
} elseif (!isset($_SESSION['rno'])) {
    echo "<h2 align='center'>No rollno found in session</h2>";
    exit();
}

$rno = $_SESSION['rno'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student</title>
    <style>
        /* Your existing styles */
        table {
            width: 60%;
            border-collapse: collapse;
            margin: 20px auto;
        }
        table th, table td {
            padding: 20px; /* Bigger padding for larger row size */
            text-align: left;
            font-size: 22px; /* Larger font size */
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
            padding: 15px; /* Larger padding for bigger input fields */
            font-size: 20px; /* Larger font size for textboxes */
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
            background-color:  #f2f2f2; /* Darker purple on hover */
        }
        .header-custom {
            background-color: #343a40;
            color: white; /* Set text color to black */
            text-align: center; /* Center text */
            padding: 1rem 0; /* Add padding */
        }

        .header-custom h5 {
            margin: 0; /* Remove margin for h5 */
            font-size: 2em; /* Larger font size */
        }

        .header-custom h4 {
            margin: 0; /* Remove margin for h4 */
            font-size: 1.5em; /* Larger font size */
        }
        .footer-custom {
            background-color: #343a40; /* Dark background for footer */
            padding: 1rem 0; /* Padding for footer */
            color: white; /* Set footer text color to white */
            text-align: center; /* Center text */
        }
        .update-header {
    text-align: center; /* Center the text */
    font-size: 2.5rem; /* Larger font size */
    color: #17a2b8; /* Custom color for the text */
    margin-top: 10px; /* Space above the header */
    margin-bottom: 10px; /* Space below the header */
    font-weight: bold; /* Bold text */
}

    </style>
</head>
<body>

<?php 
require "header.php";
?>

<form method="POST" enctype="multipart/form-data">
    <table align='center' cellspacing=10 cellpadding=10 border=5>
    <div class="container main-content">
    <h1 class="update-header">Update Here!!!</h1>
</div>

        <tr>
            <td><label for="Cimg">Add Image</label></td>
            <td><input type="file" id="Cimg" name="Cimg" required></td>
        </tr>
        <tr>
            <td>Roll No</td>
            <td><input type="text" name="rno" value="<?php echo $rno; ?>" required></td>
        </tr>
        <tr>
            <td>First Name</td>
            <td><input type="text" name="fname" required></td>
        </tr>
        <tr>
            <td>Last Name</td>
            <td><input type="text" name="lname" required></td>
        </tr>
        <tr>
            <td>Date of Birth</td>
            <td><input type="date" name="dob" required></td>
        </tr>
        <tr>
            <td>Contact No</td>
            <td>
                <input type="text" name="contactno" pattern="\d{10}" title="Please enter exactly 10 digits" required>
            </td>
        </tr>
        <tr>
            <td>E-mail</td>
            <td><input type="email" name="email" required></td>
        </tr>
        <tr>
            <td><label>Courses</label></td>
            <td>
                <select name="Req" required>
                    <option selected disabled>---Select---</option>
                    <?php
                    $type = array('BBA', 'BCA', 'BCOM', 'MCOM');
                    foreach ($type as $c) {
                        echo "<option value='$c'>$c</option>";
                    }
                    ?>
                </select>
            </td>
        </tr>
        <tr>
            <td><label for="address">Address:</label></td>
            <td><input type="text" id="address" name="address" required></td>
        </tr>
        <tr>
            <td>Security Question</td>
            <td><input type="text" name="que" required></td>
        </tr>
        <tr>
            <td>Answer</td>
            <td><input type="text" name="ans" required></td>
        </tr>
        <tr>
            <td><label for="password">Password</label></td>
            <td><input type="password" name="pass" required></td>
        </tr>
        <tr>
            <td><label for="confirmPassword">Confirm Password</label></td>
            <td><input type="password" name="cpass" required></td>
        </tr>
        <tr>
            <td>College E-mail</td>
            <td><input type="email" name="cemail" required></td>
        </tr>
        <tr>
            <td colspan=2 align='center'>
                <input type="submit" value="Update" name="submit">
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
if (isset($_REQUEST['submit'])) {
    $fname = $_REQUEST['fname'];
    $lname = $_REQUEST['lname'];
    $dob = $_REQUEST['dob'];
    $contactno = $_REQUEST['contactno'];
    $email = $_REQUEST['email'];
    $rno = $_SESSION['rno'];  
    $pass = $_REQUEST['pass'];
    $cpass = $_REQUEST['cpass'];
    $que = $_REQUEST['que'];
    $ans = $_REQUEST['ans'];
    
    $Cimg = $_FILES['Cimg']['name'];
    $tmp_name = $_FILES['Cimg']['tmp_name'];
    
    $Req = $_REQUEST['Req'];
    $address = $_REQUEST['address'];
    $cemail=$_REQUEST['cemail'];

    require 'db.php';

    // Validate password and confirmation
    if ($pass === $cpass) {
        // Corrected SQL query with no extra parenthesis
        $q = "UPDATE student SET fname='$fname', lname='$lname', dob='$dob', contactno='$contactno', email='$email', pass='$pass', cpass='$cpass', Security_Que='$que', Security_Ans='$ans', img='$Cimg', course='$Req', address='$address', clgemail='$cemail' WHERE rollno='$rno'";

        if (mysqli_query($mysql, $q)) {
            // Move uploaded file to the desired directory
            if (move_uploaded_file($tmp_name, "images/" . $Cimg)) {
                header("Location: welcome.php");
                exit(); // Ensure script stops after redirect
            } else {
                echo "<script>setTimeout(function() { alert('Image upload failed.')}, 100);</script>";
            }
        } else {
            $error = mysqli_error($mysql);
            echo "<script>setTimeout(function() { alert('Error: " . $error . "')}, 100);</script>";
        }
        
    } else {
        echo "<script>setTimeout(function() { alert('Passwords do not match with Confirm password. Please try again.')}, 100);</script>";
    }
}
?>
