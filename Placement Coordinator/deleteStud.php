<?php
ob_start();
session_start();
if (!isset($_SESSION['email'])) {
    header("location:index.php");
    exit(); // Prevent further script execution
}
require 'db.php';
?>
<?php
ob_start();
if(isset($_GET['sid'])){
    require 'db.php';
    $sid=$_GET['sid'];
    $q="delete from student where sid='$sid'";
    if(mysqli_query($mysql,$q))
        header("location:search_view_student.php");
    else
        die("Deletion failed!!!".mysqli_error($mysql));
}
?>