<?php
$host = "localhost";
$username = "root";
$password = "";
$dbname = "logistics_db";

$connect = mysqli_connect($host, $username, $password, $dbname);

if (!$connect) {
    die("Connection failed: " . mysqli_connect_error());
}
?>