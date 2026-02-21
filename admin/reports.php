<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isAdmin()) {
    redirect('admin/login.php');
}

// Helper function for JSON encoding
function json_encode_safe($data) {
    return json_encode($data, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE);
}

// 1. Monthly Sales & Revenue Report (Last 12 Months)
$sales_query = "SELECT 
    DATE_FORMAT(created_at, '%Y-%m') as month, 
    COUNT(*) as total_orders,
    SUM(grand_total) as revenue
    FROM orders 
    WHERE created_at >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
    GROUP BY month 
    ORDER BY month ASC";
$sales_result = mysqli_query($conn, $sales_query);

$months = [];
$revenue_data = [];
$orders_data = [];

while ($row = mysqli_fetch_assoc($sales_result)) {
    $months[] = date('M Y', strtotime($row['month']));
    $revenue_data[] = $row['revenue'];
    $orders_data[] = $row['total_orders'];
}

// 2. Top Selling Products (Top 5)
$top_products_query = "SELECT 
    p.product_name, 
    SUM(oi.quantity) as total_sold 
    FROM order_items oi 
    JOIN products p ON oi.product_id = p.product_id 
    GROUP BY p.product_id 
    ORDER BY total_sold DESC 
    LIMIT 5";
$top_products_result = mysqli_query($conn, $top_products_query);

$product_names = [];
$product_sales = [];

while ($row = mysqli_fetch_assoc($top_products_result)) {
    $product_names[] = $row['product_name'];
    $product_sales[] = $row['total_sold'];
}

// 3. User Registration Report (Last 6 Months)
$users_query = "SELECT 
    DATE_FORMAT(created_at, '%Y-%m') as month, 
    COUNT(*) as new_users 
    FROM users 
    WHERE created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
    GROUP BY month 
    ORDER BY month ASC";
$users_result = mysqli_query($conn, $users_query);

$user_months = [];
$new_users_data = [];

while ($row = mysqli_fetch_assoc($users_result)) {
    $user_months[] = date('M Y', strtotime($row['month']));
    $new_users_data[] = $row['new_users'];
}

// 4. Order Status Distribution
$status_query = "SELECT order_status as status, COUNT(*) as count FROM orders GROUP BY order_status";
$status_result = mysqli_query($conn, $status_query);

$status_labels = [];
$status_counts = [];

