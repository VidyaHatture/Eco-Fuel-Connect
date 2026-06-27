<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Us - EcoFuel Connect</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap">
  <style>
    :root {
      --primary: #0c2239;
      --secondary: #00cc66;
      --text: #333;
      --light: #f4f4f4;
      --white: #ffffff;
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

    .logo-icon {
      font-size: 1.8rem;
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

    nav a::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 0;
      height: 2px;
      background-color: var(--secondary);
      transition: var(--transition);
    }

    nav a:hover::after,
    nav a.active::after {
      width: 100%;
    }

    nav a:hover,
    nav a.active {
      color: var(--secondary);
    }
    .nav-link:hover, .nav-link.active {
            color: white !important;
            background-color: rgba(255, 255, 255, 0.1);
        }
    .hamburger {
      display: none;
      cursor: pointer;
      font-size: 1.5rem;
    }

    .about-section {
      padding: 5rem 2rem;
      text-align: center;
      background: var(--white);
      max-width: 1200px;
      margin: 0 auto;
    }

    .about-section h1 {
      font-size: 2.5rem;
      color: var(--primary);
      margin-bottom: 1.5rem;
      position: relative;
      display: inline-block;
    }

    .about-section h1::after {
      content: '';
      position: absolute;
      bottom: -10px;
      left: 50%;
      transform: translateX(-50%);
      width: 80px;
      height: 4px;
      background-color: var(--secondary);
      border-radius: 2px;
    }

    .about-section p {
      font-size: 1.1rem;
      color: var(--text);
      max-width: 800px;
      margin: 0 auto 2rem;
    }

    .features {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 2rem;
      margin-top: 3rem;
    }

    .feature-card {
      background: var(--white);
      padding: 2rem;
      border-radius: 10px;
      box-shadow: var(--shadow);
      transition: var(--transition);
      border-top: 4px solid var(--secondary);
    }

    .feature-card:hover {
      transform: translateY(-10px);
    }

    .feature-icon {
      font-size: 2.5rem;
      color: var(--secondary);
      margin-bottom: 1rem;
    }

    .feature-card h3 {
      color: var(--primary);
      margin-bottom: 1rem;
    }

    footer {
      background-color: var(--primary);
      color: var(--white);
      text-align: center;
      padding: 2rem;
      margin-top: 3rem;
    }

    .footer-content {
      max-width: 1200px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 2rem;
      text-align: left;
    }

    .footer-column h3 {
      color: var(--secondary);
      margin-bottom: 1rem;
      font-size: 1.2rem;
    }

    .footer-column ul {
      list-style: none;
    }

    .footer-column a {
      color: var(--white);
      text-decoration: none;
      transition: var(--transition);
      display: block;
      margin-bottom: 0.5rem;
    }

    .footer-column a:hover {
      color: var(--secondary);
      padding-left: 5px;
    }

    .copyright {
      margin-top: 2rem;
      padding-top: 1rem;
      border-top: 1px solid rgba(255, 255, 255, 0.1);
    }

    @media (max-width: 768px) {
      header {
        padding: 1rem;
        flex-direction: column;
        align-items: flex-start;
      }

      .logo {
        margin-bottom: 1rem;
        font-size: 1.8rem;
      }

      nav {
        width: 100%;
      }

      nav ul {
        flex-direction: column;
        gap: 0;
        display: none;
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

      .about-section {
        padding: 3rem 1rem;
      }

      .about-section h1 {
        font-size: 2rem;
      }
    }
  </style>
</head>
<body>

<header>
  <div class="logo">
    <i class="fas fa-leaf logo-icon"></i>
    <span>ECO</span>FUEL CONNECT
  </div>
  <nav>
    <div class="hamburger" id="hamburger">
      <i class="fas fa-bars"></i>
    </div>
    <ul id="nav-menu">
      <li><a href="index.php"><i class="fas fa-home nav-link"></i> Home</a></li>
      <li><a href="about_us.php" class="active nav-link"><i class="fas fa-info-circle"></i> About Us</a></li>
      <li><a href="search_cng.php"><i class="fas fa-search-location nav-link"></i> Search Pump</a></li>
      <li><a href="pump_login.php"><i class="fas fa-gas-pump nav-link"></i> Pump Login</a></li>
      <li><a href="admin_login.php"><i class="fas fa-user-shield nav-link"></i> Admin Login</a></li>
    </ul>
  </nav>
</header>

<section class="about-section">
  <h1>About EcoFuel Connect</h1>
  <p>
    EcoFuel Connect is your smart solution to finding the nearest CNG and petrol stations with real-time availability.
    Our platform bridges the gap between drivers and fuel stations, offering features like live tracking, booking slots,
    and real-time updates for fuel levels. Whether you're a daily commuter or on a long journey, our goal is to ensure
    you never run out of fuel options.
  </p>
  
  <div class="features">
    <div class="feature-card">
      <div class="feature-icon">
        <i class="fas fa-bolt"></i>
      </div>
      <h3>Real-Time Updates</h3>
      <p>Get live information about fuel availability at stations near you, updated every 15 minutes.</p>
    </div>
    
    <div class="feature-card">
      <div class="feature-icon">
        <i class="fas fa-map-marked-alt"></i>
      </div>
      <h3>Smart Navigation</h3>
      <p>Integrated maps with optimal routes to your selected fuel station based on current traffic conditions.</p>
    </div>
    
    <div class="feature-card">
      <div class="feature-icon">
        <i class="fas fa-calendar-check"></i>
      </div>
      <h3>Slot Booking</h3>
      <p>Reserve your refueling slot in advance to avoid queues and save valuable time.</p>
    </div>
  </div>
</section>

<footer>
  <div class="footer-content">
    <div class="footer-column">
      <h3>Quick Links</h3>
      <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="about_us.php">About Us</a></li>
        <li><a href="search_cng.php">Find Stations</a></li>
      </ul>
    </div>
    
    <div class="footer-column">
      <h3>Account</h3>
      <ul>
        <li><a href="user_login.php">User Login</a></li>
        <li><a href="pump_login.php">Station Login</a></li>
        <li><a href="admin_login.php">Admin Login</a></li>
      </ul>
    </div>
    
    <div class="footer-column">
      <h3>Contact Us</h3>
      <ul>
        <li><a href="mailto:info@ecofuelconnect.com"><i class="fas fa-envelope"></i> info@ecofuelconnect.com</a></li>
        <li><a href="tel:+1234567890"><i class="fas fa-phone"></i> +1 (234) 567-890</a></li>
        <li>
          <div class="social-icons">
            <a href="#"><i class="fab fa-facebook"></i></a>
            <a href="#"><i class="fab fa-twitter"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
          </div>
        </li>
      </ul>
    </div>
  </div>
  
  <div class="copyright">
    &copy; 2025 EcoFuel Connect. All rights reserved.
  </div>
</footer>

<script>
  // Mobile menu toggle
  const hamburger = document.getElementById('hamburger');
  const navMenu = document.getElementById('nav-menu');
  
  hamburger.addEventListener('click', () => {
    navMenu.classList.toggle('show');
  });
  
  // Smooth scrolling for anchor links
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
      e.preventDefault();
      
      document.querySelector(this.getAttribute('href')).scrollIntoView({
        behavior: 'smooth'
      });
    });
  });
  
  // Add animation when scrolling
  const featureCards = document.querySelectorAll('.feature-card');
  
  const animateOnScroll = () => {
    featureCards.forEach(card => {
      const cardPosition = card.getBoundingClientRect().top;
      const screenPosition = window.innerHeight / 1.3;
      
      if (cardPosition < screenPosition) {
        card.style.opacity = '1';
        card.style.transform = 'translateY(0)';
      }
    });
  };
  
  // Set initial state
  featureCards.forEach(card => {
    card.style.opacity = '0';
    card.style.transform = 'translateY(20px)';
    card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
  });
  
  window.addEventListener('scroll', animateOnScroll);
  window.addEventListener('load', animateOnScroll);
</script>

</body>
</html>