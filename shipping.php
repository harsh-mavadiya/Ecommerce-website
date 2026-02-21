<?php
require_once 'config/database.php';
require_once 'includes/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Shipping Info - ShopSphere</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
<?php include 'includes/header.php'; ?>

<main class="container" style="padding: 4rem 0;">
    <div class="section-title">
        <h2>Shipping Information</h2>
        <p>Delivery times and methods.</p>
    </div>
    
    <div class="content-container" style="background: #fff; padding: 2rem; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
        <h3>Delivery Times</h3>
        <p>We aim to process all orders within 1-2 business days. Delivery times vary depending on your location and selected shipping method.</p>
        
        <h3>Shipping Costs</h3>
        <p>Shipping costs are calculated based on the weight of your order and the delivery destination. You can view the shipping cost at checkout before completing your purchase.</p>
        
        <h3>International Shipping</h3>
        <p>We ship to over 100 countries. Please note that international shipments may be subject to customs duties and taxes, which are the responsibility of the recipient.</p>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
</body>
</html>
