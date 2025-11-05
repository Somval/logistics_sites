<?php
session_start();
include('../includes/connection.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('Invalid request.');
}

// === GET AND VALIDATE POST DATA ===
$tracking        = mysqli_real_escape_string($connect, $_POST['tracking_number'] ?? '');
$method          = mysqli_real_escape_string($connect, $_POST['payment_method'] ?? '');
$shipping        = floatval($_POST['shipping_cost'] ?? 0);
$insurance       = floatval($_POST['insurance_cost'] ?? 0);
$fees            = floatval($_POST['additional_fees'] ?? 0);
$total           = $shipping + $insurance + $fees;

if (empty($tracking) || empty($method) || $total <= 0) {
    die('Error: Missing or invalid payment details.');
}

// === GENERATE INVOICE ===
$invoice = 'INV-' . strtoupper(substr(md5($tracking . time()), 0, 8));

// === INSERT PAYMENT ===
$sql = "INSERT INTO payments 
        (tracking_number, invoice_number, payment_method, total_cost,
         shipping_cost, insurance_cost, additional_fees, payment_date, status)
        VALUES 
        ('$tracking', '$invoice', '$method', '$total',
         '$shipping', '$insurance', '$fees', NOW(), 'Paid')";

if (mysqli_query($connect, $sql)) {
    // Update booking
    mysqli_query($connect, "UPDATE bookings SET status = 'In Transit' WHERE tracking_number = '$tracking'");
    
    // Optional: Save cost to bookings
    mysqli_query($connect, "UPDATE bookings 
                            SET shipping_cost = '$shipping', 
                                insurance_cost = '$insurance',
                                total_cost = '$total'
                            WHERE tracking_number = '$tracking'");

    unset($_SESSION['payment_data']);
    header("Location: ../track.php?order_id=$tracking&paid=1");
    exit();
} else {
    echo "Payment failed: " . mysqli_error($connect);
}
?>