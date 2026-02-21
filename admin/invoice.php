<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isAdmin()) {
    redirect('../login.php');
}

if (!isset($_GET['id'])) {
    die("Invalid Order ID");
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
    die("Order not found");
}

// Get Order Items
$items_query = "SELECT os.*, p.product_name 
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
    <title>Invoice #<?php echo $order_id; ?></title>
    <!-- Google Font for Gujarati -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Serif+Gujarati:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #555;
            line-height: 1.6;
            margin: 0;
            padding: 40px;
            background: #fff;
        }

        /* Apply Gujarati font to specific elements where Gujarati text might appear */
        .company-details div, 
        .invoice-details div, 
        table td, 
        .invoice-title {
            font-family: 'Noto Serif Gujarati', 'Helvetica Neue', Helvetica, Arial, sans-serif;
        }

        .invoice-box {
            max-width: 800px;
            margin: auto;
            border: 1px solid #eee;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.15);
            padding: 30px;
        }

        .invoice-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 40px;
        }

        .company-details {
            text-align: right;
        }

        .company-details h2 {
            margin: 0;
            color: #333;
        }

        .invoice-title {
            font-size: 2.5rem;
            color: #333;
            margin: 0 0 10px 0;
        }

        .invoice-details {
            margin-bottom: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table th, table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        table th {
            background-color: #f8f9fa;
            color: #333;
            font-weight: bold;
        }

        .total-section {
            display: flex;
            justify-content: flex-end;
            margin-top: 20px;
        }

        .total-table {
            width: 300px;
        }

        .total-table td {
            border: none;
            padding: 5px 12px;
        }

        .grand-total {
            font-size: 1.2rem;
            font-weight: bold;
            color: #333;
            border-top: 2px solid #333 !important;
            padding-top: 10px !important;
        }

        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 0.9rem;
            color: #777;
            border-top: 1px solid #eee;
            padding-top: 20px;
        }

        @media print {
            body { padding: 0; }
            .invoice-box { box-shadow: none; border: none; }
            .no-print { display: none; }
            @page { margin: 20px; }
        }

        .header-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0 24px;
            height: 44px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 15px;
            font-weight: 600;
            font-family: inherit;
            border: none;
            cursor: pointer;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .btn-back { background-color: #64748b; color: white; }
        .btn-print { background-color: #2563eb; color: white; margin-left: 12px; }
        .header-btn i { margin-right: 8px; }
    </style>
</head>
<body onload="window.print()">
    <div class="no-print" style="margin-bottom: 20px; text-align: right; max-width: 800px; margin: 0 auto 20px auto;">
        <a href="manage_orders.php" class="header-btn btn-back">
            <i class="fas fa-arrow-left"></i> Back to Orders
        </a>
        <button onclick="window.print()" class="header-btn btn-print">
            <i class="fas fa-print"></i> Print
        </button>
    </div>

    <div class="invoice-box">
        <div class="invoice-header">
            <div>
                <h1 class="invoice-title">INVOICE</h1>
                <div><strong>Invoice #:</strong> <?php echo $order_id; ?></div>
                <div><strong>Date:</strong> <?php echo date('F d, Y', strtotime($order['created_at'])); ?></div>
                <div><strong>Status:</strong> <?php echo ucfirst($order['payment_status']); ?></div>
            </div>
            <div class="company-details">
                <h2>ShopSphere</h2>
                <div>123 Commerce St.</div>
                <div>Business City, 12345</div>
                <div>support@shopsphere.com</div>
            </div>
        </div>

        <div class="invoice-details">
            <div style="display: flex; justify-content: space-between;">
                <div style="width: 45%;">
                    <h3>Bill To:</h3>
                    <div><strong><?php echo $order['full_name']; ?></strong></div>
                    <div><?php echo $order['email']; ?></div>
                    <div><?php echo $order['phone']; ?></div>
                </div>
                <div style="width: 45%;">
                    <h3>Ship To:</h3>
                    <div><?php echo nl2br($order['shipping_address']); ?></div>
                </div>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th style="text-align: right;">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $subtotal = 0;
                while($item = mysqli_fetch_assoc($items_result)): 
                    $subtotal += $item['total_price'];
                ?>
                <tr>
                    <td><?php echo $item['product_name']; ?></td>
                    <td>₹<?php echo number_format($item['price'], 2); ?></td>
                    <td><?php echo $item['quantity']; ?></td>
                    <td style="text-align: right;">₹<?php echo number_format($item['total_price'], 2); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <div class="total-section">
            <table class="total-table">
                <tr>
                    <td>Subtotal:</td>
                    <td style="text-align: right;">₹<?php echo number_format($subtotal, 2); ?></td>
                </tr>
                <tr>
                    <td>Shipping:</td>
                    <td style="text-align: right;">Free</td>
                </tr>
                <tr>
                    <td class="grand-total">Total:</td>
                    <td class="grand-total" style="text-align: right;">₹<?php echo number_format($order['grand_total'], 2); ?></td>
                </tr>
            </table>
        </div>

        <div class="footer">
            <p>Thank you for your business!</p>
            <p>If you have any questions about this invoice, please contact support.</p>
        </div>
    </div>
</body>
</html>
