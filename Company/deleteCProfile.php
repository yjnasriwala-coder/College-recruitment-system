<?php 
ob_start();
session_start(); 
require 'db.php';
require 'header.php'; 

if (!isset($_SESSION['email'])) {
    header("location:index.php");
    exit(); 
} else {
    $email = $_SESSION['email'];
    $q = "DELETE FROM companies WHERE email='$email'"; // Use $rno instead of $email

    // Execute the query
    if (mysqli_query($mysql, $q)) {
        header("location:index.php");
        session_destroy();
        exit();
    } else {
        // Display an error message if the query fails
        die("<h2><center>Delete Query Failed</center></h2>" . mysqli_error($mysql));
    }
}
?>
