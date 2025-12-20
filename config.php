<?php
$host = "localhost";
$user = "root";
$password = "Mysql@admin1";
$database = "studwork";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

?>
