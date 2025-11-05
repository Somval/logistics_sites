<?php
session_start();
if (!isset($_SESSION['tracking_number'])) {
    header("Location: book_delivery.php");
    exit;
}

$tracking_number = $_SESSION['tracking_number'];
unset($_SESSION['tracking_number'], $_SESSION['success_message']);
?>

<?php include('includes/header.php'); ?> 

<style>
    .tracking-box {
        background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        border: 2px dashed #c10000;
        border-radius: 12px;
        padding: 20px;
        text-align: center;
        font-family: 'Courier New', monospace;
        font-size: 28px;
        font-weight: bold;
        letter-spacing: 3px;
        color: #c10000;
        margin: 20px 0;
        position: relative;
    }
    .copy-btn {
        position: absolute;
        top: 50%;
        right: 15px;
        transform: translateY(-50%);
        background: #c10000;
        color: white;
        border: none;
        padding: 8px 12px;
        border-radius: 6px;
        cursor: pointer;
        font-size: 16px;
    }
    .copy-btn:hover { background: #a00000; }
</style>

<!-- content begin -->
<div class="no-bottom no-top" id="content">
    <div id="top"></div>

    <section id="subheader" class="text-light sm-mt-90 relative rounded-1 overflow-hidden m-3" 
             data-bgimage="url(assets/images/7.webp) center">
        <div class="container relative z-2">
            <div class="row gy-4 gx-5 align-items-center">
                <div class="col-lg-12">
                    <h1 class="split">Get Your Tracking Number</h1>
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
                    <div class="h-100 relative bg-color p-5 text-light rounded-1 text-center">
                        <div class="spacer-single"></div>

                        <div class="success-container">
                            <h2 class="text-white">Booking Successful!</h2>
                            <p class="text-white">Thank you for booking your delivery with us.</p>
                            <p class="text-white">Your Tracking Number:</p>

                            <div class="tracking-box">
                                <?= htmlspecialchars($tracking_number) ?>
                                <button class="copy-btn" onclick="copyTracking()">
                                    <i class="fas fa-copy"></i>
                                </button>
                            </div>

                            <p class="text-white">
                                <strong>Tip:</strong> Save this number to track your shipment anytime.
                            </p>

                            <div class="mt-3">
                                <a href="track.php" class="btn-main" style="border: 1px solid white;">
                                    Track Delivery
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<!-- content close -->

<script>
function copyTracking() {
    const text = <?= json_encode($tracking_number) ?>;
    navigator.clipboard.writeText(text).then(() => {
        const btn = document.querySelector('.copy-btn');
        const original = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-check"></i>';
        setTimeout(() => btn.innerHTML = original, 2000);
    });
}
</script>

<?php include('includes/footer.php'); ?>  <!-- CORRECT PATH -->