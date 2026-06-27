<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit;
}

$con = mysqli_connect("localhost", "root", "", "cngdata");

// Set headers to force download Excel file
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=registered_pumps.xls");
header("Pragma: no-cache");
header("Expires: 0");

// Fetch pump data
$result = mysqli_query($con, "SELECT * FROM pumpregister");

// Start output buffer
echo "<table border='1'>";
echo "<tr>
        <th>ID</th>
        <th>Pump Name</th>
        <th>Address</th>
        <th>State</th>
        <th>City</th>
        <th>Mobile</th>
        <th>Email</th>
      </tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($row['id']) . "</td>";
    echo "<td>" . htmlspecialchars($row['pumpname']) . "</td>";
    echo "<td>" . htmlspecialchars($row['address']) . "</td>";
    echo "<td>" . htmlspecialchars($row['state']) . "</td>";
    echo "<td>" . htmlspecialchars($row['city']) . "</td>";
    echo "<td>" . htmlspecialchars($row['mnumber']) . "</td>";
    echo "<td>" . htmlspecialchars($row['email']) . "</td>";
    echo "</tr>";
}
echo "</table>";
?>
