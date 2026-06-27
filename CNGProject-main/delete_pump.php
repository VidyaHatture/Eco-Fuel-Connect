<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit;
}
if (isset($_GET['id'])) {
    $con = mysqli_connect("localhost", "root", "", "cngdata");
    $id = mysqli_real_escape_string($con, $_GET['id']);
    $delete = mysqli_query($con, "DELETE FROM pumpregister WHERE id='$id'");

    if ($delete) {
        echo "<script>alert('Pump deleted successfully.'); window.location='admin_dashboard.php';</script>";
    } else {
        echo "<script>alert('Failed to delete pump.'); window.location='admin_dashboard.php';</script>";
    }
} else {
    header("Location: admin_dashboard.php");
    exit;
}
