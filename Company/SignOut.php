<?php
ob_start();
session_start();
if (!isset($_SESSION['email'])) {
    header("location:index.php");
    exit(); // Prevent further script execution
}
session_destroy();
header("location:index.php");
?>