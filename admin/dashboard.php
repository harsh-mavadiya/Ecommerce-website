<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isAdmin()) {
    redirect('admin/login.php');
}

// Prevent caching
header("Cache-Control: no-cache, no-store, must-revalidate"); // HTTP 1.1.
header("Pragma: no-cache"); // HTTP 1.0.
header("Expires: 0"); // Proxies.

// Get Stats
$stats = [];

// Revenue
// Revenue - Include all orders that are not cancelled (for COD support)
$rev_query = mysqli_query($conn, "SELECT SUM(grand_total) as total FROM orders WHERE order_status != 'cancelled'");
$rev_row = mysqli_fetch_assoc($rev_query);
$stats['revenue'] = $rev_row['total'] ?? 0;

// Active Orders (Not delivered or cancelled)
$ord_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM orders WHERE order_status NOT IN ('delivered', 'cancelled')");
$ord_row = mysqli_fetch_assoc($ord_query);
$stats['orders'] = $ord_row['total'];

// Users
$user_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role = 'customer'");
$user_row = mysqli_fetch_assoc($user_query);
$stats['users'] = $user_row['total'];

// Products
$prod_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM products");
$prod_row = mysqli_fetch_assoc($prod_query);
$stats['products'] = $prod_row['total'];

// Today's Orders
$today_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM orders WHERE DATE(created_at) = CURDATE()");
$today_orders = mysqli_fetch_assoc($today_query)['total'];

// Low Stock Products
$stock_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM products WHERE product_stock < 10");
$low_stock = mysqli_fetch_assoc($stock_query)['total'];

