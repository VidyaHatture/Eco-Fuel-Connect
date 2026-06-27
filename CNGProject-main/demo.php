<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Pump Registration</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #e8e0d1;
      margin: 0;
      padding: 0;
    }
    .navbar {
      background-color: #800000;
    }
    .navbar-brand span {
      color: #4CAF50;
      font-weight: bold;
    }
    .navbar-nav .nav-link {
      color: white !important;
      margin-right: 15px;
      cursor: pointer;
      transition: background-color 0.3s ease, box-shadow 0.3s ease;
    }
    .navbar-nav .nav-link:hover {
      background-color: #4CAF50;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
      border-radius: 5px;
    }
    .navbar-toggler {
      cursor: pointer;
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
      background-color: #800000;
      color: white;
      text-align: center;
      padding: 15px;
      margin-top: 20px;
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
  <nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">ECOFUEL <span>CONNECT</span></a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="about_us.php">About Us</a></li>
          <li class="nav-item"><a class="nav-link" href="search_cng.php">Search Pump</a></li>
          <li class="nav-item"><a class="nav-link" href="pump_login.php">Pump Login</a></li>
          <li class="nav-item"><a class="nav-link" href="admin_login.php">Admin Login</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Registration Form -->
  <div class="registration-container">
    <h3 class="text-center mb-4">Pump Registration</h3>
    <form method="post" action="register_pump_action.php">
      <div class="mb-3">
        <label for="pumpName" class="form-label">Pump Name</label>
        <input type="text" class="form-control" id="pumpName" name="pname" placeholder="Enter pump name" required>
      </div>
      <div class="mb-3">
        <label for="address" class="form-label">Address</label>
        <textarea class="form-control" id="address" name="address" placeholder="Enter address" rows="3" required></textarea>
      </div>
      <div class="mb-3">
        <label for="state" class="form-label">Select State</label>
        <select class="form-select" id="state" name="state" required>
          <option value="">Select State</option>
          <option>Maharashtra</option>
          <option>Andhra Pradesh</option>
          <option>Arunachal Pradesh</option>
          <option>Delhi</option>
          <option>Bihar</option>
          <option>Gujarat</option>
        </select>
      </div>
      <div class="mb-3">
        <label for="city" class="form-label">Select City</label>
        <select class="form-select" id="city" name="city" required>
          <option value="">Select City</option>
          <option>Solapur</option>
          <option>Pandarpur</option>
          <option>Mumbai</option>
          <option>Delhi</option>
        </select>
      </div>
      <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" id="email" placeholder="Enter email" name="email" required>
      </div>
      <div class="mb-3">
        <label for="mnumber" class="form-label">Owner Mobile Number</label>
        <input type="text" class="form-control" id="mnumber" placeholder="Enter mobile number" name="mnumber" required>
      </div>
      <div class="mb-4">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control" id="password" placeholder="Create password" name="password" required>
      </div>
      <div class="text-center">
        <button type="submit" class="btn btn-register" name="submit">Register</button>
      </div>
    </form>
  </div>

  <!-- Footer -->
  <div class="footer">
    &copy; 2025 ECOFUEL CONNECT. All Rights Reserved.
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
