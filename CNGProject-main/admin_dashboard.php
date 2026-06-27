<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit;
}

$con = mysqli_connect("localhost", "root", "", "cngdata");
$pumps = mysqli_query($con, "SELECT * FROM pumpregister");

$admin_name = isset($_SESSION['admin_name']) ? $_SESSION['admin_name'] : "Admin";
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #e8e0d1; }
    .navbar { background-color: #800000; }
    .navbar-brand span { color: #4CAF50; font-weight: bold; }
    .navbar-nav .nav-link { color: white !important; margin-right: 15px; }
    .container { margin-top: 30px; background: #fff; padding: 30px; border-radius: 15px; }
    .table th, .table td { vertical-align: middle; }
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
      text-decoration: none;
    }
    .btn-logout:hover {
      background-color: #a00000;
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

<!-- Admin Header -->
<div class="admin-header">
  <h5>Welcome, <?= htmlspecialchars($admin_name) ?></h5>
  <a href="admin_logout.php" class="btn btn-logout">Logout</a>
</div>

<!-- Pump List Container -->
<div class="container">
  <h3 class="text-center mb-4">All Registered Pumps</h3>
  
  <!-- Export Button -->
  <div class="d-flex justify-content-end mb-3">
    <form method="POST" action="export_excel.php">
      <button type="submit" name="export_excel" class="btn btn-success">Export to Excel</button>
    </form>
  </div>
  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>Pump Name</th>
        <th>Address</th>
        <th>State</th>
        <th>City</th>
        <th>Mobile</th>
        <th>Email</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php while($row = mysqli_fetch_assoc($pumps)) { ?>
      <tr>
        <td><?= htmlspecialchars($row['id']) ?></td>
        <td><?= htmlspecialchars($row['pumpname']) ?></td>
        <td><?= htmlspecialchars($row['address']) ?></td>
        <td><?= htmlspecialchars($row['state']) ?></td>
        <td><?= htmlspecialchars($row['city']) ?></td>
        <td><?= htmlspecialchars($row['mnumber']) ?></td>
        <td><?= htmlspecialchars($row['email']) ?></td>
        <td>
          <a href="edit_pump.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">Edit</a>
          <a href="delete_pump.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger"
             onclick="return confirm('Are you sure you want to delete this pump?');">Delete</a>
        </td>
      </tr>
      <?php } ?>
    </tbody>
  </table>
</div>

</body>
</html>
