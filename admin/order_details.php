<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isAdmin()) {
    redirect('../login.php');
}

if (!isset($_GET['id'])) {
    redirect('manage_orders.php');
}

$order_id = (int)$_GET['id'];

// Get Order Info
$order_query = "SELECT o.*, u.full_name, u.email, u.phone, u.address 
                FROM orders o 
                JOIN users u ON o.user_id = u.user_id 
                WHERE o.order_id = $order_id";
$order_result = mysqli_query($conn, $order_query);
$order = mysqli_fetch_assoc($order_result);

if (!$order) {
    redirect('manage_orders.php');
}

// Get Order Items
$items_query = "SELECT os.*, p.product_name, p.product_image 
                FROM order_items os 
                JOIN products p ON os.product_id = p.product_id 
                WHERE os.order_id = $order_id";
$items_result = mysqli_query($conn, $items_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details #<?php echo $order_id; ?> - ShopSphere</title>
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

        .order-meta {
            color: #6b7280;
            font-size: 0.95rem;
            margin-top: 5px;
        }

        .header-actions {
            display: flex;
            gap: 1rem;
        }

        .btn-back {
            background: white;
            border: 1px solid var(--border-color);
            color: var(--text-main);
            padding: 0.5rem 1rem;
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }

        .btn-invoice {
            background: #4f46e5;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }

        /* Layout Grid */
        .order-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 2rem;
        }

        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            padding: 1.5rem;
            margin-bottom: 2rem;
            border: 1px solid var(--border-color);
        }

        .card-header {
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 1rem;
            margin-bottom: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #374151;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Product Table */
        .item-list {
            width: 100%;
            border-collapse: collapse;
        }

        .item-list th {
            text-align: left;
            padding: 1rem;
            color: #6b7280;
            font-weight: 500;
            border-bottom: 1px solid var(--border-color);
            font-size: 0.9rem;
        }

        .item-list td {
            padding: 1.2rem 1rem;
            border-bottom: 1px solid #f9fafb;
            vertical-align: middle;
        }

        .product-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .product-img {
            width: 60px;
            height: 60px;
            border-radius: 8px;
            object-fit: cover;
            border: 1px solid #e5e7eb;
        }

        .product-name {
            font-weight: 500;
            color: #1f2937;
            display: block;
            margin-bottom: 4px;
        }

        /* Order Summary */
        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 0.75rem 0;
            color: #4b5563;
        }

        .summary-total {
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 2px dashed var(--border-color);
            font-weight: 700;
            color: #111827;
            font-size: 1.2rem;
        }

        /* Info Lists */
        .info-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .info-list li {
            padding: 0.75rem 0;
            border-bottom: 1px solid #f3f4f6;
            margin-bottom: 0.5rem;
        }
        
        .info-label {
            display: block;
            font-size: 0.85rem;
            color: #6b7280;
            margin-bottom: 0.25rem;
        }
        
        .info-value {
            font-weight: 500;
            color: #1f2937;
        }

        /* Badges */
        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: capitalize;
        }

        .status-badge.pending { background: #fff7ed; color: #c2410c; }
        .status-badge.confirmed { background: #eff6ff; color: #1d4ed8; }
        .status-badge.shipped { background: #f0fdf4; color: #15803d; }
        .status-badge.delivered { background: #ecfccb; color: #3f6212; }
        .status-badge.cancelled { background: #fef2f2; color: #b91c1c; }

        .payment-status-badge {
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 0.8rem;
            font-weight: 600;
            background: #eef2ff;
            color: #4338ca;
        }

        /* Forms */
        .status-form {
            display: flex;
            gap: 10px;
            align-items: flex-end;
        }

        .status-select {
            flex: 1;
            padding: 10px 12px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            background-color: #f9fafb;
            font-size: 0.95rem;
        }

        @media (max-width: 1024px) {
            .order-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/admin-header.php'; ?>
    <div class="admin-container">
        <?php include 'includes/admin-sidebar.php'; ?>
        <main class="admin-content">
            <div class="page-header">
                <div>
                    <h1 class="page-title" style="display: flex; align-items: center; gap: 15px;">
                        Order #<?php echo $order_id; ?>
                        <span class="status-badge <?php echo strtolower($order['order_status']); ?>"><?php echo ucfirst($order['order_status']); ?></span>
                    </h1>
                    <div class="order-meta">
                        <i class="far fa-calendar-alt mr-2"></i> <?php echo date('F d, Y h:i A', strtotime($order['created_at'])); ?>
                    </div>
                </div>
                <div class="header-actions">
                    <a href="manage_orders.php" class="btn-back">
                        <i class="fas fa-arrow-left mr-2"></i> Back
                    </a>
                    <a href="invoice.php?id=<?php echo $order_id; ?>" target="_blank" class="btn-invoice">
                        <i class="fas fa-file-invoice mr-2"></i> Print Invoice
                    </a>
                </div>
            </div>

            <div class="order-grid">
                <!-- Left Column -->
                <div class="left-col">
                    <!-- Order Items -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-box-open"></i> Order Items</h3>
                            <span class="badge badge-secondary"><?php echo mysqli_num_rows($items_result); ?> Items</span>
                        </div>
                        <table class="item-list">
                            <thead>
                                <tr>
                                    <th width="50%">Product</th>
                                    <th>Unit Price</th>
                                    <th>Qty</th>
                                    <th style="text-align: right;">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $subtotal = 0;
                                mysqli_data_seek($items_result, 0); // Reset pointer
                                while($item = mysqli_fetch_assoc($items_result)): 
                                    $subtotal += $item['total_price'];
                                ?>
                                <tr>
                                    <td>
                                        <div class="product-info">
                                            <img src="../assets/images/products/<?php echo $item['product_image'] ?? 'default.jpg'; ?>" class="product-img">
                                            <div>
                                                <span class="product-name"><?php echo $item['product_name']; ?></span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>₹<?php echo number_format($item['price'], 2); ?></td>
                                    <td><?php echo $item['quantity']; ?></td>
                                    <td style="text-align: right;"><strong>₹<?php echo number_format($item['total_price'], 2); ?></strong></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="right-col">
                    <!-- Order Management -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-tasks"></i> Update Order Status</h3>
                        </div>
                        <form method="POST" action="manage_orders.php" class="status-form">
                            <input type="hidden" name="update_status" value="1">
                            <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">
                            <div style="flex: 1;">
                                <select name="status" class="status-select">
                                    <option value="pending" <?php echo ($order['order_status']=='pending') ? 'selected' : ''; ?>>Pending</option>
                                    <option value="confirmed" <?php echo ($order['order_status']=='confirmed') ? 'selected' : ''; ?>>Confirmed</option>
                                    <option value="shipped" <?php echo ($order['order_status']=='shipped') ? 'selected' : ''; ?>>Shipped</option>
                                    <option value="delivered" <?php echo ($order['order_status']=='delivered') ? 'selected' : ''; ?>>Delivered</option>
                                    <option value="cancelled" <?php echo ($order['order_status']=='cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary" style="height: 42px;">Update</button>
                        </form>
                    </div>

                    <!-- Payment Status Update -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-money-check-alt"></i> Update Payment</h3>
                        </div>
                        <form method="POST" action="manage_orders.php" class="status-form">
                            <input type="hidden" name="update_payment_status" value="1">
                            <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">
                            <div style="flex: 1;">
                                <select name="payment_status" class="status-select">
                                    <option value="Pending" <?php echo ($order['payment_status']=='Pending') ? 'selected' : ''; ?>>Pending</option>
                                    <option value="Completed" <?php echo ($order['payment_status']=='Completed' || $order['payment_status']=='Success') ? 'selected' : ''; ?>>Payment Received</option>
                                    <option value="Failed" <?php echo ($order['payment_status']=='Failed') ? 'selected' : ''; ?>>Failed</option>
                                    <option value="Refunded" <?php echo ($order['payment_status']=='Refunded') ? 'selected' : ''; ?>>Refunded</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary" style="height: 42px; background-color: #10b981; border-color: #10b981;">Update</button>
                        </form>
                    </div>

                    <!-- Customer Info -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-user"></i> Customer</h3>
                        </div>
                        <ul class="info-list">
                            <li>
                                <span class="info-label">Name</span>
                                <span class="info-value"><?php echo $order['full_name']; ?></span>
                            </li>
                            <li>
                                <span class="info-label">Email</span>
                                <span class="info-value"><?php echo $order['email']; ?></span>
                            </li>
                            <li>
                                <span class="info-label">Phone</span>
                                <span class="info-value"><?php echo $order['phone']; ?></span>
                            </li>
                        </ul>
                    </div>

                    <!-- Shipping Address -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-map-marker-alt"></i> Shipping Address</h3>
                        </div>
                        <p style="line-height: 1.6; color: #4b5563; margin: 0;">
                            <?php echo nl2br($order['shipping_address']); ?>
                        </p>
                    </div>

                    <!-- Order Summary -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-file-invoice-dollar"></i> Summary</h3>
                        </div>
                        <div class="summary-details">
                            <div class="summary-row">
                                <span>Subtotal</span>
                                <span>₹<?php echo number_format($subtotal, 2); ?></span>
                            </div>
                            <div class="summary-row">
                                <span>Shipping</span>
                                <span>Free</span>
                            </div>
                            <div class="summary-row summary-total">
                                <span>Total</span>
                                <span style="color: var(--accent-color);">₹<?php echo number_format($order['grand_total'], 2); ?></span>
                            </div>
                            
                            <div style="margin-top: 1.5rem; padding-top: 1rem; border-top: 1px solid #f3f4f6;">
                                <div class="summary-row">
                                    <span>Payment Method</span>
                                    <span style="font-weight: 500;"><?php echo ucfirst($order['payment_method']); ?></span>
                                </div>
                                <div class="summary-row">
                                    <span>Payment Status</span>
                                    <span class="payment-status-badge"><?php echo ucfirst($order['payment_status']); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
