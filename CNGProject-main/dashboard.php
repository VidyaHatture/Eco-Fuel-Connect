<?php
session_start();
$con = mysqli_connect("localhost", "root", "", "cngdata");

if (!$con) {
    die("<script>alert('Database Connection Failed!');</script>");
}

if (!isset($_SESSION['mnumber'])) {
    echo "<script>alert('User not found! Please login again.'); window.location.href='pump_login.php';</script>";
    exit();
}

$mnumber = $_SESSION['mnumber'];
$sql = "SELECT pumpname, state, city FROM pumpregister WHERE mnumber = '$mnumber'";
$result = mysqli_query($con, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    echo "<script>alert('User not found! Please login again.'); window.location.href='pump_login.php';</script>";
    exit();
}

$user = mysqli_fetch_assoc($result);
$pumpname = $user['pumpname'] ?? "Unknown";
$state = $user['state'] ?? "Not Set";
$city = $user['city'] ?? "Not Set";
$location = $city . ", " . $state;

if (isset($_POST['update_availability'])) {
    $availability = mysqli_real_escape_string($con, $_POST['availability']);
    $available_status = ($availability == "Available") ? 1 : 0;
    $update_status_sql = "UPDATE pumpregister SET available_status = '$available_status' WHERE mnumber = '$mnumber'";
    
    if (mysqli_query($con, $update_status_sql)) {
        echo "<script>alert('CNG Availability Updated Successfully!');</script>";
    } else {
        echo "<script>alert('Error Updating Availability!');</script>";
    }
}

if (isset($_POST['update_profile'])) {
    $new_pumpname = mysqli_real_escape_string($con, $_POST['pumpname']);
    $new_state = mysqli_real_escape_string($con, $_POST['state']);
    $new_city = mysqli_real_escape_string($con, $_POST['city']);
    $profile_sql = "UPDATE pumpregister SET pumpname='$new_pumpname', state='$new_state', city='$new_city' WHERE mnumber='$mnumber'";
    if (mysqli_query($con, $profile_sql)) {
        echo "<script>alert('Profile Updated Successfully!'); window.location.reload();</script>";
    } else {
        echo "<script>alert('Error Updating Profile!');</script>";
    }
}

$status_display_sql = "SELECT available_status FROM pumpregister WHERE mnumber = '$mnumber'";
$status_result = mysqli_query($con, $status_display_sql);
$status_row = mysqli_fetch_assoc($status_result);
$current_status = ($status_row['available_status'] == 1) ? "Available" : "Not Available";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pump Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #ece3d9;
        }
        .header, .footer {
            background-color: #7a0000;
            color: white;
            padding: 15px;
            text-align: center;
        }
        .footer p {
            margin: 0;
            font-size: 14px;
        }
        .dashboard-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            padding: 30px;
            max-width: 700px;
            margin: 40px auto;
        }
        .btn-green {
            background-color: #4CAF50;
            color: white;
            border: none;
        }
        .btn-green:hover {
            background-color: #45a049;
        }
        .form-control {
            margin-bottom: 15px;
        }
        .status-badge {
            font-weight: bold;
            padding: 5px 10px;
            border-radius: 20px;
            color: white;
            background-color: #4CAF50;
        }
        .status-not {
            background-color: #dc3545;
        }
    </style>
</head>
<body>

    <div class="header">
        <h3>ECOFUEL <span style="color: #4CAF50;">CONNECT</span></h3>
    </div>

    <div class="dashboard-card">
        <h3 class="text-center mb-3">Welcome, <b><?php echo $pumpname; ?></b> 👋</h3>
        <p class="text-center"><b>Mobile:</b> <?php echo $mnumber; ?> | <b>Location:</b> <?php echo $location; ?></p>
        <p class="text-center"><b>CNG Status:</b> 
            <span class="status-badge <?php echo ($current_status == 'Available') ? '' : 'status-not'; ?>">
                <?php echo $current_status; ?>
            </span>
        </p>

        <!-- Availability Section -->
        <h5 class="mt-4">⛽ Update CNG Availability</h5>
        <form method="POST">
            <select class="form-control" name="availability" required>
                <option value="">Select Availability</option>
                <option value="Available">Available</option>
                <option value="Not Available">Not Available</option>
            </select>
            <button type="submit" class="btn btn-green mt-2" name="update_availability">Update</button>
        </form>

        <!-- Update Profile Section -->
        <h5 class="mt-4">📝 Update Profile</h5>
        <form method="POST">
            <input type="text" class="form-control" name="pumpname" value="<?php echo $pumpname; ?>" required>
            <input type="text" class="form-control" name="state" value="<?php echo $state; ?>" required>
            <input type="text" class="form-control" name="city" value="<?php echo $city; ?>" required>
            <button type="submit" class="btn btn-primary mt-2" name="update_profile">Update Profile</button>
        </form>

        <!-- Logout -->
        <div class="text-center mt-4">
            <a href="logout.php" class="btn btn-danger">Logout</a>
        </div>
    </div>

    <div class="footer mt-4">
        <p>&copy; 2025 ECOFUEL CONNECT. All Rights Reserved.</p>
        <p>Contact Us: info@ecofuelconnect.com | +91 12345 67890</p>
    </div>

</body>
</html>
