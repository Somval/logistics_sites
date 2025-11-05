<?php
session_start();
require_once('../includes/connection.php'); // your mysqli connection

// Helper: Extract country from address
function getCountry($address) {
    $parts = array_map('trim', explode(',', $address));
    $country = strtoupper(end($parts));
    $map = [
        'UNITED STATES'=>'USA', 'US'=>'USA', 'U.S.A.'=>'USA',
        'UNITED KINGDOM'=>'UK', 'U.K.'=>'UK', 'GB'=>'UK'
    ];
    return $map[$country] ?? $country;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['book'])) {
    // Sanitize inputs
    $full_name = mysqli_real_escape_string($connect, $_POST['full_name']);
    $email     = mysqli_real_escape_string($connect, $_POST['email']);
    $phone     = mysqli_real_escape_string($connect, $_POST['phone']);
    $shipper_address = mysqli_real_escape_string($connect, $_POST['shipper_address']);
    
    $receiver_name = mysqli_real_escape_string($connect, $_POST['receiver_name']);
    $receiver_address = mysqli_real_escape_string($connect, $_POST['receiver_address']);
    $receiver_email = mysqli_real_escape_string($connect, $_POST['receiver_email']);
    $receiver_phone = mysqli_real_escape_string($connect, $_POST['receiver_phone']);
    
    // Shipment details
    $goods_type = mysqli_real_escape_string($connect, $_POST['goods_type']);
    $package_type = $_POST['package_type'];
    $num_packages = (int)$_POST['num_packages'];
    $weight = mysqli_real_escape_string($connect, $_POST['weight']);
    $dimension = mysqli_real_escape_string($connect, $_POST['dimension']);
    $value_usd = (float)$_POST['value_usd'];
    
    // Logistics
    $mode_transport = $_POST['mode_transport'];
    $delivery_speed = $_POST['delivery_speed'];
    $insurance = $_POST['insurance'];
    $special_handling = isset($_POST['special_handling']) ? implode(',', $_POST['special_handling']) : '';
    $pickup_date = $_POST['pickup_date'];
    $pickup_time = $_POST['pickup_time'];
    $delivery_deadline = $_POST['delivery_deadline'];
    $special_requirements = mysqli_real_escape_string($connect, $_POST['special_requirements']);

    // Auto: Origin & Destination
    $origin = getCountry($shipper_address);
    $destination = getCountry($receiver_address);

    // Generate Tracking Number
    $tracking_number = 'BD' . strtoupper(substr(md5(uniqid()), 0, 8));

    // Insert into DB
    $sql = "INSERT INTO bookings (
                tracking_number, full_name, email, phone, shipper_address,
                receiver_name, receiver_address,receiver_email,receiver_phone, origin, destination,
                goods_type, package_type, num_packages, weight, dimension, value_usd,
                mode_transport, delivery_speed, insurance, special_handling,
                pickup_date, pickup_time, delivery_deadline, special_requirements
            ) VALUES (
                '$tracking_number', '$full_name', '$email', '$phone', '$shipper_address',
                '$receiver_name', '$receiver_address', '$receiver_email','$receiver_phone', '$origin', '$destination',
                '$goods_type', '$package_type', $num_packages, '$weight', '$dimension', $value_usd,
                '$mode_transport', '$delivery_speed', '$insurance', '$special_handling',
                '$pickup_date', '$pickup_time', '$delivery_deadline', '$special_requirements'
            )";

   if (mysqli_query($connect, $sql)) {
        // Save tracking number in session
        $_SESSION['tracking_number'] = $tracking_number;
        $_SESSION['success_message'] = "Booking successful! Your tracking number is ready.";

        // Redirect to success page
        header("Location: ../success.php");
        exit;
    } else {
        $error = "Database error: " . mysqli_error($connect);
    }
}
?>