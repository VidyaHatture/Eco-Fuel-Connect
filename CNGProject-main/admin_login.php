<?php
session_start();

// Security headers
header("X-Frame-Options: DENY");
header("X-Content-Type-Options: nosniff");
header("Referrer-Policy: strict-origin-when-cross-origin");

// CSRF token generation
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Handle form submission
$loginError = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate CSRF token
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("Invalid CSRF token");
    }

    // Dummy credentials (replace with DB later)
    $valid_username = 'admin';
    $valid_password = 'password123'; // In production, always hash passwords

    $username = trim($_POST['admin_username'] ?? '');
    $password = trim($_POST['admin_password'] ?? '');

    if ($username === $valid_username && $password === $valid_password) {
        $_SESSION['admin_logged_in'] = true;
        header('Location: admin_dashboard.php');
        exit;
    } else {
        $loginError = true;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Login - EcoFuel Connect</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --primary: #0c2239;
      --secondary: #00cc66;
      --text: #333;
      --light: #f4f4f4;
      --white: #ffffff;
      --error: #e63946;
      --shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
      --transition: all 0.3s ease;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background-color: var(--light);
      color: var(--text);
      line-height: 1.6;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    header {
      background-color: var(--primary);
      color: var(--white);
      padding: 1.5rem 2rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: sticky;
      top: 0;
      z-index: 100;
      box-shadow: var(--shadow);
    }

    .logo {
      font-size: 2rem;
      font-weight: 700;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    .logo span {
      color: var(--secondary);
    }

    nav ul {
      display: flex;
      gap: 2rem;
      list-style: none;
    }

    nav a {
      color: var(--white);
      text-decoration: none;
      font-size: 1.1rem;
      font-weight: 500;
      display: flex;
      align-items: center;
      gap: 0.5rem;
      transition: var(--transition);
      padding: 0.5rem 0;
      position: relative;
    }

    nav a:hover,
    nav a.active {
      color: var(--secondary);
    }

    nav a.active::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 100%;
      height: 2px;
      background-color: var(--secondary);
    }

    .hamburger {
      display: none;
      cursor: pointer;
      font-size: 1.5rem;
    }

    .hero-section {
      background: linear-gradient(135deg, var(--primary), #004080);
      color: var(--white);
      text-align: center;
      padding: 5rem 2rem;
      position: relative;
    }

    .hero-section h1 {
      font-size: 2.5rem;
      margin-bottom: 1rem;
      position: relative;
      z-index: 1;
    }

    .hero-section p {
      font-size: 1.2rem;
      opacity: 0.9;
      position: relative;
      z-index: 1;
      max-width: 600px;
      margin: 0 auto;
    }

    .login-container {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 2rem;
    }

    .login-form {
      background: var(--white);
      width: 100%;
      max-width: 450px;
      padding: 2.5rem;
      border-radius: 12px;
      box-shadow: var(--shadow);
      transform: translateY(-50px);
      position: relative;
      z-index: 10;
    }

    .form-group {
      margin-bottom: 1.5rem;
    }

    .form-group label {
      display: block;
      margin-bottom: 0.5rem;
      font-weight: 500;
    }

    .form-control {
      width: 100%;
      padding: 0.8rem 1rem;
      border: 1px solid #ddd;
      border-radius: 8px;
      font-size: 1rem;
      transition: var(--transition);
    }

    .form-control:focus {
      border-color: var(--secondary);
      outline: none;
      box-shadow: 0 0 0 3px rgba(0, 204, 102, 0.2);
    }

    .btn {
      width: 100%;
      padding: 0.8rem;
      background-color: var(--secondary);
      color: var(--white);
      border: none;
      border-radius: 8px;
      font-size: 1rem;
      font-weight: 500;
      cursor: pointer;
      transition: var(--transition);
      position: relative;
    }

    .btn:hover {
      background-color: #00b359;
    }

    .btn.loading {
      pointer-events: none;
      opacity: 0.7;
    }

    .btn.loading::after {
      content: '';
      width: 16px;
      height: 16px;
      border: 3px solid #fff;
      border-top: 3px solid transparent;
      border-radius: 50%;
      position: absolute;
      right: 1rem;
      top: 50%;
      transform: translateY(-50%);
      animation: spin 1s linear infinite;
    }

    @keyframes spin {
      to {
        transform: translateY(-50%) rotate(360deg);
      }
    }

    .alert {
      padding: 0.8rem;
      margin-bottom: 1.5rem;
      border-radius: 8px;
      font-size: 0.9rem;
    }

    .alert-danger {
      background-color: #f8d7da;
      color: var(--error);
      border: 1px solid #f5c6cb;
    }

    footer {
      background-color: var(--primary);
      color: var(--white);
      text-align: center;
      padding: 1.5rem;
      margin-top: auto;
    }

    @media (max-width: 768px) {
      header {
        padding: 1rem;
        flex-direction: column;
        align-items: flex-start;
      }

      .logo {
        margin-bottom: 1rem;
      }

      nav {
        width: 100%;
      }

      nav ul {
        flex-direction: column;
        gap: 0;
        display: none;
        width: 100%;
      }

      nav ul.show {
        display: flex;
      }

      nav a {
        padding: 0.8rem 0;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
      }

      .hamburger {
        display: block;
        position: absolute;
        top: 1.5rem;
        right: 1rem;
      }

      .hero-section {
        padding: 3rem 1rem;
      }

      .hero-section h1 {
        font-size: 2rem;
      }

      .login-form {
        padding: 1.5rem;
      }
    }
  </style>
</head>
<body>

<header>
  <div class="logo">
    <i class="fas fa-leaf"></i>
    <span>ECO</span>FUEL CONNECT
  </div>
  <nav>
    <div class="hamburger" id="hamburger">
      <i class="fas fa-bars"></i>
    </div>
    <ul id="nav-menu">
      <li><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
      <li><a href="about_us.php"><i class="fas fa-info-circle"></i> About Us</a></li>
      <li><a href="search_cng.php"><i class="fas fa-search-location"></i> Search Pump</a></li>
      <li><a href="pump_login.php"><i class="fas fa-gas-pump"></i> Pump Login</a></li>
      <li><a href="admin_login.php" class="active"><i class="fas fa-user-shield"></i> Admin Login</a></li>
    </ul>
  </nav>
</header>

<section class="hero-section">
  <h1>Admin Portal</h1>
  <p>Secure access to system administration functions</p>
</section>

<div class="login-container">
  <div class="login-form">
    <?php if ($loginError): ?>
      <div class="alert alert-danger">
        <i class="fas fa-exclamation-circle"></i> Invalid username or password
      </div>
    <?php endif; ?>
    <form action="" method="POST" autocomplete="off" id="loginForm">
      <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
      <div class="form-group">
        <label for="admin_username">Username</label>
        <input type="text" id="admin_username" name="admin_username" class="form-control" placeholder="Enter admin username" required>
      </div>
      <div class="form-group">
        <label for="admin_password">Password</label>
        <input type="password" id="admin_password" name="admin_password" class="form-control" placeholder="Enter password" required>
      </div>
      <button type="submit" class="btn" id="loginBtn">
        <i class="fas fa-sign-in-alt"></i> Login
      </button>
    </form>
  </div>
</div>

<footer>
  &copy; <?php echo date('Y'); ?> EcoFuel Connect. All rights reserved.
</footer>

<script>
  // Mobile menu toggle
  const hamburger = document.getElementById('hamburger');
  const navMenu = document.getElementById('nav-menu');
  hamburger.addEventListener('click', () => {
    navMenu.classList.toggle('show');
  });

  // Focus username on load
  document.getElementById('admin_username').focus();

  // Add loading effect to login button
  const loginForm = document.getElementById('loginForm');
  const loginBtn = document.getElementById('loginBtn');

  loginForm.addEventListener('submit', function () {
    loginBtn.classList.add('loading');
  });
</script>

</body>
</html>
