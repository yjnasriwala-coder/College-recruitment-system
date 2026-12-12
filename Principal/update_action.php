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
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $Pimg = $_FILES['Pimg']; // Get the uploaded file
    $name = $_POST['name'];
    $email = $_POST['email'];
    $design = $_POST['design'];
    $quali = $_POST['quali'];
    $expr = $_POST['expr'];

    require 'db.php';

    // Check if a new image is uploaded
    if ($Pimg['error'] === UPLOAD_ERR_OK) {
        // Move the uploaded file to the images directory
        if (move_uploaded_file($Pimg["tmp_name"], "images/" . $Pimg["name"])) {
            // Prepare the SQL query with the new image filename
            $q = "UPDATE principal SET Pimg='" . $Pimg["name"] . "', name='$name', email='$email', design='$design', quali='$quali', expr='$expr' WHERE id='$id'";
        } else {
            die("Error uploading the image.");
        }
    } else {
        // If no new image is uploaded, keep the existing image
        $q = "UPDATE principal SET name='$name', email='$email', design='$design', quali='$quali', expr='$expr' WHERE id='$id'";
    }

    // Execute the query
    if (mysqli_query($mysql, $q)) {
        header("Location: principal.php?umsg=Edit Record Successfully!!!");
        exit();
    } else {
        die("Updation failed: " . mysqli_error($mysql));
    }
} else {
    echo "No update request received.";
}
?>
