<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ECOFUEL CONNECT | CNG Station Locator</title>
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <!-- Animate.css -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
  <style>
    :root {
      --primary: #00a859;
      --primary-light: rgba(0, 168, 89, 0.1);
      --secondary: #0056b3;
      --secondary-light: rgba(0, 86, 179, 0.1);
      --dark: #1a2b3c;
      --light: #f8f9fa;
      --accent: #ff6b35;
      --gray: #6c757d;
    }
    
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f5f7fa;
      color: var(--dark);
      line-height: 1.6;
      scroll-behavior: smooth;
    }
    
    .navbar {
      background-color: var(--dark);
      padding: 15px 0;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      transition: all 0.3s ease;
    }
    .navbar.scrolled {
      padding: 10px 0;
      background-color: rgba(26, 43, 60, 0.95);
      backdrop-filter: blur(10px);
    }
    
    .navbar-brand {
      font-weight: 700;
      font-size: 1.8rem;
      color: white !important;
      transition: all 0.3s ease;
    }
    
    .navbar-brand:hover {
      transform: scale(1.03);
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
      position: relative;
    }
    
    .nav-link:hover, .nav-link.active {
      color: white !important;
      background-color: rgba(255, 255, 255, 0.1);
      transform: translateY(-2px);
    }
    
    .nav-link::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 50%;
      width: 0;
      height: 2px;
      background-color: var(--primary);
      transition: all 0.3s ease;
      transform: translateX(-50%);
    }
    
    .nav-link:hover::after, .nav-link.active::after {
      width: 70%;
    }
    
    .registration-container {
      max-width: 800px;
      margin: 60px auto;
      background-color: #ffffff;
      padding: 40px;
      border-radius: 15px;
      box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    }
    .form-label {
      font-weight: 500;
    }
    .form-control {
      border-radius: 8px;
      height: 45px;
    }
    textarea.form-control {
      height: auto;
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

    .btn-register {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .btn-register:hover {
            background-color: #45a049;
        }
  </style>
</head>
<body>
    <!-- Navbar -->
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
      <a class="navbar-brand" href="index.php">ECOFUEL <span>CONNECT</span></a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link active" href="index.php"><i class="fas fa-home me-1"></i> Home</a></li>
          <li class="nav-item"><a class="nav-link" href="about_us.php"><i class="fas fa-info-circle me-1"></i> About Us</a></li>
          <li class="nav-item"><a class="nav-link" href="search_cng.php"><i class="fas fa-search me-1"></i> Search Pump</a></li>
          <li class="nav-item"><a class="nav-link" href="pump_login.php"><i class="fas fa-gas-pump me-1"></i> Pump Login</a></li>
          <li class="nav-item"><a class="nav-link" href="admin_login.php"><i class="fas fa-user-shield me-1"></i> Admin Login</a></li>
        </ul>
      </div>
    </div>
  </nav>
  <div class="registration-container">
    <h3 class="text-center mb-4">Pump Registration</h3>
    <form action="registration.php" method="post">
      <div class="mb-3">
        <label for="pumpName" class="form-label">Pump Name</label>
        <input type="text" class="form-control" id="pumpName" name="pname" placeholder="Enter pump name">
      </div>
      <div class="mb-3">
        <label for="address" class="form-label">Address</label>
        <textarea class="form-control" id="address" name="address" placeholder="Enter address" rows="3"></textarea>
      </div>
      <div class="mb-3">
        <label for="state" class="form-label">Select State</label>
        <select class="form-select" id="state" name="state">
          <option selected>Maharashtra</option>
          <option>Andhra Pradesh</option>
          <option>Arunachal Pradesh</option>
          <option>Assam</option>
          <option>Bihar</option>
          <option>Chhattisgarh</option>
          <option>Goa</option>
          <option>Gujarat</option>
          <option>Haryana</option>
          <option>Himachal Pradesh</option>
          <option>Jharkhand</option>
          <option>Karnataka</option>
          <option>Kerala</option>
          <option>Madhya Pradesh</option>
          <option>Maharashtra</option>
          <option>Manipur</option>
          <option>Meghalaya</option>
          <option>Mizoram</option>
          <option>Nagaland</option>
          <option>Odisha</option>
          <option>Punjab</option>
          <option>Rajasthan</option>
          <option>Sikkim</option>
          <option>Tamil Nadu</option>
          <option>Telangana</option>
          <option>Tripura</option>
          <option>Uttar Pradesh</option>
          <option>Uttarakhand</option>
          <option>West Bengal</option>
          <option>Andaman and Nicobar Islands</option>
          <option>Chandigarh</option>
          <option>Dadra and Nagar Haveli and Daman and Diu</option>
          <option>Delhi</option>
          <option>Lakshadweep</option>
          <option>Puducherry</option>
        </select>
      </div>
      <div class="mb-3">
        <label for="city" class="form-label">Select City</label>
        <select class="form-select" id="city" name="city">
          <option selected>Select City</option>
          <option>Solapur</option>
          <option>Mumbai</option>
          <option>Delhi</option>
          <option>Bangalore</option>
          <option>Hyderabad</option>
          <option>Ahmedabad</option>
          <option>Chennai</option>
          <option>Kolkata</option>
          <option>Pune</option>
          <option>Jaipur</option>
          <option>Lucknow</option>
          <option>Surat</option>
          <option>Bhopal</option>
          <option>Patna</option>
          <option>Indore</option>
          <option>Chandigarh</option>
          <option>Nagpur</option>
          <option>Kanpur</option>
          <option>Thiruvananthapuram</option>
          <option>Ranchi</option>
          <option>Guwahati</option>
          <option>Jodhpur</option>
          <option>Raipur</option>
          <option>Dehradun</option>
          <option>Amritsar</option>
          <option>Vijayawada</option>
        </select>
      </div>
      <div class="mb-3">
        <label for="ownerMobile" class="form-label">Owner Mobile Number</label>
        <input type="text" class="form-control" id="ownerMobile" placeholder="Enter mobile number" name="mnumber">
      </div>
      <div class="mb-3">
        <label for="email" class="form-label">Email (Optional)</label>
        <input type="email" class="form-control" id="email" placeholder="Enter email address" name="email">
      </div>
      <div class="mb-4">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control" id="password" placeholder="Create password" name="password">
      </div>
      <div class="text-center">
        <button type="submit" class="btn btn-register" name="submit">Register</button>
      </div>
    </form>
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