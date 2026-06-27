<?php
$con = mysqli_connect("localhost", "root", "", "cngdata");

$search_term = "";
$pumps = [];

if (isset($_GET['search'])) {
    $search_term = mysqli_real_escape_string($con, $_GET['search']);
    $query = "SELECT * FROM pumpregister WHERE pumpname LIKE '%$search_term%' OR city LIKE '%$search_term%' OR address LIKE '%$search_term%'";
    $result = mysqli_query($con, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $pumps[] = $row;
        }
    }
}
?>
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
    
    .hero-section {
      background: linear-gradient(135deg, var(--dark) 0%, var(--secondary) 100%);
      color: white;
      padding: 100px 0 80px;
      position: relative;
      overflow: hidden;
    }
    
    .hero-section::before {
      content: '';
      position: absolute;
      top: 0;
      right: 0;
      bottom: 0;
      left: 0;
      background: url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiPjxkZWZzPjxwYXR0ZXJuIGlkPSJwYXR0ZXJuIiB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHBhdHRlcm5Vbml0cz0idXNlclNwYWNlT25Vc2UiIHBhdHRlcm5UcmFuc2Zvcm09InJvdGF0ZSg0NSkiPjxyZWN0IHdpZHRoPSIyMCIgaGVpZ2h0PSIyMCIgZmlsbD0icmdiYSgyNTUsMjU1LDI1NSwwLjAzKSIvPjwvcGF0dGVybj48L2RlZnM+PHJlY3QgZmlsbD0idXJsKCNwYXR0ZXJuKSIgd2lkdGg9IjEwMCUiIGhlaWdodD0iMTAwJSIvPjwvc3ZnPg==');
    }
    
    .hero-title {
      font-weight: 700;
      font-size: 2.5rem;
      margin-bottom: 20px;
      text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    }
    
    .hero-subtitle {
      font-weight: 300;
      font-size: 1.2rem;
      opacity: 0.9;
      margin-bottom: 30px;
      max-width: 700px;
      margin-left: auto;
      margin-right: auto;
    }
    
    .search-section {
      background-color: white;
      border-radius: 16px;
      padding: 40px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
      margin-top: -50px;
      position: relative;
      z-index: 10;
      transition: all 0.4s ease;
    }
    
    .search-section:hover {
      box-shadow: 0 15px 40px rgba(0, 0, 0, 0.12);
      transform: translateY(-5px);
    }
    
    .section-title {
      font-weight: 600;
      color: var(--dark);
      margin-bottom: 25px;
      position: relative;
      display: inline-block;
    }
    
    .section-title::after {
      content: '';
      position: absolute;
      left: 0;
      bottom: -10px;
      width: 60px;
      height: 4px;
      background-color: var(--primary);
      border-radius: 2px;
    }
    
    .search-input {
      border: 2px solid #e0e0e0;
      border-radius: 10px;
      padding: 12px 20px;
      font-size: 1rem;
      transition: all 0.3s ease;
      box-shadow: none !important;
    }
    
    .search-input:focus {
      border-color: var(--primary);
      box-shadow: 0 0 0 3px rgba(0, 168, 89, 0.2) !important;
    }
    
    .search-btn {
      background-color: var(--primary);
      color: white;
      border: none;
      border-radius: 10px;
      padding: 12px 24px;
      font-weight: 600;
      transition: all 0.3s ease;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    
    .search-btn:hover {
      background-color: #008a4a;
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(0, 168, 89, 0.3);
    }
    
    .search-btn:active {
      transform: translateY(0);
    }
    
    .pump-card {
      background-color: white;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 6px 18px rgba(0, 0, 0, 0.05);
      transition: all 0.3s ease;
      margin-bottom: 25px;
      border: none;
      height: 100%;
    }
    
    .pump-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 24px rgba(0, 0, 0, 0.1);
    }
    
    .pump-card-header {
      background-color: var(--dark);
      color: white;
      padding: 15px;
      font-weight: 600;
      position: relative;
      overflow: hidden;
    }
    
    .pump-card-header::after {
      content: '';
      position: absolute;
      top: 0;
      right: 0;
      width: 30px;
      height: 30px;
      background-color: var(--primary-light);
      transform: translate(15px, -15px) rotate(45deg);
    }
    
    .pump-card-body {
      padding: 20px;
    }
    
    .pump-address {
      color: var(--gray);
      margin-bottom: 15px;
      display: flex;
      align-items: flex-start;
    }
    
    .pump-address i {
      margin-top: 3px;
      margin-right: 10px;
    }
    
    .availability {
      display: inline-flex;
      align-items: center;
      padding: 6px 12px;
      border-radius: 20px;
      font-weight: 500;
      font-size: 0.9rem;
      transition: all 0.3s ease;
    }
    
    .available {
      background-color: var(--primary-light);
      color: var(--primary);
    }
    
    .not-available {
      background-color: rgba(255, 0, 0, 0.1);
      color: #ff0000;
    }
    
    .map-btn {
      background-color: var(--secondary);
      color: white;
      border: none;
      border-radius: 8px;
      padding: 8px 16px;
      font-weight: 500;
      transition: all 0.3s ease;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      margin-top: 15px;
    }
    
    .map-btn i {
      margin-right: 8px;
    }
    
    .map-btn:hover {
      background-color: #004494;
      color: white;
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(0, 86, 179, 0.3);
    }
    
    .banner-img {
      width: 100%;
      border-radius: 16px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      margin: 40px 0;
      height: auto;
      max-height: 500px;
      object-fit: cover;
      transition: all 0.5s ease;
      cursor: pointer;
    }
    
    .banner-img:hover {
      transform: scale(1.01);
      box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
    }
    
    .no-results {
      background-color: white;
      border-radius: 12px;
      padding: 40px;
      text-align: center;
      box-shadow: 0 6px 18px rgba(0, 0, 0, 0.05);
    }
    
    .no-results-icon {
      font-size: 3rem;
      color: var(--gray);
      margin-bottom: 20px;
    }
    
    .footer {
      background-color: var(--dark);
      color: white;
      padding: 60px 0 30px;
      margin-top: 80px;
      position: relative;
    }
    
    .footer::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 10px;
      background: linear-gradient(to right, var(--primary), var(--secondary));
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
    
    .social-icons a {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 40px;
      height: 40px;
      background-color: rgba(255, 255, 255, 0.1);
      border-radius: 50%;
      text-align: center;
      margin-right: 10px;
      transition: all 0.3s ease;
    }
    
    .social-icons a:hover {
      background-color: var(--primary);
      transform: translateY(-3px);
    }
    
    .back-to-top {
      position: fixed;
      bottom: 30px;
      right: 30px;
      width: 50px;
      height: 50px;
      background-color: var(--primary);
      color: white;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.2rem;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
      z-index: 99;
      opacity: 0;
      visibility: hidden;
      transition: all 0.3s ease;
      cursor: pointer;
    }
    
    .back-to-top.visible {
      opacity: 1;
      visibility: visible;
    }
    
    .back-to-top:hover {
      background-color: #008a4a;
      transform: translateY(-3px);
    }
    
    /* Loading animation */
    .loader {
      display: none;
      width: 24px;
      height: 24px;
      border: 3px solid rgba(255, 255, 255, 0.3);
      border-radius: 50%;
      border-top-color: white;
      animation: spin 1s ease-in-out infinite;
      margin-left: 10px;
    }
    
    @keyframes spin {
      to { transform: rotate(360deg); }
    }
    
    /* Pulse animation for cards */
    @keyframes pulse {
      0% { transform: scale(1); }
      50% { transform: scale(1.02); }
      100% { transform: scale(1); }
    }
    
    .pulse {
      animation: pulse 2s infinite;
    }
    
    @media (max-width: 768px) {
      .hero-title {
        font-size: 2rem;
      }
      
      .hero-subtitle {
        font-size: 1rem;
      }
      
      .search-section {
        padding: 25px;
        margin-top: -30px;
      }
      
      .banner-img {
        max-height: 300px;
      }
      
      .nav-link::after {
        display: none;
      }
    }
  </style>
