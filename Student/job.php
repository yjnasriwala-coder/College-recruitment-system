<?php
ob_start();
session_start(); // Ensure session is started to access session variables

// Check if session for 'rno' is set
if (!isset($_SESSION['rno'])) {
    header("location:index.php");
    exit(); // Prevent further script execution
}

// Connect to the database
$link = mysqli_connect("localhost", "root", "", "db_clgrecruitment") or die("could not connect to database");

$op = '';  // Reset output variable before processing

// Check if a search query exists, otherwise load all companies
if (isset($_REQUEST['job_type']) && trim($_REQUEST['job_type']) != '') {
    // Sanitize the input to prevent SQL injection
    $job_type = mysqli_real_escape_string($link, trim($_REQUEST['job_type']));
    $_SESSION['job_type'] = $job_type;  // Set the session variable for job_type
    $q = "SELECT jimg,job_type,location,salary FROM job WHERE job_type LIKE '%$job_type%'";
} else {
    // Reset session variable if no search is made
    $_SESSION['job_type'] = '';  
    $q = "SELECT jimg,job_type,location,salary FROM job";  // Load all jobs if no search query is provided
}

// Run the query
$res = mysqli_query($link, $q);

// Check for results
if (mysqli_num_rows($res) > 0) {
    $op .= '<div style="display: flex; flex-wrap: wrap; justify-content: center; margin-top: 30px;">';

    // Loop through results and build the job listings
    while ($r = mysqli_fetch_array($res)) {
        // Pass the correct job_type from each job in the button link
        $op .= "<div style='width: 500px; height:550px;margin: 15px; padding: 15px; border: 1px solid #ddd;
                box-shadow: 0 0 20px rgba(0,0,0,0.1); border-radius: 15px; background-color: #fff;
                font-family: Arial, sans-serif;'>
                    <div style='text-align: center;'>
                        <img src='images/{$r['jimg']}' alt='{$r['job_type']}' width='300' height='300' 
                        style='border-radius: 50%;'>
                    </div>
                    <div style='margin-top: 15px;'>
                        <h3 style='text-align: center; font-size: 20px; color: #333;'>{$r['job_type']}</h3>
                        <p><strong>Location:</strong> {$r['location']}</p>
                        <p><strong>Salary:</strong> {$r['salary']}</p>
                    </div>
                    <div style='text-align: center; margin-bottom: 15px;'>
                        <a href='Apply_job.php?job_type={$r['job_type']}'><button type='submit'
                        style='padding: 12px 20px; font-size: 16px; color: #fff; background-color: #28a745;
                        border: none; border-radius: 5px; cursor: pointer; transition: background-color 0.3s;'>
                        Apply Now</button> </a>
                    </div>
                </div>";
    }
    $op .= '</div>';
} else {
    $op = "<div style='text-align: center; font-size: 22px; color: #d9534f; margin-top: 30px;'>No Data Found...</div>";
}

echo $op;
?>
