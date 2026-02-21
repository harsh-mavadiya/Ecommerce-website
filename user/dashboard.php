<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$user = getUserById($_SESSION['user_id']);
$recent_orders = mysqli_query($conn, "SELECT * FROM orders WHERE user_id = {$_SESSION['user_id']} ORDER BY created_at DESC LIMIT 5");
$order_count_query = mysqli_query($conn, "SELECT COUNT(*) as count FROM orders WHERE user_id = {$_SESSION['user_id']}");
$total_orders = mysqli_fetch_assoc($order_count_query)['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Dashboard - ShopSphere</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --card-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
        }

        .dashboard-wrapper {
            padding: 60px 0;
            min-height: 85vh;
        }

        .dashboard-row {
            display: flex;
            align-items: stretch;
        }

        .content-card {
            background: white;
            border-radius: 24px;
            box-shadow: var(--card-shadow);
            border: 1px solid #e2e8f0;
            overflow: hidden;
            animation: fadeIn 0.5s ease-out;
            height: 100%;
            display: flex;
            flex-direction: column;
            padding: 40px;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .welcome-header h1 {
            font-size: 28px;
            font-weight: 800;
            color: #1e293b;
            margin-bottom: 30px;
            letter-spacing: -0.02em;
        }

        .stats-grid-modern {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 25px;
            margin-bottom: 50px;
        }

        .stat-card-modern {
            background: white;
            padding: 25px;
            border-radius: 20px;
            border: 1px solid #f1f5f9;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02);
            display: flex;
            align-items: center;
            gap: 20px;
            transition: all 0.3s ease;
        }

        .stat-card-modern:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px -5px rgba(0,0,0,0.05);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .icon-blue { background: #eff6ff; color: #3b82f6; }
        .icon-purple { background: #f5f3ff; color: #8b5cf6; }

        .stat-info h3 {
            font-size: 14px;
            font-weight: 600;
            color: #64748b;
            margin: 0 0 5px 0;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .stat-info p {
            font-size: 24px;
            font-weight: 800;
            color: #1e293b;
            margin: 0;
        }

        .section-title {
            font-size: 20px;
            font-weight: 800;
            color: #1e293b;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .orders-table-modern {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        .orders-table-modern th {
            text-align: left;
            padding: 15px 20px;
            font-size: 13px;
            font-weight: 700;
            color: #94a3b8;
            text-transform: uppercase;
            border-bottom: 2px solid #f1f5f9;
        }

        .orders-table-modern td {
            padding: 18px 20px;
            border-bottom: 1px solid #f1f5f9;
            color: #475569;
            font-size: 15px;
        }

        .order-number {
            font-weight: 700;
            color: #1e293b;
        }

        .status-badge {
            padding: 6px 14px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .status-pending { background: #fff7ed; color: #c2410c; }
        .status-delivered { background: #f0fdf4; color: #15803d; }
        .status-shipped { background: #eff6ff; color: #1d4ed8; }
        .status-cancelled { background: #fef2f2; color: #991b1b; }

        .btn-track {
            padding: 8px 16px;
            border-radius: 10px;
            background: #f1f5f9;
            color: #1e293b;
            text-decoration: none;
            font-weight: 700;
            font-size: 13px;
            transition: all 0.2s;
            border: 1px solid #e2e8f0;
        }

        .btn-track:hover {
            background: #1e293b;
            color: white;
        }

        /* Sidebar Styling match */
        .user-sidebar {
            border-radius: 20px !important;
            border: 1px solid #e2e8f0 !important;
            box-shadow: var(--card-shadow) !important;
            overflow: hidden;
            background: white;
        }

        .user-sidebar .nav-link {
            padding: 15px 25px !important;
            font-weight: 600;
            color: #64748b;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-sidebar .nav-link:hover {
            background: #f8fafc;
            color: #3b82f6;
            padding-left: 30px !important;
        }

        .user-sidebar .nav-link.active {
            background: #f0f9ff !important;
            color: #0369a1 !important;
            border-left: 4px solid #0369a1;
        }

        .user-sidebar .nav-link.text-danger:hover {
            color: #3b82f6 !important;
            background: #fef2f2;
        }

        @media (max-width: 768px) {
            .content-card { padding: 25px; border-radius: 0; }
            .dashboard-row { flex-direction: column; }
            .orders-table-modern thead { display: none; }
            .orders-table-modern td { display: block; text-align: right; padding: 12px 15px; border: none; }
            .orders-table-modern td::before { content: attr(data-label); float: left; font-weight: 700; color: #94a3b8; }
            .orders-table-modern tr { display: block; border-bottom: 2px solid #f1f5f9; margin-bottom: 10px; }
        }
    </style>
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <div class="container dashboard-wrapper">
        <div class="row gx-lg-5 dashboard-row">
            <div class="col-lg-3">
                <div style="height: 100%;">
                    <?php include 'includes/sidebar.php'; ?>
                </div>
            </div>
            <div class="col-lg-9 mt-4 mt-lg-0">
                <div class="content-card">
                    <div class="welcome-header">
                        <h1>Welcome back, <?php echo explode(' ', $user['full_name'])[0]; ?>! 👋</h1>
                    </div>
                    
                    <div class="stats-grid-modern">
                        <div class="stat-card-modern">
                            <div class="stat-icon icon-blue">
                                <i class="fas fa-shopping-bag"></i>
                            </div>
                            <div class="stat-info">
                                <h3>Total Orders</h3>
                                <p><?php echo $total_orders; ?></p>
                            </div>
                        </div>

                        <?php
                        $wishlist_query = mysqli_query($conn, "SELECT COUNT(*) as count FROM wishlist WHERE user_id = {$_SESSION['user_id']}");
                        $wishlist_count = mysqli_fetch_assoc($wishlist_query)['count'];
                        ?>
                        <div class="stat-card-modern">
                            <div class="stat-icon icon-purple">
                                <i class="fas fa-heart"></i>
                            </div>
                            <div class="stat-info">
                                <h3>Wishlist Items</h3>
                                <p><?php echo $wishlist_count; ?></p>
                            </div>
                        </div>
                    </div>

                    <div class="recent-orders-section">
                        <h3 class="section-title">
                            <i class="fas fa-clock" style="color: #64748b;"></i> 
                            Recent Orders
                        </h3>
                        <div class="table-responsive">
                            <table class="orders-table-modern">
                                <thead>
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Date</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(mysqli_num_rows($recent_orders) > 0): ?>
                                        <?php while($order = mysqli_fetch_assoc($recent_orders)): 
                                            $statusClass = 'status-' . strtolower($order['order_status']);
                                        ?>
                                        <tr>
                                            <td data-label="Order ID" class="order-number">#<?php echo str_pad($order['order_id'], 5, '0', STR_PAD_LEFT); ?></td>
                                            <td data-label="Date"><?php echo date('d M, Y', strtotime($order['created_at'])); ?></td>
                                            <td data-label="Total" style="font-weight: 700; color: #1e293b;">₹<?php echo number_format($order['grand_total'], 2); ?></td>
                                            <td data-label="Status">
                                                <span class="status-badge <?php echo $statusClass; ?>">
                                                    <?php echo ucfirst($order['order_status']); ?>
                                                </span>
                                            </td>
                                            <td data-label="Action">
                                                <a href="order_details.php?id=<?php echo $order['order_id']; ?>" class="btn-track">Track Order</a>
                                            </td>
                                        </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="5" style="text-align: center; padding: 40px; color: #94a3b8;">
                                                No recent orders found.
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>
