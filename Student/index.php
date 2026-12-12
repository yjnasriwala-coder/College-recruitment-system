<?php
session_start();
ob_start();  // Start output buffering to avoid header issues
?>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signin Page</title>
    <script src="jquery-3.7.1.min.js"></script>
    <link rel="stylesheet" type="text/css" href="bootstrap.min.css">
    <style>
      ::selection {
      background: #2D2F36;
    }
    ::-webkit-selection {
      background: #2D2F36;
    }
    ::-moz-selection {
      background: #2D2F36;
    }
    body {
      background: white;
      font-family: 'Inter UI', sans-serif;
      margin: 0;
      padding: 20px;
    }
    .page {
      background: #e2e2e5;
      display: flex;
      flex-direction: column;
      height: calc(100% - 40px);
      position: absolute;
      place-content: center;
      width: calc(100% - 40px);
    }
    @media (max-width: 767px) {
      .page {
        height: auto;
        margin-bottom: 10px;
        padding-bottom: 10px;
      }
    }
    .container {
      display: flex;
      height: 400px;
      margin: 0 auto;
      width: 1200px;
    }
    @media (max-width: 767px) {
      .container {
        flex-direction: column;
        height: 630px;
        width: 800px;
      }
    }
    .left {
      background: white;
      height: calc(100% - 40px);
      top: 20px;
      position: relative;
      width: 50%;
    }
    @media (max-width: 767px) {
      .left {
        height: 100%;
        left: 20px;
        width: calc(100% - 40px);
        max-height: 270px;
      }
    }
    .login {
      font-size: 50px;
      font-weight: 900;
      margin: 50px 40px 40px;
    }
    .eula {
      color: #999;
      font-size: 14px;
      line-height: 1.5;
      margin: 40px;
    }
    .right {
      background: #474A59;
      box-shadow: 0px 0px 40px 16px rgba(0,0,0,0.22);
      color: #F1F1F2;
      position: relative;
      width: 90%;
    }
    @media (max-width: 767px) {
      .right {
        flex-shrink: 0;
        height: 100%;
        width: 100%;
        max-height: 350px;
      }
    }
    svg {
      position: absolute;
      width: 320px;
    }
    path {
      fill: none;
      stroke-width: 4;
      stroke-dasharray: 240 1386;
    }
    .form {
      margin: 20px;
      position: absolute;
    }
    input {
        font-size: 15px;
        width: 550px;
        padding: 10px;
    }
    </style>
</head>
<body>
<div class="page">
  <div class="container">
    <div class="left">
      <div class="login">Login</div>
      <div class="eula">By logging in you agree to the ridiculously long terms that you didn't bother to read</div>
    </div>
    <div class="right">
      <svg viewBox="0 0 320 300">
        <defs>
          <linearGradient id="linearGradient" x1="13" y1="193.49992" x2="307" y2="193.49992" gradientUnits="userSpaceOnUse">
            <stop style="stop-color:#ff00ff;" offset="0"/>
            <stop style="stop-color:#ff0000;" offset="1"/>
          </linearGradient>
        </defs>
        <path d="m 40,120.00016 239.99984,-3.2e-4 c 0,0 24.99263,0.79932 25.00016,35.00016 0.008,34.20084 -25.00016,35 -25.00016,35 h -239.99984 c 0,-0.0205 -25,4.01348 -25,38.5 0,34.48652 25,38.5 25,38.5 h 215 c 0,0 20,-0.99604 20,-25 0,-24.00396 -20,-25 -20,-25 h -190 c 0,0 -20,1.71033 -20,25 0,24.00396 20,25 20,25 h 168.57143" />
      </svg>
      <div class="form">
      <form method="POST" action="">
        <table cellpadding=10>
            <tr>
                <td><input type="text" name="rno" value="<?php if(isset($_COOKIE['rno'])) echo $_COOKIE['rno'];?>" placeholder="Enter Roll No"></td>
            </tr>
            <tr>
    <td>
        <input type="password" name="pwd" value="<?php if(isset($_COOKIE['pwd'])) echo $_COOKIE['pwd'];?>" 
        placeholder="Enter Password" minlength="8" title="Password must be at least 8 characters long" required>
    </td>
</tr>
<tr>
    <td>
        <input type="text" name="cemail" placeholder="Enter College email"  required>
    </td>
</tr>

            <tr>
                <td>
                    <input type="checkbox" name="remember" style="width: 20px;" id="remember">
                    <label for="remember" style="color:#999;">Remember Me</label>
                </td>
            </tr>
            <tr>
                <td><a href="forgot.php" style="color:#999;">Forgot Password?</a></td>
            </tr>
            <tr>
                <td><input type="submit" style="background-color:#999; color: white;" value="SIGN IN" name="signin"></td>
            </tr>
            <tr>
                <td><a href="add_student.php" style="color:#999;">Registration Here!!</a></td>
            </tr>
        </table>
      </form>
      </div>
    </div>
  </div>
</div>
</body>
</html>

<?php
if (isset($_POST['signin'])) {
    $rno = $_POST['rno'];
    $pwd = $_POST['pwd'];
    $cemail = $_POST['cemail']; // Get the email from the form
    $_SESSION['rno'] = $rno;
    $_SESSION['pwd'] = $pwd;


    require 'db.php';

    // Check if the entered email is 'tmtbca@gmail.com'
    if ($cemail === "tmtbca@gmail.com") {
        // Correct SQL query to verify roll number and password
        $q = "SELECT * FROM student WHERE rollno='$rno' AND pass='$pwd' AND clgemail='$cemail'";
        $res = mysqli_query($mysql, $q);
        $nor = mysqli_num_rows($res);

        if ($nor == 1) {
            if (isset($_POST['remember'])) {
                setcookie('rno', $rno, time() + 15 * 24 * 60 * 60);
                setcookie('pwd', $pwd, time() + 15 * 24 * 60 * 60);
            }
            header("Location: welcome.php");
            ob_end_flush(); // End output buffering after header redirect
            exit();
        } else {
            echo "<script>setTimeout(function() { alert('Roll No and Password are incorrect! Please go to the Registration.'); }, 100);</script>";
        }
    } else {
        // Alert the user if the email is not 'tmtbca@gmail.com'
        echo "<script>setTimeout(function() { alert('Incorrect email'); }, 100);</script>";
    }
}
?>


