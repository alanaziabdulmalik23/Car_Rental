<?php
$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db   = "rental_car_company";

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db);
if (!$conn) {
    die("database connection is failed: " . mysqli_connect_error());
}
?>




