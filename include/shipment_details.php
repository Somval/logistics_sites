<?php
// include/generate_shipment_pdf.php

require_once './fpdf186/fpdf.php';


$tracking = $_GET['tracking'] ?? '';
if (empty($tracking)) die('No tracking number.');

include(__DIR__ . '/../includes/connection.php');
$tracking = mysqli_real_escape_string($connect, $tracking);

// === Fetch Shipment ===
$sql = "SELECT b.*, p.* FROM bookings b 
        LEFT JOIN payments p ON b.tracking_number = p.tracking_number 
        WHERE b.tracking_number = '$tracking'";
$result = mysqli_query($connect, $sql);
if (!$result || mysqli_num_rows($result) == 0) die('Shipment not found.');
$data = mysqli_fetch_assoc($result);

// === Split Origin & Destination (from single field) ===
function splitLocation($str) {
    if (empty($str)) return ['city' => 'Unknown', 'country' => ''];
    $parts = array_map('trim', explode(',', $str));
    $city = $parts[0] ?? 'Unknown';
    $country = $parts[1] ?? '';
    return ['city' => $city, 'country' => $country];
}

$origin = splitLocation($data['origin'] ?? '');
$dest   = splitLocation($data['destination'] ?? '');

// === Start PDF ===
$pdf = new FPDF('P', 'mm', 'A4');
$pdf->AddPage();
$pdf->SetAutoPageBreak(true, 20);

// === Company Header ===
$pdf->SetFont('Helvetica', 'B', 16);
$pdf->SetTextColor(0, 100, 0);
$pdf->Cell(0, 10, 'GREENWAY LOGISTICS', 0, 1, 'C');
$pdf->Ln(3);
$pdf->SetFont('Helvetica', '', 11);
$pdf->SetTextColor(0, 0, 0);
$pdf->Cell(0, 8, 'Your sustainable shipping partner.', 0, 1, 'C');
$pdf->Ln(10);

// === Title ===
$pdf->SetFont('Helvetica', 'B', 14);
$pdf->Cell(0, 10, 'SHIPMENT TRACKING DETAILS', 0, 1, 'C');
$pdf->Ln(12);

// === Shipment Info ===
$pdf->SetFont('Helvetica', 'B', 11);
$pdf->Cell(95, 8, 'Tracking Number:', 0, 0);
$pdf->Cell(95, 8, 'Weight:', 0, 1);
$pdf->SetFont('Helvetica', '', 11);
$pdf->Cell(95, 8, $data['tracking_number'], 0, 0);
$pdf->Cell(95, 8, ($data['weight'] ?? 'N/A') . ' kg', 0, 1);

$pdf->SetFont('Helvetica', 'B', 11);
$pdf->Cell(95, 8, 'Status:', 0, 0);
$pdf->Cell(95, 8, 'Service Type:', 0, 1);
$pdf->SetFont('Helvetica', '', 11);
$pdf->Cell(95, 8, $data['status'] ?? 'In Transit', 0, 0);
$pdf->Cell(95, 8, $data['delivery_speed'] ?? 'International Express', 0, 1);
$pdf->Ln(10);

// === Delivery Info ===
$pdf->SetFont('Helvetica', 'B', 12);
$pdf->Cell(0, 10, 'Delivery Information', 'B', 1);
$pdf->Ln(5);

$pdf->SetFont('Helvetica', 'B', 11);
$pdf->Cell(95, 8, 'Origin:', 0, 0);
$pdf->Cell(95, 8, 'Estimated Delivery:', 0, 1);
$pdf->SetFont('Helvetica', '', 11);
$pdf->Cell(95, 8, $origin['city'] . ($origin['country'] ? ', ' . $origin['country'] : ''), 0, 0);
$pdf->Cell(95, 8, 'Pending', 0, 1);

$pdf->SetFont('Helvetica', 'B', 11);
$pdf->Cell(95, 8, 'Destination:', 0, 1);
$pdf->SetFont('Helvetica', '', 11);
$pdf->Cell(95, 8, $dest['city'] . ($dest['country'] ? ', ' . $dest['country'] : ''), 0, 1);
$pdf->Ln(10);

// === Sender & Receiver ===
$pdf->SetFont('Helvetica', 'B', 12);
$pdf->Cell(0, 10, 'Sender & Receiver Details', 'B', 1);
$pdf->Ln(5);

function printAddress($pdf, $label, $name, $address, $city, $country, $phone, $email) {
    $pdf->SetFont('Helvetica', 'B', 11);
    $pdf->Cell(95, 8, $label . ':', 0, 1);
    $pdf->SetFont('Helvetica', '', 11);
    $pdf->Cell(95, 7, $name, 0, 1);
    $pdf->MultiCell(95, 6, $address . "\n" . $city . ($country ? ', ' . $country : ''), 0, 'L');
    $pdf->Cell(95, 7, $phone, 0, 1);
    $pdf->Cell(95, 7, $email, 0, 1);
    $pdf->Ln(3);
}

// Sender
printAddress(
    $pdf, 'Sender',
    $data['full_name'] ?? 'N/A',
    $data['shipper_address'] ?? 'N/A',
    $origin['city'],
    $origin['country'],
    '+' . ($data['phone'] ?? 'N/A'),
    $data['email'] ?? 'N/A'
);

// Receiver
printAddress(
    $pdf, 'Receiver',
    $data['receiver_name'] ?? 'N/A',
    $data['receiver_address'] ?? 'N/A',
    $dest['city'],
    $dest['country'],
    '+' . ($data['receiver_phone'] ?? 'N/A'),
    $data['receiver_email'] ?? 'N/A'
);

// === Footer ===
$pdf->Ln(10);
$pdf->SetFont('Helvetica', '', 10);
$pdf->Cell(0, 8, 'Thank you for choosing Greenway Logistics.', 0, 1, 'C');
$pdf->Cell(0, 8, 'Generated on ' . date('d/m/Y, H:i:s'), 0, 1, 'C');
$pdf->Cell(0, 8, '© 2025 Greenway Logistics Inc.', 0, 1, 'C');

// === Output ===
$filename = "Shipment_{$data['tracking_number']}.pdf";
$pdf->Output('D', $filename);
?>