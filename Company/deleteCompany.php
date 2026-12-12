<?php 
ob_start();
session_start(); 

if (!isset($_SESSION['email'])) {
    header("location:index.php");
    exit();
}

if (isset($_GET['vacancy_id'])) {
    require 'db.php';
    $vacancy_id = $_GET['vacancy_id'];

    // Query to delete the record from the vacancy table
    $q = "DELETE FROM vacancy WHERE vacancy_id='$vacancy_id'";
    
    if (mysqli_query($mysql, $q)) {
        header("location:vacancy.php");
    } else {
        die("Deletion failed! " . mysqli_error($mysql));
    }
}
?>
