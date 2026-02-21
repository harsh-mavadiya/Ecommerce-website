<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isAdmin()) {
    redirect('admin/login.php');
}

// Update Order Status
if (isset($_POST['update_status'])) {
    $order_id = (int)$_POST['order_id'];
    $status = sanitize($_POST['status']);
    mysqli_query($conn, "UPDATE orders SET order_status = '$status' WHERE order_id = $order_id");
    $_SESSION['success'] = "Order #$order_id status updated to $status";
    redirect('admin/manage_orders.php');
}

// Update Payment Status
if (isset($_POST['update_payment_status'])) {
    $order_id = (int)$_POST['order_id'];
    $payment_status = sanitize($_POST['payment_status']);
    mysqli_query($conn, "UPDATE orders SET payment_status = '$payment_status' WHERE order_id = $order_id");
    $_SESSION['success'] = "Payment status for Order #$order_id updated to $payment_status";
    redirect('admin/order_details.php?id=' . $order_id);
}

// Get Orders
$orders = mysqli_query($conn, "SELECT o.*, u.full_name, u.email FROM orders o JOIN users u ON o.user_id = u.user_id ORDER BY o.created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders - ShopSphere</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-bg: #f3f4f6;
            --card-bg: #ffffff;
            --text-main: #1f2937;
            --text-light: #6b7280;
            --accent-color: #3b82f6;
            --border-color: #e5e7eb;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
            --info-color: #3b82f6;
        }

        body {
            background-color: var(--primary-bg);
            color: var(--text-main);
            font-family: 'Segoe UI', system-ui, sans-serif;
        }

        .admin-content {
            padding: 2rem;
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
            gap: 10px;
        }
        
        .page-title p {
            margin: 5px 0 0; 
            color: #6b7280;
        }

        .count-badge {
            background: #e0e7ff;
            color: #4338ca;
            font-size: 0.9rem;
            padding: 4px 12px;
            border-radius: 99px;
            font-weight: 600;
        }

        /* Filter Section */
        .filter-card {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            margin-bottom: 2rem;
            border: 1px solid var(--border-color);
        }

        .form-control-custom {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--border-color);
            border-radius: 10px;
            background-color: #f9fafb;
            transition: 0.3s;
        }

        .form-control-custom:focus {
            background-color: white;
            border-color: var(--accent-color);
            outline: none;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        /* Table Styling */
        .table-wrapper {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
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
            padding: 1rem 1.5rem;
            color: #64748b;
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        td {
            padding: 1.2rem 1.5rem;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
            color: #334155;
        }

        tbody tr:hover {
            background-color: #f8fafc;
        }

        .customer-info h4 {
            margin: 0 0 4px 0;
            font-size: 0.95rem;
            color: #1e293b;
        }
        
        .customer-email {
            font-size: 0.85rem;
            color: #64748b;
        }

        .order-date {
            color: #64748b;
            font-weight: 500;
        }

        .price-tag {
            font-weight: 600;
            color: #1f2937;
        }

        /* Status Badges */
        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: capitalize;
        }

        .status-pending { background-color: #fff7ed; color: #c2410c; }
        .status-confirmed { background-color: #eff6ff; color: #1d4ed8; }
        .status-shipped { background-color: #f0fdf4; color: #15803d; }
        .status-delivered { background-color: #ecfccb; color: #3f6212; }
        .status-cancelled { background-color: #fef2f2; color: #b91c1c; }

        .btn-view {
            width: 36px;
            height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            transition: 0.2s;
            color: #3b82f6;
            background-color: #eff6ff;
            text-decoration: none;
        }
        
        .btn-view:hover {
            background-color: #3b82f6;
            color: white;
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
                    <h1>Orders <span class="count-badge"><?php echo mysqli_num_rows($orders); ?></span></h1>
                    <p>Manage and track all customer orders</p>
                </div>
            </div>
            
            <?php flashMessage(); ?>
            
            <div class="filter-card">
                <form method="get" class="row align-items-center">
                    <div class="col-md-3 mb-3 mb-md-0">
                        <input type="text" name="search" class="form-control-custom" placeholder="Search by Order ID or Name..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                    </div>
                    <div class="col-md-3 mb-3 mb-md-0">
                        <select name="status" class="form-control-custom">
                            <option value="">All Statuses</option>
                            <option value="pending" <?php echo (isset($_GET['status']) && $_GET['status'] == 'pending') ? 'selected' : ''; ?>>Pending</option>
                            <option value="confirmed" <?php echo (isset($_GET['status']) && $_GET['status'] == 'confirmed') ? 'selected' : ''; ?>>Confirmed</option>
                            <option value="shipped" <?php echo (isset($_GET['status']) && $_GET['status'] == 'shipped') ? 'selected' : ''; ?>>Shipped</option>
                            <option value="delivered" <?php echo (isset($_GET['status']) && $_GET['status'] == 'delivered') ? 'selected' : ''; ?>>Delivered</option>
                            <option value="cancelled" <?php echo (isset($_GET['status']) && $_GET['status'] == 'cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary btn-block" style="border-radius: 10px; padding: 12px;">
                            <i class="fas fa-filter mr-2"></i> Apply Filters
                        </button>
                    </div>
                </form>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th width="10%">Order ID</th>
                            <th width="30%">Customer</th>
                            <th width="15%">Date</th>
                            <th width="15%">Total</th>
                            <th width="15%">Status</th>
                            <th width="15%" style="text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        // Reset pointer if needed or handle search logic
                        // (Assuming simple list loop for now, filtering logic can be added in PHP if not present)
                         while($order = mysqli_fetch_assoc($orders)): 
                             // Basic filter check if PHP query doesn't handle it yet (User might expand PHP logic later)
                             if(isset($_GET['status']) && $_GET['status'] != '' && $order['order_status'] != $_GET['status']) continue;
                             if(isset($_GET['search']) && $_GET['search'] != '' && stripos($order['full_name'], $_GET['search']) === false && stripos($order['order_id'], $_GET['search']) === false) continue;
                        ?>
                        <tr>
                            <td style="font-weight: 600;">#<?php echo $order['order_id']; ?></td>
                            <td>
                                <div class="customer-info">
                                    <h4><?php echo $order['full_name']; ?></h4>
                                    <span class="customer-email"><?php echo $order['email']; ?></span>
                                </div>
                            </td>
                            <td>
                                <span class="order-date"><i class="far fa-calendar-alt mr-2"></i><?php echo date('d M Y', strtotime($order['created_at'])); ?></span>
                            </td>
                            <td>
                                <span class="price-tag">₹<?php echo number_format($order['grand_total'], 2); ?></span>
                            </td>
                            <td>
                                <span class="status-badge status-<?php echo strtolower($order['order_status']); ?>">
                                    <?php echo ucfirst($order['order_status']); ?>
                                </span>
                            </td>
                            <td style="text-align: right;">
                                <a href="invoice.php?id=<?php echo $order['order_id']; ?>" 
                                   class="btn-action" target="_blank" title="Download Invoice">
                                    <i class="fas fa-file-pdf"></i>
                                </a>
                                <a href="order_details.php?id=<?php echo $order['order_id']; ?>" 
                                   class="btn-action btn-view" title="View Details">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <?php if(mysqli_num_rows($orders) == 0): ?>
                <div style="text-align: center; padding: 3rem; color: #6b7280;">
                    <i class="fas fa-shopping-bag" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.5;"></i>
                    <p>No orders found.</p>
                </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>
