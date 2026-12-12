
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

    .header-custom .container {
        display: flex;
        align-items: center;
        justify-content: center;
    }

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

    .navbar-nav {
        display: flex; /* Ensure all links are on a single line */
        justify-content: space-between;
        flex-wrap: nowrap; /* Prevent wrapping */
        width: 100%;
    }

    .navbar .nav-link, .dropdown-item {
        font-size: 1.1em;
        color: white;
        background-color: #17a2b8;
        padding: 8px;
        transition: all 0.3s ease;
        border-radius: 4px;
        margin-right: 15px; /* Adjust spacing between links */
    }

    .navbar .nav-link:hover, .dropdown-item:hover {
        background-color: #343a40;
        color: white;
    }

    .navbar .dropdown-menu {
        background-color: #17a2b8;
        border-radius: 0;
        padding: 0;
    }

    .navbar .dropdown-item {
        padding: 8px 15px;
    }

    /* Remove background color and borders from the dropdown button */
    #adminDropdown, #profileDropdown {
        background-color: transparent;
        border: none;
        color: white;
        padding: 0;
        box-shadow: none;
    }

    /* Dropdown hover behavior */
    .dropdown-toggle:hover {
        background-color: #343a40;
        color: white;
    }

    /* Remove arrow from dropdown button */
    .dropdown-toggle::after {
        display: none !important;
    }

    /* Ensure the dropdown menu displays correctly */
    .dropdown-menu {
        display: none;
    }

    .dropdown:hover .dropdown-menu {
        display: block;
        background-color: #17a2b8;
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
        background-color: #343a40 !important;
        color: white !important;
    }
</style>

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
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav d-flex align-items-center">

                <!-- Admin Dropdown -->
                <li class="nav-item dropdown mr-4">
                    <button class="btn dropdown-toggle" id="adminDropdown" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-user-shield"></i> Portal
                    </button>
                    <div class="dropdown-menu" aria-labelledby="adminDropdown">
                        <a class="dropdown-item" href="giveFeedback.php">Give Feedback</a>
                        <a class="dropdown-item" href="changePwd.php">Change Password</a>
                        <a class="dropdown-item" href="logOut.php">Logout</a>
                    </div>
                </li>

                <!-- Profile Dropdown -->
                <li class="nav-item dropdown mr-4">
                    <button class="btn dropdown-toggle" id="profileDropdown" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-user"></i> Profile
                    </button>
                    <div class="dropdown-menu" aria-labelledby="profileDropdown">
                        <a class="dropdown-item" href="company.php">Update Company</a>
                        <a class="dropdown-item" href="deleteCProfile.php">Delete Company</a>
                    </div>
                </li>

                <!-- Other Links -->
                <li class="nav-item">
                    <a class="nav-link" href="welcome.php">
                        <i class="fas fa-home"></i> Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="vacancy.php">
                        <i class="fas fa-building"></i> Post Job
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="searchStud.php">
                        <i class="fas fa-search"></i> Search Students
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="view_placement.php">
                        <i class="fas fa-circle"></i> View Placement 
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="aboutUs.php">
                        <i class="fas fa-info-circle"></i> About Us
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="contactUs.php">
                        <i class="fas fa-address-book"></i> Contact Us
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
