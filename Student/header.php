<!-- Bootstrap CSS -->
<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">

<!-- Font Awesome for icons -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

<!-- jQuery and Bootstrap JS -->
<script src="jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<style>
    /* Global Styles */
    body {
        font-family: 'Roboto', sans-serif;
        background-color: #f8f9fa;
        display: flex;
        flex-direction: column;
        min-height: 100vh;
    }

    /* Header Styles */
    .header-custom {
        background-color: #343a40;
        color: #17a2b8;
        padding: 1rem 0;
        text-align: center;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    /* Flexbox container to align image and text closely */
    .header-custom .container {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* Adjust image and text */
    .header-logo {
        height: 100px;
        width: 200px;
        margin-right: 20px;
    }

    .header-text h5 {
        font-size: 2.3em;
        letter-spacing: 1px;
        margin: 0;
    }

    .header-text h4 {
        font-size: 1.3em;
        font-weight: 300;
        color: white;
        margin: 0;
    }

    /* Navbar Styles */
    .navbar-custom {
        background-color: #17a2b8;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        padding: 0.8rem 1.5rem;
    }

    .navbar .nav-link {
        font-size: 1.1em;
        color: white;
        margin: 0 15px;
        padding: 8px;
        transition: all 0.3s ease;
    }

    .navbar .nav-link:hover {
        background-color: #343a40;
        color: white;
        border-radius: 4px;
    }

    .navbar .dropdown-menu {
        background-color:white ;
        color: white;
        border-radius: 0;
    }

    .navbar .dropdown-item:hover {
        background-color: gray;
        color: white;
    }

    /* Remove background color and borders from the dropdown button */
    #adminDropdown {
        background-color: transparent;
        border: none;
        color: white;
        padding: 0;
        box-shadow: none;
    }

    /* Remove arrow from dropdown button */
    .dropdown-toggle::after {
        display: none !important;
    }

    /* Main Content */
    .main-content {
        flex-grow: 1;
        padding: 40px 20px;
        background-color: #ffffff;
        box-shadow: 1px 2px 5px rgba(0, 0, 0, 0.1);
    }

    .main-content h1 {
        font-size: 2.8rem;
        margin-bottom: 20px;
    }

    .main-content p {
        font-size: 1.2rem;
        color: #6c757d;
    }

    /* Footer Styles */
    .footer-custom {
        background-color: #343a40;
        padding: 1rem 0;
        color: white;
        text-align: center;
        margin-top: auto;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .navbar .nav-link {
            font-size: 1em;
        }

        .header-custom h5 {
            font-size: 2rem;
        }

        .header-custom h4 {
            font-size: 1.2rem;
        }

        .main-content h1 {
            font-size: 2rem;
        }
    }

    /* Style when dropdown link is clicked */
    .dropdown-item.active {
        background-color: gray !important;
        color: white !important;
    }

    .portal-dropdown {
        margin-right: 15px; /* Adjust this value for more or less space */
    }

    /* Ensure 'My Profile' dropdown has same white link styling */
    #profileDropdown {
        color: white; /* Ensure the 'My Profile' dropdown text is white */
    }

    #profileDropdown .dropdown-item {
        color: #343a40; /* Standard color for dropdown items */
    }

    #profileDropdown .dropdown-item:hover {
        background-color: gray;
        color: white; /* Standard hover effect */
    }

</style>
</head>
<body>

<header class="header-custom">
    <div class="container d-flex align-items-center">
        <img src="images/logo.png" alt="CarrierCruze Logo" class="header-logo">
        <div class="header-text">
            <h5>CarrierCruze</h5>
            <h4>Your Gateway to a Better Career</h4>
        </div>
    </div>
</header>

<!-- Sticky Navbar -->
<nav class="navbar navbar-expand-lg navbar-custom sticky-top">
    <div class="container d-flex align-items-center">
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarContent">
            <ul class="navbar-nav ml-auto d-flex align-items-center">
                <!-- Adjusted Navbar Items -->
<li class="nav-item dropdown">
    <div class="dropdown">
        <button class="btn dropdown-toggle portal-dropdown" type="button" id="adminDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <i class="fas fa-user-shield"></i> Portal
        </button>
        <div class="dropdown-menu" aria-labelledby="adminDropdown">
            <a class="dropdown-item" href="giveFeedback.php" id="profileLink">Give Feedback</a>
            <a class="dropdown-item" href="Change_Password.php" id="profileLink">Change Password</a>
            <a class="dropdown-item" href="Signout.php" id="logoutLink">Logout</a>
        </div>
    </div>
</li>
<li class="nav-item mr-5"> 
    <div class="dropdown">
        <button class="btn dropdown-toggle" type="button" id="profileDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <i class="fas fa-user"></i> My Profile
        </button>
        <div class="dropdown-menu" aria-labelledby="profileDropdown">
            <a class="dropdown-item" href="Update_Profile.php" id="profileLink">Update Profile</a>
            <a class="dropdown-item" href="Delete_Profile.php" id="logoutLink">Delete Profile</a>
        </div>
    </div>
</li>

                <li class="nav-item">
                    <a class="nav-link" href="welcome.php">
                        <i class="fas fa-home"></i> Home
                    </a>
                </li>
                <li class="nav-item ">
                    <a class="nav-link" href="View_Companies.php">
                        <i class="fas fa-building"></i> View Companies
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="Search_Job.php">
                        <i class="fas fa-search"></i> Search Job
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="Apply_Job.php">
                        <i class="fas fa-briefcase"></i> Apply Job
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="aboutus.php">
                        <i class="fas fa-info-circle"></i> About Us
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
