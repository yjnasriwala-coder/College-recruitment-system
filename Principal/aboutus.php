

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Website</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh; /* Ensure body takes full viewport height */
            font-family: Arial, sans-serif;
        }

        header {
            background-color: #007bff; /* Header background color */
            display: flex; /* Use flexbox to align items */
            align-items: center; /* Center items vertically */
            justify-content: center; /* Center items horizontally */
            padding: 20px; /* Padding for better spacing */
            text-align: center; /* Center text */
        }

        footer {
            background-color: #343a40; /* Footer background color */
            margin-top: auto; /* Push the footer to the bottom */
        }

        /* Navbar Styles */
        .navbar {
            background-color: darkblue; /* Navbar background color */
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

        /* Image Styles */
        .img-container {
            margin-top: 20px;
        }

        .img-container img {
            max-width: 100%;
            height: auto;
            border-radius: 10px;
            margin: 10px; /* Added margin for spacing */
        }

        /* Logo Styles */
        .logo {
            max-width: 100px; /* Adjust logo size */
            margin-right: 20px; 
        }

        /* Center Align Navbar Items */
        .navbar-nav {
            margin-left: auto;
            margin-right: auto;
        }
    </style>
</head>
<body>
  <?php
  require "header.php";
  ?>

    <!-- Main Content -->
    <main class="container my-5">
        
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - CarrierCruze</title>
    <link href="style.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* About Section with overlay effect */
        .about-section {
            background-image: url('images/about-bg.jpg');
            background-size: cover;
            background-position: center;
            padding: 60px 0; /* Reduced padding */
            position: relative;
            color: white;
            text-align: center;
        }

        .about-section::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6); /* Dark overlay */
            z-index: 1;
        }

        .about-section h1, .about-section p {
            position: relative;
            z-index: 2;
        }

        .about-section h1 {
            font-size: 2.5rem; /* Smaller font size */
            font-weight: bold;
            margin-bottom: 15px; /* Reduced margin */
        }

        .about-section p {
            font-size: 1rem; /* Slightly smaller font */
            max-width: 700px;
            margin: 15px auto; /* Reduced margin */
            line-height: 1.8;
        }

        /* About Content */
        .about-content {
            padding: 50px 0;
            background-color: #f0f0f0;
        }

        .about-content h2 {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 30px;
            text-align: center;
            color: #333;
        }

        .about-content p {
            font-size: 1.1rem;
            color: #555;
            text-align: justify;
            max-width: 800px;
            margin: 0 auto 50px auto;
        }

        /* About Cards */
        .about-cards {
            display: flex;
            justify-content: space-around;
            gap: 20px;
            flex-wrap: wrap;
        }

        .about-cards .card {
            width: 30%;
            padding: 20px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .about-cards .card:hover {
            transform: translateY(-10px);
        }

        .about-cards .card h3 {
            font-size: 1.5rem;
            color: #333;
            margin-bottom: 10px;
        }

        .about-cards .card p {
            color: #777;
            line-height: 1.6;
        }

        @media (max-width: 768px) {
            .about-cards {
                flex-direction: column;
                align-items: center;
            }

            .about-cards .card {
                width: 80%;
                margin-bottom: 20px;
            }
        }

    </style>
</head>
<body>
    <!-- About Section with overlay effect -->
    <section class="about-section">
        <h1>About CarrierCruze</h1>
        <p>Your Gateway to a Better Career through our Online College Recruitment System. We bridge the gap between students and their future employers.</p>
    </section>

    <!-- About Content -->
    <div class="container about-content">
        <h2>Our Mission</h2>
        <p>CarrierCruze is dedicated to simplifying the recruitment process for both students and companies. Our platform connects college students with leading recruiters, helping students find the perfect career opportunities while enabling companies to discover top talent from across the country.</p>
        
        <!-- About Cards Section -->
        <div class="about-cards">
            <!-- Card for Students -->
            <div class="card">
                <h3>For Students</h3>
                <p>Our platform helps students create professional profiles, search for jobs, and apply for positions seamlessly. With CarrierCruze, your dream job is just a few clicks away.</p>
            </div>

            <!-- Card for Companies -->
            <div class="card">
                <h3>For Companies</h3>
                <p>We enable companies to post job vacancies and access a pool of talented candidates, making recruitment faster and more efficient than ever before.</p>
            </div>

            <!-- Card for Colleges -->
            <div class="card">
                <h3>For Colleges</h3>
                <p>Colleges can manage their student profiles and ensure that their students are ready to enter the workforce with top-tier job opportunities.</p>
            </div>
        </div>
    </div>
</body>
</html>
    </main>

    <footer class="footer-custom">
    <div class="container">
        <p>&copy; 2024 CarrierCruze. All Rights Reserved.</p>
    </div>
</footer>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>




