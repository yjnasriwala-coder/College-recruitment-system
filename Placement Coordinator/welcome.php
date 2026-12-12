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
    <title>Placement Coordinator</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts for Modern Typography -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
        /* Global Styles */
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh; /* Ensure body takes full viewport height */
            font-family: 'Roboto', Arial, sans-serif;
            background: linear-gradient(135deg, #f0f4f8, #d9e2ec);
            color: #333;
        }

        /* Header Styles (Unchanged) */
        header {
            background-color: #007bff; /* Header background color */
            display: flex; /* Use flexbox to align items */
            align-items: center; /* Center items vertically */
            justify-content: center; /* Center items horizontally */
            padding: 20px; /* Padding for better spacing */
            text-align: center; /* Center text */
        }

        /* Footer Styles (Unchanged) */
        footer {
            background-color: #343a40; /* Footer background color */
            margin-top: auto; /* Push the footer to the bottom */
            color: #fff;
        }

        /* Navbar Styles */
        .navbar {
            background-color: #004085; /* Darker Navbar background color */
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .navbar .nav-link {
            color: #ffffff; /* Navbar link color */
            transition: color 0.3s ease;
        }

        .navbar .nav-link:hover {
            color: #FFD700; /* Hover color for links */
        }

        .dropdown-item:hover {
            background-color: #495057; /* Dropdown item hover color */
            color: white; /* Ensure dropdown text color remains white on hover */
        }

        /* Logo Styles (Unchanged) */
        .logo {
            max-width: 100px; /* Adjust logo size */
            margin-right: 20px; 
        }

        /* Center Align Navbar Items (Unchanged) */
        .navbar-nav {
            margin-left: auto;
            margin-right: auto;
        }

        /* Main Content Styles */
        main {
            flex: 1;
            padding: 40px 0;
        }

        .admin-dashboard {
            padding: 30px 15px;
        }

        /* Welcome Section */
        .welcome-section {
            text-align: center;
            margin-bottom: 50px;
        }

        .welcome-section h2 {
            font-weight: 700;
            color: #007bff;
            margin-bottom: 15px;
        }

        .welcome-section p {
            font-size: 1.1rem;
            color: #555;
        }

        /* Statistics Cards */
        .stat-card {
            background-color: #ffffff;
            border: none;
            border-radius: 15px;
            padding: 30px 20px;
            text-align: center;
            box-shadow: 0 8px 16px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 12px 24px rgba(0,0,0,0.15);
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: #007bff;
            margin-bottom: 10px;
        }

        .stat-label {
            font-size: 1.2rem;
            color: #6c757d;
        }

        /* Admin Action Cards */
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 6px 12px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            background-color: #ffffff;
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 12px 24px rgba(0,0,0,0.15);
        }

        .card-body {
            padding: 30px 20px;
        }

        .card-icon {
            font-size: 3rem;
            color: #007bff;
            margin-bottom: 20px;
        }

        .card-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 15px;
            color: #333;
        }

        .card-text {
            font-size: 1rem;
            color: #6c757d;
            margin-bottom: 25px;
        }

        .btn-primary {
            background-color: #007bff;
            border: none;
            transition: background-color 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #0056b3;
        }

        .btn-secondary {
            background-color: #6c757d;
            border: none;
            transition: background-color 0.3s ease;
        }

        .btn-secondary:hover {
            background-color: #5a6268;
        }

        /* Responsive Adjustments */
        @media (max-width: 767.98px) {
            .navbar-nav {
                margin: 0;
            }
            .logo {
                margin-bottom: 10px;
            }
            header {
                flex-direction: column;
            }
            .stat-card {
                padding: 20px 15px;
            }
            .stat-number {
                font-size: 2rem;
            }
            .stat-label {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>
  <?php 
  require "header.php";
  ?>

    <!-- Main Content -->
    <main class="container my-5">
        <div class="admin-dashboard">
            <!-- Welcome Section -->
            <div class="row welcome-section">
                <div class="col-12">
                    <h2>Welcome to the Placement Coordinator Admin Panel</h2>
                    <p>Manage all aspects of placement activities efficiently and effectively.</p>
                </div>
            </div>

            <!-- Statistics Section -->
            <div class="row mb-5">
                <div class="col-md-4 mb-4">
                    <div class="stat-card">
                        <div class="stat-number">10</div>
                        <div class="stat-label">Active Companies</div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="stat-card">
                        <div class="stat-number">12</div>
                        <div class="stat-label">Registered Students</div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="stat-card">
                        <div class="stat-number">5</div>
                        <div class="stat-label">Upcoming Placements</div>
                    </div>
                </div>
            </div>

            <!-- Admin Actions -->
            <div class="row">
                <!-- Manage Companies -->
                <div class="col-md-4 mb-4">
                    <div class="card text-center h-100">
                        <div class="card-body">
                            <div class="card-icon">
                                <i class="fas fa-building"></i>
                            </div>
                            <h5 class="card-title">Manage Companies</h5>
                            <p class="card-text">Add, update, or remove company profiles and track their placement activities.</p>
                            <a href="addCompany.php" class="btn btn-primary">Go to Companies</a>
                        </div>
                    </div>
                </div>
                <!-- View Students -->
                <div class="col-md-4 mb-4">
                    <div class="card text-center h-100">
                        <div class="card-body">
                            <div class="card-icon">
                                <i class="fas fa-user-graduate"></i>
                            </div>
                            <h5 class="card-title">View Students</h5>
                            <p class="card-text">Access detailed information about registered students and their placement status.</p>
                            <a href="search_view_student.php" class="btn btn-primary">View Students</a>
                        </div>
                    </div>
                </div>
                <!-- Placement Statistics -->
                <div class="col-md-4 mb-4">
                    <div class="card text-center h-100">
                        <div class="card-body">
                            <div class="card-icon">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <h5 class="card-title">Placement Statistics</h5>
                            <p class="card-text">Analyze placement trends and generate comprehensive reports.</p>
                            <a href="#" class="btn btn-primary">View Statistics</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Additional Actions -->
            <div class="row">
                <!-- Search & View Companies -->
                <div class="col-md-4 mb-4">
                    <div class="card text-center h-100">
                        <div class="card-body">
                            <div class="card-icon">
                                <i class="fas fa-search"></i>
                            </div>
                            <h5 class="card-title">Search & View Companies</h5>
                            <p class="card-text">Find and review detailed information about partner companies.</p>
                            <a href="Company.php" class="btn btn-primary">Search Companies</a>
                        </div>
                    </div>
                </div>
                <!-- Principal Details -->
                <div class="col-md-4 mb-4">
                    <div class="card text-center h-100">
                        <div class="card-body">
                            <div class="card-icon">
                                <i class="fas fa-user-tie"></i>
                            </div>
                            <h5 class="card-title">Principal Details</h5>
                            <p class="card-text">View and manage principal contact information and profiles.</p>
                            <a href="principal.php" class="btn btn-primary">View Principals</a>
                        </div>
                    </div>
                </div>
                <!-- About & Contact -->
                <div class="col-md-4 mb-4">
                    <div class="card text-center h-100">
                        <div class="card-body">
                            <div class="card-icon">
                                <i class="fas fa-info-circle"></i>
                            </div>
                            <h5 class="card-title">About & Contact</h5>
                            <p class="card-text">Manage the 'About Us' and 'Contact Us' sections of the website.</p>
                            <a href="aboutus.php" class="btn btn-primary">Manage About Us</a>
                            <a href="contactUs.php" class="btn btn-secondary mt-2">Manage Contact Us</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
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
            <footer class="footer-custom">
    <div class="container">
        <p>&copy; 2024 CarrierCruze. All Rights Reserved.</p>
    </div>
</body>
</html>