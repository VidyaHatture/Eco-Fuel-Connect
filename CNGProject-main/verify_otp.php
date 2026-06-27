<?php
session_start();
require 'db_connect.php';

if (isset($_POST['verify'])) {
    $entered_otp = mysqli_real_escape_string($con, trim($_POST['otp']));
    $email = $_SESSION['email'];

    if (empty($email)) {
        echo "<script>alert('Session expired. Please register again.'); window.location.href='register.php';</script>";
        exit();
    }

    // Retrieve OTP from otp_verification table
    $query = "SELECT otp, expires_at FROM otp_verification WHERE email = '$email' ORDER BY id DESC LIMIT 1";
    $result = mysqli_query($con, $query);
    $sql = "DELETE FROM otp_verification";
    $row = mysqli_fetch_assoc($result);

    if ($row) {
        $stored_otp = $row['otp'];
        $expires_at = $row['expires_at'];

        if (strtotime($expires_at) < time()) {
            echo "<script>alert('OTP expired! Request a new one.'); window.location.href='register.php';</script>";
            exit();
        }

        if ($entered_otp == $stored_otp) {
            // Mark user as verified (Set verified = 1)
            mysqli_query($con, "UPDATE pumpregister SET verified = 1 WHERE email = '$email'");

            // Delete OTP record after successful verification
            mysqli_query($con, "DELETE FROM otp_verification WHERE email = '$email'");

            echo "<script>alert('Registration Successful!'); window.location.href='index.php';</script>";
            exit();
        } else {
            echo "<script>alert('Invalid OTP! Please try again.'); window.history.back();</script>";
            exit();
        }
    } else {
        echo "<script>alert('No OTP found! Please request a new OTP.'); window.location.href='register.php';</script>";
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verify OTP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h3 class="text-center">Enter OTP</h3>
        <form method="post">
            <div class="mb-3">
                <label for="otp" class="form-label">OTP</label>
                <input type="text" class="form-control" id="otp" name="otp" required>
            </div>
            <div class="text-center">
                <button type="submit" class="btn btn-primary" name="verify">Verify OTP</button>
            </div>
        </form>
    </div>
</body>
</html>
