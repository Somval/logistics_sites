<?php
session_start();
if (!isset($_SESSION['adminemail'])) exit;
require_once('../includes/connection.php');

$tracking = 'BD' . strtoupper(substr(md5(uniqid()), 0, 8));
$origin = trim(explode(',', $_POST['shipper_address'])[count(explode(',', $_POST['shipper_address']))-1]);
$dest = trim(explode(',', $_POST['receiver_address'])[count(explode(',', $_POST['receiver_address']))-1]);

$sql = "INSERT INTO bookings (
    tracking_number, full_name, email, phone, shipper_address,
    receiver_name, receiver_address, receiver_email, receiver_phone,
    origin, destination, goods_type, weight, value_usd, special_handling,
    mode_transport, delivery_speed,special_requirements,pickup_date,pickup_time,delivery_deadline,package_type, num_packages, dimension, status
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Processing')";

$stmt = mysqli_prepare($connect, $sql);
mysqli_stmt_bind_param($stmt, 'ssssssssssssssssssssssss',
    $tracking,
    $_POST['full_name'], $_POST['email'], $_POST['phone'], $_POST['shipper_address'],
    $_POST['receiver_name'], $_POST['receiver_address'], $_POST['receiver_email'], $_POST['receiver_phone'],
    $origin, $dest,
    $_POST['goods_type'], $_POST['weight'], $_POST['value_usd'], $_POST['special_handling'],
    $_POST['mode_transport'], $_POST['delivery_speed'],$_POST['special_requirements'],$_POST['pickup_date'],$_POST['pickup_time'],$_POST['delivery_deadline'],$_POST['package_type'],$_POST['num_packages'],$_POST['dimension']
);
mysqli_stmt_execute($stmt);

$_SESSION['success'] = "Shipment <strong>$tracking</strong> created! Origin: $origin → $dest";
header('Location: ../admin/adminindex.php?page=addshipments');
exit;