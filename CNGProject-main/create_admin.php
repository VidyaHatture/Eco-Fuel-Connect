<?php
$con = mysqli_connect("localhost", "root", "", "cngdata");

$username = "admin";
$plainPassword = "admin123";
$hashedPassword = password_hash($plainPassword, PASSWORD_BCRYPT);

$query = "INSERT INTO admin (username, password) VALUES ('$username', '$hashedPassword')";

if (mysqli_query($con, $query)) {
    echo "Admin created successfully.";
} else {
    echo "Error: " . mysqli_error($con);
}
?>