// Monthly Sales Data for Graph
$sales_data = [];
// Disable strict mode for this query to allow GROUP BY month
mysqli_query($conn, "SET SESSION sql_mode = ''");
$sales_query = mysqli_query($conn, "SELECT DATE_FORMAT(created_at, '%M') as month, SUM(grand_total) as total 
                                    FROM orders 
                                    WHERE order_status != 'cancelled' 
                                    AND created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
                                    GROUP BY DATE_FORMAT(created_at, '%Y-%m') 
                                    ORDER BY created_at ASC");
// Mock data if no sales yet (for demo)
$months = [];
$sales_data = [];

if(mysqli_num_rows($sales_query) == 0) {
    // Show last 6 months as empty
    for ($i = 5; $i >= 0; $i--) {
        $months[] = date('F', strtotime("-$i months"));
        $sales_data[] = 0;
    }
} else {
    while($row = mysqli_fetch_assoc($sales_query)) {
        $months[] = $row['month'];
        $sales_data[] = $row['total'];
    }
    
    // If only 1 data point, chart looks weird. Add empty previous months if needed? 
    // For now, let's just ensure variables are set.
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - ShopSphere</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin-dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
        .dashboard-header {
            margin-bottom: 2.5rem;
        }

        .dashboard-header h1 {
            font-size: 1.85rem;
            font-weight: 700;
            color: #1a202c;
            margin: 0;
            letter-spacing: -0.025em;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 2rem;
            margin-top: 2rem;
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.5rem;
        }

        .stat-card {
            background: white;
            padding: 1.75rem;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            border: 1px solid rgba(0,0,0,0.03);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
        }

        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }

        .stat-value {
            font-size: 1.8rem;
            font-weight: 800;
            color: #1a202c;
            margin: 0;
            line-height: 1.2;
            letter-spacing: -0.025em;
        }

        .stat-label {
            color: var(--text-light);
            font-size: 0.875rem;
            font-weight: 500;
            margin-top: 0.5rem;
        }

        /* Charts & Tables */
        .chart-container, .recent-orders {
            background: white;
            padding: 1.5rem;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border-color);
        }

        .chart-container h2, .recent-orders h2 {
            font-size: 1.1rem;
            font-weight: 700;
            color: #1a202c;
            margin-top: 0;
            margin-bottom: 1.5rem;
        }

        .table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }
        
        .table td {
            padding: 1rem 0;
            border-bottom: 1px solid #edf2f7;
            vertical-align: middle;
        }

        .table tr:last-child td {
            border-bottom: none;
        }

        .status-badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-block;
        }
        
        .status-badge.pending { background: #fff7ed; color: #ea580c; }
        .status-badge.confirmed { background: #eff6ff; color: #2563eb; }
        .status-badge.shipped { background: #f0fdf4; color: #16a34a; }
        .status-badge.delivered { background: #ecfccb; color: #4d7c0f; }
        .status-badge.cancelled { background: #fef2f2; color: #dc2626; }

        @media (max-width: 1024px) {
            .dashboard-grid {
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
            <div class="dashboard-header">
                <h1>Dashboard Overview</h1>
            </div>
            
            <div class="stats-grid">
                <!-- Revenue -->
                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-icon" style="background-color: #ecfdf5; color: #059669;">
                            <i class="fas fa-rupee-sign"></i>
                        </div>
                    </div>
                    <div>
                        <h3 class="stat-value">₹<?php echo number_format($stats['revenue']); ?></h3>
                        <p class="stat-label">Total Revenue</p>
                    </div>
                </div>
                
                <!-- Active Orders -->
                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-icon" style="background-color: #eff6ff; color: #2563eb;">
                            <i class="fas fa-shopping-bag"></i>
                        </div>
                    </div>
                    <div>
                        <h3 class="stat-value"><?php echo $stats['orders']; ?></h3>
                        <p class="stat-label">Active Orders</p>
                    </div>
                </div>

                <!-- Today's Orders -->
                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-icon" style="background-color: #fffbeb; color: #d97706;">
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                    <div>
                        <h3 class="stat-value"><?php echo $today_orders; ?></h3>
                        <p class="stat-label">Today's Orders</p>
                    </div>
                </div>
                
                <!-- Low Stock -->
                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-icon" style="background-color: #fef2f2; color: #dc2626;">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                    </div>
                    <div>
                        <h3 class="stat-value"><?php echo $low_stock; ?></h3>
                        <p class="stat-label">Low Stock Items</p>
                    </div>
                </div>

                <!-- Total Users -->
                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-icon" style="background-color: #f3e8ff; color: #9333ea;">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                    <div>
                        <h3 class="stat-value"><?php echo $stats['users']; ?></h3>
                        <p class="stat-label">Total Users</p>
                    </div>
                </div>

                <!-- Total Products -->
                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-icon" style="background-color: #f1f5f9; color: #475569;">
                            <i class="fas fa-box"></i>
                        </div>
                    </div>
                    <div>
                        <h3 class="stat-value"><?php echo $stats['products']; ?></h3>
                        <p class="stat-label">Total Products</p>
                    </div>
                </div>
            </div>

            <div class="dashboard-grid">
                <!-- Chart Section -->
                <div class="chart-container">
                    <h2>Orders Overview</h2>
                    <canvas id="salesChart"></canvas>
                </div>

                <!-- Recent Orders -->
                <div class="recent-orders">
                    <h2>Recent Orders</h2>
                    <table class="table">
                        <tbody>
                            <?php
                            $recent_orders = mysqli_query($conn, "SELECT o.*, u.full_name FROM orders o JOIN users u ON o.user_id = u.user_id ORDER BY o.order_id DESC LIMIT 5");
                            if(mysqli_num_rows($recent_orders) > 0):
                                while($order = mysqli_fetch_assoc($recent_orders)):
                            ?>
                            <tr>
                                <td>
                                    <div style="font-weight: 600; color: #1a202c; font-size: 0.95rem;">#<?php echo $order['order_id']; ?></div>
                                    <div style="color: #718096; font-size: 0.85rem; margin-top: 2px;"><?php echo $order['full_name']; ?></div>
                                </td>
                                <td align="right">
                                    <div style="font-weight: 600; color: #1a202c; font-size: 0.95rem;">₹<?php echo number_format($order['grand_total']); ?></div>
                                    <span class="status-badge <?php echo strtolower($order['order_status']); ?>" style="margin-top: 4px;"><?php echo ucfirst($order['order_status']); ?></span>
                                </td>
                            </tr>
                            <?php 
                                endwhile; 
                            else:
                            ?>
                            <tr><td colspan="2" style="text-align: center; color: #718096; padding: 2rem;">No recent orders found</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                    <div style="margin-top: 1.5rem; text-align: center;">
                        <a href="manage_orders.php" style="color: var(--accent-color); text-decoration: none; font-weight: 600; font-size: 0.9rem;">View All Orders &rarr;</a>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        const ctx = document.getElementById('salesChart').getContext('2d');
        const salesChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($months); ?>,
                datasets: [{
                    label: 'Monthly Sales (₹)',
                    data: <?php echo json_encode($sales_data); ?>,
                    borderColor: '#3498db',
                    backgroundColor: 'rgba(52, 152, 219, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</body>
</html>