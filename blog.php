<?php include('includes/header.php'); ?>
        <!-- content begin -->
         <style>
            .portfolio .portfolio-wra {
  transition: 0.3s;
  position: relative;
  overflow: hidden;
  z-index: 1;
  /* background: rgba(34, 34, 34, 0.6); */
  
}

.portfolio .portfolio-wra::before {
  content: "";
  /* background: rgba(34, 34, 34, 0.6); */
  position: absolute;
  left: 0;
  right: 0;
  top: 0;
  bottom: 0;
  transition: all ease-in-out 0.3s;
  z-index: 2;
  opacity: 0;
}
.portfolio #portfolio-flters li:hover,
.portfolio #portfolio-flters li.filter-active {
  color: #fff;
  background: #DF1411;
}

         </style>
        <div class="no-bottom no-top" id="content">

            <div id="top"></div>

            <section id="subheader" class="text-light sm-mt-90 relative rounded-1 overflow-hidden m-3"
                data-bgimage="url(assets/images/tit6.jpg) center">
                <div class="container relative z-2">
                    <div class="row gy-4 gx-5 align-items-center">
                        <div class="col-lg-12">
                            <h1 class="split">Blog</h1>
                            <ul class="crumb wow fadeInUp">
                                <li><a href="index.html">Home</a></li>
                                <li class="active">Blog</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <!-- <div class="gradient-edge-bottom color op-7 h-80"></div> -->
                <div class="sw-overlay op-7"></div>
            </section>
            <section id="portfolio" class="portfolio">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12 d-flex justify-content-center">
                            <ul id="portfolio-flters">
                                <li data-filter="*" class="filter-active">All Post</li>
                                <li data-filter=".filter-app">App</li>
                                <li data-filter=".filter-card">Card</li>
                                <li data-filter=".filter-web">Web</li>
                            </ul>
                        </div>
                    </div>

                    <div class="row portfolio-container">

                        <div class="col-lg-4 col-md-6 portfolio-item filter-app">
                            <div class="portfolio-wra">
                                <div class="hover">
                                    <div class="post-image rounded-1 mb-2 overflow-hidden">
                                        <div
                                            class="abs z-2 bg-color rounded-2 text-white p-3 pb-2 m-4 text-center fw-600 end-0">
                                            <h4 class="fs-36 mb-0 lh-1">20</h4>
                                            <span>Jun</span>
                                        </div>
                                        <a href="">
                                            <img alt="" src="assets/images/1.webp" class="hover-scale-1-1">
                                        </a>
                                    </div>
                                    <div class="pt-2 h-100">
                                        <h4><a class="text-dark" href="">The Basics of Cargo
                                                Logistics</a></h4>
                                        <p class="mb-3">Discover how freight forwarding works and the fundamentals
                                            behind moving goods safely across land, sea, and air routes worldwide...</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 portfolio-item filter-web">
                            <div class="portfolio-wra">
                                <div class="hover">
                                    <div class="post-image rounded-1 mb-2 overflow-hidden">
                                        <div
                                            class="abs z-2 bg-color rounded-2 text-white p-3 pb-2 m-4 text-center fw-600 end-0">
                                            <h4 class="fs-36 mb-0 lh-1">20</h4>
                                            <span>Jun</span>
                                        </div>
                                        <a href="">
                                            <img alt="" src="assets/images/2.png" class="hover-scale-1-1">
                                        </a>
                                    </div>
                                    <div class="pt-2 h-100">
                                        <h4><a class="text-dark" href="">The Basics of Cargo
                                                Logistics</a></h4>
                                        <p class="mb-3">Discover how freight forwarding works and the fundamentals
                                            behind moving goods safely across land, sea, and air routes worldwide...</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 portfolio-item filter-app">
                            <div class="portfolio-wra">
                                <div class="hover">
                                    <div class="post-image rounded-1 mb-2 overflow-hidden">
                                        <div
                                            class="abs z-2 bg-color rounded-2 text-white p-3 pb-2 m-4 text-center fw-600 end-0">
                                            <h4 class="fs-36 mb-0 lh-1">20</h4>
                                            <span>Jun</span>
                                        </div>
                                        <a href="">
                                            <img alt="" src="assets/images/blog 6" class="hover-scale-1-1">
                                        </a>
                                    </div>
                                    <div class="pt-2 h-100">
                                        <h4><a class="text-dark" href="">The Basics of Cargo
                                                Logistics</a></h4>
                                        <p class="mb-3">Discover how freight forwarding works and the fundamentals
                                            behind moving goods safely across land, sea, and air routes worldwide...</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 portfolio-item filter-card">
                            <div class="portfolio-wra">
                                <div class="hover">
                                    <div class="post-image rounded-1 mb-2 overflow-hidden">
                                        <div
                                            class="abs z-2 bg-color rounded-2 text-white p-3 pb-2 m-4 text-center fw-600 end-0">
                                            <h4 class="fs-36 mb-0 lh-1">20</h4>
                                            <span>Jun</span>
                                        </div>
                                        <a href="">
                                            <img alt="" src="assets/images/blog2" class="hover-scale-1-1">
                                        </a>
                                    </div>
                                    <div class="pt-2 h-100">
                                        <h4><a class="text-dark" href="">The Basics of Cargo
                                                Logistics</a></h4>
                                        <p class="mb-3">Discover how freight forwarding works and the fundamentals
                                            behind moving goods safely across land, sea, and air routes worldwide...</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 portfolio-item filter-web">
                            <div class="portfolio-wra">
                                <div class="hover">
                                    <div class="post-image rounded-1 mb-2 overflow-hidden">
                                        <div
                                            class="abs z-2 bg-color rounded-2 text-white p-3 pb-2 m-4 text-center fw-600 end-0">
                                            <h4 class="fs-36 mb-0 lh-1">20</h4>
                                            <span>Jun</span>
                                        </div>
                                        <a href="">
                                            <img alt="" src="assets/images/blog5" class="hover-scale-1-1">
                                        </a>
                                    </div>
                                    <div class="pt-2 h-100">
                                        <h4><a class="text-dark" href="">The Basics of Cargo
                                                Logistics</a></h4>
                                        <p class="mb-3">Discover how freight forwarding works and the fundamentals
                                            behind moving goods safely across land, sea, and air routes worldwide...</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 portfolio-item filter-app">
                            <div class="portfolio-wra">
                                <div class="hover">
                                    <div class="post-image rounded-1 mb-2 overflow-hidden">
                                        <div
                                            class="abs z-2 bg-color rounded-2 text-white p-3 pb-2 m-4 text-center fw-600 end-0">
                                            <h4 class="fs-36 mb-0 lh-1">20</h4>
                                            <span>Jun</span>
                                        </div>
                                        <a href="">
                                            <img alt="" src="assets/images/blog9" class="hover-scale-1-1">
                                        </a>
                                    </div>
                                    <div class="pt-2 h-100">
                                        <h4><a class="text-dark" href="">The Basics of Cargo
                                                Logistics</a></h4>
                                        <p class="mb-3">Discover how freight forwarding works and the fundamentals
                                            behind moving goods safely across land, sea, and air routes worldwide...</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 portfolio-item filter-card">
                            <div class="portfolio-wra">
                                <div class="hover">
                                    <div class="post-image rounded-1 mb-2 overflow-hidden">
                                        <div
                                            class="abs z-2 bg-color rounded-2 text-white p-3 pb-2 m-4 text-center fw-600 end-0">
                                            <h4 class="fs-36 mb-0 lh-1">20</h4>
                                            <span>Jun</span>
                                        </div>
                                        <a href="">
                                            <img alt="" src="assets/images/blog1" class="hover-scale-1-1">
                                        </a>
                                    </div>
                                    <div class="pt-2 h-100">
                                        <h4><a class="text-dark" href="">The Basics of Cargo
                                                Logistics</a></h4>
                                        <p class="mb-3">Discover how freight forwarding works and the fundamentals
                                            behind moving goods safely across land, sea, and air routes worldwide...</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 portfolio-item filter-card">
                            <div class="portfolio-wra">
                                <div class="hover">
                                    <div class="post-image rounded-1 mb-2 overflow-hidden">
                                        <div
                                            class="abs z-2 bg-color rounded-2 text-white p-3 pb-2 m-4 text-center fw-600 end-0">
                                            <h4 class="fs-36 mb-0 lh-1">20</h4>
                                            <span>Jun</span>
                                        </div>
                                        <a href="">
                                            <img alt="" src="assets/images/1.webp" class="hover-scale-1-1">
                                        </a>
                                    </div>
                                    <div class="pt-2 h-100">
                                        <h4><a class="text-dark" href="">The Basics of Cargo
                                                Logistics</a></h4>
                                        <p class="mb-3">Discover how freight forwarding works and the fundamentals
                                            behind moving goods safely across land, sea, and air routes worldwide...</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 portfolio-item filter-web">
                            <div class="portfolio-wra">
                                <div class="hover">
                                    <div class="post-image rounded-1 mb-2 overflow-hidden">
                                        <div
                                            class="abs z-2 bg-color rounded-2 text-white p-3 pb-2 m-4 text-center fw-600 end-0">
                                            <h4 class="fs-36 mb-0 lh-1">20</h4>
                                            <span>Jun</span>
                                        </div>
                                        <a href="">
                                            <img alt="" src="assets/images/1.webp" class="hover-scale-1-1">
                                        </a>
                                    </div>
                                    <div class="pt-2 h-100">
                                        <h4><a class="text-dark" href="">The Basics of Cargo
                                                Logistics</a></h4>
                                        <p class="mb-3">Discover how freight forwarding works and the fundamentals
                                            behind moving goods safely across land, sea, and air routes worldwide...</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>
            </section><!-- End Portfolio Section -->


            <section class="bg-color text-light pt-50 pb-50">
                <div class="container">
                    <div class="row g-4">
                        <div class="col-md-9">
                            <h3 class="mb-0 fs-32 split">Ready to Ship Your Cargo Worldwide?</h3>
                        </div>
                        <div class="col-lg-3 text-lg-end">
                            <a class="btn-main fx-slide btn-line wow fadeInRight" data-wow-delay=".2s"
                                href="booking.html"><span>Book Shipment</span></a>
                        </div>
                    </div>
                </div>
            </section>
        </div>
        <!-- content close -->
<?php include('includes/footer.php'); ?>