</head>
<body>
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

  <!-- Hero Section -->
  <section class="hero-section">
    <div class="container text-center">
      <h1 class="hero-title animate__animated animate__fadeInDown">Find CNG Stations Near You</h1>
      <p class="hero-subtitle animate__animated animate__fadeInUp animate__delay-1s">Locate the nearest petrol and CNG pumps with real-time availability status</p>
      <a href="#search-section" class="btn btn-primary btn-lg mt-4 animate__animated animate__fadeInUp animate__delay-2s">
        <i class="fas fa-search me-2"></i> Search Now
      </a>
    </div>
  </section>

  <!-- Search Section -->
  <div class="container" id="search-section">
    <div class="search-section animate__animated animate__fadeIn">
      <h2 class="section-title text-center">Search for CNG Pumps</h2>
      <form method="GET" action="" class="d-flex flex-column flex-md-row gap-3">
        <input 
          type="text" 
          name="search" 
          class="form-control search-input flex-grow-1" 
          placeholder="Enter petrol pump name, city or address..." 
          value="<?php echo htmlspecialchars($search_term); ?>"
          required
        >
        <button type="submit" class="search-btn" id="search-button">
          <i class="fas fa-search me-2"></i> Search
          <div class="loader" id="search-loader"></div>
        </button>
      </form>
    </div>
  </div>

  <!-- Banner Image -->
  <div class="container">
    <img src="Petrol.jpg" alt="CNG Station" class="banner-img animate__animated animate__fadeIn">
  </div>

  <!-- Results Section -->
  <div class="container my-5">
    <?php if (!empty($pumps)): ?>
      <h3 class="section-title mb-4">Search Results</h3>
      <div class="row">
        <?php foreach ($pumps as $pump): ?>
          <div class="col-md-6 col-lg-4 animate__animated animate__fadeInUp">
            <div class="pump-card">
              <div class="pump-card-header">
                <?= htmlspecialchars($pump['pumpname']) ?>
              </div>
              <div class="pump-card-body">
                <p class="pump-address">
                  <i class="fas fa-map-marker-alt text-danger me-2"></i>
                  <?= htmlspecialchars($pump['address']) ?>, <?= htmlspecialchars($pump['city']) ?>, <?= htmlspecialchars($pump['state']) ?>
                </p>
                
                <?php
                $availability = isset($pump['available_status']) ? $pump['available_status'] : null;
                if ($availability === '1') {
                    $availabilityClass = 'available';
                    $availabilityText = 'Available';
                    $availabilityIcon = 'fa-check-circle';
                } elseif ($availability === '0') {
                    $availabilityClass = 'not-available';
                    $availabilityText = 'Not Available';
                    $availabilityIcon = 'fa-times-circle';
                } else {
                    $availabilityClass = '';
                    $availabilityText = 'Unknown';
                    $availabilityIcon = 'fa-question-circle';
                }
                ?>
                <p>
                  <strong>CNG Status:</strong> 
                  <span class="availability <?= $availabilityClass ?>">
                    <i class="fas <?= $availabilityIcon ?> me-1"></i>
                    <?= $availabilityText ?>
                  </span>
                </p>

                <a class="map-btn" target="_blank"
                   href="https://www.google.com/maps/search/?api=1&query=<?= urlencode($pump['address'] . ', ' . $pump['city'] . ', ' . $pump['state']) ?>">
                  <i class="fas fa-map-marked-alt me-1"></i> View on Map
                </a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php elseif (isset($_GET['search'])): ?>
      <div class="no-results animate__animated animate__fadeIn">
        <div class="no-results-icon">
          <i class="fas fa-search-location"></i>
        </div>
        <h4>No pumps found matching your search</h4>
        <p class="text-muted">Try searching with different keywords or check back later.</p>
        <a href="#search-section" class="btn btn-primary mt-3">
          <i class="fas fa-redo me-2"></i> Search Again
        </a>
      </div>
    <?php else: ?>
      <div class="text-center py-5 animate__animated animate__fadeIn">
        <h4 class="mb-4">Search for CNG pumps in your area</h4>
        <a href="#search-section" class="btn btn-primary">
          <i class="fas fa-search me-2"></i> Start Searching
        </a>
      </div>
    <?php endif; ?>
  </div>

  <!-- Footer -->
  <footer class="footer">
    <div class="container">
      <div class="row">
        <div class="col-md-4 mb-4 mb-md-0">
          <h5>ECOFUEL CONNECT</h5>
          <p>Your trusted platform for finding the nearest petrol and CNG pumps with real-time availability status.</p>
          <div class="social-icons mt-3">
            <a href="#"><i class="fab fa-facebook-f"></i></a>
            <a href="#"><i class="fab fa-twitter"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#"><i class="fab fa-linkedin-in"></i></a>
          </div>
        </div>
        <div class="col-md-4 mb-4 mb-md-0">
          <h5>Quick Links</h5>
          <ul class="list-unstyled">
            <li class="mb-2"><a href="index.php"><i class="fas fa-chevron-right me-2"></i> Home</a></li>
            <li class="mb-2"><a href="about_us.php"><i class="fas fa-chevron-right me-2"></i> About Us</a></li>
            <li class="mb-2"><a href="#search-section"><i class="fas fa-chevron-right me-2"></i> Search Pump</a></li>
            <li class="mb-2"><a href="pump_login.php"><i class="fas fa-chevron-right me-2"></i> Pump Login</a></li>
          </ul>
        </div>
        <div class="col-md-4">
          <h5>Contact Us</h5>
          <ul class="list-unstyled">
            <li class="mb-2"><i class="fas fa-envelope me-2"></i> info@ecofuelconnect.com</li>
            <li class="mb-2"><i class="fas fa-phone me-2"></i> +91 12345 67890</li>
            <li class="mb-2"><i class="fas fa-map-marker-alt me-2"></i> 123 Energy Street, Green City, India</li>
          </ul>
        </div>
      </div>
      <hr class="mt-4 mb-3" style="border-color: rgba(255,255,255,0.1);">
      <div class="text-center">
        <p class="mb-0">&copy; 2025 ECOFUEL CONNECT. All Rights Reserved.</p>
      </div>
    </div>
  </footer>

  <!-- Back to Top Button -->
  <div class="back-to-top" id="backToTop">
    <i class="fas fa-arrow-up"></i>
  </div>

  <!-- Bootstrap JS Bundle with Popper -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  
  <script>
    // Navbar scroll effect
    window.addEventListener('scroll', function() {
      const navbar = document.querySelector('.navbar');
      if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
      } else {
        navbar.classList.remove('scrolled');
      }
    });

    // Back to top button
    const backToTopButton = document.getElementById('backToTop');
    window.addEventListener('scroll', function() {
      if (window.scrollY > 300) {
        backToTopButton.classList.add('visible');
      } else {
        backToTopButton.classList.remove('visible');
      }
    });

    backToTopButton.addEventListener('click', function() {
      window.scrollTo({
        top: 0,
        behavior: 'smooth'
      });
    });

    // Search form loading animation
    const searchForm = document.querySelector('form[method="GET"]');
    const searchButton = document.getElementById('search-button');
    const searchLoader = document.getElementById('search-loader');
    
    if (searchForm) {
      searchForm.addEventListener('submit', function() {
        searchButton.disabled = true;
        searchLoader.style.display = 'block';
      });
    }

    // Animate elements when they come into view
    const animateOnScroll = function() {
      const elements = document.querySelectorAll('.animate__animated');
      
      elements.forEach(element => {
        const elementPosition = element.getBoundingClientRect().top;
        const windowHeight = window.innerHeight;
        
        if (elementPosition < windowHeight - 100) {
          const animationClass = element.getAttribute('data-animation');
          element.classList.add(animationClass || 'animate__fadeIn');
        }
      });
    };

    // Run once on page load
    animateOnScroll();
    
    // Run on scroll
    window.addEventListener('scroll', animateOnScroll);

    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function(e) {
        e.preventDefault();
        
        const targetId = this.getAttribute('href');
        if (targetId === '#') return;
        
        const targetElement = document.querySelector(targetId);
        if (targetElement) {
          window.scrollTo({
            top: targetElement.offsetTop - 80,
            behavior: 'smooth'
          });
        }
      });
    });
  </script>
</body>
</html>