<?php
session_start();
$con = mysqli_connect("localhost", "root", "", "cngdata");

if (!$con) {
    die("<script>alert('Database Connection Failed: " . mysqli_connect_error() . "');</script>");
}

if (isset($_POST['verify'])) {
    if ($_POST['otp'] == $_SESSION['otp']) {
        // Register Pump in Database
        $sql = "INSERT INTO pumpregister (pumpname, address, state, city, mnumber, email, password) 
                VALUES ('{$_SESSION['pname']}', '{$_SESSION['address']}', '{$_SESSION['state']}', 
                        '{$_SESSION['city']}', '{$_SESSION['mnumber']}', '{$_SESSION['email']}', '{$_SESSION['password']}')";

        if (mysqli_query($con, $sql)) {
            echo "<script>alert('Pump Registered Successfully!'); window.location.href='dashboard.php';</script>";
            session_destroy(); // Clear OTP session after registration
        } else {
            echo "<script>alert('Error: " . mysqli_error($con) . "');</script>";
        }
    } else {
        echo "<script>alert('Invalid OTP. Try again!');</script>";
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
