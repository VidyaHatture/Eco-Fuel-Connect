<?php
session_start();

// Security headers
header("X-Frame-Options: DENY");
header("X-Content-Type-Options: nosniff");
header("Referrer-Policy: strict-origin-when-cross-origin");

// Session configuration (30 minutes)

$con = mysqli_connect("localhost", "root", "", "cngdata");

if (!$con) {
    error_log("Database connection failed: " . mysqli_connect_error());
    die("System temporarily unavailable. Please try again later.");
}

// CSRF token generation
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// OTP verification logic
if (isset($_POST['confirm_otp'])) {
    // CSRF protection
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die("Invalid request");
    }

    // Rate limiting
    if (!isset($_SESSION['otp_attempts'])) {
        $_SESSION['otp_attempts'] = 1;
    } else {
        $_SESSION['otp_attempts']++;
        
        if ($_SESSION['otp_attempts'] > 5) {
            $waitTime = 300; // 5 minutes
            $_SESSION['otp_blocked_until'] = time() + $waitTime;
            die("Too many attempts. Please try again after 5 minutes.");
        }
    }

    // Check if blocked
    if (isset($_SESSION['otp_blocked_until']) && time() < $_SESSION['otp_blocked_until']) {
        $remaining = $_SESSION['otp_blocked_until'] - time();
        die("Please wait " . ceil($remaining/60) . " minutes before trying again.");
    }

    $email = $_SESSION['otp_email'] ?? null;
    if (!$email) {
        die("Session expired. Please start the process again.");
    }

    $otp = $_POST['otp'] ?? '';
    
    // Validate OTP format (6 digits)
    if (!preg_match('/^\d{6}$/', $otp)) {
        echo "<script>alert('Invalid OTP format. Please enter 6 digits.');</script>";
    } else {
        // Use prepared statement
        $stmt = $con->prepare("SELECT * FROM password_otp WHERE email = ? 
                              AND otp = ? 
                              AND created_at >= NOW() - INTERVAL 10 MINUTE
                              LIMIT 1");
        $stmt->bind_param("ss", $email, $otp);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            // Successful verification
            session_regenerate_id(true);
            $_SESSION['reset_email'] = $email;
            unset($_SESSION['otp_attempts']);
            
            header("Location: reset_password.php");
            exit();
        } else {
            echo "<script>alert('Invalid or expired OTP!');</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify OTP | Account Security</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4361ee;
            --primary-dark: #3a56d4;
            --text: #2b2d42;
            --light: #f8f9fa;
            --border: #e9ecef;
            --error: #ef233c;
            --success: #2ec4b6;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f5f7ff;
            color: var(--text);
            line-height: 1.6;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }
        
        .otp-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
            width: 100%;
            max-width: 450px;
            padding: 40px;
            text-align: center;
        }
        
        .logo {
            margin-bottom: 30px;
        }
        
        .logo img {
            height: 50px;
        }
        
        h1 {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 10px;
        }
        
        .subtitle {
            color: #6c757d;
            margin-bottom: 30px;
            font-size: 15px;
        }
        
        .otp-form {
            margin-top: 20px;
        }
        
        .otp-inputs {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            gap: 10px;
        }
        .logo {
            color: var(--dark);
            font-weight: 700;
            font-size: 1.8rem;
            margin-bottom: 20px;
        }
        
        .logo span {
            color: var(--primary);
        }
        
        .otp-input {
            width: 50px;
            height: 50px;
            text-align: center;
            font-size: 20px;
            font-weight: 600;
            border: 2px solid var(--border);
            border-radius: 8px;
            transition: all 0.3s;
        }
        
        .otp-input:focus {
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
        }
        
        .verify-btn {
            width: 100%;
            padding: 14px;
            background-color: var(--primary);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        
        .verify-btn:hover {
            background-color: var(--primary-dark);
        }
        
        .resend-link {
            margin-top: 20px;
            display: block;
            color: var(--primary);
            text-decoration: none;
            font-size: 14px;
        }
        
        .resend-link:hover {
            text-decoration: underline;
        }
        
        .timer {
            color: #6c757d;
            font-size: 14px;
            margin-top: 5px;
        }
        
        @media (max-width: 480px) {
            .otp-container {
                padding: 30px 20px;
            }
            
            .otp-input {
                width: 40px;
                height: 40px;
                font-size: 18px;
            }
        }
    </style>
</head>
<body>
    <div class="otp-container">
        <div class="logo">
            <!-- Replace with your logo -->
            ECOFUEL <span>CONNECT</span>
        </div>
        
        <h1>Verify Your Identity</h1>
        <p class="subtitle">We've sent a 6-digit code to your email<br><?php echo isset($_SESSION['otp_email']) ? htmlspecialchars($_SESSION['otp_email']) : 'your email'; ?></p>
        
        <form method="POST" class="otp-form" autocomplete="off">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
            
            <div class="otp-inputs">
                <input type="text" name="otp[]" class="otp-input" maxlength="1" pattern="\d" required>
                <input type="text" name="otp[]" class="otp-input" maxlength="1" pattern="\d" required>
                <input type="text" name="otp[]" class="otp-input" maxlength="1" pattern="\d" required>
                <input type="text" name="otp[]" class="otp-input" maxlength="1" pattern="\d" required>
                <input type="text" name="otp[]" class="otp-input" maxlength="1" pattern="\d" required>
                <input type="text" name="otp[]" class="otp-input" maxlength="1" pattern="\d" required>
            </div>
            
            <input type="hidden" name="otp" id="fullOtp">
            
            <button type="submit" name="confirm_otp" class="verify-btn">Verify OTP</button>
            
            <a href="#" class="resend-link">Didn't receive code? Resend</a>
            <div class="timer" id="timer">02:00</div>
        </form>
    </div>

    <script>
        // Combine individual OTP inputs into one
        document.querySelector('.otp-form').addEventListener('submit', function(e) {
            const inputs = document.querySelectorAll('.otp-input');
            let fullOtp = '';
            
            inputs.forEach(input => {
                fullOtp += input.value;
            });
            
            document.getElementById('fullOtp').value = fullOtp;
        });
        
        // Auto-focus and move between inputs
        const inputs = document.querySelectorAll('.otp-input');
        
        inputs.forEach((input, index) => {
            // Allow only numbers
            input.addEventListener('input', function() {
                this.value = this.value.replace(/[^0-9]/g, '');
                
                if (this.value.length === 1) {
                    if (index < inputs.length - 1) {
                        inputs[index + 1].focus();
                    }
                }
            });
            
            // Handle backspace
            input.addEventListener('keydown', function(e) {
                if (e.key === 'Backspace' && this.value.length === 0) {
                    if (index > 0) {
                        inputs[index - 1].focus();
                    }
                }
            });
        });
        
        // Timer countdown
        let timeLeft = 120; // 2 minutes
        const timer = document.getElementById('timer');
        
        const countdown = setInterval(() => {
            timeLeft--;
            
            const minutes = Math.floor(timeLeft / 60);
            const seconds = timeLeft % 60;
            
            timer.textContent = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
            
            if (timeLeft <= 0) {
                clearInterval(countdown);
                timer.textContent = "Code expired";
            }
        }, 1000);
        
        // Focus first input on load
        inputs[0].focus();
    </script>
</body>
</html>