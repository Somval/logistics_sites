<?php
// include/generate_invoice_ajax.php
header('Content-Type: application/json');
require_once '../includes/connection.php';

function e($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
function formatMoney($v) { return '$' . number_format($v, 2); }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success'=>false,'msg'=>'Invalid request']);
    exit;
}

$tracking   = $_POST['tracking_number'] ?? '';
$method     = $_POST['payment_method'] ?? '';
$insurance  = (float)($_POST['insurance_cost'] ?? 0);
$additional = (float)($_POST['additional_fees'] ?? 0);
$shipping   = (float)($_POST['shipping_cost'] ?? 0);
$total      = $shipping + $insurance + $additional;

if (empty($tracking) || empty($method)) {
    echo json_encode(['success'=>false,'msg'=>'Missing data']);
    exit;
}

// 1. Generate invoice number
$invoice = 'INV-' . strtoupper(substr($tracking,0,6)) . '-' . date('ymd') . str_pad(rand(0,999),3,'0',STR_PAD_LEFT);

// 2. Insert into DB (status = Pending)
$now = date('Y-m-d H:i:s');
$sql = "INSERT INTO payments 
        (tracking_number, invoice_number, payment_method, payment_status,
         shipping_cost, insurance_cost, additional_fees, total_cost, payment_date)
        VALUES (?,?,?,?,?,?,?,?,?)";

$stmt = mysqli_prepare($connect, $sql);
$status = 'Pending';
mysqli_stmt_bind_param($stmt, 'ssssdddds',
    $tracking, $invoice, $method, $status,
    $shipping, $insurance, $additional, $total, $now);

$ok = mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

if (!$ok) {
    echo json_encode(['success'=>false,'msg'=>'Database error']);
    exit;
}

// 3. Return HTML
ob_start();
?>
<div class="row">
    <div class="col-md-6 shipment-item"><label>Invoice:</label><p><?= e($invoice) ?></p></div>
    <div class="col-md-6 shipment-item"><label>Status:</label>
        <p><span class="badge bg-warning">Pending</span></p>
    </div>
    <div class="col-md-6 shipment-item"><label>Method:</label><p><?= e($method) ?></p></div>
    <div class="col-md-6 shipment-item"><label>Date:</label><p><?= $now ?></p></div>
    <div class="col-md-6 shipment-item"><label>Shipping:</label><p><?= formatMoney($shipping) ?></p></div>
    <div class="col-md-6 shipment-item"><label>Insurance:</label><p><?= formatMoney($insurance) ?></p></div>
    <div class="col-md-6 shipment-item"><label>Fees:</label><p><?= formatMoney($additional) ?></p></div>
    <div class="col-md-6 shipment-item"><label>Total:</label><p><strong><?= formatMoney($total) ?></strong></p></div>

    <div class="col-12 text-center mt-3">
        <a href="include/generate_invoice.php?tracking=<?= urlencode($tracking) ?>" 
           class="btn invoice-btn" target="_blank">
            <i class="fas fa-file-pdf"></i> Download Invoice (PDF)
        </a>
    </div>
</div>
<?php
$html = ob_get_clean();

echo json_encode([
    'success' => true,
    'html'    => $html,
    'total'   => formatMoney($total),
    'method'  => e($method)
]);
exit;