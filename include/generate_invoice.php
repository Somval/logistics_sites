<?php
// include/generate_invoice.php

require_once './fpdf186/fpdf.php';

$tracking = $_GET['tracking'] ?? '';
if (empty($tracking)) die('No tracking number.');

include(__DIR__ . '/../includes/connection.php');
$tracking = mysqli_real_escape_string($connect, $tracking);

$sql = "SELECT b.*, p.* FROM bookings b 
        LEFT JOIN payments p ON b.tracking_number = p.tracking_number 
        WHERE b.tracking_number = '$tracking'";
$result = mysqli_query($connect, $sql);
if (!$result || mysqli_num_rows($result) == 0) die('Not found.');
$data = mysqli_fetch_assoc($result);

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Helvetica', 'B', 18);
$pdf->SetTextColor(193, 0, 0);
$pdf->Cell(0, 15, 'INVOICE', 0, 1, 'C');
$pdf->Ln(5);

$pdf->SetFont('Helvetica', '', 12);
$pdf->SetTextColor(0, 0, 0);
$pdf->Cell(0, 8, "Invoice: {$data['invoice_number']}", 0, 1);
$pdf->Cell(0, 8, "Date: " . date('M j, Y', strtotime($data['payment_date'])), 0, 1);
$pdf->Cell(0, 8, "Tracking: {$data['tracking_number']}", 0, 1);
$pdf->Ln(10);

$pdf->SetFont('Helvetica', 'B', 12);
$pdf->Cell(0, 10, "Route: {$data['origin']} to {$data['destination']}", 0, 1);
$pdf->Ln(5);

$pdf->SetFillColor(240, 240, 240);
$pdf->Cell(120, 10, 'Description', 1, 0, 'L', true);
$pdf->Cell(50, 10, 'Amount', 1, 1, 'R', true);

$items = [
    'Shipping Cost'   => $data['shipping_cost'],
    'Insurance'       => $data['insurance_cost'],
    'Additional Fees' => $data['additional_fees'],
];
foreach ($items as $desc => $amt) {
    $pdf->Cell(120, 10, $desc, 1);
    $pdf->Cell(50, 10, '$' . number_format($amt, 2), 1, 1, 'R');
}

$pdf->SetFont('Helvetica', 'B', 12);
$pdf->Cell(120, 10, 'TOTAL', 1);
$pdf->Cell(50, 10, '$' . number_format($data['total_cost'], 2), 1, 1, 'R');

$pdf->Ln(15);
$pdf->SetFont('Helvetica', 'I', 10);
$pdf->Cell(0, 10, 'Thank you!', 0, 1, 'C');

$pdf->Output('D', "Invoice_{$data['invoice_number']}.pdf");
?>