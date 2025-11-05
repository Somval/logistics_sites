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
                <li><a href="admineditshipment.php">Edit Shipments</a></li>
                <li><a href="adminshipment.php">Add Shipments</a></li>
                <li><a href="transaction.php"  class="active">Edit Payment</a></li>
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

                <div class="card shadow">
                    <div class="card-header bg-success text-white">
                        <h4><i class="fas fa-money-bill"></i> Edit Payments</h4>
                    </div>
                    <div class="card-body p-0">
                        <?php
                        // SAFE QUERY — NO JOIN, NO ERROR
                        $pq = mysqli_query($connect, "SELECT * FROM payments ORDER BY id DESC");
                        if (mysqli_num_rows($pq) == 0) {
                            echo '<div class="p-4 text-center text-muted">No payments yet.</div>';
                        }
                        ?>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>Tracking</th>
                                        <th>Shipping cost</th>
                                        <th>Insurance</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <?php while ($p = mysqli_fetch_assoc($pq)): ?>
                                        <tr>
                                            <form action="../include/save_payment.php" method="POST">
                                                <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                                <td><strong>#<?= $p['id'] ?></strong></td>
                                                <td><?= htmlspecialchars($p['tracking_number']) ?></td>
                                                <td><input name="shipping_cost" type="text" class="form-control form-control-sm" value="<?= $p['shipping_cost'] ?>" required></td>
                                                
                                            
                                                 <td><input name="insurance_cost" type="text" class="form-control form-control-sm" value="<?= $p['insurance_cost'] ?>" required></td>
                                                
                                                <td><input name="total_cost" type="text" class="form-control form-control-sm" value="<?= $p['total_cost'] ?>" required></td>
                                                <td>
                                                    <select name="payment_status" class="form-select form-select-sm">
                                                        <option value="Paid" <?= $p['payment_status'] == 'Paid' ? 'selected' : '' ?>>Paid</option>
                                                        <option value="Pending" <?= $p['payment_status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
                                                        <option value="Failed" <?= $p['payment_status'] == 'Failed' ? 'selected' : '' ?>>Failed</option>
                                                    </select>
                                                </td>
                                                <td><?= date('d M Y', strtotime($p['created_at'])) ?></td>
                                                <td>
                                                    <button type="submit" class="btn btn-success btn-sm">SAVE</button>
                                                    <a href="../include/delete_payment.php    ?id=<?= $p['id'] ?>"
                                                        onclick="return confirm('Delete payment forever?')"
                                                        class="btn btn-danger btn-sm">DEL</a>
                                                </td>
                                            </form>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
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