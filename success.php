<?php include('includes/header.php'); ?>
<!-- content begin -->
<div class="no-bottom no-top" id="content">

    <div id="top"></div>

    <section id="subheader" class="text-light sm-mt-90 relative rounded-1 overflow-hidden m-3" data-bgimage="url(assets/images/7.webp) center">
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
        <!-- <div class="gradient-edge-bottom color op-7 h-80"></div> -->
        <div class="sw-overlay op-4"></div>
    </section>

    <section class="m-3 p-0 relative overflow-hidden">
        <div class="container-fluid relative z-1">
            <div class="row g-3">
                <div class="col-lg-12">
                    <div class="h-100 relative bg-color p-5 text-light rounded-1">
                        <div class="spacer-single"></div>

                        <div class='success-container'>
                        <h2> Booking Successful!</h2>
                        <p>Thank you for booking your delivery with us.</p>
                        <p>Your Tracking Number:</p>
                        <div class='tracking-box'>
                            <?php echo htmlspecialchars($_GET['tracking']); ?>
                        </div>
                        <div id='submit' class="mt-3">
                        <a href='track.php' class="btn-main" style="border: 1px solid white;">Track Delivery</a>
                           
                        </div>
                        <!-- <a href='track.php'>Track Delivery</a> -->
                    </div>
                </div>
            </div>

        </div>
</div>

</section>
</div>
<!-- content close -->
<?php include('includes/footer.php'); ?>