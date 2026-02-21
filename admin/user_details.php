<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isAdmin()) {
    redirect('../login.php');
}

if (!isset($_GET['id'])) {
    redirect('manage_users.php');
}

$user_id = (int)$_GET['id'];

// Get User Info
$user_query = "SELECT * FROM users WHERE user_id = $user_id";
$user_result = mysqli_query($conn, $user_query);
$user = mysqli_fetch_assoc($user_result);

if (!$user) {
    $_SESSION['error'] = "User not found";
    redirect('manage_users.php');
}

// Get User Orders
$orders_query = "SELECT * FROM orders WHERE user_id = $user_id ORDER BY created_at DESC";
$orders_result = mysqli_query($conn, $orders_query);
$total_orders = mysqli_num_rows($orders_result);

// Calculate Total Spent
$spent_query = "SELECT SUM(grand_total) as total FROM orders WHERE user_id = $user_id";
$spent_result = mysqli_query($conn, $spent_query);
$total_spent = mysqli_fetch_assoc($spent_result)['total'] ?? 0.00;

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Details - ShopSphere</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-bg: #f3f4f6;
            --card-bg: #ffffff;
            --text-main: #1f2937;
            --text-light: #6b7280;
            --border-color: #e5e7eb;
            --accent-color: #3b82f6;
        }

        body {
            background-color: var(--primary-bg);
            color: var(--text-main);
            font-family: 'Segoe UI', system-ui, sans-serif;
        }

        .admin-content {
            padding: 2rem;
            max-width: 1400px;
            margin: 0 auto;
        }

        /* Header */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .page-title h1 {
            font-size: 1.8rem;
            font-weight: 700;
            color: #111827;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .btn-back {
            background: white;
            border: 1px solid var(--border-color);
            color: var(--text-main);
            padding: 0.6rem 1.2rem;
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            font-weight: 500;
            transition: 0.3s;
        }

        .btn-back:hover {
            background-color: #f9fafb;
            color: var(--accent-color);
            border-color: var(--accent-color);
        }

        /* Layout */
        .grid-layout {
            display: grid;
            grid-template-columns: 350px 1fr;
            gap: 2rem;
        }

        .card {
            background: var(--card-bg);
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            padding: 2rem;
            margin-bottom: 2rem;
            border: 1px solid var(--border-color);
        }

        .card-header {
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #f3f4f6;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .card-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #374151;
            margin: 0;
        }

        /* Profile Section */
        .profile-avatar {
            width: 100px;
            height: 100px;
            background: #e0e7ff;
            color: #4338ca;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            font-weight: 600;
            margin: 0 auto 1.5rem auto;
        }

        .profile-name {
            text-align: center;
            font-size: 1.2rem;
            font-weight: 700;
            color: #111827;
            margin-bottom: 0.5rem;
        }

        .profile-stats {
            display: flex;
            justify-content: space-around;
            margin: 1.5rem 0;
            padding: 1rem 0;
            background: #f9fafb;
            border-radius: 12px;
            text-align: center;
        }

        .stat-value {
            display: block;
            font-size: 1.2rem;
            font-weight: 700;
            color: #3b82f6;
        }
        
        .stat-label {
            font-size: 0.8rem;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .info-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .info-list li {
            padding: 0.75rem 0;
            border-bottom: 1px solid #f3f4f6;
            font-size: 0.95rem;
        }
        
        .info-list li:last-child { border-bottom: none; }

        .info-label {
            display: block;
            color: #6b7280;
            font-size: 0.85rem;
            margin-bottom: 0.25rem;
        }
        
        .info-value {
            color: #1f2937;
            font-weight: 500;
        }

        /* Order Table */
         .table-wrapper {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid var(--border-color);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead tr {
            background-color: #f8fafc;
            border-bottom: 1px solid var(--border-color);
        }

        th {
            text-align: left;
            padding: 1rem;
            color: #64748b;
            font-weight: 600;
            font-size: 0.85rem;
        }

        td {
            padding: 1rem;
            border-bottom: 1px solid #f1f5f9;
            color: #334155;
            vertical-align: middle;
        }

        .status-badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: capitalize;
        }

        .status-pending { background: #fff7ed; color: #c2410c; }
        .status-confirmed { background: #eff6ff; color: #1d4ed8; }
        .status-shipped { background: #f0fdf4; color: #15803d; }
        .status-delivered { background: #ecfccb; color: #3f6212; }
        .status-cancelled { background: #fef2f2; color: #b91c1c; }

        .btn-sm-view {
            padding: 6px 12px;
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            color: #374151;
            text-decoration: none;
            font-size: 0.85rem;
            transition: 0.2s;
        }
        
        .btn-sm-view:hover {
            border-color: #3b82f6;
            color: #3b82f6;
        }

        @media (max-width: 1024px) {
            .grid-layout { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <?php include 'includes/admin-header.php'; ?>
    <div class="admin-container">
        <?php include 'includes/admin-sidebar.php'; ?>
        <main class="admin-content">
            <div class="page-header">
                <div class="page-title">
                    <h1>User Profile</h1>
                    <p>Details for <?php echo htmlspecialchars($user['full_name']); ?></p>
                </div>
                <a href="manage_users.php" class="btn-back">
                    <i class="fas fa-arrow-left mr-2"></i> Back to Users
                </a>
            </div>

            <div class="grid-layout">
                <!-- Left: Profile -->
                <div>
                    <div class="card">
                        <div class="profile-avatar">
                            <?php echo strtoupper(substr($user['full_name'], 0, 1)); ?>
                        </div>
                        <h3 class="profile-name"><?php echo htmlspecialchars($user['full_name']); ?></h3>
                        <p class="text-center text-muted" style="margin-top: -5px; font-size:0.9rem;">
                            User ID: #<?php echo $user['user_id']; ?>
                        </p>

                        <div class="profile-stats">
                            <div>
                                <span class="stat-value"><?php echo $total_orders; ?></span>
                                <span class="stat-label">Orders</span>
                            </div>
                            <div>
                                <span class="stat-value">₹<?php echo number_format($total_spent, 2); ?></span>
                                <span class="stat-label">Spent</span>
                            </div>
                        </div>

                        <div class="card-header" style="margin-top: 1.5rem;">
                            <h4 class="card-title">Contact Info</h4>
                        </div>
                        
                        <ul class="info-list">
                            <li>
                                <span class="info-label">Email Address</span>
                                <span class="info-value"><?php echo htmlspecialchars($user['email']); ?></span>
                            </li>
                            <li>
                                <span class="info-label">Phone Number</span>
                                <span class="info-value"><?php echo $user['phone'] ? htmlspecialchars($user['phone']) : '<span class="text-muted">Not provided</span>'; ?></span>
                            </li>
                            <li>
                                <span class="info-label">Joined Date</span>
                                <span class="info-value"><?php echo date('F d, Y', strtotime($user['created_at'])); ?></span>
                            </li>
                             <li>
                                <span class="info-label">Address</span>
                                <span class="info-value"><?php echo $user['address'] ? nl2br(htmlspecialchars($user['address'])) : '<span class="text-muted">Not provided</span>'; ?></span>
                            </li>
                        </ul>
                    </div>
                    
                    <div class="card">
                         <h4 class="card-title mb-3">Account Actions</h4>
                         <div style="display: flex; gap: 10px;">
                            <?php $status = isset($user['status']) ? $user['status'] : 1; ?>
                            <a href="manage_users.php?id=<?php echo $user['user_id']; ?>&status=<?php echo $status; ?>" 
                               class="btn btn-block" 
                               style="flex: 1; text-align: center; background: <?php echo $status ? '#fee2e2' : '#d1fae5'; ?>; color: <?php echo $status ? '#dc2626' : '#059669'; ?>; border: none; padding: 10px; border-radius: 8px; text-decoration: none; font-weight: 600;">
                                <i class="fas <?php echo $status ? 'fa-ban' : 'fa-check-circle'; ?> mr-2"></i>
                                <?php echo $status ? 'Block User' : 'Unblock User'; ?>
                            </a>
                         </div>
                    </div>
                </div>

                <!-- Right: Orders -->
                <div>
                     <div class="card">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-shopping-bag mr-2 text-primary"></i> Order History</h3>
                        </div>
                        
                        <div class="table-wrapper">
                            <table>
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
                                    <?php while($order = mysqli_fetch_assoc($orders_result)): ?>
                                    <tr>
                                        <td style="font-weight: 500;">#<?php echo $order['order_id']; ?></td>
                                        <td><?php echo date('d M Y', strtotime($order['created_at'])); ?></td>
                                        <td>₹<?php echo number_format($order['grand_total'], 2); ?></td>
                                        <td>
                                            <span class="status-badge status-<?php echo strtolower($order['order_status']); ?>">
                                                <?php echo ucfirst($order['order_status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="order_details.php?id=<?php echo $order['order_id']; ?>" class="btn-sm-view">
                                                View <i class="fas fa-arrow-right ml-1"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                    
                                    <?php if(mysqli_num_rows($orders_result) == 0): ?>
                                    <tr>
                                        <td colspan="5" class="text-center p-4 text-muted">No orders found for this user.</td>
                                    </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
