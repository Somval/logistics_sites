<?php
include('includes/header.php');
include('includes/connection.php');

function e($s)
{
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}
function formatMoney($v)
{
    return '$' . number_format($v, 2);
}

$tracking = trim($_GET['order_id'] ?? $_POST['order_id'] ?? '');
$shipment = null;
$payment  = null;
$error    = '';
$showPaymentForm = false;

if ($tracking !== '') {
    $tracking = mysqli_real_escape_string($connect, $tracking);

    // Get Shipment
    $sql = "SELECT * FROM bookings WHERE tracking_number = '$tracking' LIMIT 1";
    $result = mysqli_query($connect, $sql);
    if ($result && mysqli_num_rows($result) > 0) {
        $shipment = mysqli_fetch_assoc($result);

        // Get Payment
        $pay_sql = "SELECT * FROM payments WHERE tracking_number = '$tracking' LIMIT 1";
        $pay_result = mysqli_query($connect, $pay_sql);
        if ($pay_result && mysqli_num_rows($pay_result) > 0) {
            $payment = mysqli_fetch_assoc($pay_result);
        } else {
            $showPaymentForm = true;
        }
    } else {
        $error = '<div class="alert alert-danger text-center"><strong>Tracking number not found.</strong></div>';
    }
}

/* ---------- DYNAMIC PRICE CALCULATION ---------- */
$baseRate        = 50.00;
$speedMultiplier = match ($shipment['delivery_speed'] ?? 'Standard') {
    'Express'  => 2.5,
    'Priority' => 1.8,
    'Standard' => 1.0,
    default    => 1.0
};

$weight          = max(0.1, floatval($shipment['weight'] ?? 1));
$weightCost      = max(0, $weight - 1) * 15;

$origin = strtolower($shipment['origin'] ?? '');
$dest   = strtolower($shipment['destination'] ?? '');
$distanceCost = 0;
if (strpos($origin, 'usa') !== false && strpos($dest, 'europe') !== false) {
    $distanceCost = 120;
} elseif ($origin !== $dest) {
    $distanceCost = 80;
}

$shippingCost = $baseRate + ($baseRate * $speedMultiplier) + $weightCost + $distanceCost;
$insurance    = 0.00;
$additional   = 0.00;
$totalCost    = $shippingCost + $insurance + $additional;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Track Shipment</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        .tracking-header {
            text-align: center;
            background: #c10000;
            color: #fff;
            padding: 20px;
            border-radius: 8px;
        }

        .barcode {
            font-family: monospace;
            font-size: 30px;
            letter-spacing: 3px;
            background: #fff;
            color: #000;
            padding: 10px 15px;
            margin-top: 10px;
            border-radius: 6px;
            display: inline-block;
        }

        .yoo {
            margin: 50px auto;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            padding: 30px;
        }

        .progress-container {
            position: relative;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 40px auto;
            max-width: 600px;
            padding: 0 10px;
        }

        .progress-container .line {
            position: absolute;
            top: 22px;
            left: 10%;
            width: 80%;
            height: 4px;
            background: #555;
            border-radius: 2px;
        }

        .progress-container .line::before {
            content: "";
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 0;
            background: #c10000;
            border-radius: 2px;
            animation: fillProgress 2s ease forwards;
        }

        .step {
            position: relative;
            text-align: center;
            z-index: 1;
            width: 33%;
        }

        .step .circle {
            width: 45px;
            height: 45px;
            line-height: 45px;
            border-radius: 50%;
            background: #555;
            color: #fff;
            display: inline-block;
            font-weight: 600;
            transition: 0.3s;
        }

        .step.active .circle {
            background: #c10000;
            box-shadow: 0 0 10px rgba(193, 0, 0, 0.7);
        }

        .step p {
            margin-top: 10px;
            font-size: 15px;
            color: #aaa;
        }

        .step.active p {
            color: red;
            font-weight: 600;
        }

        @keyframes fillProgress {
            from {
                width: 0
            }

            to {
                width: 60%
            }
        }

        .shipment-item label {
            display: block;
            font-weight: 600;
            margin-bottom: 5px;
            font-size: 16px;
        }

        .shipment-item p {
            background: #f7f7f7;
            padding: 10px 14px;
            border-radius: 6px;
            margin: 0;
            border: 1px solid #eee;
        }

        .invoice-btn {
            background: #c10000;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .invoice-btn:hover {
            background: #a00000;
        }

        .d-none {
            display: none !important;
        }

        .badge-warning {
            background: #ffc107;
            color: #212529;
        }
    </style>
