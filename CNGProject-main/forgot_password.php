<?php
session_start();
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$con = mysqli_connect("localhost", "root", "", "cngdata");
if (!$con) {
    die("Database connection failed: " . mysqli_connect_error());
}

if (isset($_POST['send_otp'])) {
    $email = mysqli_real_escape_string($con, $_POST['email']);

    // Check if email exists in pumpregister table
    $check = mysqli_query($con, "SELECT * FROM pumpregister WHERE email = '$email'");
    
    if (mysqli_num_rows($check) > 0) {
        // Generate 6-digit OTP
        $otp = rand(100000, 999999);

        // Insert or update OTP
        $insert = mysqli_query($con, "INSERT INTO password_otp (email, otp, created_at) 
                                      VALUES ('$email', '$otp', NOW()) 
                                      ON DUPLICATE KEY UPDATE otp = '$otp', created_at = NOW()");

        if (!$insert) {
            $error = "Failed to store OTP in database";
        } else {
            // Send OTP via PHPMailer
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'nw887059@gmail.com'; 
                $mail->Password = 'vkhp wcgv ohln nwsg';
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = 587;

                $mail->setFrom('nw887059@gmail.com', 'CNG Website');
                $mail->addAddress($email);
                $mail->isHTML(true);
                $mail->Subject = 'Your OTP for Password Reset';
                $mail->Body    = "Your OTP for password reset is: <b>$otp</b>. It is valid for 10 minutes.";

                $mail->send();
                $_SESSION['otp_email'] = $email;
                header("Location: otp_confirmation.php");
                exit();
            } catch (Exception $e) {
                $error = "Failed to send OTP: " . $mail->ErrorInfo;
            }
        }
    } else {
        $error = "Email not found in our system";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password | ECOFUEL CONNECT</title>
    <!-- Bootstrap 5 CSS -->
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
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f7fa;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        
        .password-reset-card {
            background-color: white;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
            padding: 40px;
            text-align: center;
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
        
        .form-control {
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            padding: 12px 20px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(0, 168, 89, 0.2);
        }
        
        .btn-primary {
            background-color: var(--primary);
            border: none;
            border-radius: 10px;
            padding: 12px 24px;
            font-weight: 600;
            transition: all 0.3s ease;
            width: 100%;
        }
        
        .btn-primary:hover {
            background-color: #008a4a;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 168, 89, 0.3);
        }
        
        .back-to-login {
            color: var(--dark);
            margin-top: 20px;
            display: block;
        }
        
        .alert {
            border-radius: 10px;
        }
    </style>
</head>
<body>
    <div class="password-reset-card">
        <div class="logo">ECOFUEL <span>CONNECT</span></div>
        <h2 class="mb-4">Forgot Password</h2>
        <p class="mb-4">Enter your registered email to receive a password reset OTP</p>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="mb-3">
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                    <input type="email" class="form-control" name="email" placeholder="Enter your email" required>
                </div>
            </div>
            
            <button type="submit" name="send_otp" class="btn btn-primary mb-3">
                <i class="fas fa-paper-plane me-2"></i> Send OTP
            </button>
            
            <a href="pump_login.php" class="back-to-login">
                <i class="fas fa-arrow-left me-2"></i> Back to Login
            </a>
        </form>
    </div>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>