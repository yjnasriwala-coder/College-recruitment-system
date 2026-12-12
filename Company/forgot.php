<?php 
ob_start();
session_start(); 
if (!isset($_SESSION['email'])) {
    header("location:index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to CarrierCruze</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f0f8ff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background: linear-gradient(135deg, #004080 0%, #003366 100%);
        }
        .content {
            padding: 40px;
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            text-align: center;
            max-width: 600px;
            width: 100%;
        }
        h1 {
            color: #003366;
            font-size: 2.5em;
            margin-bottom: 20px;
        }
        .card {
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
            padding: 30px;
            text-align: center;
            width: 100%;
            max-width: 500px;
            transition: transform 0.3s ease-in-out;
        }
        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }
        .form-group label {
            display: block;
            font-size: 1.2em;
            color: #003366;
            margin-bottom: 8px;
        }
        .form-control {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 1em;
            box-shadow: inset 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        .form-control:focus {
            border-color: #003366;
            outline: none;
        }
        .cta-button {
            display: inline-block;
            padding: 12px 25px;
            background-color: #003366;
            color: white;
            border-radius: 8px;
            text-decoration: none;
            font-size: 18px;
            font-weight: bold;
            transition: background-color 0.3s;
            cursor: pointer;
            border: none;
            width: 100%;
        }
        .cta-button:hover {
            background-color: #004080;
        }
    </style>
</head>
<body>

<!-- Main Content -->
<div class="content">
    <h1>Security Question</h1>
    <p>Please answer your security question to continue.</p>

    <?php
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
    $q = "SELECT sec_que FROM companies WHERE email='$email'";
    $res = mysqli_query($mysql, $q);
    $nor = mysqli_num_rows($res);

    // Check if Security Question Exists
    $security_que = ($nor == 1) ? mysqli_fetch_assoc($res)['sec_que'] : "";

    if (!$security_que) {
        echo "<h2>No security question found for this email.</h2>";
        exit;
    }
    ?>

    <div class="card">
        <form action="" method="post">
            <div class="form-group">
                <label>Email:</label>
                <input type="email" name="email" class="form-control" value="<?php echo $email; ?>" readonly>
            </div>
            <div class="form-group">
                <label>Security Question:</label>
                <input type="text" name="sec_que" class="form-control" value="<?php echo $security_que; ?>" readonly>
            </div>
            <div class="form-group">
                <label>Answer:</label>
                <input type="text" name="ans" class="form-control" placeholder="Enter Answer" required>
            </div>
            <button type="submit" class="cta-button" name="submit">Submit</button>
        </form>
    </div>

    <?php
    // Process Answer Submission
    if (isset($_POST['submit'])) {
        $ans = $_POST['ans'];

        // Check if the answer is correct
        $q = "SELECT sec_que FROM companies WHERE email='$email' AND ans='$ans'";
        $res = mysqli_query($mysql, $q);
        $nor = mysqli_num_rows($res);

        if ($nor == 1) {
            // Redirect to Change Password
            header("Location: newPwd.php");
            exit();
        } else {
            echo "<script>alert('Answer is incorrect');</script>";
        }
    }
    ?>
</div>

</body>
</html>
