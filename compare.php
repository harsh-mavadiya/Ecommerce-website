<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

$compare_products = [];
if (isset($_SESSION['compare']) && !empty($_SESSION['compare'])) {
    $ids = implode(',', array_map('intval', $_SESSION['compare']));
    $query = "SELECT p.*, c.category_name FROM products p 
              LEFT JOIN categories c ON p.category_id = c.category_id 
              WHERE p.product_id IN ($ids)";
    $result = mysqli_query($conn, $query);
    while ($row = mysqli_fetch_assoc($result)) {
        $compare_products[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Compare Products - ShopSphere</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .compare-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 2rem;
        }
        .compare-table th, .compare-table td {
            border: 1px solid #ddd;
            padding: 1rem;
            text-align: center;
            vertical-align: middle;
        }
        .compare-table th {
            width: 20%;
            background: #f8f9fa;
            text-align: left;
        }
        .compare-table td {
            width: 25%;
        }
        .compare-img {
            width: 150px;
            height: 150px;
            object-fit: contain;
        }
        .remove-btn {
            color: red;
            cursor: pointer;
            margin-top: 0.5rem;
            display: inline-block;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="container" style="padding: 2rem 0; max-width: 1200px; margin: 0 auto;">
        <h2>Compare Products</h2>
        
        <?php if (empty($compare_products)): ?>
            <div class="empty-state" style="text-align: center; padding: 3rem;">
                <p>No products selected for comparison.</p>
                <a href="products.php" class="btn btn-primary">Browse Products</a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="compare-table">
                    <tbody>
                        <tr>
                            <th>Product</th>
                            <?php foreach ($compare_products as $p): ?>
                            <td>
                                <img src="assets/images/products/<?php echo $p['product_image'] ?? 'default.jpg'; ?>" class="compare-img" alt="<?php echo $p['product_name']; ?>">
                                <h4><?php echo $p['product_name']; ?></h4>
                                <span class="remove-btn" onclick="removeFromCompare(<?php echo $p['product_id']; ?>)">
                                    <i class="fas fa-trash"></i> Remove
                                </span>
                            </td>
                            <?php endforeach; ?>
                        </tr>
                        <tr>
                            <th>Price</th>
                            <?php foreach ($compare_products as $p): ?>
                            <td>
                                <span class="price"><?php echo formatPrice($p['product_price']); ?></span>
                                <?php if($p['product_discount'] > 0): ?>
                                    <br><small><strike><?php echo formatPrice($p['product_price'] / (1 - $p['product_discount']/100)); ?></strike> (<?php echo $p['product_discount']; ?>% off)</small>
                                <?php endif; ?>
                            </td>
                            <?php endforeach; ?>
                        </tr>
                        <tr>
                            <th>Category</th>
                            <?php foreach ($compare_products as $p): ?>
                            <td><?php echo $p['category_name']; ?></td>
                            <?php endforeach; ?>
                        </tr>
                        <tr>
                            <th>Rating</th>
                            <?php foreach ($compare_products as $p): ?>
                            <td>
                                <div class="rating">
                                    <?php
                                    for ($i = 1; $i <= 5; $i++) {
                                        if ($i <= $p['product_rating']) echo '<i class="fas fa-star text-warning"></i>';
                                        elseif ($i - 0.5 <= $p['product_rating']) echo '<i class="fas fa-star-half-alt text-warning"></i>';
                                        else echo '<i class="far fa-star text-muted"></i>';
                                    }
                                    ?>
                                </div>
                            </td>
                            <?php endforeach; ?>
                        </tr>
                        <tr>
                            <th>Description</th>
                            <?php foreach ($compare_products as $p): ?>
                            <td class="text-left" style="text-align: left; font-size: 0.9rem;">
                                <?php echo substr($p['product_description'], 0, 100) . '...'; ?>
                            </td>
                            <?php endforeach; ?>
                        </tr>
                        <tr>
                            <th>Availability</th>
                            <?php foreach ($compare_products as $p): ?>
                            <td>
                                <?php if($p['product_stock'] > 0): ?>
                                    <span class="text-success">In Stock</span>
                                <?php else: ?>
                                    <span class="text-danger">Out of Stock</span>
                                <?php endif; ?>
                            </td>
                            <?php endforeach; ?>
                        </tr>
                        <tr>
                            <th>Action</th>
                            <?php foreach ($compare_products as $p): ?>
                            <td>
                                <?php if($p['product_stock'] > 0): ?>
                                    <button class="btn btn-primary btn-sm" onclick="addToCart(<?php echo $p['product_id']; ?>)">Add to Cart</button>
                                <?php else: ?>
                                    <button class="btn btn-secondary btn-sm" disabled>Out of Stock</button>
                                <?php endif; ?>
                            </td>
                            <?php endforeach; ?>
                        </tr>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
    
    <?php include 'includes/footer.php'; ?>
    <script src="assets/js/main.js"></script>
    <script>
        // Inline removeFromCompare if main.js is cached or fails
        function removeFromCompare(id) {
            if (typeof window.removeFromCompare === 'function') {
                window.removeFromCompare(id);
            } else {
                // Fallback
                fetch('ajax/manage_compare.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({product_id: id, action: 'remove'})
                }).then(() => location.reload());
            }
        }
    </script>
</body>
</html>
