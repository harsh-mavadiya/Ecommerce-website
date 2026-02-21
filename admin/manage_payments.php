<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isAdmin()) {
    redirect('../login.php');
}

// Handle Refund Action
if (isset($_POST['refund_order'])) {
    $order_id = (int)$_POST['order_id'];
    
    // Update payment status to Refunded and Order status to Cancelled
    $query = "UPDATE orders SET payment_status = 'Refunded', order_status = 'cancelled' WHERE order_id = $order_id";
    if (mysqli_query($conn, $query)) {
        $_SESSION['success'] = "Payment refunded successfully.";
    } else {
        $_SESSION['error'] = "Failed to refund payment: " . mysqli_error($conn);
    }
    redirect('admin/manage_payments.php');
}

// Handle Inline Status Update
if (isset($_POST['update_payment_inline'])) {
    $order_id = (int)$_POST['order_id'];
    $new_status = mysqli_real_escape_string($conn, $_POST['payment_status']); // Direct escape
    
    if(mysqli_query($conn, "UPDATE orders SET payment_status = '$new_status' WHERE order_id = $order_id")) {
        $_SESSION['success'] = "Payment status updated to " . htmlspecialchars($new_status);
    } else {
        $_SESSION['error'] = "Update failed: " . mysqli_error($conn);
    }
    redirect('admin/manage_payments.php');
}

// Build Query
$where = [];
if (isset($_GET['status']) && $_GET['status'] != '') {
    $status = sanitize($_GET['status']);
    $where[] = "payment_status = '$status'";
}

if (isset($_GET['search']) && $_GET['search'] != '') {
    $search = sanitize($_GET['search']);
    $where[] = "(o.order_id LIKE '%$search%' OR u.full_name LIKE '%$search%' OR u.email LIKE '%$search%')";
}

$where_sql = "";
if (!empty($where)) {
    $where_sql = "WHERE " . implode(' AND ', $where);
}

$query = "SELECT o.*, u.full_name, u.email 
          FROM orders o 
          JOIN users u ON o.user_id = u.user_id 
          $where_sql 
          ORDER BY o.created_at DESC";

$payments = mysqli_query($conn, $query);

