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
$link = mysqli_connect("localhost", "root", "", "db_clgrecruitment") or die("Could not connect to database");

if (isset($_REQUEST['company_name'])) {
    $q = "SELECT * FROM companies WHERE company_name LIKE '%" . trim($_REQUEST["company_name"]) . "%'";
    $res = mysqli_query($link, $q);
    
    if (mysqli_num_rows($res) > 0) {
        $op = '<style>
                    table {
                        width: 100%; 
                        border-collapse: collapse; 
                        margin: 20px auto; /* Center the table */
                        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2); 
                        border-radius: 10px; /* Rounded corners */
                        overflow: hidden; /* Clip corners */
                    }
                    th, td {
                        padding: 15px; 
                        text-align: center; 
                        border: 1px solid #ddd; 
                    }
                    th {
                        background-color: indigo; 
                        color: white; 
                        font-weight: bold; /* Bold text */
                    }
                    td {
                        background-color: #f9f9f9; 
                        transition: background-color 0.3s; 
                    }
                    td:hover {
                        background-color: #e0e0e0; 
                    }
                    tr:nth-child(even) td {
                        background-color: #f2f2f2; /* Zebra striping for even rows */
                    }
                    tr:hover {
                        background-color: #d1e7ff; /* Highlight row on hover */
                    }
                    img {
                        border-radius: 5px; /* Rounded images */
                    }
                </style>
                <table>
                    <tr>
                        <th>Company ID</th>
                        <th>Cimg</th>
                        <th>Company Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Address</th>
                        
                    </tr>';
        
        while ($r = mysqli_fetch_array($res)) {
            $op .= "<tr>
                        <td>$r[0]</td>
                        <td><img src='images/$r[1]' width='100' height='100'></td>
                        <td>$r[2]</td>
                        <td>$r[3]</td>
                        <td>$r[4]</td>
                        <td>$r[5]</td>
                       
                        
                    </tr>";
        }
        $op .= "</table>";
    } else {
        $op = "No Data Found...";
    }
    echo $op;
}
?>
