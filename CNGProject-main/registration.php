<?php
session_start();
require 'db_connect.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
// Database Connection
$con = mysqli_connect("localhost", "root", "", "cngdata");

// Check Connection
if (!$con) {
    die("<script>alert('Database Connection Failed: " . mysqli_connect_error() . "');</script>");
}

if (isset($_POST['submit'])) {
    $pname = mysqli_real_escape_string($con, trim($_POST['pname']));
    $address = mysqli_real_escape_string($con, trim($_POST['address']));
    $state = mysqli_real_escape_string($con, trim($_POST['state']));
    $city = mysqli_real_escape_string($con, trim($_POST['city']));
    $mnumber = mysqli_real_escape_string($con, trim($_POST['mnumber']));
    $email = mysqli_real_escape_string($con, trim($_POST['email']));
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT); // Encrypt password

  
    // Validate Mobile Number
    if (!preg_match("/^[6-9][0-9]{9}$/", $mnumber)) {
        echo "<script>alert('Invalid Mobile Number!'); window.history.back();</script>";
        exit();
    }

    // Validate Email (if entered)
    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Invalid Email Address!'); window.history.back();</script>";
        exit();
    }

    // Fetch Latitude and Longitude using OpenStreetMap API with cURL
    $full_address = urlencode($address . ', ' . $city . ', ' . $state);
    $api_url = "https://nominatim.openstreetmap.org/search?q={$full_address}&format=json&limit=1";
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $api_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0");
    $response = curl_exec($ch);
    curl_close($ch);
    
    $data = json_decode($response, true);

    if (!empty($data) && isset($data[0]['lat']) && isset($data[0]['lon'])) {
        $latitude = $data[0]['lat'];
        $longitude = $data[0]['lon'];
    } else {
        echo "<script>alert('Failed to fetch coordinates. Please enter a valid address.'); window.history.back();</script>";
        exit();
    }

    // Check if mobile number already exists
    $check_sql = "SELECT * FROM pumpregister WHERE mnumber = '$mnumber'";
    $check_result = mysqli_query($con, $check_sql);

    if (mysqli_num_rows($check_result) > 0) {
        echo "<script>alert('This mobile number is already registered. Please try with a different number.'); window.history.back();</script>";
        exit();
    }
 // Check if email exists
 $query = "SELECT * FROM pumpregister WHERE email = '$email'";
 $result = mysqli_query($con, $query);
 if (!$result) {
     die("Database Query Failed: " . mysqli_error($con));
 }

 if (mysqli_num_rows($result) > 0) {
     echo "<script>alert('Email already registered!'); window.history.back();</script>";
     exit();
 }

 // Generate OTP
 $otp = rand(100000, 999999);
 $_SESSION['email'] = $email;
 $_SESSION['otp'] = $otp;
 $_SESSION['pumpname'] = $pumpname;
 $_SESSION['address'] = $address;
 $_SESSION['state'] = $state;
 $_SESSION['city'] = $city;
 $_SESSION['mnumber'] = $mnumber;
 $_SESSION['password'] = $password;
 $_SESSION['latitude'] = $latitude;
 $_SESSION['longitude'] = $longitude;

 // Store OTP in database (expires in 10 minutes)
 mysqli_query($con, "INSERT INTO otp_verification (email, otp, expires_at) VALUES ('$email', '$otp', DATE_ADD(NOW(), INTERVAL 10 MINUTE))");

 // Send OTP via Email
 $mail = new PHPMailer(true);
 try {
     $mail->isSMTP();
     $mail->Host = 'smtp.gmail.com';
     $mail->SMTPAuth = true;
     $mail->Username = 'nw887059@gmail.com';  // Use your email
     $mail->Password = 'fwto anon uldv rqrt';  // Use Gmail App Password
     $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
     $mail->Port = 587;

     $mail->setFrom('your-email@gmail.com', 'CNG Service');
     $mail->addAddress($email);

     $mail->isHTML(true);
     $mail->Subject = 'Your OTP for Registration';
     $mail->Body = "Dear User,

        Your One-Time Password (OTP) for registration is: <b>$otp</b>.

        Please use this OTP to complete your registration. This OTP is valid for 10 minutes.

        If you did not request this OTP, please ignore this email.

        Best regards,
        EcoFuel Connect Team";

     if ($mail->send()) {
         header("Location: verify_otp.php");
             // Insert Query
              $sql = "INSERT INTO pumpregister (pumpname, address, state, city, mnumber, email, password, latitude, longitude) 
              VALUES ('$pname', '$address', '$state', '$city', '$mnumber', '$email', '$password', '$latitude', '$longitude')";

          if (mysqli_query($con, $sql)) {
          echo "<script>alert('Pump Registered Successfully!'); window.location.href='dashboard.php';</script>";
          } else {
          echo "<script>alert('Error: " . mysqli_error($con) . "');</script>";
          }
         exit();
     }
 } catch (Exception $e) {
     die("OTP Email Failed: " . $mail->ErrorInfo);
 }

}
?>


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
    <a class="navbar-brand" href="#">ECOFUEL <span>CONNECT</span></a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ml-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="about_us.php">About Us</a></li>
        <li class="nav-item"><a class="nav-link" href="search_cng.php">Search Pump</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Pump Login</a></li>
        <li class="nav-item"><a class="nav-link" href="admin_login.php">Admin Login</a></li>
      </ul>
    </div>
  </nav>

  <!-- Registration Form -->
  <div class="registration-container">
    <h3 class="text-center mb-4">Pump Registration</h3>
    <form method="post">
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

</body>
</html>
