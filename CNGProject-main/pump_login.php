<?php
session_start();
$con = mysqli_connect("localhost", "root", "", "cngdata");

if (!$con) {
    die("<script>alert('Database Connection Failed: " . mysqli_connect_error() . "');</script>");
}

if (isset($_POST['submit'])) {
  $mnumber = mysqli_real_escape_string($con, $_POST['mnumber']);
  $password = trim($_POST['password']); // Trim to remove unnecessary spaces

  $sql = "SELECT * FROM pumpregister WHERE mnumber = '$mnumber'";
  $result = mysqli_query($con, $sql);

  if ($result && mysqli_num_rows($result) > 0) {
      $row = mysqli_fetch_assoc($result);
      $stored_password = trim($row['password']); // Ensure no whitespace issues

      // Debugging: Print stored hash and entered password
      echo "Stored Hash: " . $stored_password . "<br>";
      echo "Entered Password: " . $password . "<br>";

      if (password_verify($password, $stored_password)) {
          $_SESSION['mnumber'] = $mnumber;
          $_SESSION['pumpname'] = $row['pumpname'];
          echo "<script>alert('Login Successful! Redirecting...'); window.location.href='dashboard.php';</script>";
          exit();
      } else {
          echo "<script>alert('❌ Incorrect Password!');</script>";
      }
  } else {
      echo "<script>alert('❌ Mobile Number not found!');</script>";
  }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ECOFUEL CONNECT - Pump Login</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #00a859; /* Main green color */
            --primary-dark: #008a4a; /* Darker green */
            --primary-light: rgba(0, 168, 89, 0.1);
            --secondary: #0056b3;
            --dark: #1a2b3c; /* Dark blue for headers */
            --light: #f8f9fa;
            --gray: #6c757d;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f7fa;
            color: var(--dark);
            line-height: 1.6;
        }
        
        .navbar {
            background-color: var(--dark);
            padding: 15px 0;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.8rem;
            color: white !important;
        }
        
        .navbar-brand span {
            color: var(--primary);
        }
        
        .nav-link {
            color: rgba(255, 255, 255, 0.85) !important;
            font-weight: 500;
            margin: 0 8px;
            padding: 8px 16px !important;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .nav-link:hover, .nav-link.active {
            color: white !important;
            background-color: rgba(255, 255, 255, 0.1);
        }
        
        .login-container {
            max-width: 500px;
            margin: 5rem auto;
            padding: 2.5rem;
            background-color: white;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }
        
        .login-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .login-header h2 {
            color: var(--dark);
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .login-header p {
            color: var(--gray);
        }
        
        .form-label {
            font-weight: 500;
            color: var(--dark);
        }
        
        .form-control {
            padding: 12px 15px;
            border-radius: 8px;
            border: 1px solid #e0e0e0;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(0, 168, 89, 0.2);
        }
        
        .login-btn {
            width: 100%;
            padding: 12px;
            background-color: var(--primary);
            border: none;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .login-btn:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 168, 89, 0.3);
        }
        
        .register-btn {
            width: 100%;
            padding: 12px;
            background-color: var(--dark);
            border: none;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            margin-top: 10px;
        }
        
        .register-btn:hover {
            background-color: #0d2438;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(26, 43, 60, 0.3);
        }
        
        .forgot-password {
            text-align: center;
            margin-top: 1.5rem;
        }
        
        .forgot-password a {
            color: var(--gray);
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .forgot-password a:hover {
            color: var(--primary);
            text-decoration: underline;
        }
        
        .footer {
            background-color: var(--dark);
            color: white;
            padding: 30px 0;
            text-align: center;
            margin-top: 50px;
        }
        
        .footer a {
            color: rgba(255, 255, 255, 0.7);
            transition: color 0.3s ease;
            text-decoration: none;
        }
        
        .footer a:hover {
            color: white;
            text-decoration: underline;
        }
        
        @media (max-width: 768px) {
            .login-container {
                margin: 3rem auto;
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">ECOFUEL <span>CONNECT</span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php"><i class="fas fa-home me-1"></i> Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="about_us.php"><i class="fas fa-info-circle me-1"></i> About Us</a></li>
                    <li class="nav-item"><a class="nav-link" href="search_cng.php"><i class="fas fa-search me-1"></i> Search Pump</a></li>
                    <li class="nav-item"><a class="nav-link active" href="pump_login.php"><i class="fas fa-gas-pump me-1"></i> Pump Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="admin_login.php"><i class="fas fa-user-shield me-1"></i> Admin Login</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Login Container -->
    <div class="container">
        <div class="login-container">
            <div class="login-header">
                <h2><i class="fas fa-gas-pump me-2"></i> Pump Login</h2>
                <p>Access your pump management dashboard</p>
            </div>
            
            <form method="POST" action="">
                <div class="mb-3">
                    <label for="mnumber" class="form-label">Mobile Number</label>
                    <input type="text" class="form-control" id="mnumber" name="mnumber" placeholder="Enter your registered mobile number" required>
                </div>
                
                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
                </div>
                
                <button type="submit" name="submit" class="btn btn-primary login-btn">
                    <i class="fas fa-sign-in-alt me-2"></i> Login
                </button>
                
                <a href="pump_register.php" class="btn btn-dark register-btn">
                    <i class="fas fa-user-plus me-2"></i> Register New Pump
                </a>
                
                <div class="forgot-password">
                    <a href="forgot_password.php">Forgot Password?</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; 2025 ECOFUEL CONNECT. All Rights Reserved.</p>
            <p class="mb-0">
                <a href="privacy_policy.php">Privacy Policy</a> | 
                <a href="terms_of_service.php">Terms of Service</a> | 
                <a href="contact_us.php">Contact Us</a>
            </p>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>