
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Website - CarrierCruze</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            font-family: Arial, sans-serif;
        }

        header {
            background-color: #007bff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            text-align: center;
        }

        footer {
            background-color: #343a40;
            margin-top: auto;
        }

        .navbar {
            background-color: darkblue; /* Ensure this is dark blue */
        }

        .navbar .nav-link {
            color: white; /* Navbar link color */
        }

        .navbar .nav-link:hover {
            color: #FFD700; /* Hover color for links */
        }

        .dropdown-item:hover {
            background-color: #495057; /* Dropdown item hover color */
            color: white; /* Ensure dropdown text color remains white on hover */
        }

       

        .card {
            background: whitesmoke;
            padding: 20px;
            margin: 10px 0;
            border-radius: 8px;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
        }

        .card h2 {
            margin-top: 0;
            color: #333;
        }

        .card p {
            font-size: 16px;
            color: #555;
            margin: 5px 0;
        }

        .card .icon {
            font-size: 24px;
            color: #007bff;
            margin-right: 10px;
        }

        .logo {
            max-width: 100px;
            margin-right: 20px; 
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="bg-dark text-white">
        <img src="images/logo.png" alt="Logo" class="logo" height="90">
        <div>
            <h1 class="text-white mb-2">CARRIERCRUZE</h1>
            <h5 class="text-light">Cruizing Towards Success...</h5>
        </div>
    </header>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link" href="addCompany.php">Add Company</a></li>
                    <li class="nav-item"><a class="nav-link" href="search_view_student.php">View Student</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Placement Details</a></li>
                    <li class="nav-item"><a class="nav-link" href="Company.php">Search & View Company</a></li>
                    <li class="nav-item"><a class="nav-link" href="principal.php">View Principal Detail</a></li>
                    <li class="nav-item"><a class="nav-link" href="aboutus.php">About Us</a></li>
                    <li class="nav-item"><a class="nav-link" href="contactUs.php">Contact Us</a></li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="adminDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <img src="images/admin.png" alt="admin" style="height:40px;width:40px">
                        </a>
                        <div class="dropdown-menu" aria-labelledby="adminDropdown">
                            <a class="dropdown-item" href="changePassword.php">Change Password</a>
                            <a class="dropdown-item" href="Signout.php">Sign out</a>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    
    <!-- Main Content -->
    <main class="container my-5">
        <h1>Contact Us</h1>
        <div class="card">
            <h2>Email</h2>
            <p><span class="icon">✉️</span>carriercruze@gmail.com</p>
        </div>
        <div class="card">
            <h2>Mobile</h2>
            <p><span class="icon">📞</span> +91 7865456789</p>
        </div>
        <div class="card">
            <h2>Address</h2>
            <p><span class="icon">🏠</span>A1 Ratnadeep Chambers, Ring Rd, above 24 Carat Sweet Near Mandarwaja, Surat, Gujarat 395002 </p>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-3">
        <p>© 2024 Carriercruze. All rights reserved.</p>
    </footer>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
