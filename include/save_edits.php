<?php
session_start();
require_once('../includes/connection.php');
$id = (int)$_POST['id'];
$full_name = mysqli_real_escape_string($connect, $_POST['full_name']);
$origin = mysqli_real_escape_string($connect, $_POST['origin']);
$destination = mysqli_real_escape_string($connect, $_POST['destination']);
$status = mysqli_real_escape_string($connect, $_POST['status']);

mysqli_query($connect, "UPDATE bookings SET full_name='$full_name', origin='$origin', destination='$destination', status='$status' WHERE id=$id");
$_SESSION['msg'] = "Shipment updated!";
header('Location: ../admin/admineditshipment.php');
exit;