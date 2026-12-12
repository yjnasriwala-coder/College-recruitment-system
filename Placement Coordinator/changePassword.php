<?php
// Start output buffering
ob_start();
session_start(); // Make sure you start the session if you need to access session variables

// Include the database connection
require 'db.php';

// Handle form submission
if (isset($_POST['submit'])) {
    $currentPwd = $_POST['currentPassword'];
    $newPwd = $_POST['newPassword'];
    $confirmPwd = $_POST['confirmPassword'];

    if (!empty($newPwd) && !empty($confirmPwd)) {
        if ($newPwd === $confirmPwd) {
            // Prepare and execute the query safely
            $query = "UPDATE tbladmin SET APassword=? WHERE APassword=?";
            $stmt = mysqli_prepare($mysql, $query);
            mysqli_stmt_bind_param($stmt, 'ss', $newPwd, $currentPwd);
            $execute = mysqli_stmt_execute($stmt);

            if ($execute) {
                // Redirect after successful update
                header("Location: welcome.php");
                exit(); // Ensure to exit after redirect
            } else {
                echo "<div class='alert alert-danger'>Something went wrong with the connection: " . mysqli_error($mysql) . "</div>";
            }
            mysqli_stmt_close($stmt);
        } else {
            echo "<div class='alert alert-danger'>Passwords do not match. Please try again.</div>";
        }
    } else {
        echo "<div class='alert alert-danger'>Please enter both new password and confirm password.</div>";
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
        /* body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            font-family: Arial, sans-serif;
        } */
        /* header {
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
        }*/
        .card {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.8);
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
        } 
        /* .btn-custom {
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
        } */
    </style>
</head>
<body>
<?php
    require "header.php";
    ?>

    <!-- Main Content -->
    <main class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <h3 class="text-center">Change Password</h3>
                    <form method="POST">
                        <div class="mb-3">
                            <label for="currentPassword" class="form-label">Current Password</label>
                            <input type="password" class="form-control" id="currentPassword" name="currentPassword" required>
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
    <footer class="bg-dark text-white text-center py-3">
        <p>© 2024 Carriercruze. All rights reserved.</p>
    </footer>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>


