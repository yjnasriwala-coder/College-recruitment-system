<?php
// Start output buffering
ob_start();
session_start(); // Make sure you start the session if you need to access session variables

if (!isset($_SESSION['rno'])) {
    header("location:index.php");
    exit(); // Exit the script to prevent further execution
}

if (isset($_REQUEST['pwd'])) {
    $_SESSION['pwd'] = $_REQUEST['pwd'];
} elseif (!isset($_SESSION['pwd'])) {
    echo "<h2 align='center'>No roll number found in session</h2>";
    exit();
}

$pwd = $_SESSION['pwd'];

// Include the database connection
require 'db.php';

// Handle form submission
if (isset($_POST['submit'])) {
    $pwd = $_SESSION['pwd'];  
    $newPassword = $_POST['newPassword'];
    $confirmPassword = $_POST['confirmPassword'];

    if (!empty($newPassword) && !empty($confirmPassword)) {
        if (strlen($newPassword) === 8 && strlen($confirmPassword) === 8) {
            if ($newPassword === $confirmPassword) {
                // SQL query to update the password
                $query = "UPDATE student SET pass='$newPassword', cpass='$confirmPassword' WHERE pass='$pwd'";
                if (mysqli_query($mysql, $query)) {
                    header("Location: index.php");
                    exit(); // Stop script execution after the redirect
                } else {
                    die("Something went wrong with the connection: " . mysqli_error($mysql));
                }
            } else {
                echo "<script>setTimeout(function() { alert('Passwords and Confirm Password do not match. Please try again.'); }, 100);</script>";
            }
        } else {
            echo "<script>setTimeout(function() { alert('Both passwords must be exactly 8 characters long.'); }, 100);</script>";
        }
    } else {
        echo "<script>setTimeout(function() { alert('Please enter both password and confirm password.'); }, 100);</script>";
    }
}

// Flush the output buffer
ob_end_flush();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            font-family: Arial, sans-serif;
        }
        header {
            background-color: #007bff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            text-align: center;
        }
        footer {
            background-color: #343a40;
            margin-top: auto;
        }
        .navbar {
            background-color: darkblue;
        }
        .navbar .nav-link {
            color: white;
        }
        .navbar .nav-link:hover {
            color: #FFD700;
        }
        .dropdown-item:hover {
            background-color: #495057;
            color: white;
        }
        .card {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.8);
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
        }
        .btn-custom {
            background-color: #007bff;
            color: white;
        }
        .btn-custom:hover {
            background-color: #0056b3;
        }
        .form-label {
            font-weight: 600;
        }
        .form-control {
            border-radius: 0.75rem;
        }
        .alert {
            margin-top: 1rem;
        }
        .img-container {
            margin-top: 20px;
        }
    </style>
</head>
<body>
<?php
// Include header.php at the top of the body
require 'header.php'; // or use include 'header.php'; if the file is not critical for execution
?>

    <!-- Main Content -->
    <main class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <h3 class="text-center">Change Password</h3>
                    <form method="POST">
                        <div class="mb-3">
                           <br><br> <label for="currentPassword" class="form-label">Current Password</label>
                            <input type="password" class="form-control" id="currentPassword" name="pwd" value="<?php echo $pwd; ?>"readonly>
                        </div>
                        <div class="mb-3">
                            <label for="newPassword" class="form-label">New Password</label>
                            <input type="password" class="form-control" id="newPassword" name="newPassword" required>
                        </div>
                        <div class="mb-3">
                            <label for="confirmPassword" class="form-label">Confirm New Password</label>
                            <input type="password" class="form-control" id="confirmPassword" name="confirmPassword" required>
                        </div>
                        <button type="submit" name="submit" class="btn btn-custom w-100">Update Password</button>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer-custom">
    <div class="container">
        <p>&copy; 2024 CarrierCruze. All Rights Reserved.</p>
    </div>
</footer>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>

