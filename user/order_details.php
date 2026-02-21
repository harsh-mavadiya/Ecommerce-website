<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isLoggedIn()) {
    redirect('../login.php');
}

if (!isset($_GET['id'])) {
    redirect('my_orders.php');
}

$order_id = (int)$_GET['id'];
$user_id = $_SESSION['user_id'];

// Get Order Info - Verify it belongs to user
$order_query = "SELECT * FROM orders WHERE order_id = $order_id AND user_id = $user_id";
$order_result = mysqli_query($conn, $order_query);
$order = mysqli_fetch_assoc($order_result);

if (!$order) {
    redirect('my_orders.php'); // Not found or not owned by user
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
    <title>Order #<?php echo $order_id; ?> - ShopSphere</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <div class="container my-5">
        <div class="row">
            <div class="col-md-3">
                <?php include 'includes/sidebar.php'; ?>
            </div>
            <div class="col-md-9">
                <div class="dashboard-content">
                    <div class="d-flex justify-content-between align-items-center">
                        <h1>Order Details #<?php echo $order_id; ?></h1>
                        <a href="my_orders.php" class="btn btn-secondary">Back to Orders</a>
                    </div>
                    
                    <div class="card mt-3">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5>Delivery Address</h5>
                                    <p><?php echo nl2br($order['shipping_address']); ?></p>
                                </div>
                                <div class="col-md-6 text-right">
                                    <p><strong>Order Date:</strong> <?php echo date('d M Y h:i A', strtotime($order['created_at'])); ?></p>
                                    <p><strong>Status:</strong> <span class="badge badge-<?php echo $order['order_status']; ?>"><?php echo ucfirst($order['order_status']); ?></span></p>
                                    <p><strong>Total Amount:</strong> ₹<?php echo number_format($order['grand_total'], 2); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <h3 class="mt-4">Items Ordered</h3>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($item = mysqli_fetch_assoc($items_result)): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="../assets/images/products/<?php echo $item['product_image']; ?>" width="50" class="mr-3">
                                            <span><?php echo $item['product_name']; ?></span>
                                        </div>
                                    </td>
                                    <td>₹<?php echo number_format($item['price'], 2); ?></td>
                                    <td><?php echo $item['quantity']; ?></td>
                                    <td>₹<?php echo number_format($item['total_price'], 2); ?></td>
                                </tr>
                                <?php endwhile; ?>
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
