<?php
// Database Connection
$host = "localhost";
$user = "root";  // Change if needed
$password = "";  // Change if needed
$database = "cngdata"; // Your database name

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

// Handle Search Query
$searchCity = isset($_GET['city']) ? $_GET['city'] : '';

$query = "SELECT * FROM pumpregister WHERE 1";

if (!empty($searchCity)) {
    $query .= " AND city LIKE '%$searchCity%'";
}

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search CNG Pumps | ECOFUEL CONNECT</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #00a859;
            --secondary: #0056b3;
            --dark: #1a2b3c;
            --light: #f8f9fa;
            --accent: #ff6b35;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f7fa;
            color: var(--dark);
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        .navbar {
            background-color: var(--dark);
            padding: 15px 0;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: white !important;
            display: flex;
            align-items: center;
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
        
        .search-hero {
            background: linear-gradient(135deg, var(--dark) 0%, var(--secondary) 100%);
            color: white;
            padding: 80px 0 60px;
            margin-bottom: 30px;
            text-align: center;
        }
        
        .search-container {
            background-color: white;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            margin-top: -50px;
            position: relative;
            z-index: 10;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .search-input {
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            padding: 12px 20px;
            font-size: 1rem;
            transition: all 0.3s ease;
            flex-grow: 1;
        }
        
        .search-input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(0, 168, 89, 0.2);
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
        }
        
        .pump-card-body {
            padding: 20px;
        }
        
        .pump-address {
            color: #666;
            margin-bottom: 15px;
        }
        
        .availability {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 500;
            font-size: 0.9rem;
        }
        
        .available {
            background-color: rgba(0, 168, 89, 0.1);
            color: var(--primary);
        }
        
        .not-available {
            background-color: rgba(255, 0, 0, 0.1);
            color: #ff0000;
        }
        
        .direction-btn {
            background-color: var(--secondary);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 10px 20px;
            font-weight: 500;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            margin-top: 15px;
        }
        
        .direction-btn:hover {
            background-color: #004494;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 86, 179, 0.3);
        }
        
        .no-results {
            text-align: center;
            padding: 40px;
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.05);
        }
        
        .footer {
            background-color: var(--dark);
            color: white;
            padding: 30px 0;
            margin-top: auto;
        }
        
        .footer a {
            color: rgba(255, 255, 255, 0.7);
            transition: color 0.3s ease;
            text-decoration: none;
        }
        
        .footer a:hover {
            color: white;
        }
        
        @media (max-width: 768px) {
            .search-hero {
                padding: 60px 0 40px;
            }
            
            .search-container {
                padding: 20px;
                margin-top: -30px;
            }
            
            .navbar-brand {
                font-size: 1.3rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-gas-pump me-2"></i>ECOFUEL <span>CONNECT</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php"><i class="fas fa-home me-1"></i> Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about_us.php"><i class="fas fa-info-circle me-1"></i> About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="search_cng.php"><i class="fas fa-search me-1"></i> Search Pump</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="pump_login.php"><i class="fas fa-sign-in-alt me-1"></i> Pump Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin_login.php"><i class="fas fa-user-shield me-1"></i> Admin Login</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="search-hero">
        <div class="container">
            <h1 class="display-5 fw-bold mb-3">Find CNG Pumps Near You</h1>
            <p class="lead">Search for CNG stations by city to find the nearest locations</p>
        </div>
    </section>

    <!-- Search Section -->
    <div class="container">
        <div class="search-container">
            <form method="GET" class="d-flex flex-column flex-md-row gap-3">
                <input 
                    type="text" 
                    name="city" 
                    class="form-control search-input" 
                    placeholder="Enter city name..." 
                    value="<?= htmlspecialchars($searchCity) ?>"
                    required
                >
                <button type="submit" class="search-btn">
                    <i class="fas fa-search me-2"></i> Search
                </button>
            </form>
        </div>
    </div>

    <!-- Results Section -->
    <div class="container my-5">
        <div class="row">
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="pump-card h-100">
                            <div class="pump-card-header">
                                <h3 class="mb-0"><?= htmlspecialchars($row['pumpname']) ?></h3>
                            </div>
                            <div class="pump-card-body">
                                <p class="pump-address">
                                    <i class="fas fa-map-marker-alt text-danger me-2"></i>
                                    <?= htmlspecialchars($row['address']) ?>, <?= htmlspecialchars($row['city']) ?>
                                </p>
                                
                                <p>
                                    <strong>Status:</strong> 
                                    <span class="availability <?= ($row['available_status'] == 1) ? 'available' : 'not-available' ?>">
                                        <i class="fas <?= ($row['available_status'] == 1) ? 'fa-check-circle' : 'fa-times-circle' ?> me-1"></i>
                                        <?= ($row['available_status'] == 1) ? 'Available' : 'Not Available' ?>
                                    </span>
                                </p>

                                <a class="direction-btn" target="_blank" 
                                   href="https://www.google.com/maps/dir/?api=1&destination=<?= urlencode($row['address'] . ', ' . $row['city']) ?>">
                                    <i class="fas fa-directions me-2"></i> Get Directions
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php elseif (!empty($searchCity)): ?>
                <div class="col-12">
                    <div class="no-results">
                        <i class="fas fa-search-location fa-3x mb-3 text-muted"></i>
                        <h4>No pumps found in <?= htmlspecialchars($searchCity) ?></h4>
                        <p class="text-muted">Try searching for a different city or check back later.</p>
                    </div>
                </div>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <i class="fas fa-search fa-3x mb-3 text-muted"></i>
                    <h4>Search for CNG pumps by city</h4>
                    <p class="text-muted">Enter a city name above to find CNG stations in your area</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container text-center">
            <div class="mb-3">
                <a href="#" class="text-white mx-2"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="text-white mx-2"><i class="fab fa-twitter"></i></a>
                <a href="#" class="text-white mx-2"><i class="fab fa-instagram"></i></a>
                <a href="#" class="text-white mx-2"><i class="fab fa-linkedin-in"></i></a>
            </div>
            <p class="mb-0">&copy; 2025 ECOFUEL CONNECT. All Rights Reserved.</p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Simple animation for search results
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.pump-card');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'all 0.5s ease ' + (index * 0.1) + 's';
                
                setTimeout(() => {
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, 100);
            });
        });
    </script>
</body>
</html>