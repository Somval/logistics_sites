 <?php include('includes/header.php');
    include('includes/connection.php');
    
    function e($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
    function formatMoney($v) { return '$' . number_format($v, 2); }

    $tracking = trim($_GET['order_id'] ?? '');
    $shipment = null;
    $error    = '';

    if ($tracking !== '') {
        try {
            $stmt = $pdo->prepare('SELECT * FROM shipments WHERE tracking_number = ? LIMIT 1');
            $stmt->execute([$tracking]);
            $shipment = $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            $error = 'Database error. Please try again later.';
        }
    }
    ?>
 <style>
    
.tracking-header {
  text-align: center;
  background: #c10000;
  color: #fff;
  padding: 20px;
  border-radius: 8px;
}

.tracking-header .barcode {
  font-family: monospace;
  font-size: 30px;
  letter-spacing: 3px;
  background: #fff;
  color: #000;
  display: inline-block;
  padding: 10px 15px;
  margin-top: 10px;
  border-radius: 6px;
}

.yoo {
  /* max-width: 760px; */
  margin: 50px auto;
  background: #fff;
  border-radius: 10px;
  box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
  padding: 30px;
}

.tracking-progress {
  text-align: center;
  color: #fff;
  font-family: "Poppins", sans-serif;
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

/* Base line */
.progress-container .line {
  position: absolute;
  top: 22px;
  left: 10%;
  width: 80%;
  height: 4px;
  background-color: #555;
  border-radius: 2px;
  overflow: hidden;
}

/* Animated red progress line */
.progress-container .line::before {
  content: "";
  position: absolute;
  left: 0;
  top: 0;
  height: 100%;
  width: 0;
  background-color: #c10000;
  border-radius: 2px;
  animation: fillProgress 2s ease forwards;
}

/* Circles for steps */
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
  background-color: #555;
  color: #fff;
  display: inline-block;
  font-weight: 600;
  transition: 0.3s;
}

.step.active .circle {
  background-color: #c10000;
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

/* Animation for progress line */
@keyframes fillProgress {
  from {
    width: 0;
  }
  to {
    width: 60%; /* Adjust depending on how far progress should go */
  }
}
.shipment-item {
  margin-bottom: 18px;
}

.shipment-item label {
  display: block;
  font-weight: 600;
  color: #000;
  margin-bottom: 5px;
  font-size: 16px;
}

.shipment-item p {
  background: #f7f7f7;
  padding: 10px 14px;
  border-radius: 6px;
  margin: 0;
  color: #444;
  font-size: 15px;
  border: 1px solid #eee;
}
.hidden { display: none; }
.error { color: red; font-weight: bold; text-align: center; margin-top: 20px; }
</style>
        <!-- content begin -->
        <div class="no-bottom no-top" id="content">

            <div id="top"></div>

            <section id="subheader" class="text-light sm-mt-90 relative rounded-1 overflow-hidden m-3"
                data-bgimage="url(./images/7.webp) center">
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
                <!-- <div class="gradient-edge-bottom color op-7 h-80"></div> -->
                <div class="sw-overlay op-4"></div>
            </section>

            <section class="m-3 p-0 relative overflow-hidden">
                <div class="container-fluid relative z-1">
                    <div class="row g-3">
                        <div class="col-lg-12">
                            <div class="h-100 relative bg-color p-5 text-light rounded-1">
                                <div class="spacer-single"></div>
                                <div class="row align-items-center justify-content-end relative z-2">
                                    <div class="col-md-9">
                                        <div class="hover-underline">
                                            <input class="form-underline mb-0 no-border fs-18" id='order_id'
                                                name='order_id' placeholder="enter your order number here..."
                                                type='text'>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <button id="trackBtn" class="btn-main bg-white text-dark fx-slide w-100"
                                            href="track-result.html"><span>Track It</span></a>
                                    </div>
                                </div>

                                <div class="spacer-double"></div>

                                <div class="col-lg-4 pos-sm-relative bottom-0 mb-5">
                                    <p class="wow fadeInUp" data-wow-delay=".6s">Track your package with our trusted
                                        logistics service. From pickup to delivery, we provide updates, secure handling,
                                        and visibility so your shipment arrives safely and on time.</p>
                                </div>

                                <img src="images/misc/c2.webp" class="w-30 abs bottom-0 end-0 wow scaleIn"
                                    data-wow-duration="2s" alt="">
                            </div>
                        </div>

                    </div>
                    <div  class="spacer-single"></div>

                    <div  class="container">
                        <div class="row g-4 justify-content-center">
                            <div class="col-lg-12">

                                <div class="container yoo">
                                    <div class="tracking-header">
                                        <div>Tracking Number</div>
                                        <div class="barcode">BD15D3E637</div>
                                        <div>Status: <strong>
                                                In Transit
                                            </strong></div>
                                    </div>
                                </div>
                                <!-- Animated Shipment Progress Bar -->
                                <div class="tracking-progress my-4">
                                    <h4 class="text-uppercase mb-3">Shipment Progress</h4>
                                    <div class="progress-container">
                                        <div class="line"></div>
                                        <div class="step active">
                                            <div class="circle"><i class="fas fa-box"></i></div>
                                            <p>Processing</p>
                                        </div>
                                        <div class="step active">
                                            <div class="circle"><i class="fas fa-truck"></i></div>
                                            <p>In Transit</p>
                                        </div>
                                        <div class="step">
                                            <div class="circle"><i class="fas fa-check"></i></div>
                                            <p>Delivered</p>
                                        </div>
                                    </div>
                                </div>

                                <form name="logisticsBookingForm" id="logistics_booking_form"
                                    class="position-relative z1000" method="post" action="booking.php">
                                    <div class="yoo">
                                        <div class="row g-4 gy-2">

                                            <!-- Shipper Information -->
                                            <div class="col-md-12">
                                                <h3>Shipment Information</h3>
                                            </div>

                                            <div class="col-md-6 shipment-item">
                                                <label>Status:</label>
                                                <p>In transit</p>
                                            </div>
                                            <div class="col-md-6 shipment-item">
                                                <label>Delivery Speed:</label>
                                                <p>Standard</p>
                                            </div>
                                            <div class="col-md-6 shipment-item">
                                                <label>Weight:</label>
                                                <p>10kg</p>
                                            </div>
                                            <div class="col-md-6 shipment-item">
                                                <label>Dimensions:</label>
                                                <p>25cm x 25cm x 25cm</p>
                                            </div>

                                            <div class="spacer-single"></div>

                                            <!-- Receiver Information -->
                                            <div class="col-md-12 mt-3">
                                                <h3>Delivery Information</h3>
                                            </div>

                                            <div class="col-md-6 shipment-item">
                                                <label>Origin:</label>
                                                <p>Venezuela</p>
                                            </div>
                                            <div class="col-md-6 shipment-item">
                                                <label>Destination:</label>
                                                <p>Netherland</p>
                                            </div>


                                            <div class="spacer-single"></div>

                                            <!-- Shipment Details -->
                                            <div class="col-md-12 mt-3">
                                                <h3>Sender & Receiver Information</h3>
                                            </div>
                                            <div class="col-md-12 mt-3">
                                                <h4><i class="fas fa-user"></i> Sender</h4>
                                            </div>

                                            <div class="col-md-6 shipment-item">
                                                <label>Name:</label>
                                                <p>Danie Chike</p>
                                            </div>
                                            <div class="col-md-6 shipment-item">
                                                <label>Address:</label>
                                                <p>Caracas Venezuela</p>
                                            </div>
                                            <div class="col-md-6 shipment-item">
                                                <label>phone:</label>
                                                <p>........</p>
                                            </div>
                                            <div class="col-md-6 shipment-item">
                                                <label>Email:</label>
                                                <p>myoperaptive@gmail.com</p>
                                            </div>

                                            <!-- <div class="spacer-single"></div> -->

                                            <div class="col-md-12 mt-3">
                                                <h4><i class="fas fa-user"></i> Receiver</h4>
                                            </div>

                                            <div class="col-md-6 shipment-item">
                                                <label>Name:</label>
                                                <p>Danie Chike</p>
                                            </div>
                                            <div class="col-md-6 shipment-item">
                                                <label>Address:</label>
                                                <p>Caracas Venezuela</p>
                                            </div>
                                            <div class="col-md-6 shipment-item">
                                                <label>phone:</label>
                                                <p>........</p>
                                            </div>
                                            <div class="col-md-6 shipment-item">
                                                <label>Email:</label>
                                                <p>myoperaptive@gmail.com</p>
                                            </div>


                                            <div class="spacer-single"></div>
                                            <ul class="d-tab-c">
                                                <li>
                                                    <div class="accordion">
                                                        <div class="accordion-section">
                                                            <div class="accordion-section-title"
                                                                data-tab="#accordion-a1">
                                                                Payment & clearance
                                                            </div>
                                                            <div class="accordion-section-content" id="accordion-a1">
                                                                <div class="row">
                                                                    <div class="col-md-6 shipment-item">
                                                                        <label>Invoice Number:</label>
                                                                        <p>INV-INT004496227</p>
                                                                    </div>
                                                                    <div class="col-md-6 shipment-item">
                                                                        <label>Payment Status:</label>
                                                                        <p>paid</p>
                                                                    </div>
                                                                    <div class="col-md-6 shipment-item">
                                                                        <label>Payment Method:</label>
                                                                        <p>Bank Transfer</p>
                                                                    </div>
                                                                    <div class="col-md-6 shipment-item">
                                                                        <label>Payment Date:</label>
                                                                        <p>October 20 2025 </p>
                                                                    </div>
                                                                    <div class="col-md-6 shipment-item">
                                                                        <label>Shipping cost:</label>
                                                                        <p>$500.00</p>
                                                                    </div>
                                                                    <div class="col-md-6 shipment-item">
                                                                        <label>Insurance:</label>
                                                                        <p>$0.00</p>
                                                                    </div>
                                                                    <div class="col-md-6 shipment-item">
                                                                        <label>Additional Fees:</label>
                                                                        <p>$0.00</p>
                                                                    </div>
                                                                    <div class="col-md-6 shipment-item">
                                                                        <label>Total cost:</label>
                                                                        <p>$500.00</p>
                                                                    </div>

                                                                </div>
                                                            </div>






                                                        </div>
                                                    </div>
                                                </li>


                                            </ul>

                                            

                                            <div class="spacer-single"></div>

                                            
                                        </div>
                                    </div>
                                </form>

                                <div id="success_message" class='success'>
                                    Your message has been sent successfully. Refresh this page if you want to send more
                                    messages.
                                </div>
                                <div id="error_message" class='error'>
                                    Sorry there was an error sending your form.
                                </div>

                            </div>
                        </div>
                    </div>

                </div>

            </section>
        </div>
        <!-- content close -->
 <?php include('includes/footer.php'); ?>