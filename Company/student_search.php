<?php 
ob_start();
session_start(); 
if (!isset($_SESSION['email'])) {
    header("location:index.php");
    exit();
}
?>
<?php
$link = mysqli_connect("localhost", "root", "", "db_clgrecruitment") or die("could not connect to database");
if (isset($_REQUEST['course'])) {
    $course = trim($_REQUEST['course']);
    $q = "SELECT * FROM student WHERE course LIKE '%" . $course . "%'";
    $res = mysqli_query($link, $q);
    if (mysqli_num_rows($res) > 0) {
        $op = '<table align=center cellspacing=5 cellpadding=5 border=5>
        <tr>
            <th>First Name</th>
            <th>Last Name</th>
            <th>DOB</th>
            <th>Contact No</th>
            <th>E-mail</th>
            <th>Course</th>
        </tr>';
        while ($r = mysqli_fetch_array($res)) {
            $op .= "<tr>
                    <td>{$r['fname']}</td>
                    <td>{$r['lname']}</td>
                    <td>{$r['dob']}</td>
                    <td>{$r['contactno']}</td>
                    <td>{$r['email']}</td>
                    <td>{$r['course']}</td>
                  </tr>";
        }
        $op .= "</table>";
        echo $op;
    } else {
        echo "No Data Found...";
    }
}
?>