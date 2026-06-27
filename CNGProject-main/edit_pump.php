<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit;
}
$con = mysqli_connect("localhost", "root", "", "cngdata");

$id = $_GET['id'];
$query = mysqli_query($con, "SELECT * FROM pumpregister WHERE id='$id'");
$pump = mysqli_fetch_assoc($query);

if (isset($_POST['update'])) {
    $pname = $_POST['pname'];
    $address = $_POST['address'];
    $state = $_POST['state'];
    $city = $_POST['city'];
    $mnumber = $_POST['mnumber'];
    $email = $_POST['email'];

    mysqli_query($con, "UPDATE pumpregister SET 
        pumpname='$pname', address='$address', state='$state', city='$city', 
        mnumber='$mnumber', email='$email' WHERE id='$id'");

    echo "<script>alert('Pump Updated Successfully!'); window.location='admin_dashboard.php';</script>";
}

$admin_name = isset($_SESSION['admin_name']) ? $_SESSION['admin_name'] : "Admin";
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Pump</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #e8e0d1; }
    .navbar { background-color: #800000; }
    .navbar-brand span { color: #4CAF50; font-weight: bold; }
    .navbar-nav .nav-link { color: white !important; margin-right: 15px; }
    .admin-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      background-color: #fff;
      padding: 15px 30px;
      border-radius: 10px;
      margin: 30px auto 0;
      max-width: 1200px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .admin-header h5 {
      margin: 0;
      color: #800000;
    }
    .btn-logout {
      background-color: #800000;
      color: white;
      border: none;
      padding: 8px 18px;
      border-radius: 8px;
    }
    .btn-logout:hover {
      background-color: #a00000;
    }
    .container {
      max-width: 600px;
      background: white;
      padding: 30px;
      margin-top: 30px;
      border-radius: 15px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">ECOFUEL <span>CONNECT</span></a>
  </div>
</nav>


<!-- Edit Form Container -->
<div class="container">
  <h4 class="mb-4 text-center">Edit Pump Details</h4>
  <form method="POST">
    <div class="mb-3">
      <label>Pump Name</label>
      <input type="text" class="form-control" name="pname" value="<?= $pump['pumpname'] ?>" required>
    </div>
    <div class="mb-3">
      <label>Address</label>
      <textarea class="form-control" name="address" required><?= $pump['address'] ?></textarea>
    </div>
    <div class="mb-3">
      <label>State</label>
      <input type="text" class="form-control" name="state" value="<?= $pump['state'] ?>" required>
    </div>
    <div class="mb-3">
      <label>City</label>
      <input type="text" class="form-control" name="city" value="<?= $pump['city'] ?>" required>
    </div>
    <div class="mb-3">
      <label>Mobile Number</label>
      <input type="text" class="form-control" name="mnumber" value="<?= $pump['mnumber'] ?>" required>
    </div>
    <div class="mb-3">
      <label>Email</label>
      <input type="email" class="form-control" name="email" value="<?= $pump['email'] ?>">
    </div>
    <button type="submit" name="update" class="btn btn-success">Update Pump</button>
    <a href="admin_dashboard.php" class="btn btn-secondary">Back</a>
  </form>
</div>

</body>
</html>
