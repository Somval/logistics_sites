<?php
session_start();
if (!isset($_SESSION['adminemail'])) {
    header('Location: adminlogin.php');
    exit;
}
require_once('../includes/connection.php');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Naz Logistics — Admin</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/fonts/css/all.min.css">
    <style>
        /* --- Basic layout & styles --- */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Inter, system-ui, -apple-system, Segoe UI, Roboto, "Helvetica Neue", Arial
        }

        body {
            background: #f4f6f9;
            color: #222
        }

        .dashboard-container {
            display: flex;
            min-height: 100vh
        }

        /* Sidebar */
        .sidebar {
            width: 240px;
            background: #1e1e2f;
            color: #fff;
            padding: 20px;
            transition: left .25s ease;
            z-index: 1000;
            position: relative
        }

        .sidebar .logo {
            text-align: center;
            margin-bottom: 24px;
            font-weight: 700;
            font-size: 18px
        }

        .menu {
            list-style: none
        }

        .menu li {
            margin: 10px 0
        }

        .menu a {
            display: block;
            color: #cfcfcf;
            text-decoration: none;
            padding: 10px 12px;
            border-radius: 8px;
            transition: background .15s
        }

        .menu a.active {
            background: #007bff;
            color: #fff
        }

        .menu a:hover {
            background: #2b2b42;
            color: #fff
        }

        /* Main */
        .main-content {
            flex: 1;
            padding: 20px 28px
        }

        header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px
        }

        .menu-toggle {
            display: none;
            font-size: 24px;
            cursor: pointer;
            padding: 6px 10px;
            border-radius: 6px
        }

        .admin-info {
            display: flex;
            gap: 10px;
            align-items: center
        }

        .admin-info img {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            object-fit: cover
        }

        /* Cards + table */
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px
        }

        .card {
            background: #fff;
            padding: 16px;
            border-radius: 10px;
            box-shadow: 0 6px 18px rgba(8, 8, 20, 0.06);
            text-align: center
        }

        .table-section {
            background: #fff;
            padding: 16px;
            border-radius: 10px;
            margin-top: 18px;
            box-shadow: 0 6px 18px rgba(8, 8, 20, 0.06)
        }

        table {
            width: 100%;
            border-collapse: collapse
        }

        th,
        td {
            padding: 10px;
            border-bottom: 1px solid #eee;
            text-align: left;
            font-size: 14px
        }

        /* Content fade */
        .fade {
            animation: fadeIn .22s ease both
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(6px)
            }

            to {
                opacity: 1;
                transform: none
            }
        }

        /* Mobile responsive */
        @media (max-width:768px) {
            .sidebar {
                position: fixed;
                left: -260px;
                top: 0;
                height: 100%
            }

            .sidebar.show {
                left: 0
            }

            .menu-toggle {
                display: block
            }

            .main-content {
                padding: 16px
            }
        }
    </style>
</head>

<body>
    <div class="dashboard-container">
        <aside class="sidebar" id="sidebar">
            <div class="logo">Naz Logistics</div>
                 <ul class="menu" id="menu">
                    <li><a href="adminindex.php">Dashboard</a></li>
                    <li><a href="admineditshipment.php" >Edit Shipments</a></li>
                    <li><a href="adminshipment.php"  class="active">Add Shipments</a></li>
                    <li><a href="transaction.php" >Edit Payment</a></li>
                    <li><a href="../admin/adminlogout.php">Logout</a></li>
                </ul>
        </aside>

        <div class="main-content">
            <header>
                <div style="display:flex;align-items:center;gap:12px">
                    <div id="menu-toggle" class="menu-toggle" aria-label="Toggle menu">☰</div>
                    <h1 id="page-title" style="font-size:20px">Dashboard</h1>
                </div>

                <div class="admin-info">
                    <p style="font-size:14px;color:#555">Welcome, Admin</p>
                    <img src="../assets/images/tit4.jpg" alt="admin" />
                </div>
            </header>

            <main id="content-area" class="fade">
                <!-- initial dashboard content (same as pages.dashboard) -->
                
               <div class="container">
                    <div class="row g-4 justify-content-center">
                        <div class="col-lg-8">
                            <form action="../include/add_shipment.php" method="POST" >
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
                                        <input type="text" name="shipper_address" id="shipper_address" class="form-control" placeholder="Shipper Address">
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
                                            <input class="form-check-input" type="radio" id="yes" name="insurance" value="Yes" checked>
                                            <label class="form-check-label" for="yes">Yes</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" id="no" name="insurance" value="No">
                                            <label class="form-check-label" for="no">No</label>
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
                                   <div class="col-12">
                                        <button type="submit" class="btn btn-success"><i class="fas fa-plus"></i> Create Shipment</button>
                                    </div>
                                </div>
                            </form>

                            
                            
                        </div>
                    </div>
                </div>

                
            </main>
        </div>
    </div>

    

 <script>
document.addEventListener('DOMContentLoaded', () => {
  const sidebar = document.getElementById('sidebar');
  const menuToggle = document.getElementById('menu-toggle');
  const menuLinks = document.querySelectorAll('.menu a[data-page]');
  
  console.log('Dashboard script initialized.');

  

  // Toggle sidebar (mobile)
  menuToggle.addEventListener('click', () => {
    sidebar.classList.toggle('show');
  });

  // Menu click handler
  menuLinks.forEach(link => {
    link.addEventListener('click', (e) => {
      e.preventDefault();
      const page = link.getAttribute('data-page');

      // Highlight active
      menuLinks.forEach(l => l.classList.remove('active'));
      link.classList.add('active');

      // Load content
      loadPage(page);

      // Close sidebar on small screens
      if (window.innerWidth <= 768) sidebar.classList.remove('show');
    });
  });

  // Close sidebar if clicking outside on mobile
  document.addEventListener('click', (ev) => {
    if (window.innerWidth > 768) return;
    const target = ev.target;
    if (!sidebar.contains(target) && !menuToggle.contains(target)) {
      sidebar.classList.remove('show');
    }
  });

  // On resize ensure sidebar reset
  window.addEventListener('resize', () => {
    if (window.innerWidth > 768) sidebar.classList.remove('show');
  });

  // Initial: keep current dashboard content (already on page) OR load dashboard.php
  // If you prefer server-rendered dashboard (already present), comment the next line out.
  // loadPage('dashboard');
});


            

            
    </script>


</body>

</html>
