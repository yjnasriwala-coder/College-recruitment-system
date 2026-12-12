<?php
// Start the session at the very beginning
session_start();
ob_start(); // Start output buffering to handle any output
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            justify-content: center; /* Center body content vertically */
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
        }

        header {
            background-color: #007bff;
            padding: 20px;
            text-align: center;
            color: white;
        }

        footer {
            background-color: #343a40;
            color: white;
            padding: 10px;
            text-align: center;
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

        .invitation-card {
            background-color: #ffffff;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 600px;
            padding: 40px;
            margin: 0 auto; /* Center the card horizontally */
            text-align: center;
            background-image: url("images/login.avif");
            background-size: cover;
            background-position: center;
        }

        input {
            font-size: 15px;
            width: 100%;
            padding: 10px;
            margin: 5px 0;
        }

        table {
            width: 100%;
        }
    </style>
</head><br><br><br><br>
<body>
    <!-- Main Content -->
    <main class="container">
        <div class="invitation-card">
            <?php
            if (isset($_REQUEST['signin'])) {
                $email = $_REQUEST['email'];
                $pwd = $_REQUEST['pwd'];
                $_SESSION['email'] = $email;

                require 'db.php';

                $q = "SELECT * FROM tbladmin WHERE AEmail='$email' AND APassword='$pwd'";
                $res = mysqli_query($mysql, $q);
                $nor = mysqli_num_rows($res);

                if ($nor == 1) {
                    if (isset($_REQUEST['remember'])) {
                        setcookie('email', $email, time() + 15 * 24 * 60 * 60);
                        setcookie('pwd', $pwd, time() + 15 * 24 * 60 * 60);
                    }
                    header("Location: welcome.php");
                    exit();
                } else {
                    echo "<h2>Email and Password are not found</h2>";
                }
            }
            ?>
            <form action="" method="post">
                <table cellpadding="10">
                    <tr>
                        <td>
                            <label for="email">Email:</label>
                            <input type="email" name="email" pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}" 
                            value="<?php if(isset($_COOKIE['email'])) echo $_COOKIE['email'];?>" 
                            placeholder="Enter Email" required>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <label for="password">Password:</label>
                            <input type="password" name="pwd" value="<?php if(isset($_COOKIE['pwd'])) echo $_COOKIE['pwd'];?>" placeholder="Enter Password" required>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <input type="checkbox" name="remember" style="width: 20px;" id="remember">
                            <label for="remember">Remember Me</label>
                        </td>
                    </tr>
                    <tr>
                        <td><input type="submit" style="background-color: #2196F3; color: white;" value="SIGN IN" name="signin"></td>
                    </tr>
                    <tr>
                        <td><a href="forgot.php">Forgot Password?</a></td>
                    </tr>
                </table>
            </form>
        </div>
    </main>

    <footer>
        &copy; 2024 Simple Website. All Rights Reserved.
    </footer>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