</head>

<body>

    <div class="no-bottom no-top" id="content">
        <!-- ... your header HTML (unchanged) ... -->
        <section id="subheader" class="text-light sm-mt-90 relative rounded-1 overflow-hidden m-3" data-bgimage="url(assets/images/7.webp) center">
            <div class="container relative z-2">
                <div class="row gy-4 gx-5 align-items-center">
                    <div class="col-lg-12">
                        <h1 class="split">Track Your Package</h1>
                        <ul class="crumb wow fadeInUp">
                            <li><a href="index.html">Home</a></li>
                            <li class="active">Track Your Package</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="sw-overlay op-4"></div>
        </section>

        <section class="m-3 p-0 relative overflow-hidden">
            <div class="container-fluid relative z-1">
                <div class="row g-3">
                    <div class="col-lg-12">
                        <div class="h-100 relative bg-color p-5 text-light rounded-1">
                            <form method="get" class="row align-items-center justify-content-end relative z-2">
                                <div class="col-md-9">
                                    <input class="form-underline mb-0 no-border fs-18" name="order_id" placeholder="Enter your tracking number..." type="text" value="<?= e($tracking) ?>" required>
                                </div>
                                <div class="col-md-3">
                                    <button type="submit" class="btn-main bg-white text-dark fx-slide w-100">Track It</button>
                                </div>
                            </form>
                            <div class="spacer-double"></div>
                            <div class="col-lg-4 pos-sm-relative bottom-0 mb-5">
                                <p class="wow fadeInUp" data-wow-delay=".6s">
                                    Track your package with our trusted logistics service...
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="container">
                    <div class="row g-4 justify-content-center">
                        <div class="col-lg-12">

                            <?= $error ?>

                            <?php if ($shipment): ?>
                                <div id="resultBlock">
                                    <!-- TRACKING HEADER -->
                                    <div class="yoo">
                                        <div class="tracking-header">
                                            <div>Tracking Number</div>
                                            <div class="barcode"><?= e($shipment['tracking_number']) ?></div>
                                            <div>Status: <strong><?= e($shipment['status'] ?? 'Processing') ?></strong></div>
                                        </div>
                                    </div>

                                    <!-- PROGRESS BAR (unchanged) -->
                                    <div class="tracking-progress my-4">
                                        <h4 class="text-uppercase mb-3">Shipment Progress</h4>
                                        <div class="progress-container">
                                            <div class="line"></div>
                                            <?php
                                            $statusMap = ['Processing' => 1, 'In Transit' => 2, 'Delivered' => 3];
                                            $active = $statusMap[$shipment['status'] ?? ''] ?? 0;
                                            $steps = ['Processing', 'In Transit', 'Delivered'];
                                            $icons = ['fa-box', 'fa-truck', 'fa-check'];
                                            foreach ($steps as $i => $label):
                                                $isActive = ($i + 1) <= $active;
                                            ?>
                                                <div class="step <?= $isActive ? 'active' : '' ?>">
                                                    <div class="circle"><i class="fas <?= $icons[$i] ?>"></i></div>
                                                    <p><?= $label ?></p>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>

                                    <!-- SHIPMENT DETAILS (unchanged) -->
                                    <div class="yoo">
                                        <div class="row g-4 gy-2">
                                            <div class="col-md-12">
                                                <h3>Shipment Information</h3>
                                            </div>
                                            <div class="col-md-6 shipment-item"><label>Status:</label>
                                                <p><?= e($shipment['status'] ?? '-') ?></p>
                                            </div>
                                            <div class="col-md-6 shipment-item"><label>Delivery Speed:</label>
                                                <p><?= e($shipment['delivery_speed'] ?? '-') ?></p>
                                            </div>
                                            <div class="col-md-6 shipment-item"><label>Weight:</label>
                                                <p><?= e($shipment['weight'] ?? '-') ?></p>
                                            </div>
                                            <div class="col-md-6 shipment-item"><label>Dimensions:</label>
                                                <p><?= e($shipment['dimension'] ?? '-') ?></p>
                                            </div>

                                            <div class="spacer-single"></div>
                                            <div class="col-md-12 mt-3">
                                                <h3>Delivery Information</h3>
                                            </div>
                                            <div class="col-md-6 shipment-item"><label>Origin:</label>
                                                <p><?= e($shipment['origin'] ?? '-') ?></p>
                                            </div>
                                            <div class="col-md-6 shipment-item"><label>Destination:</label>
                                                <p><?= e($shipment['destination'] ?? '-') ?></p>
                                            </div>

                                            <div class="spacer-single"></div>
                                            <div class="col-md-12 mt-3">
                                                <h3>Sender & Receiver</h3>
                                            </div>
                                            <div class="col-md-12 mt-3">
                                                <h4><i class="fas fa-user"></i> Sender</h4>
                                            </div>
                                            <div class="col-md-6 shipment-item"><label>Name:</label>
                                                <p><?= e($shipment['full_name'] ?? '-') ?></p>
                                            </div>
                                            <div class="col-md-6 shipment-item"><label>Address:</label>
                                                <p><?= e($shipment['shipper_address'] ?? '-') ?></p>
                                            </div>
                                            <div class="col-md-6 shipment-item"><label>Phone:</label>
                                                <p><?= e($shipment['phone'] ?? '-') ?></p>
                                            </div>
                                            <div class="col-md-6 shipment-item"><label>Email:</label>
                                                <p><?= e($shipment['email'] ?? '-') ?></p>
                                            </div>

                                            <div class="col-md-12 mt-3">
                                                <h4><i class="fas fa-user"></i> Receiver</h4>
                                            </div>
                                            <div class="col-md-6 shipment-item"><label>Name:</label>
                                                <p><?= e($shipment['receiver_name'] ?? '-') ?></p>
                                            </div>
                                            <div class="col-md-6 shipment-item"><label>Address:</label>
                                                <p><?= e($shipment['receiver_address'] ?? '-') ?></p>
                                            </div>
                                            <div class="col-md-6 shipment-item"><label>Phone:</label>
                                                <p><?= e($shipment['receiver_phone'] ?? '-') ?></p>
                                            </div>
                                            <div class="col-md-6 shipment-item"><label>Email:</label>
                                                <p><?= e($shipment['receiver_email'] ?? '-') ?></p>
                                            </div>

                                        </div>
                                        <div class="spacer-single"></div>

                                        <!-- ==================== PAYMENT & INVOICE ==================== -->
                                        <ul class="d-tab-c">
                                            <li>
                                                <div class="accordion">
                                                    <div class="accordion-section">
                                                        <div class="accordion-section-title" data-tab="#accordion-a1">Payment & Invoice</div>
                                                        <div class="accordion-section-content" id="accordion-a1">

                                                            <?php if ($payment): ?>
                                                                <!-- ALREADY HAS INVOICE (Pending or Paid) -->
                                                                <div class="row">
                                                                    <div class="col-md-6 shipment-item"><label>Invoice:</label>
                                                                        <p><?= e($payment['invoice_number']) ?></p>
                                                                    </div>
                                                                    <div class="col-md-6 shipment-item"><label>Status:</label>
                                                                        <p><span class="badge <?= $payment['payment_status'] == 'Paid' ? 'bg-success' : 'bg-warning' ?>">
                                                                                <?= e($payment['payment_status']) ?>
                                                                            </span></p>
                                                                    </div>
                                                                    <div class="col-md-6 shipment-item"><label>Method:</label>
                                                                        <p><?= e($payment['payment_method']) ?></p>
                                                                    </div>
                                                                    <div class="col-md-6 shipment-item"><label>Date:</label>
                                                                        <p><?= e($payment['payment_date']) ?></p>
                                                                    </div>
                                                                    <div class="col-md-6 shipment-item"><label>Shipping:</label>
                                                                        <p><?= formatMoney($payment['shipping_cost']) ?></p>
                                                                    </div>
                                                                    <div class="col-md-6 shipment-item"><label>Insurance:</label>
                                                                        <p><?= formatMoney($payment['insurance_cost']) ?></p>
                                                                    </div>
                                                                   
                                                                    <div class="col-md-6 shipment-item"><label>Total:</label>
                                                                        <p><strong><?= formatMoney($payment['total_cost']) ?></strong></p>
                                                                    </div>
                                                                    <div class="col-12 text-center mt-3">
                                                                        <a href="include/generate_invoice.php?tracking=<?= urlencode($tracking) ?>" class="btn invoice-btn" target="_blank">
                                                                            <i class="fas fa-file-pdf"></i> Download Invoice (PDF)
                                                                        </a>
                                                                    </div>
                                                                </div>

                                                            <?php else: ?>
                                                                <!-- NO INVOICE YET → SHOW FORM -->
                                                                <div id="payment-pending">
                                                                    <form id="invoice-form" class="row g-3">
                                                                        <input type="hidden" name="tracking_number" value="<?= e($tracking) ?>">
                                                                        <input type="hidden" name="shipping_cost" value="<?= number_format($shippingCost, 2) ?>">
                                                                        <input type="hidden" name="insurance_cost" value="0.00">
                                                                        <input type="hidden" name="additional_fees" value="0.00">

                                                                        <div class="col-md-6">
                                                                            <label>Payment Method <span class="text-danger">*</span></label>
                                                                            <select name="payment_method" class="form-control" required>
                                                                                <option value="">-- Select --</option>
                                                                                <option value="PayPal">PayPal</option>
                                                                                <option value="XRP">XRP (Cryptocurrency)</option>
                                                                            </select>
                                                                        </div>

                                                                        <div class="col-md-6">
                                                                            <label>Insurance (optional)</label>
                                                                            <input type="number" step="0.01" min="0" name="insurance_cost" class="form-control" placeholder="0.00" value="0.00">
                                                                            <small class="text-muted">Add insurance for extra protection</small>
                                                                        </div>

                                                                        <div class="col-12">
                                                                            <div class="alert alert-info">
                                                                                <strong>Estimated Total: <span id="calc-total">$<?= number_format($totalCost, 2) ?></span></strong><br>
                                                                                <small id="calc-breakdown">
                                                                                    Base: $<?= number_format($baseRate, 2) ?> |
                                                                                    Speed (<?= e($shipment['delivery_speed'] ?? 'Standard') ?>): x<?= $speedMultiplier ?> |
                                                                                    Weight (<?= $weight ?> kg): +$<?= number_format($weightCost, 2) ?>
                                                                                    <?php if ($distanceCost): ?> | Distance: +$<?= number_format($distanceCost, 2) ?><?php endif; ?>
                                                                                </small>
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-12 text-center">
                                                                            <button type="submit" id="generate-btn" class="btn btn-success btn-lg">
                                                                                <i class="fas fa-file-invoice-dollar"></i> Generate Invoice
                                                                            </button>
                                                                        </div>
                                                                    </form>
                                                                </div>

                                                                <!-- placeholder for generated invoice -->
                                                                <div id="invoice-generated" class="d-none"></div>
                                                            <?php endif; ?>

                                                        </div>
                                                    </div>
                                                </div>
                                            </li>
                                        </ul>
                                        <!-- ============================================================ -->

                                        <div class="col-12 text-center mt-2">
                                            <a href="include/shipment_details.php?tracking=<?= urlencode($tracking) ?>" class="btn btn-success" target="_blank">
                                                <i class="fas fa-file-pdf"></i> Print Full Shipment Details (PDF)
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- ==================== JAVASCRIPT ==================== -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.getElementById('invoice-form');
            const btn = document.getElementById('generate-btn');
            const pendingDiv = document.getElementById('payment-pending');
            const targetDiv = document.getElementById('invoice-generated');
            const insInput = form.querySelector('[name="insurance_cost"]');
            const totalSpan = document.getElementById('calc-total');

            const baseTotal = <?= $shippingCost ?>; // shipping only

            // live total update
            const updateTotal = () => {
                const ins = parseFloat(insInput.value) || 0;
                totalSpan.textContent = '$' + (baseTotal + ins).toFixed(2);
            };
            insInput.addEventListener('input', updateTotal);

            // submit → AJAX
            form.addEventListener('submit', async e => {
                e.preventDefault();
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Generating...';

                const fd = new FormData(form);
                try {
                    const resp = await fetch('include/generate_invoice_ajax.php', {
                        method: 'POST',
                        body: fd
                    });
                    const data = await resp.json();

                    if (data.success) {
                        pendingDiv.classList.add('d-none');
                        targetDiv.innerHTML = data.html;
                        targetDiv.classList.remove('d-none');

                        // change button to download
                        btn.textContent = 'Download Invoice';
                        btn.type = 'button';
                        btn.className = 'btn invoice-btn';
                        btn.onclick = () => window.open('include/generate_invoice.php?tracking=<?= urlencode($tracking) ?>', '_blank');
                    } else {
                        alert('Error: ' + data.msg);
                        btn.disabled = false;
                        btn.innerHTML = '<i class="fas fa-file-invoice-dollar"></i> Generate Invoice';
                    }
                } catch (err) {
                    alert('Network error');
                    console.error(err);
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fas fa-file-invoice-dollar"></i> Generate Invoice';
                }
            });
        });
    </script>
    <!-- ==================================================== -->

    <?php include('includes/footer.php'); ?>
</body>

</html>