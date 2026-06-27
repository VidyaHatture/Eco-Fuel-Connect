<?php
$host = "localhost";
$user = "root";  // Default for XAMPP/WAMP
$password = "";
$dbname = "cngdata";

$con = mysqli_connect($host, $user, $password, $dbname);

// Check connection
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