// Stats
$total_success = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(grand_total) as total FROM orders WHERE payment_status = 'Completed' OR payment_status = 'Success'"))['total'] ?? 0;
$total_pending = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(grand_total) as total FROM orders WHERE payment_status = 'Pending'"))['total'] ?? 0;
$total_refunded = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(grand_total) as total FROM orders WHERE payment_status = 'Refunded'"))['total'] ?? 0;

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Management - ShopSphere</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-bg: #f8f9fc;
            --card-bg: #ffffff;
            --text-main: #2d3748;
            --text-light: #718096;
            --accent-color: #4f46e5;
            --border-color: #e2e8f0;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
            --font-main: 'Inter', system-ui, -apple-system, sans-serif;
        }

        body {
            background-color: var(--primary-bg);
            color: var(--text-main);
            font-family: var(--font-main);
            -webkit-font-smoothing: antialiased;
        }

        .admin-content {
            padding: 2.5rem;
            max-width: 1600px;
            margin: 0 auto;
        }

        /* Header */
        .page-header {
            margin-bottom: 2.5rem;
        }

        .page-title h1 {
            font-size: 1.85rem;
            font-weight: 700;
            color: #1a202c;
            margin: 0 0 0.5rem 0;
            letter-spacing: -0.025em;
        }
        
        .page-title p {
            color: var(--text-light);
            font-size: 0.95rem;
            margin: 0;
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }

        .stat-card {
            background: white;
            padding: 1.75rem;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            border: 1px solid rgba(0,0,0,0.03);
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
        }

        .stat-content h3 {
            font-size: 1.8rem;
            font-weight: 800;
            color: #1a202c;
            margin: 0 0 0.25rem 0;
            letter-spacing: -0.025em;
        }

        .stat-content p {
            color: var(--text-light);
            font-size: 0.875rem;
            font-weight: 500;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .stat-icon {
            width: 56px;
            height: 56px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            flex-shrink: 0;
        }

        .stat-green { background: #ecfdf5; color: #059669; }
        .stat-yellow { background: #fffbeb; color: #d97706; }
        .stat-red { background: #fef2f2; color: #dc2626; }

        /* Filters */
        .filter-card {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
            margin-bottom: 2rem;
            border: 1px solid var(--border-color);
        }

        .form-control-custom {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            font-size: 0.95rem;
            color: #4a5568;
            background-color: #fff;
            transition: all 0.2s;
        }
        
        .form-control-custom:focus {
            outline: none;
            border-color: var(--accent-color);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }
        
        .btn-primary {
            background-color: var(--accent-color);
            border: none;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 10px;
            font-weight: 600;
            transition: background-color 0.2s;
        }
        
        .btn-primary:hover {
            background-color: #4338ca;
        }

        /* Table */
        .table-wrapper {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border-color);
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        thead th {
            background-color: #f9fafb;
            padding: 1rem 1.5rem;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #718096;
            border-bottom: 1px solid #e2e8f0;
        }

        tbody td {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid #edf2f7;
            color: #4a5568;
            font-size: 0.95rem;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }
        
        tbody tr:hover {
            background-color: #f9fafb;
        }

        .amount {
            font-weight: 600;
            color: #1a202c;
            font-feature-settings: "tnum";
            font-variant-numeric: tabular-nums;
        }

        /* Status Dropdown */
        .status-select-sm {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            border: 1px solid transparent;
            cursor: pointer;
            outline: none;
            color: #4b5563;
            background-color: #f3f4f6;
            transition: all 0.2s;
            appearance: none;
            -webkit-appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%236b7280' stroke-width='2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 8px center;
            background-size: 12px;
            padding-right: 28px;
        }

        .status-select-sm:focus {
            box-shadow: 0 0 0 2px rgba(99, 102, 241, 0.2);
        }
        
        .status-form-inline {
            margin: 0;
        }
        
        /* Specific status colors for select */
        select option {
            background: white;
            color: #333;
            font-weight: normal;
            padding: 10px;
        }

        .btn-refund {
            padding: 6px 12px;
            background: #fff;
            border: 1px solid #e2e8f0;
            color: #e53e3e;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-refund:hover {
            background: #fff5f5;
            border-color: #feb2b2;
            color: #c53030;
        }

        .method-icon {
            margin-right: 8px;
            color: #a0aec0;
            width: 16px;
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
                    <h1>Payment History</h1>
                    <p>Track all transactions and refunds</p>
                </div>
            </div>

            <?php flashMessage(); ?>

            <!-- Stats -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-content">
                        <h3>₹<?php echo number_format($total_success, 2); ?></h3>
                        <p>Total Success</p>
                    </div>
                    <div class="stat-icon stat-green">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-content">
                        <h3>₹<?php echo number_format($total_pending, 2); ?></h3>
                        <p>Pending Payments</p>
                    </div>
                    <div class="stat-icon stat-yellow">
                        <i class="fas fa-clock"></i>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-content">
                        <h3>₹<?php echo number_format($total_refunded, 2); ?></h3>
                        <p>Total Refunded</p>
                    </div>
                    <div class="stat-icon stat-red">
                        <i class="fas fa-undo"></i>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="filter-card">
                <form method="get" class="row align-items-center">
                    <div class="col-md-5 mb-3 mb-md-0">
                        <input type="text" name="search" class="form-control-custom" placeholder="Search Order ID, Customer Name..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                    </div>
                    <div class="col-md-4 mb-3 mb-md-0">
                        <select name="status" class="form-control-custom">
                            <option value="">All Payment Statuses</option>
                            <option value="Completed" <?php echo (isset($_GET['status']) && $_GET['status'] == 'Completed') ? 'selected' : ''; ?>>Payment Received</option>
                            <option value="Pending" <?php echo (isset($_GET['status']) && $_GET['status'] == 'Pending') ? 'selected' : ''; ?>>Pending</option>
                            <option value="Failed" <?php echo (isset($_GET['status']) && $_GET['status'] == 'Failed') ? 'selected' : ''; ?>>Failed</option>
                            <option value="Refunded" <?php echo (isset($_GET['status']) && $_GET['status'] == 'Refunded') ? 'selected' : ''; ?>>Refunded</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary btn-block" style="width: 100%; padding: 10px; border-radius: 8px;">Filter</button>
                    </div>
                </form>
            </div>

            <!-- Payments Table -->
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Method</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($payments)): 
                             $status_class = 'status-pending';
                             $p_status = $row['payment_status'];
                             if($p_status == 'Completed' || $p_status == 'Success') $status_class = 'status-success';
                             if($p_status == 'Failed') $status_class = 'status-failed';
                             if($p_status == 'Refunded') $status_class = 'status-refunded';
                        ?>
                        <tr>
                            <td>#<?php echo $row['order_id']; ?></td>
                            <td>
                                <div><?php echo $row['full_name']; ?></div>
                                <div style="font-size: 0.8rem; color: #6b7280;"><?php echo $row['email']; ?></div>
                            </td>
                            <td><?php echo date('d M Y, h:i A', strtotime($row['created_at'])); ?></td>
                            <td class="amount">₹<?php echo number_format($row['grand_total'], 2); ?></td>
                            <td>
                                <?php 
                                    $method = strtolower($row['payment_method']);
                                    $icon = 'fa-money-bill';
                                    if(strpos($method, 'card') !== false) $icon = 'fa-credit-card';
                                    if(strpos($method, 'upi') !== false) $icon = 'fa-mobile-alt';
                                ?>
                                <i class="fas <?php echo $icon; ?> method-icon"></i> 
                                <?php echo ucfirst($row['payment_method']); ?>
                            </td>
                            <td>
                                <form method="post" class="status-form-inline">
                                    <input type="hidden" name="update_payment_inline" value="1">
                                    <input type="hidden" name="order_id" value="<?php echo $row['order_id']; ?>">
                                    <select name="payment_status" class="status-select-sm" onchange="this.form.submit()">
                                        <?php if($p_status == 'Pending'): ?>
                                            <option value="Pending" selected>Pending</option>
                                        <?php endif; ?>
                                        <option value="Completed" <?php echo ($p_status=='Completed' || $p_status=='Success') ? 'selected' : ''; ?>>Payment Received</option>
                                        <option value="Failed" <?php echo ($p_status=='Failed') ? 'selected' : ''; ?>>Failed</option>
                                        <option value="Refunded" <?php echo ($p_status=='Refunded') ? 'selected' : ''; ?>>Refunded</option>
                                    </select>
                                </form>
                            </td>
                            <td>
                                <?php if($p_status == 'Completed' || $p_status == 'Success'): ?>
                                    <form method="post" onsubmit="return confirm('Are you sure you want to refund this payment? This will also cancel the order.');">
                                        <input type="hidden" name="order_id" value="<?php echo $row['order_id']; ?>">
                                        <button type="submit" name="refund_order" class="btn-refund">
                                            <i class="fas fa-undo-alt"></i> Refund
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <span style="color: #9ca3af; font-size: 0.9rem;">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        
                         <?php if(mysqli_num_rows($payments) == 0): ?>
                        <tr>
                            <td colspan="7" class="text-center p-4">No payment records found.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </main>
    </div>
</body>
</html>
