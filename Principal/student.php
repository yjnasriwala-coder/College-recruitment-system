<?php
$link = mysqli_connect("localhost", "root", "", "db_clgrecruitment") or die("could not connect to database");

if (isset($_REQUEST['id'])) {
    $q = "SELECT * FROM student WHERE sid LIKE '%" . trim($_REQUEST["id"]) . "%'";
    $res = mysqli_query($link, $q);

    if (mysqli_num_rows($res) > 0) {
        // Start of card container
        $op = '<div class="container my-5"><div class="row justify-content-center">'; 
        
        // Loop through each student and create a card
        while ($r = mysqli_fetch_array($res)) {
            $op .= "
            <div class='col-md-4 mb-4'> <!-- Column for bigger cards -->
                <div class='card h-100'> <!-- Full height card -->
                    <div class='card-body text-center'> <!-- Centering the content -->
                        <img src='images/{$r['img']}' class='img-square' alt='Student Image' style='width: 150px; height: 150px; object-fit: cover; border-radius: 10px;'> <!-- Square image with rounded corners -->
                        <h4 class='card-title mt-3'><b>{$r['fname']} {$r['lname']}</b></h4> <!-- Bigger title -->
                        <p class='card-text'><b>Student ID:</b> {$r['sid']}</p>
                        <p class='card-text'><b>Date of Birth:</b> {$r['dob']}</p>
                        <p class='card-text'><b>Contact Number:</b> {$r['contactno']}</p>
                        <p class='card-text'><b>Email:</b> {$r['email']}</p>
                        <p class='card-text'><b>Course:</b> {$r['course']}</p>
                        <p class='card-text'><b>Address:</b> {$r['address']}</p>
                    </div>
                </div>
            </div>
            ";
        }
        // End of card container
        $op .= "</div></div>"; 
        
        echo $op;
    } else {
        echo "No Data Found...";
    }
}
?>
