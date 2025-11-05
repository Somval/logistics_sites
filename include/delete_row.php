<?php
session_start();
require_once('../includes/connection.php');
$id = (int)$_GET['id'];
mysqli_query($connect, "DELETE FROM bookings WHERE id=$id");
$_SESSION['success'] = "Shipment deleted forever!";
header('Location: ../admin/adminindex.php?page=editshipments');
exit;