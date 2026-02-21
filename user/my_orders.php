<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isLoggedIn()) {
    redirect('../login.php');
}

$user = getUserById($_SESSION['user_id']);
$orders = mysqli_query($conn, "SELECT * FROM orders WHERE user_id = {$_SESSION['user_id']} ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - ShopSphere</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #6366f1 0%, #4338ca 100%);
            --glass-bg: rgba(255, 255, 255, 0.95);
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
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .card-header-modern {
            padding: 30px;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-header-modern h1 {
            font-size: 24px;
            font-weight: 800;
            color: #1e293b;
            margin: 0;
            letter-spacing: -0.02em;
        }

        .orders-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        .orders-table th {
            background: #f8fafc;
            padding: 16px 24px;
            font-size: 13px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            text-align: left;
            border-bottom: 2px solid #f1f5f9;
        }

        .orders-table td {
            padding: 20px 24px;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
            transition: all 0.2s ease;
        }

        .orders-table tr:last-child td {
            border-bottom: none;
        }

        .orders-table tr:hover td {
            background-color: #f8fafc;
        }

        .order-id {
            font-weight: 700;
            color: #4338ca;
            font-size: 15px;
        }

        .order-date {
            color: #64748b;
            font-size: 14px;
        }

        .order-total {
            font-weight: 800;
            color: #1e293b;
            font-size: 16px;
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
        .status-processing { background: #f5f3ff; color: #5b21b6; }

        .btn-view {
            padding: 10px 20px;
            border-radius: 12px;
            background: #f1f5f9;
            color: #1e293b;
            font-weight: 700;
            text-decoration: none;
            font-size: 14px;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid #e2e8f0;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-view:hover {
            background: #1e293b;
            color: white;
            transform: scale(1.05);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .empty-state {
            padding: 60px 20px;
            text-align: center;
        }

        .empty-icon {
            font-size: 50px;
            color: #cbd5e1;
            margin-bottom: 20px;
        }

        /* Sidebar Customization to match */
        .user-sidebar {
            border-radius: 20px !important;
            border: 1px solid #e2e8f0 !important;
            box-shadow: var(--card-shadow) !important;
            overflow: hidden;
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
            .card-header-modern { flex-direction: column; gap: 15px; text-align: center; }
            .orders-table thead { display: none; }
            .orders-table td { display: block; text-align: right; padding: 12px 24px; border-bottom: none; }
            .orders-table td::before { content: attr(data-label); float: left; font-weight: 700; color: #64748b; }
            .orders-table tr { border-bottom: 10px solid #f8fafc; display: block; }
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
                    <div class="card-header-modern">
                        <h1>My Orders</h1>
                        <span class="badge" style="background: #f1f5f9; color: #64748b; padding: 8px 16px; border-radius: 50px; font-weight: 600;">
                            Total Orders: <?php echo mysqli_num_rows($orders); ?>
                        </span>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="orders-table">
                            <thead>
                                <tr>
                                    <th>Order Info</th>
                                    <th>Placed On</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(mysqli_num_rows($orders) > 0): ?>
                                    <?php while($order = mysqli_fetch_assoc($orders)): 
                                        $statusClass = 'status-' . strtolower($order['order_status']);
                                        $statusIcon = 'fa-circle';
                                        if($order['order_status'] == 'delivered') $statusIcon = 'fa-check-circle';
                                        if($order['order_status'] == 'cancelled') $statusIcon = 'fa-times-circle';
                                        if($order['order_status'] == 'pending') $statusIcon = 'fa-clock';
                                    ?>
                                    <tr>
                                        <td data-label="Order Info">
                                            <span class="order-id">#ORD-<?php echo str_pad($order['order_id'], 5, '0', STR_PAD_LEFT); ?></span>
                                        </td>
                                        <td data-label="Placed On">
                                            <span class="order-date"><?php echo date('M d, Y', strtotime($order['created_at'])); ?></span>
                                        </td>
                                        <td data-label="Amount">
                                            <span class="order-total">₹<?php echo number_format($order['grand_total'], 2); ?></span>
                                        </td>
                                        <td data-label="Status">
                                            <span class="status-badge <?php echo $statusClass; ?>">
                                                <i class="fas <?php echo $statusIcon; ?>"></i>
                                                <?php echo ucfirst($order['order_status']); ?>
                                            </span>
                                        </td>
                                        <td data-label="Action">
                                            <a href="order_details.php?id=<?php echo $order['order_id']; ?>" class="btn-view">
                                                <i class="fas fa-eye"></i> View Details
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5">
                                            <div class="empty-state">
                                                <div class="empty-icon"><i class="fas fa-shopping-bag"></i></div>
                                                <h3>No Orders Yet</h3>
                                                <p class="text-muted">Looks like you haven't made any orders yet.</p>
                                                <a href="../products.php" class="btn btn-primary mt-3">Start Shopping</a>
                                            </div>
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

    <?php include '../includes/footer.php'; ?>
</body>
</html>
