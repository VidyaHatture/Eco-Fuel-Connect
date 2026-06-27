<?php
session_start();
$con = mysqli_connect("localhost", "root", "", "cngdata");

if (!$con) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Ensure user has verified OTP
if (!isset($_SESSION['reset_email'])) {
    die("Unauthorized access!");
}

if (isset($_POST['update_password'])) {
    $new_password = trim($_POST['new_password']);
    $confirm_password = trim($_POST['confirm_password']);
    $email = $_SESSION['reset_email'];

    if (empty($new_password) || empty($confirm_password)) {
        $error = "Please fill all fields!";
    } elseif ($new_password !== $confirm_password) {
        $error = "Passwords do not match!";
    } elseif (strlen($new_password) < 8) {
        $error = "Password must be at least 8 characters!";
    } else {
        $hashed = password_hash($new_password, PASSWORD_BCRYPT);

        // Update password in pumpregister table
        mysqli_query($con, "UPDATE pumpregister SET password = '$hashed' WHERE email = '$email'");

        // Remove OTP entry
        mysqli_query($con, "DELETE FROM password_otp WHERE email = '$email'");

        session_destroy();
        echo "<script>alert('Password updated successfully!'); window.location.href='pump_login.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password | CNG Data</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        body {
            background-color: #f5f7fa;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .password-reset-container {
            background: white;
            padding: 2.5rem;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 450px;
        }
        .password-reset-title {
            color: #2c3e50;
            text-align: center;
            margin-bottom: 1.5rem;
            font-weight: 600;
            font-size: 1.8rem;
        }
        .form-group {
            margin-bottom: 1.5rem;
        }
        label {
            display: block;
            margin-bottom: 0.5rem;
            color: #34495e;
            font-weight: 500;
        }
        input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            transition: border 0.3s;
        }
        input:focus {
            border-color: #3498db;
            outline: none;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
        }
        .btn {
            background: #3498db;
            color: white;
            border: none;
            padding: 12px;
            width: 100%;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.3s;
        }
        .btn:hover {
            background: #2980b9;
        }
        .error-message {
            color: #e74c3c;
            text-align: center;
            margin-bottom: 1rem;
            font-size: 0.9rem;
        }
        .password-strength {
            font-size: 0.8rem;
            color: #7f8c8d;
            margin-top: 0.3rem;
        }
    </style>
</head>
<body>
    <div class="password-reset-container">
        <h1 class="password-reset-title">Reset Password</h1>
        
        <?php if (isset($error)): ?>
            <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label for="new_password">New Password</label>
                <input type="password" name="new_password" id="new_password" required placeholder="At least 8 characters">
                <div class="password-strength">Use a mix of letters, numbers, and symbols</div>
            </div>
            
            <div class="form-group">
                <label for="confirm_password">Confirm New Password</label>
                <input type="password" name="confirm_password" id="confirm_password" required placeholder="Re-enter your password">
            </div>
            
            <button type="submit" name="update_password" class="btn">Update Password</button>
        </form>
    </div>

    <!-- Simple password validation feedback -->
    <script>
        const passwordInput = document.getElementById('new_password');
        passwordInput.addEventListener('input', function() {
            const strengthText = document.querySelector('.password-strength');
            if (this.value.length > 0 && this.value.length < 8) {
                strengthText.style.color = '#e74c3c';
                strengthText.textContent = 'Password too short (min 8 characters)';
            } else if (this.value.length >= 8) {
                strengthText.style.color = '#2ecc71';
                strengthText.textContent = 'Good password!';
            }
        });
    </script>
</body>
</html>