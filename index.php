<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Online College Recruitment System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #4b6cb7, #182848);
      font-family: 'Poppins', sans-serif;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      color: #fff;
    }
    .header-title {
      font-size: 2.8rem;
      font-weight: bold;
      text-align: center;
      margin-bottom: 20px;
      text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
    }
    .lead-text {
      font-size: 1.2rem;
      margin-bottom: 40px;
      text-align: center;
      color: #d1d1d1;
    }
    .custom-card {
      background: rgba(255, 255, 255, 0.1);
      border: none;
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
      transition: transform 0.3s, box-shadow 0.3s;
      backdrop-filter: blur(10px);
    }
    .custom-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 12px 25px rgba(0, 0, 0, 0.5);
    }
    .card-icon {
      font-size: 3rem;
      margin-bottom: 15px;
      color: #fff;
    }
    .card-title {
      font-weight: bold;
      font-size: 1.5rem;
      margin-bottom: 15px;
      color: #fff;
    }
    .card-text {
      font-size: 1rem;
      color: #e0e0e0;
      margin-bottom: 25px;
    }
    .btn-custom {
      border-radius: 50px;
      padding: 10px 25px;
      font-size: 1rem;
      transition: background-color 0.3s, transform 0.3s;
    }
    .btn-coordinator {
      background-color: #ff9800;
      color: white;
    }
    .btn-coordinator:hover {
      background-color: #e68900;
      transform: scale(1.05);
    }
    .btn-company {
      background-color: #4caf50;
      color: white;
    }
    .btn-company:hover {
      background-color: #43a047;
      transform: scale(1.05);
    }
    .btn-principal {
      background-color: #2196f3;
      color: white;
    }
    .btn-principal:hover {
      background-color: #1e88e5;
      transform: scale(1.05);
    }
    .btn-student {
      background-color: #9c27b0;
      color: white;
    }
    .btn-student:hover {
      background-color: #8e24aa;
      transform: scale(1.05);
    }
    .footer-text {
      margin-top: 50px;
      font-size: 0.9rem;
      color: #ddd;
      text-align: center;
    }
    @media (max-width: 768px) {
      .header-title {
        font-size: 2.2rem;
      }
      .lead-text {
        font-size: 1rem;
      }
    }
  </style>
</head>
<body>
  <div class="container text-center">
    <h1 class="header-title">Welcome to Online College Recruitment System</h1>
    <p class="lead-text">Choose your login below and start managing or applying for opportunities!</p>
    <div class="row justify-content-center">
      <div class="col-md-6 mb-4">
        <div class="card custom-card">
          <div class="card-body">
            <div class="card-icon">
              <i class="fas fa-user-tie"></i>
            </div>
            <h5 class="card-title">Placement Coordinator Login</h5>
            <p class="card-text">Schedule interviews, manage placements, and oversee recruitment processes.</p>
            <a href="Placement Coordinator/index.php" class="btn btn-custom btn-coordinator">Login as Coordinator</a>
          </div>
        </div>
      </div>
      <div class="col-md-6 mb-4">
        <div class="card custom-card">
          <div class="card-body">
            <div class="card-icon">
              <i class="fas fa-building"></i>
            </div>
            <h5 class="card-title">Company Login</h5>
            <p class="card-text">Post job vacancies, manage applications, and oversee recruitment activities.</p>
            <a href="Company/index.php" class="btn btn-custom btn-company">Login as Company</a>
          </div>
        </div>
      </div>
      <div class="col-md-6 mb-4">
        <div class="card custom-card">
          <div class="card-body">
            <div class="card-icon">
              <i class="fas fa-chalkboard-teacher"></i>
            </div>
            <h5 class="card-title">Principal Login</h5>
            <p class="card-text">Manage student details, view reports, and handle academic data.</p>
            <a href="Principal/index.php" class="btn btn-custom btn-principal">Login as Principal</a>
          </div>
        </div>
      </div>
      <div class="col-md-6 mb-4">
        <div class="card custom-card">
          <div class="card-body">
            <div class="card-icon">
              <i class="fas fa-user-graduate"></i>
            </div>
            <h5 class="card-title">Student Login</h5>
            <p class="card-text">View job postings, apply for jobs, and track your application progress.</p>
            <a href="Student/index.php" class="btn btn-custom btn-student">Login as Student</a>
          </div>
        </div>
      </div>
    </div>
    <p class="footer-text">© 2024 Online College Recruitment System. All rights reserved.</p>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>