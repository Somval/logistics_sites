<?php
include('includes/db.php');
if (isset($_POST['book'])) {
    // Personal info
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    // Receiver info
    $receiver_name = $_POST['receiver_name'];
    $receiver_email = $_POST['receiver_email'];
    $receiver_phone = $_POST['receiver_phone'];
    $receiver_address = $_POST['receiver_address'];

    // Shipment details
    $goods_type = $_POST['goods_type'];
    $package_type = $_POST['package_type'];
    $num_packages = $_POST['num_packages'];
    $weight = $_POST['weight'];
    $dimension = $_POST['dimension'];
    $value_usd = $_POST['value_usd'];

    // Logistics options
    $mode_transport = $_POST['mode_transport'];
    $delivery_speed = $_POST['delivery_speed'];
    $insurance = isset($_POST['insurance']) ? 1 : 0;
    $special_handling = isset($_POST['special_handling']) ? implode(", ", $_POST['special_handling']) : '';

    // Schedule
    $pickup_date = $_POST['pickup_date'];
    $pickup_time = $_POST['pickup_time'];
    $delivery_deadline = $_POST['delivery_deadline'];
    $special_requirements = $_POST['special_requirements'];

    $payment_method = $_POST['payment_method'];
    $payment_status = $_POST['payment_status'];


    // Generate tracking number
    $tracking_number = strtoupper(substr(md5(time() . rand()), 0, 10));

    $status = 'Pending';

    // Insert into database
    $sql = "INSERT INTO bookings (full_name, email, phone, address, receiver_name, receiver_email, receiver_phone, receiver_address, goods_type, package_type, num_packages, weight, dimension, value_usd, mode_transport, delivery_speed, insurance, special_handling, pickup_date, pickup_time, delivery_deadline, special_requirements, tracking_number,status,payment_method,payment_status)
            VALUES ('$full_name', '$email', '$phone', '$address', '$receiver_name', '$receiver_email', '$receiver_phone', '$receiver_address', '$goods_type', '$package_type', '$num_packages', '$weight', '$dimension', '$value_usd', '$mode_transport', '$delivery_speed', '$insurance', '$special_handling', '$pickup_date', '$pickup_time', '$delivery_deadline', '$special_requirements', '$tracking_number', '$status','$payment_method','$payment_status')";

    if (mysqli_query($conn, $sql)) {
        // Redirect to success page and send tracking number in the URL
        header("Location: success.php?tracking=" . urlencode($tracking_number));
        exit();
    } else {
        echo "<p>Error: " . mysqli_error($conn) . "</p>";
    }
    mysqli_close($conn);
// {} else {
//     header("Location:book_delivery.php");
//     exit();
// }
}