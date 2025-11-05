<?php
session_start();
require_once('../includes/connection.php');

$id = (int)$_POST['id'];
$total_cost  = (float)$_POST['total_cost'];
$shipping_cost = (float)$_POST['shipping_cost'];
$insurance_cost = (float)$_POST['insurance_cost'];
$payment_status = mysqli_real_escape_string($connect, $_POST['payment_status']);

mysqli_query($connect, "UPDATE payments SET total_cost='$total_cost', insurance_cost= '$insurance_cost', shipping_cost= '$shipping_cost', payment_status='$payment_status' WHERE id=$id");
$_SESSION['msg'] = "Payment #$id saved!";
header('Location: ../admin/adminindex.php');
exit;