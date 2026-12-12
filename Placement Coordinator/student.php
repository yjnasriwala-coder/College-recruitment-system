<?php
$link = mysqli_connect("localhost", "root", "", "db_clgrecruitment") or die("could not connect to database");

if (isset($_REQUEST['id'])) {
    $q = "SELECT * FROM student WHERE sid LIKE '%" . trim($_REQUEST["id"]) . "%'";
    $res = mysqli_query($link, $q);

    if (mysqli_num_rows($res) > 0) {
        $op = '<table align="center" cellspacing="5" cellpadding="5" border="5">
            <tr>
                <th>Delete</th>
                <th>Student ID</th>
                <th>Roll No</th>  
                <th>Profile Photo</th>              
                <th>First Name</th>
                <th>Last Name</th>
                <th>DOB</th>
                <th>Contact No</th>
                <th>E-mail</th>
                <th>Course</th>
            </tr>';
        
        while ($r = mysqli_fetch_array($res)) {
            // Assuming the image path is stored in the 11th index of the result array
            $imagePath = 'images/' . $r[11]; // Adjust the path as necessary
            $op .= "<tr>
                        <td>
                            <a href='delete.php?sid=$r[0]'><img src='images/delete.jpg' height=50 width=50></a>
                        </td>
                        <td>$r[0]</td>
                        <td>$r[6]</td>
                        <td><img src='$imagePath' alt='Student Image' style='width:100px;height:auto;'/></td>
                        <td>$r[1]</td>
                        <td>$r[2]</td>
                        <td>$r[3]</td>
                        <td>$r[4]</td>
                        <td>$r[5]</td>
                        <td>$r[12]</td>
                    </tr>";
        }
        
        $op .= "</table>";
        echo $op;
    } else {
        echo "No Data Found...";
    }
}
?>