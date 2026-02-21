<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

if(!isset($_GET['order'])) {
    redirect('index.php');
}

$order_number = sanitize($_GET['order']);
$query = "SELECT o.*, u.full_name, u.email 
          FROM orders o 
          JOIN users u ON o.user_id = u.user_id 
          WHERE o.order_number = '$order_number'";
$result = mysqli_query($conn, $query);
$order = mysqli_fetch_assoc($result);

if(!$order) {
    redirect('index.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmed - ShopSphere</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --success-green: #22c55e;
            --primary-blue: #3b82f6;
            --text-dark: #1f2937;
            --text-muted: #6b7280;
            --bg-light: #f9fafb;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-light);
            color: var(--text-dark);
        }

        .success-page {
            max-width: 800px;
            margin: 60px auto;
            padding: 0 20px;
        }

        .success-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            padding: 50px 40px;
            text-align: center;
            border: 1px solid #f3f4f6;
        }

        .success-icon {
            width: 90px;
            height: 90px;
            background-color: #f0fdf4;
            color: var(--success-green);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 45px;
            margin: 0 auto 30px;
            animation: bounceIn 0.8s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }

        @keyframes bounceIn {
            0% { transform: scale(0.3); opacity: 0; }
            50% { transform: scale(1.05); }
            70% { transform: scale(0.9); }
            100% { transform: scale(1); opacity: 1; }
        }

        .success-title {
            font-size: 36px;
            font-weight: 800;
            color: var(--text-dark);
            margin-bottom: 15px;
            letter-spacing: -0.02em;
        }

        .success-message {
            color: var(--text-muted);
            font-size: 18px;
            margin-bottom: 40px;
            line-height: 1.6;
        }

        .tracking-steps {
            display: flex;
            justify-content: space-between;
            margin-bottom: 50px;
            position: relative;
            padding: 0 20px;
        }

        .tracking-steps::before {
            content: '';
            position: absolute;
            top: 18px;
            left: 50px;
            right: 50px;
            height: 3px;
            background: #f3f4f6;
            z-index: 0;
        }

        .step {
            position: relative;
            z-index: 1;
            text-align: center;
            flex: 1;
        }

        .step-icon {
            width: 40px;
            height: 40px;
            background: #f3f4f6;
            color: #9ca3af;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            margin: 0 auto 10px;
            transition: all 0.3s ease;
            border: 3px solid white;
        }

        .step.active .step-icon {
            background: var(--success-green);
            color: white;
            box-shadow: 0 0 0 4px #dcfce7;
        }

        .step.active .step-label {
            color: var(--text-dark);
            font-weight: 700;
        }

        .step-label {
            font-size: 13px;
            color: #9ca3af;
            font-weight: 500;
        }

        .order-info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
            text-align: left;
            margin-bottom: 40px;
            padding: 30px;
            background: #f8fafc;
            border-radius: 16px;
            border: 1px solid #f1f5f9;
        }

        .info-item label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-bottom: 6px;
        }

        .info-item p {
            font-size: 17px;
            font-weight: 700;
            color: #1e293b;
            margin: 0;
        }

        .action-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
        }

        .btn-modern {
            padding: 15px 32px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 16px;
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: inline-flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .btn-primary-modern {
            background: #1e293b;
            color: white;
            border: 2px solid #1e293b;
        }

        .btn-primary-modern:hover {
            background: #0f172a;
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        .btn-secondary-modern {
            background: white;
            color: #1e293b;
            border: 2px solid #e2e8f0;
        }

        .btn-secondary-modern:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
            transform: translateY(-2px);
        }

        @media (max-width: 640px) {
            .success-card { padding: 40px 20px; }
            .order-info-grid { grid-template-columns: 1fr; gap: 20px; }
            .action-buttons { flex-direction: column; }
            .btn-modern { width: 100%; justify-content: center; }
            .tracking-steps::before { display: none; }
            .tracking-steps { flex-wrap: wrap; gap: 20px; }
            .step { flex: 1 1 40%; }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="success-page">
        <div class="success-card">
            <div class="success-icon">
                <i class="fas fa-check"></i>
            </div>
            
            <h1 class="success-title">Success! Order Placed</h1>
            <p class="success-message">
                Hey <strong><?php echo explode(' ', $order['full_name'])[0]; ?></strong>, your order has been successfully placed. <br>
                A confirmation email has been sent to <strong><?php echo $order['email']; ?></strong>.
            </p>

            <div class="tracking-steps">
                <div class="step active">
                    <div class="step-icon"><i class="fas fa-shopping-cart"></i></div>
                    <div class="step-label">Ordered</div>
                </div>
                <div class="step">
                    <div class="step-icon"><i class="fas fa-cog"></i></div>
                    <div class="step-label">Processing</div>
                </div>
                <div class="step">
                    <div class="step-icon"><i class="fas fa-truck"></i></div>
                    <div class="step-label">Shipped</div>
                </div>
                <div class="step">
                    <div class="step-icon"><i class="fas fa-gift"></i></div>
                    <div class="step-label">Delivered</div>
                </div>
            </div>

            <div class="order-info-grid">
                <div class="info-item">
                    <label>Order Reference</label>
                    <p>#<?php echo $order['order_number']; ?></p>
                </div>
                <div class="info-item">
                    <label>Expected Delivery</label>
                    <p><?php echo date('d M, Y', strtotime($order['created_at'] . ' + 5 days')); ?></p>
                </div>
                <div class="info-item">
                    <label>Amount Paid</label>
                    <p>₹<?php echo number_format($order['grand_total'], 2); ?></p>
                </div>
                <div class="info-item">
                    <label>Payment Method</label>
                    <p><?php echo strtoupper($order['payment_method']); ?></p>
                </div>
            </div>

            <div class="action-buttons">
                <a href="user/my_orders.php" class="btn-modern btn-primary-modern">
                    <i class="fas fa-receipt"></i> View My Orders
                </a>
                <a href="index.php" class="btn-modern btn-secondary-modern">
                    <i class="fas fa-arrow-left"></i> Back to Shop
                </a>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
</body>
</html>