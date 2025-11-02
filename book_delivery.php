<?php include('includes/header.php'); ?>
<!-- content begin -->
        <div class="no-bottom no-top" id="content">

            <div id="top"></div>

            <section id="subheader" class="text-light sm-mt-90 relative rounded-1 overflow-hidden m-3" data-bgimage="url(assets/images/book) center">
                <div class="container relative z-2">
                    <div class="row gy-4 gx-5 align-items-center">
                        <div class="col-lg-12">
                            <h1 class="split">Book Shipment</h1>
                            <ul class="crumb wow fadeInUp">
                                <li><a href="index.html">Home</a></li>
                                <li class="active">Book Shipment</li>
                            </ul>   
                        </div>
                    </div>
                </div>
                <!-- <div class="gradient-edge-bottom color op-7 h-80"></div> -->
                <div class="sw-overlay op-4"></div>
            </section>

            <section>
                <div class="container">
                    <div class="row g-4 justify-content-center">
                        <div class="col-lg-8">
                            <form method="POST" name="logisticsBookingForm" id="booking_form" class="booking_form position-relative z1000" action="process_booking.php" >
                                <div class="row g-4 gy-2">

                                    <!-- Shipper Information -->
                                    <div class="col-md-12">
                                        <h3>Personal Information</h3>
                                    </div>

                                    <div class="col-md-6">
                                        <h5>Full Name</h5>
                                        <input type="text" name="full_name" id="full_name" class="form-control" placeholder="Shipper Name" required>
                                    </div>
                                    <div class="col-md-6">
                                        <h5>Email Address </h5>
                                        <input type="email" name="email" id="email" class="form-control" placeholder="Email" required>
                                    </div>
                                    <div class="col-md-6">
                                        <h5>Phone Number</h5>
                                        <input type="text" name="phone" id="phone" class="form-control" placeholder="Phone" required>
                                    </div>
                                    <div class="col-md-6">
                                        <h5>Address</h5>
                                        <input type="text" name="address" id="shipper_address" class="form-control" placeholder="Shipper Address">
                                    </div>

                                    <div class="spacer-single"></div>

                                    <!-- Receiver Information -->
                                    <div class="col-md-12 mt-3">
                                        <h3>Receiver Information</h3>
                                    </div>

                                    <div class="col-md-6">
                                        <h5>Full Name</h5>
                                        <input type="text" name="receiver_name" id="receiver_name" class="form-control" placeholder="Receiver Name" required>
                                    </div>
                                    <div class="col-md-6">
                                        <h5>Email</h5>
                                        <input type="email" name="receiver_email" id="receiver_email" class="form-control" placeholder="Email">
                                    </div>
                                    <div class="col-md-6">
                                        <h5>Phone</h5>
                                        <input type="text" name="receiver_phone" id="receiver_phone" class="form-control" placeholder="Phone">
                                    </div>
                                    <div class="col-md-6">
                                        <h5>Delivery Address</h5>
                                        <input type="text" name="receiver_address" id="receiver_address" class="form-control" placeholder="Delivery Address">
                                    </div>

                                    <div class="spacer-single"></div>

                                    <!-- Shipment Details -->
                                    <div class="col-md-12 mt-3">
                                        <h3>Shipment Details</h3>
                                    </div>

                                    <div class="col-md-6">
                                        <h5>Type of Goods</h5>
                                        <input type="text" name="goods_type" id="goods_type" class="form-control" placeholder="e.g. Electronics, Furniture">
                                    </div>
                                    <div class="col-md-6">
                                        <h5>Package Type</h5>
                                        <select name="package_type" id="package_type" class="form-control">
                                            <option value="Box">Box</option>
                                            <option value="Pallet">Pallet</option>
                                            <option value="Container">Container</option>
                                            <option value="Loose Cargo">Loose Cargo</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <h5>Number of Packages</h5>
                                        <input type="number" name="num_packages" id="packages" class="form-control" placeholder="0">
                                    </div>
                                    <div class="col-md-4">
                                        <h5>Estimated Weight (kg)</h5>
                                        <input type="text" name="weight" placeholder="eg 500kg, 2 tons" id="weight" class="form-control" placeholder="Weight">
                                    </div>
                                    <div class="col-md-4">
                                        <h5>Dimensions (L×W×H cm)</h5>
                                        <input type="text" name="dimension" id="dimensions" class="form-control" placeholder="100×50×50">
                                    </div>
                                    <div class="col-md-6">
                                        <h5>Value of Goods (USD)</h5>
                                        <input type="text" name="value_usd" id="goods_value" class="form-control" placeholder="e.g. 5000">
                                    </div>

                                    <div class="spacer-single"></div>

                                    <!-- Logistics Options -->
                                    <div class="col-md-12 mt-3">
                                        <h3>Logistics Options</h3>
                                    </div>

                                    <div class="col-md-6">
                                        <h5>Mode of Transport</h5>
                                        <select name="mode_transport" id="transport_mode" class="form-control">
                                            <option value="Truck">Truck</option>
                                            <option value="Air">Air</option>
                                            <option value="Sea">Sea</option>
                                            <option value="Rail">Rail</option>
                                        </select>
                                    </div>
                                    <!-- <div class="col-md-6">
                                        <h5>Incoterms</h5>
                                        <select name="incoterms" id="incoterms" class="form-control">
                                            <option value="EXW">EXW</option>
                                            <option value="FOB">FOB</option>
                                            <option value="CIF">CIF</option>
                                            <option value="DAP">DAP</option>
                                        </select>
                                    </div> -->
                                    <div class="col-md-6">
                                        <h5>Delivery Speed</h5>
                                        <select name="delivery_speed" id="delivery_speed" class="form-control">
                                            <option value="Standard">Standard</option>
                                            <option value="Express">Express</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <h5>Insurance</h5>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" id="insurance_yes" name="insurance" value="Yes" checked>
                                            <label class="form-check-label" for="insurance_yes">Yes</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" id="insurance_no" name="insurance" value="No">
                                            <label class="form-check-label" for="insurance_no">No</label>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <h5>Special Handling</h5>
                                        <div class="d-flex flex-wrap gap-4">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="fragile" name="special_handling[]" value="Fragile">
                                                <label class="form-check-label" for="fragile">Fragile</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="perishable" name="special_handling[]" value="Perishable">
                                                <label class="form-check-label" for="perishable">Perishable</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="hazardous" name="special_handling[]" value="Hazardous">
                                                <label class="form-check-label" for="hazardous">Hazardous</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="oversized" name="special_handling[]" value="Oversized">
                                                <label class="form-check-label" for="oversized">Oversized</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="spacer-single"></div>

                                    <!-- Schedule -->
                                    <div class="col-md-12 mt-3">
                                        <h3>Schedule</h3>
                                    </div>
                                    <div class="col-md-6">
                                        <h5>Pickup Date</h5>
                                        <input type="date" name="pickup_date" id="pickup_date" class="form-control">
                                    </div>
                                    <div class="col-md-6">
                                        <h5>Pickup Time</h5>
                                        <input type="time" name="pickup_time" id="pickup_time" class="form-control">
                                    </div>
                                    <div class="col-md-6">
                                        <h5>Delivery Deadline</h5>
                                        <input type="date" name="delivery_deadline" id="delivery_deadline" class="form-control">
                                    </div>

                                    <!-- <div class="spacer-single"></div> -->

                                    <!-- Payment -->
                                     <div class="col-md-12 mt-3">
                                        <h3>Payment</h3>
                                    </div>
                                    <div class="col-md-6">
                                        <h5>Payment Method</h5>
                                        <select name="payment_method" id="payment_method" class="form-control">
                                            <option value="Credit Card">Credit Card</option>
                                            <option value="Bank Transfer">Bank Transfer</option>
                                            <option value="Cash on Delivery">Cash on Delivery</option>
                                            <option value="Corporate Account">Corporate Account</option>
                                        </select>
                                    </div>
                                    <!-- <div class="col-md-6">
                                        <h5>Billing Address</h5>
                                        <input type="text" name="billing_address" id="billing_address" class="form-control" placeholder="Billing Address">
                                    </div> -->
                                    <div class="col-md-6">
                                        <h5>Payment Status</h5>
                                        <select name="payment_status" id="payment_status" class="form-control">
                                            <option value="Credit Card">Pending</option>
                                            <option value="Bank Transfer">Completed</option>
                                            
                                        </select>
                                    </div>

                                    <!-- Confirmation -->
                                    <div class="col-md-12 mt-3">
                                        <h5>Special Requirements</h5>
                                        <textarea name="special_requirements" id="notes" class="form-control" placeholder="Enter any special instructions..."></textarea>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="form-check mt-2">
                                            <input class="form-check-input" type="checkbox" id="agree_terms" name="agree_terms" required>
                                            <label class="form-check-label" for="agree_terms">I agree to the Terms & Conditions</label>
                                        </div>
                                    </div>

                                    <!-- Submit -->
                                    <div class="col-md-12 mt-4">
                                        <button type="submit" class="btn-main" name="book">
                                            Book Shipment
                                        </button>
                                    </div>
                                </div>
                            </form>

                            <div id="success_message" class='success'>
                                Your message has been sent successfully. Refresh this page if you want to send more messages.
                            </div>
                            <div id="error_message" class='error'>
                                Sorry there was an error sending your form.
                            </div>
                            
                        </div>
                    </div>
                </div>
            </section>

        </div>
        <!-- content close -->
    <?php include('includes/footer.php'); ?>