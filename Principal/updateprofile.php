<?php
ob_start();
session_start();
if (!isset($_SESSION['email'])) {
    header("location:index.php");
    exit(); // Prevent further script execution
}
require 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Principal Information</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: Arial, sans-serif;
        }

        .container {
            margin-top: 50px;
            max-width: 800px;
        }

        .card {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border: none;
            padding: 20px;
            background-color: #fff;
        }

        .card-header {
            background-color: #007bff;
            color: black;
            text-align: center;
            padding: 10px;
            font-size: 1.5rem;
            font-weight: bold;
            border-radius: 5px 5px 0 0;
        }

        .form-group label {
            font-weight: bold;
            color: #333;
        }

        .form-control {
            border-radius: 5px;
            transition: border-color 0.3s;
        }

        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
        }

        .btn-primary {
            background-color: #007bff;
            border: none;
            padding: 10px 20px;
            font-size: 1.2rem;
            transition: background-color 0.3s;
            width: 100%;
        }

        .btn-primary:hover {
            background-color: #0056b3;
        }

        .img-thumbnail {
            margin-top: 10px;
            width: 120px;
            height: 120px;
            object-fit: cover;
        }

    </style>
</head>
<body>
<?php require "header.php"; ?>
    <div class="container">
        <div class="card">
            <div class="card-header">
                Update Principal Information
            </div>
            <div class="card-body">
                <?php
                require 'db.php';

                $id = $_GET['id'];
                $q = "SELECT * FROM principal WHERE id='$id'";
                $res = mysqli_query($mysql, $q);
                $row = mysqli_fetch_array($res);

                if (!$row) {
                    die("Record not found.");
                }
                ?>

                <form method="post" action="update_action.php" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?php echo $row[0]; ?>">

                    <div class="form-group">
                        <label for="Pimg">Principal Image:</label>
                        <input type="file" class="form-control" id="Pimg" name="Pimg">
                        <img src="images/<?php echo $row[1]; ?>" alt="Current Image" class="img-thumbnail">
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="name">Principal Name:</label>
                            <input type="text" class="form-control" id="name" name="name" value="<?php echo $row[2]; ?>" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="email">Email:</label>
                            <input type="email" class="form-control" id="email" name="email" value="<?php echo $row[3]; ?>" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="design">Designation:</label>
                            <input type="text" class="form-control" id="design" name="design" value="<?php echo $row[4]; ?>" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="quali">Qualification:</label>
                            <input type="text" class="form-control" id="quali" name="quali" value="<?php echo $row[5]; ?>" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="expr">Experience:</label>
                        <input type="text" class="form-control" id="expr" name="expr" value="<?php echo $row[6]; ?>" required>
                    </div>

                    <button type="submit" class="btn btn-primary" name="update">Update Information</button>
                </form>
            </div>
        </div>
    </div>
    <br><br>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
<footer class="footer-custom">
    <div class="container">
        <p>&copy; 2024 CarrierCruze. All Rights Reserved.</p>
    </div>
</footer>
</html>
