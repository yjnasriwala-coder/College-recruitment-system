<?php
// Start output buffering and session
ob_start();
session_start();

// Include the database connection
require 'db.php';

// Check if the email is set in the session
if (!isset($_SESSION['email'])) {
    echo "<h2 align='center'>No email found in session</h2>";
    exit;
}

$email = $_SESSION['email'];

// Handle form submission
if (isset($_POST['submit'])) {
    $newPassword = $_POST['newPassword'];
    $confirmPassword = $_POST['confirmPassword'];

    // Check if both passwords are provided
    if (!empty($newPassword) && !empty($confirmPassword)) {
        // Validate password length
        if (strlen($newPassword) === 8 && strlen($confirmPassword) === 8) {
            // Check if new passwords match
            if ($newPassword === $confirmPassword) {
                // SQL query to update the password
                $query = "UPDATE principal SET pwd='$newPassword' WHERE email='$email'";
                if (mysqli_query($mysql, $query)) {
                    // Trigger an alert for successful password change
                    echo "<script>alert('Your password has been changed successfully.');</script>";
                } else {
                    die("Something went wrong with the connection: " . mysqli_error($mysql));
                }
            } else {
                $error = 'Passwords do not match. Please try again.';
            }
        } else {
            $error = 'Both passwords must be exactly 8 characters long.';
        }
    } else {
        $error = 'Please enter both password and confirm password.';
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
            background-color: #f8f9fa;
        }
        header {
            background-color: #007bff;
            color: white;
            padding: 20px;
            text-align: center;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }
        footer {
            background-color: #343a40;
            color: white;
            text-align: center;
            padding: 15px;
            margin-top: auto;
        }
        .card {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.9);
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
            margin-top: 50px;
        }
        .btn-custom {
            background-color: #007bff;
            color: white;
        }
        .btn-custom:hover {
            background-color: #0056b3;
        }
        .alert {
            margin-top: 1rem;
        }
    </style>
</head>
<body>
    <?php
    require 'header.php';
    ?>
    <main class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <h3 class="text-center">Change Password</h3>
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger" role="alert">
                            <?php echo $error; ?>
                        </div>
                    <?php endif; ?>
                    <form method="POST">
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

    <footer>
        <p>&copy; 2024 CarrierCruze. All Rights Reserved.</p>
    </footer>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
