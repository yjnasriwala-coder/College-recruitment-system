<?php
ob_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Feedbacks</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts for Modern Typography -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f8f9fa;
            position: relative;
            min-height: 100vh;
            padding-bottom: 80px; /* Height of the footer */
        }

        .table-container {
            margin: 50px auto;
            max-width: 900px;
        }

        h1 {
            text-align: center;
            color: #007bff;
            margin-bottom: 30px;
            font-weight: 700;
        }

        table {
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            border-radius: 12px;
            overflow: hidden;
            width: 100%;
            margin-bottom: 30px;
            border-collapse: collapse;
        }

        thead {
            background-color: #007bff;
        }

        thead th {
            color: white;
            font-size: 18px;
            font-weight: 700;
            padding: 20px 15px;
            text-align: center;
            border-bottom: 3px solid #0056b3;
        }

        tbody tr {
            background-color: #ffffff;
        }

        tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        tbody td {
            text-align: center;
            padding: 15px;
            font-size: 16px;
            border-bottom: 1px solid #dddddd;
            vertical-align: middle;
        }

        tbody tr:hover {
            background-color: #e2e6ea;
            cursor: pointer;
            transition: background-color 0.3s ease-in-out;
        }

        .no-feedbacks {
            font-size: 20px;
            color: #ff0000;
            text-align: center;
            margin-top: 20px;
            font-weight: 600;
        }

        /* Pagination styles */
        .pagination {
            justify-content: center;
        }

        footer {
            text-align: center;
            padding: 10px 0;
            background-color: #f1f1f1;
            position: absolute;
            bottom: 0;
            width: 100%;
            font-size: 14px;
            color: #6c757d;
        }

        footer p {
            margin: 0;
        }

        @media (max-width: 768px) {
            .table-container {
                width: 100%;
                padding: 0 15px;
            }

            thead th, tbody td {
                font-size: 14px;
                padding: 12px;
            }
        }
    </style>
</head>
<body>

<?php
require "header.php";
require 'db.php';

// Pagination Logic
$limit = 3;  // Number of records to display per page
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$offset = ($page - 1) * $limit;

$query = "SELECT * FROM feedback LIMIT $limit OFFSET $offset";
$res = mysqli_query($mysql, $query) or die("Query Failed!" . mysqli_error($mysql));

// Count the total number of feedbacks for pagination
$total_query = "SELECT COUNT(*) FROM feedback";
$total_res = mysqli_query($mysql, $total_query);
$total_row = mysqli_fetch_array($total_res);
$total_feedbacks = $total_row[0];
$total_pages = ceil($total_feedbacks / $limit);
?>

<div class="table-container">
    <h1>Feedback Overview</h1>
    <?php
    if (mysqli_num_rows($res) > 0) {
        echo "<table class='table table-hover table-striped table-bordered'>";
        echo "<thead><tr>
                <th>Feedback Id</th>
                <th>Name</th>
                <th>Feedback</th>
            </tr></thead><tbody>";
        while ($row = mysqli_fetch_array($res)) {
            echo "<tr>
                    <td>{$row['fid']}</td>
                    <td>{$row['name']}</td>
                    <td>{$row['feedback']}</td>
                </tr>";
        }
        echo "</tbody></table>";
    } else {
        echo "<p class='no-feedbacks'>No feedbacks found!</p>";
    }
    ?>
</div>

<!-- Pagination Links -->
<nav>
    <ul class="pagination">
        <?php if ($page > 1): ?>
            <li class="page-item">
                <a class="page-link" href="?page=<?php echo $page - 1; ?>">Previous</a>
            </li>
        <?php endif; ?>
        
        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <li class="page-item <?php if ($i == $page) echo 'active'; ?>">
                <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
            </li>
        <?php endfor; ?>
        
        <?php if ($page < $total_pages): ?>
            <li class="page-item">
                <a class="page-link" href="?page=<?php echo $page + 1; ?>">Next</a>
            </li>
        <?php endif; ?>
    </ul>
</nav>

<footer class="footer-custom">
    <div class="container">
        <p>&copy; 2024 CarrierCruze. All Rights Reserved.</p>
    </div>
</footer>

</body>

<!-- Font Awesome for Icons -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
<!-- Bootstrap and Dependencies -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" 
        integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" 
        crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js" 
        integrity="sha384-pzjw8f+ua7Kw1T6bq1w2YkSxQ3zrVdR7qQk4e1mTZmIsRmFq5XJw0l0whvgfa57D" 
        crossorigin="anonymous"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js" 
        integrity="sha384-B0UglyR+Ly4p+1Taa31Qw4M8frUq1epILQWmfh9e+Q/rOXhL4YB9MRf/+CGg1p3N" 
        crossorigin="anonymous"></script>
</html>
