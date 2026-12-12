

<?php
ob_start(); // Start output buffering

if (isset($_REQUEST['submit'])) {
    $Cimg = $_FILES['Cimg']['name'];
    $tmp_name = $_FILES['Cimg']['tmp_name'];
    $company_name = $_REQUEST['company_name'];
    $Req = $_REQUEST['Req'];
    $email = $_REQUEST['email'];
    $phone = $_REQUEST['phone'];
    $address = $_REQUEST['address'];
    $pwd = $_REQUEST['pwd'];
    $sec_que = $_REQUEST['sec_que'];
    $ans = $_REQUEST['ans'];
$_SESSION['company_name']=$company_name;
    require 'db.php';
    $q = "INSERT INTO companies VALUES (null, '$Cimg', '$company_name', '$Req', '$email', '$phone', '$address', '$pwd', '$sec_que', '$ans')";
    if (mysqli_query($mysql, $q)) {
        if (move_uploaded_file($tmp_name, "images/" . $Cimg)) {
            echo "<div class='alert alert-success'>Company added successfully!</div>";
        } else {
            echo "<div class='alert alert-danger'>Failed to upload image.</div>";
        }
        header("Location: Company.php");
        exit(); // Always exit after redirecting
    } else {
        die("Insertion failed: " . mysqli_error($mysql));
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Website</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh; /* Ensure body takes full viewport height */
            font-family: Arial, sans-serif;
        }
        header {
            background-color: #007bff; /* Header background color */
            display: flex; /* Use flexbox to align items */
            align-items: center; /* Center items vertically */
            justify-content: center; /* Center items horizontally */
            padding: 20px; /* Padding for better spacing */
            text-align: center; /* Center text */
        }
        footer {
            background-color: #343a40; /* Footer background color */
            margin-top: auto; /* Push the footer to the bottom */
        }
        /* Add Company Form Styles */
        .add-company-container {
            margin: 20px auto; /* Center the container */
            padding: 20px; /* Padding for better spacing */
            background-color: #f8f9fa; /* Light background color */
            border-radius: 8px; /* Rounded corners */
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); /* Subtle shadow for depth */
        }
        .add-company-container h2 {
            margin-bottom: 20px; /* Space below heading */
        }
        .form-group {
            margin-bottom: 15px; /* Space between form groups */
        }
        input[type="submit"] {
            background-color: #007bff; /* Button background color */
            color: white; /* Button text color */
            border: none; /* No border */
            padding: 10px 15px; /* Padding for button */
            border-radius: 5px; /* Rounded corners for button */
            cursor: pointer; /* Pointer cursor */
        }
        input[type="submit"]:hover {
            background-color: #0056b3; /* Darker button color on hover */
        }
    </style>
</head>
<body>
<?php
    require "header.php";
    ?>
    <!-- Main Content -->
    <main class="container my-5">
        <div class="add-company-container">
            <h2>Add Company</h2>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="Cimg">Add Image</label>
                    <input type="file" id="Cimg" name="Cimg" required class="form-control">
                </div>
                <div class="form-group">
                    <label for="company_name">Company Name:</label>
                    <input type="text" id="company_name" name="company_name" placeholder="Enter company name" required class="form-control">
                </div>
                <div class="form-group">
                    <label for="Req">Requirement:</label>
                    <select name="Req" id="Req" required class="form-control">
                        <option selected disabled>---Select---</option>
                        <?php
                        $type = array('BBA', 'BCA', 'BCOM', 'MCOM');
                        foreach ($type as $c) {
                            echo "<option value='$c'>$c</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" placeholder="Enter company email" required class="form-control">
                </div>
                <div class="form-group">
                    <label for="phone">Phone:</label>
                    <input type="text" id="phone" name="phone" placeholder="Enter phone number" required class="form-control">
                </div>
                <div class="form-group">
                    <label for="address">Address:</label>
                    <input type="text" id="address" name="address" placeholder="Enter address" required class="form-control">
                </div>
                <div class="form-group">
                    <label for="pwd">Password:</label>
                    <input type="password" id="pwd" name="pwd" placeholder="Enter password" required class="form-control">
                </div>
                <div class="form-group">
                    <label for="sec_que">Security Question:</label>
                    <input type="text" id="sec_que" name="sec_que" placeholder="Enter security question" required class="form-control">
                </div>
                <div class="form-group">
                    <label for="ans">Answer:</label>
                    <input type="text" id="ans" name="ans" placeholder="Enter answer" required class="form-control">
                </div>
                <input type="submit" value="Add Company" name="submit">
            </form>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-3">
        <p>© 2024 Carriercruze. All rights reserved.</p>
    </footer>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
