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
    <title>Principal Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            background: linear-gradient(135deg, #4b6cb7, #182848);
            font-family: 'Poppins', sans-serif;
            color: #fff;
        }

        header {
            background-color: rgba(0, 0, 0, 0.6);
            padding: 20px;
            text-align: center;
            font-size: 2rem;
            font-weight: bold;
            color: #fff;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
            margin-bottom: 20px;
        }

        .invitation-card {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            padding: 40px;
            width: 100%;
            max-width: 500px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
            margin: auto;
            text-align: center;
            backdrop-filter: blur(10px);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .invitation-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.5);
        }

        input[type="email"], input[type="password"] {
            font-size: 16px;
            padding: 12px 20px;
            border-radius: 5px;
            border: none;
            background-color: #f9f9f9;
            margin-bottom: 20px;
        }

        input[type="submit"] {
            background-color: #007bff;
            border: none;
            color: #fff;
            padding: 12px 20px;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.3s ease;
        }

        input[type="submit"]:hover {
            background-color: #0056b3;
            transform: scale(1.05);
        }

        .form-label {
            font-size: 1rem;
            margin-bottom: 10px;
        }

        a {
            color: #ff9800;
        }

        a:hover {
            text-decoration: underline;
        }

        footer {
            background-color: rgba(0, 0, 0, 0.7);
            padding: 15px;
            text-align: center;
            color: #ddd;
            margin-top: auto;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        Principal Login
    </header>

    <!-- Main Content -->
    <main class="container my-5">
        <div class="invitation-card">
            <?php
            if (isset($_REQUEST['signin'])) {
                $email = $_REQUEST['email'];
                $pwd = $_REQUEST['pwd'];
                $_SESSION['email'] = $email;

                require 'db.php';

                // Use the "principal" table instead of "tbladmin"
                $q = "SELECT * FROM principal WHERE email='$email' AND pwd='$pwd'";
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
                <div class="mb-3">
                    <label for="email" class="form-label">Email:</label>
                    <input type="email" name="email" class="form-control" pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}" 
                           value="<?php if (isset($_COOKIE['email'])) echo $_COOKIE['email']; ?>" 
                           placeholder="Enter Email" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password:</label>
                    <input type="password" name="pwd" class="form-control" value="<?php if (isset($_COOKIE['pwd'])) echo $_COOKIE['pwd']; ?>" 
                           placeholder="Enter Password" required>
                </div>
                <div class="mb-3 form-check">
                    <input type="checkbox" name="remember" class="form-check-input" id="remember">
                    <label class="form-check-label" for="remember">Remember Me</label>
                </div>
                <input type="submit" value="SIGN IN" name="signin" class="btn btn-primary w-100">
                <div class="mt-3">
                    <a href="forgot.php">Forgot Password?</a>
                </div>
            </form>
        </div>
    </main>

    <!-- Footer -->
    <footer>
        © 2024 Principal Login. All rights reserved.
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>