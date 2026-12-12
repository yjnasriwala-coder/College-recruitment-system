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
    <title>Reset Password</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh; /* Make the page take full height */
            margin: 0;
            background: linear-gradient(135deg, #667eea, #764ba2); /* Gradient background */
            font-family: 'Arial', sans-serif;
        }

        .card {
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1); /* Soft shadow */
            padding: 40px; /* Increase padding for a spacious feel */
            width: 400px;
            text-align: center;
            animation: fadeIn 0.6s ease-in-out;
        }

        @keyframes fadeIn {
            0% {
                opacity: 0;
                transform: translateY(20px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        h2 {
            color: #333;
            font-size: 24px;
            margin-bottom: 30px;
        }

        label {
            font-size: 14px;
            color: #666;
        }

        input[type="email"], input[type="text"] {
            width: 100%;
            padding: 12px;
            margin: 10px 0 20px 0;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
        }

        input[type="submit"], button {
            width: 100%;
            padding: 12px;
            background-color: #667eea;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        input[type="submit"]:hover, button:hover {
            background-color: #5a67d8;
        }

        .card .alert {
            font-size: 14px;
            color: #e53e3e;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

    <div class="card">
        <?php
        if (isset($_REQUEST['email'])) {
            $_SESSION['email'] = $_REQUEST['email'];
        } elseif (!isset($_SESSION['email'])) {
            echo "<h2 align='center'>No email found in session</h2>";
            exit;
        }

        $email = $_SESSION['email'];
        require 'db.php';

        $q = "SELECT Security_Que FROM tbladmin WHERE AEmail='$email'";
        $res = mysqli_query($mysql, $q);
        $nor = mysqli_num_rows($res);
        $security_que = ($nor == 1) ? mysqli_fetch_assoc($res)['Security_Que'] : "";
        ?>
        <h2>Security Question</h2>
        <form action="" method="post">
            <div class="form-group">
                <label>Email:</label>
                <input type="email" name="email" class="form-control" value="<?php echo $email; ?>" readonly>
            </div>
            <div class="form-group">
                <label>Security Question:</label>
                <input type="text" name="security_que" class="form-control" value="<?php echo $security_que; ?>" readonly>
            </div>
            <div class="form-group">
                <label>Answer:</label>
                <input type="text" name="ans" class="form-control" placeholder="Enter Answer" required>
            </div>
            <button type="submit" class="btn btn-primary" name="submit">Submit</button>
        </form>

        <?php
        if (isset($_POST['submit'])) {
            $ans = $_POST['ans'];

            $q = "SELECT Security_Que FROM tbladmin WHERE AEmail='$email' AND Security_Ans='$ans'";
            $res = mysqli_query($mysql, $q);
            $nor = mysqli_num_rows($res);

            if ($nor == 1) {
                header("Location: NewPwd.php");
                exit();
            } else {
                echo "<div class='alert'>Answer is wrong</div>";
            }
        }
        ?>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
