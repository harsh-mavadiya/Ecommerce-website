<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

$order_data = null;
$order_items = [];
$error_msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $order_input = sanitize($_POST['order_id']);
    $email = sanitize($_POST['email']);
    
    if(!empty($order_input) && !empty($email)) {
        // Handle common formatting like #00006 or 00006
        $clean_id = ltrim(str_replace('#', '', $order_input), '0');
        $raw_input = sanitize($order_input);
        
        // Build query to check by ID or Order Number using the shipping email
        $query = "SELECT o.* 
                  FROM orders o 
                  WHERE (o.order_id = '$clean_id' OR o.order_number = '$raw_input' OR o.order_number = '$order_input') 
                  AND o.email = '$email'";
        
        $result = mysqli_query($conn, $query);
        $order_data = mysqli_fetch_assoc($result);

        if($order_data) {
            $found_id = $order_data['order_id'];
            // Fetch items for this order
            $items_query = "SELECT os.*, p.product_name, p.product_image 
                            FROM order_items os 
                            JOIN products p ON os.product_id = p.product_id 
                            WHERE os.order_id = $found_id";
            $items_result = mysqli_query($conn, $items_query);
            while($item = mysqli_fetch_assoc($items_result)) {
                $order_items[] = $item;
            }
        } else {
            $error_msg = "We couldn't find an order matching those details. Please double-check your Order ID and Email.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Your Order - ShopSphere</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #3b82f6;
            --dark-navy: #0f172a;
            --soft-bg: #f8fafc;
            --card-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --premium-gradient: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            --step-active: #3b82f6;
            --step-inactive: #e2e8f0;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--soft-bg);
            color: var(--dark-navy);
            margin: 0;
        }

        /* Hero Section */
        .track-hero {
            background: var(--premium-gradient);
            padding: 80px 20px;
            text-align: center;
            color: white;
            margin-bottom: -60px;
        }

        .hero-content h1 {
            font-size: 42px;
            font-weight: 800;
            margin-bottom: 10px;
            letter-spacing: -0.02em;
        }

        .hero-content p {
            font-size: 18px;
            opacity: 0.8;
            max-width: 600px;
            margin: 0 auto;
        }

        /* Main Container */
        .track-container {
            max-width: 900px;
            margin: 0 auto 100px;
            padding: 0 20px;
            position: relative;
            z-index: 10;
        }

        .track-card {
            background: white;
            border-radius: 24px;
            padding: 40px;
            box-shadow: var(--card-shadow);
            border: 1px solid #e2e8f0;
        }

        /* Form Styling */
        .track-form {
            display: grid;
            grid-template-columns: 1fr 1fr auto;
            gap: 20px;
            align-items: flex-end;
            margin-bottom: 10px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 700;
            color: #64748b;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .form-control {
            width: 100%;
            padding: 14px 20px;
            background: #f1f5f9;
            border: 2px solid transparent;
            border-radius: 14px;
            font-family: inherit;
            font-size: 15px;
            font-weight: 600;
            transition: all 0.3s;
            outline: none;
            box-sizing: border-box;
        }

        .form-control:focus {
            background: white;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
        }

        .btn-track {
            padding: 14px 30px;
            background: var(--primary-blue);
            color: white;
            border: none;
            border-radius: 14px;
            font-weight: 800;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-track:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(59, 130, 246, 0.4);
        }

        /* Results Styling */
        .results-section {
            margin-top: 50px;
            border-top: 1px solid #f1f5f9;
            padding-top: 40px;
            animation: fadeIn 0.5s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .order-summary-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }

        .order-id-badge {
            background: #eff6ff;
            color: var(--primary-blue);
            padding: 10px 20px;
            border-radius: 12px;
            font-weight: 800;
            font-size: 18px;
        }

        .order-status-active {
            font-size: 14px;
            font-weight: 700;
            text-transform: uppercase;
            color: #059669;
            background: #ecfdf5;
            padding: 6px 15px;
            border-radius: 50px;
        }

        /* Progress Steps */
        .progress-tracker {
            display: flex;
            justify-content: space-between;
            margin-bottom: 60px;
            position: relative;
            padding: 0 20px;
        }

        .progress-tracker::before {
            content: '';
            position: absolute;
            top: 25px;
            left: 50px;
            right: 50px;
            height: 4px;
            background: var(--step-inactive);
            z-index: 1;
        }

        .progress-line-fill {
            position: absolute;
            top: 25px;
            left: 50px;
            height: 4px;
            background: var(--primary-blue);
            z-index: 2;
            transition: width 1s ease-in-out;
        }

        .step {
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
            z-index: 3;
            width: 100px;
        }

        .step-icon {
            width: 54px;
            height: 54px;
            background: white;
            border: 4px solid var(--step-inactive);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: #94a3b8;
            transition: all 0.3s;
        }

        .step.active .step-icon {
            border-color: var(--primary-blue);
            color: var(--primary-blue);
            box-shadow: 0 0 0 8px rgba(59, 130, 246, 0.1);
        }

        .step.completed .step-icon {
            background: var(--primary-blue);
            border-color: var(--primary-blue);
            color: white;
        }

        .step-label {
            margin-top: 15px;
            font-size: 13px;
            font-weight: 800;
            color: #64748b;
            text-align: center;
        }

        .step.active .step-label {
            color: var(--dark-navy);
        }

        /* Items List */
        .items-list-header {
            font-size: 18px;
            font-weight: 800;
            margin-bottom: 20px;
            color: var(--dark-navy);
        }

        .item-row {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 15px 0;
            border-bottom: 1px solid #f1f5f9;
        }

        .item-img {
            width: 70px;
            height: 70px;
            background: #f8fafc;
            border-radius: 12px;
            object-fit: contain;
            padding: 5px;
        }

        .item-info {
            flex-grow: 1;
        }

        .item-info h4 {
            margin: 0;
            font-size: 16px;
            font-weight: 700;
            color: var(--dark-navy);
        }

        .item-info p {
            margin: 5px 0 0;
            font-size: 13px;
            color: #64748b;
        }

        .error-alert {
            background: #fef2f2;
            border: 1px solid #fee2e2;
            color: #dc2626;
            padding: 15px 25px;
            border-radius: 16px;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 15px;
            font-weight: 600;
        }

        @media (max-width: 768px) {
            .track-form { grid-template-columns: 1fr; }
            .track-hero { padding: 60px 20px; }
            .order-summary-header { flex-direction: column; align-items: flex-start; gap: 15px; }
            .progress-tracker { flex-direction: column; gap: 30px; align-items: flex-start; padding: 0; }
            .progress-tracker::before, .progress-line-fill { display: none; }
            .step { flex-direction: row; width: 100%; gap: 20px; }
            .step-label { margin-top: 0; }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <section class="track-hero">
        <div class="hero-content">
            <h1>Where's my order?</h1>
            <p>Real-time updates on your package journey. Enter your details below for instant status information.</p>
        </div>
    </section>

    <div class="track-container">
        <div class="track-card">
            <?php if($error_msg): ?>
                <div class="error-alert">
                    <i class="fas fa-exclamation-triangle"></i>
                    <span><?php echo $error_msg; ?></span>
                </div>
            <?php endif; ?>

            <form method="POST" class="track-form" action="">
                <div class="form-group">
                    <label>Order ID</label>
                    <input type="text" name="order_id" required class="form-control" placeholder="e.g. 10452" value="<?php echo isset($_POST['order_id']) ? htmlspecialchars($_POST['order_id']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" required class="form-control" placeholder="your@email.com" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>
                
                <button type="submit" class="btn-track">
                    <i class="fas fa-search"></i>
                    <span>Track Order</span>
                </button>
            </form>

            <?php if($order_data): ?>
                <div class="results-section">
                    <div class="order-summary-header">
                        <div>
                            <span class="order-id-badge">Order #<?php echo $order_data['order_id']; ?></span>
                            <div style="margin-top: 8px; font-size: 14px; color: #64748b; font-weight: 600;">
                                Placed on <?php echo date('d M, Y', strtotime($order_data['created_at'])); ?>
                            </div>
                        </div>
                        <span class="order-status-active"><?php echo ucfirst($order_data['order_status']); ?></span>
                    </div>

                    <div class="progress-tracker">
                        <?php 
                        $status = strtolower($order_data['order_status']);
                        $steps = ['pending', 'confirmed', 'shipped', 'delivered'];
                        $current_step = array_search($status, $steps);
                        if($status == 'cancelled') $current_step = -1;
                        
                        $fill_width = ($current_step >= 0) ? ($current_step / (count($steps)-1) * 100) : 0;
                        ?>

                        <div class="progress-line-fill" style="width: calc(<?php echo $fill_width; ?>% - 100px);"></div>

                        <div class="step <?php echo ($current_step >= 0) ? 'completed' : ''; ?> <?php echo ($status == 'pending') ? 'active' : ''; ?>">
                            <div class="step-icon"><i class="fas fa-clipboard-list"></i></div>
                            <div class="step-label">Ordered</div>
                        </div>

                        <div class="step <?php echo ($current_step >= 1) ? 'completed' : ''; ?> <?php echo ($status == 'confirmed') ? 'active' : ''; ?>">
                            <div class="step-icon"><i class="fas fa-box"></i></div>
                            <div class="step-label">Confirmed</div>
                        </div>

                        <div class="step <?php echo ($current_step >= 2) ? 'completed' : ''; ?> <?php echo ($status == 'shipped') ? 'active' : ''; ?>">
                            <div class="step-icon"><i class="fas fa-truck"></i></div>
                            <div class="step-label">Shipped</div>
                        </div>

                        <div class="step <?php echo ($current_step >= 3) ? 'completed' : ''; ?> <?php echo ($status == 'delivered') ? 'active' : ''; ?>">
                            <div class="step-icon"><i class="fas fa-house-chimney-check"></i></div>
                            <div class="step-label">Delivered</div>
                        </div>
                    </div>

                    <?php if($status == 'cancelled'): ?>
                        <div style="background: #fef2f2; color: #dc2626; padding: 20px; border-radius: 12px; font-weight: 700; text-align: center; margin-bottom: 40px; border: 1px solid #fee2e2;">
                            <i class="fas fa-ban mr-2"></i> This order was cancelled.
                        </div>
                    <?php endif; ?>

                    <div class="items-list-header">Purchased Items</div>
                    <div class="items-grid">
                        <?php foreach($order_items as $item): ?>
                            <div class="item-row">
                                <img src="assets/images/products/<?php echo $item['product_image'] ?? 'default.jpg'; ?>" class="item-img" alt="">
                                <div class="item-info">
                                    <h4><?php echo htmlspecialchars($item['product_name']); ?></h4>
                                    <p>Quantity: <?php echo $item['quantity']; ?></p>
                                </div>
                                <div style="font-weight: 800; color: var(--dark-navy);">
                                    <?php echo formatPrice($item['price'] * $item['quantity']); ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div style="display: flex; justify-content: flex-end; margin-top: 30px;">
                        <div style="text-align: right;">
                            <span style="color: #64748b; font-weight: 700; font-size: 14px;">Total Amount</span>
                            <div style="font-size: 28px; font-weight: 800; color: var(--primary-blue);">
                                <?php echo formatPrice($order_data['grand_total']); ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        
        <div style="margin-top: 30px; text-align: center;">
            <p style="color: #64748b; font-weight: 600;">
                Looking for more details? 
                <a href="login.php" style="color: var(--primary-blue); font-weight: 800; text-decoration: none; margin-left: 5px;">Login to your account</a>
            </p>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
    <script src="assets/js/main.js"></script>
</body>
</html>