while($row = mysqli_fetch_assoc($status_result)) {
    $status_labels[] = ucfirst($row['status']);
    $status_counts[] = $row['count'];
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analytics Dashboard - ShopSphere</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Chart.js -->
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
            --font-main: 'Outfit', sans-serif;
            --admin-sidebar-width: 260px;
        }

        body {
            background-color: var(--primary-bg);
            color: var(--text-main);
            font-family: var(--font-main);
            margin: 0;
            padding: 0;
            display: flex; /* Critical for Admin Layout */
        }
        
        /* Reset helper for layout */
        .admin-main-wrapper {
             width: 100%;
        }

        .admin-content {
            padding: 2.5rem;
            margin-left: var(--admin-sidebar-width); /* Align with sidebar */
            margin-top: 70px; /* Align with header */
            width: calc(100% - var(--admin-sidebar-width));
            box-sizing: border-box;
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
            color: #1a202c;
            margin: 0;
            letter-spacing: -0.025em;
        }

        .page-title p {
            margin: 5px 0 0; 
            color: #718096;
            font-size: 0.95rem;
        }

        /* Grid Layout */
        .analytics-grid {
            display: grid;
            grid-template-columns: repeat(12, 1fr);
            gap: 24px;
            margin-bottom: 30px;
        }

        /* Chart Cards */
        .chart-card {
            background: white;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            border: 1px solid rgba(226, 232, 240, 0.8);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .chart-card:hover {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
        }

        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .chart-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #2d3748;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .chart-subtitle {
            font-size: 0.85rem;
            color: #a0aec0;
        }

        /* Grid Spans */
        .span-12 { grid-column: span 12; }
        .span-8 { grid-column: span 8; }
        .span-6 { grid-column: span 6; }
        .span-4 { grid-column: span 4; }

        @media (max-width: 1200px) {
            .span-8, .span-4 { grid-column: span 12; }
        }
        
        @media (max-width: 768px) {
            .span-6 { grid-column: span 12; }
            .admin-content {
                margin-left: 0;
                width: 100%;
            }
        }

        /* Custom Icon Backgrounds */
        .icon-box {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
        }
        
        .bg-purple { background: #f3e8ff; color: #9333ea; }
        .bg-blue { background: #eff6ff; color: #3b82f6; }
        .bg-green { background: #dcfce7; color: #166534; }
        .bg-orange { background: #ffedd5; color: #c2410c; }

        /* Table Styling */
        .financial-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }
        
        .financial-table th {
            text-align: left;
            padding: 12px 16px;
            color: #718096;
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            border-bottom: 2px solid #edf2f7;
        }
        
        .financial-table td {
            padding: 16px;
            color: #2d3748;
            border-bottom: 1px solid #edf2f7;
            font-size: 0.95rem;
            font-weight: 500;
        }
        
        .financial-table tr:last-child td {
            border-bottom: none;
        }
        
        /* Buttons */
        .action-buttons button {
            border-radius: 8px;
            padding: 8px 16px;
            font-size: 0.9rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            border: 1px solid #e2e8f0;
            background: white;
            color: #4a5568;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .action-buttons button:hover {
            background: #f7fafc;
            color: #2d3748;
        }
        
        .action-buttons button.primary {
            background: #4f46e5;
            color: white;
            border-color: #4f46e5;
        }
        
        .action-buttons button.primary:hover {
            background: #4338ca;
        }

    </style>
</head>
<body>
    
    <?php include 'includes/admin-header.php'; ?>
    <?php include 'includes/admin-sidebar.php'; ?>
        
    <main class="admin-content">
        <div class="page-header">
            <div class="page-title">
                <h1>Analytics Dashboard</h1>
                <p>Track your store performance and business growth</p>
            </div>
            <div class="action-buttons">
                <button onclick="location.reload()"><i class="fas fa-sync-alt"></i> Refresh</button>
                <button class="primary" onclick="window.print()"><i class="fas fa-download"></i> Export Report</button>
            </div>
        </div>

        <div class="analytics-grid">
            
            <!-- Main Revenue Chart -->
            <div class="chart-card span-12">
                <div class="chart-header">
                    <div class="chart-title">
                        <div class="icon-box bg-purple"><i class="fas fa-chart-line"></i></div>
                        Sales & Revenue Overview
                    </div>
                    <span class="chart-subtitle">Last 12 Months</span>
                </div>
                <div style="height: 350px;">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>

            <!-- Top Products -->
            <div class="chart-card span-6">
                <div class="chart-header">
                    <div class="chart-title">
                        <div class="icon-box bg-orange"><i class="fas fa-crown"></i></div>
                        Top Selling Products
                    </div>
                </div>
                <div style="height: 300px;">
                    <canvas id="topProductsChart"></canvas>
                </div>
            </div>

            <!-- Order Status -->
            <div class="chart-card span-6">
                <div class="chart-header">
                    <div class="chart-title">
                        <div class="icon-box bg-green"><i class="fas fa-clipboard-check"></i></div>
                        Order Status Distribution
                    </div>
                </div>
                <div style="height: 300px; display: flex; justify-content: center;">
                    <canvas id="orderStatusChart"></canvas>
                </div>
            </div>

            <!-- User Growth -->
            <div class="chart-card span-8">
                <div class="chart-header">
                    <div class="chart-title">
                        <div class="icon-box bg-blue"><i class="fas fa-users"></i></div>
                        New User Registrations
                    </div>
                    <span class="chart-subtitle">Last 6 Months</span>
                </div>
                <div style="height: 250px;">
                    <canvas id="userGrowthChart"></canvas>
                </div>
            </div>

            <!-- Financial Table -->
            <div class="chart-card span-12">
                <div class="chart-header">
                    <div class="chart-title">
                        <div class="icon-box bg-purple"><i class="fas fa-table"></i></div>
                        Monthly Financial Breakdown
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="financial-table">
                        <thead>
                            <tr>
                                <th>Month</th>
                                <th>Orders</th>
                                <th>Revenue</th>
                                <th>Avg. Order Value</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            for($i = count($months) - 1; $i >= 0; $i--): 
                                $avg = $orders_data[$i] > 0 ? $revenue_data[$i] / $orders_data[$i] : 0;
                                $trend = ($i < count($months) - 1 && $revenue_data[$i] > $revenue_data[$i+1]) ? 'up' : 'down'; 
                            ?>
                            <tr>
                                <td><span style="font-weight: 600;"><?php echo $months[$i]; ?></span></td>
                                <td><?php echo number_format($orders_data[$i]); ?></td>
                                <td style="color: #10b981;">₹<?php echo number_format($revenue_data[$i], 2); ?></td>
                                <td>₹<?php echo number_format($avg, 2); ?></td>
                                <td>
                                    <?php if($revenue_data[$i] > 0): ?>
                                    <span class="badge" style="background: #dcfce7; color: #166534; padding: 4px 8px; border-radius: 6px; font-size: 0.75rem;">Completed</span>
                                    <?php else: ?>
                                    <span class="badge" style="background: #f3f4f6; color: #6b7280; padding: 4px 8px; border-radius: 6px; font-size: 0.75rem;">No Data</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endfor; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </main>

    <!-- Chart Configuration -->
    <script>
        // Global Defaults
        Chart.defaults.font.family = "'Outfit', sans-serif";
        Chart.defaults.color = '#718096';
        Chart.defaults.scale.grid.color = '#f3f4f6';
        Chart.defaults.plugins.tooltip.backgroundColor = '#1e1e2d';
        Chart.defaults.plugins.tooltip.padding = 10;
        Chart.defaults.plugins.tooltip.cornerRadius = 8;
        
        // 1. Revenue Chart
        const ctxRevenue = document.getElementById('revenueChart').getContext('2d');
        new Chart(ctxRevenue, {
            type: 'line',
            data: {
                labels: <?php echo json_encode_safe($months); ?>,
                datasets: [{
                    label: 'Revenue (₹)',
                    data: <?php echo json_encode_safe($revenue_data); ?>,
                    borderColor: '#9333ea', // Purple
                    backgroundColor: 'rgba(147, 51, 234, 0.05)',
                    borderWidth: 3,
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#9333ea',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    yAxisID: 'y'
                }, {
                    label: 'Orders',
                    data: <?php echo json_encode_safe($orders_data); ?>,
                    borderColor: '#3b82f6', // Blue
                    backgroundColor: 'transparent',
                    borderWidth: 2,
                    borderDash: [4, 4],
                    tension: 0.4,
                    pointRadius: 0,
                    yAxisID: 'y1'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                plugins: {
                    legend: { position: 'top', align: 'end', labels: { usePointStyle: true, boxWidth: 8 } }
                },
                scales: {
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                        grid: { borderDash: [2, 2] },
                        ticks: { callback: function(value) { return '₹' + value; } }
                    },
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        grid: { display: false }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });

        // 2. Top Products Chart
        const ctxTopProducts = document.getElementById('topProductsChart').getContext('2d');
        new Chart(ctxTopProducts, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode_safe($product_names); ?>,
                datasets: [{
                    label: 'Units Sold',
                    data: <?php echo json_encode_safe($product_sales); ?>,
                    backgroundColor: [
                        '#fb923c', '#fdba74', '#fed7aa', '#ffedd5', '#fff7ed'
                    ],
                    borderRadius: 6,
                    barPercentage: 0.6
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    x: { grid: { display: false } },
                    y: { grid: { display: false } }
                }
            }
        });

        // 3. User Growth Chart
        const ctxUserGrowth = document.getElementById('userGrowthChart').getContext('2d');
        new Chart(ctxUserGrowth, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode_safe($user_months); ?>,
                datasets: [{
                    label: 'New Users',
                    data: <?php echo json_encode_safe($new_users_data); ?>,
                    backgroundColor: '#3b82f6',
                    borderRadius: 4,
                    barPercentage: 0.5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    x: { grid: { display: false } },
                    y: { grid: { borderDash: [2, 2] } }
                }
            }
        });

        // 4. Order Status Chart
        const ctxOrderStatus = document.getElementById('orderStatusChart').getContext('2d');
        new Chart(ctxOrderStatus, {
            type: 'doughnut',
            data: {
                labels: <?php echo json_encode_safe($status_labels); ?>,
                datasets: [{
                    data: <?php echo json_encode_safe($status_counts); ?>,
                    backgroundColor: [
                        '#f59e0b', // Pending (Amber)
                        '#10b981', // Delivered (Emerald)
                        '#3b82f6', // Shipped (Blue)
                        '#ef4444', // Cancelled (Red)
                        '#94a3b8'  // Others (Slate)
                    ],
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '75%',
                plugins: {
                    legend: { position: 'right', labels: { usePointStyle: true, boxWidth: 10 } }
                }
            }
        });
    </script>
</body>
</html>
