<?php
$con = mysqli_connect("localhost", "root", "", "cngdata");

$search_term = "";
$pumps = [];

if (isset($_GET['search'])) {
    $search_term = mysqli_real_escape_string($con, $_GET['search']);
    $query = "SELECT * FROM pumpregister WHERE pumpname LIKE '%$search_term%'";
    $result = mysqli_query($con, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $pumps[] = $row;
        }
    }
}
?>
