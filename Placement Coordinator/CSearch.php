<?php 
ob_start(); 
session_start(); // Ensure session is started to access session variables

// // Redirect if session variable 'rno' is not set
// if (!isset($_SESSION['rno'])) {
//     header("location:index.php");
//     exit(); // Prevent further script execution
// }

$link = mysqli_connect("localhost", "root", "", "db_clgrecruitment") or die("could not connect to database");

$op = '';  // Ensure $op is reset before processing

// Check if the search query exists; if not, load all companies
if (isset($_REQUEST['company_name']) && trim($_REQUEST['company_name']) != '') {
    // Safeguard to trim and sanitize the input
    $company_name = trim($_REQUEST['company_name']);
    
    // Save company name to session after ensuring it's set
    $_SESSION['company_name'] = $company_name;

    // Prepare the query with the user input
    $q = "SELECT * FROM companies WHERE company_name LIKE '%" . $company_name . "%'";
} else {
    // If no search term is provided, reset the session variable and load all companies
    $_SESSION['company_name'] = '';
    
    // Load all companies by default
    $q = "SELECT * FROM companies";
}

$res = mysqli_query($link, $q);

if (mysqli_num_rows($res) > 0) {
    $op .= '<div style="display: flex; flex-wrap: wrap; justify-content: center; margin-top: 30px;">';
    
    while ($r = mysqli_fetch_array($res)) {
        $email = $r[3]; // Assuming email is in the 4th column (index 3)
        $img = $r[1];    // Assuming image path is in the 2nd column (index 1)

        $op .= "<div style='width: 500px; margin: 15px; padding: 15px; border: 1px solid #ddd; box-shadow: 0 0 20px rgba(0,0,0,0.1); border-radius: 10px; background-color: #fff; font-family: Arial, sans-serif;'>
                    <div style='text-align: center;'>
                        <img src='images/{$img}' alt='{$r[2]}' width='300' height='300' style='border-radius: 10px;'>
                    </div>
                    <div style='margin-top: 15px;'>
                        <h3 style='text-align: center; font-size: 20px; color: #333;'>{$r[2]}</h3>
                        <p style='text-align: center;'><strong>Email:</strong> {$email}</p>
                        <p style='text-align: center;'><strong>Phone:</strong> {$r[4]}</p>
                        <p style='text-align: center;'><strong>Address:</strong> {$r[5]}</p>
                    </div>
                </div>";
    }
    
    $op .= '</div>';
} else {
    $op = "<div style='text-align: center; font-size: 22px; color: #d9534f; margin-top: 30px;'>No Data Found...</div>";
}

echo $op;
?>