<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Get product details
$query = "SELECT p.*, c.category_name 
          FROM products p 
          LEFT JOIN categories c ON p.category_id = c.category_id 
          WHERE p.product_id = $product_id";
$result = mysqli_query($conn, $query);
$product = mysqli_fetch_assoc($result);

if(!$product) {
    $_SESSION['error'] = 'Product not found';
    redirect('products.php');
}

// Get related products
$related_query = "SELECT * FROM products 
                  WHERE category_id = {$product['category_id']} 
                  AND product_id != $product_id 
                  LIMIT 4";
$related_result = mysqli_query($conn, $related_query);

// Get product reviews
$reviews_query = "SELECT r.*, u.username 
                  FROM reviews r 
                  JOIN users u ON r.user_id = u.user_id 
                  WHERE r.product_id = $product_id AND r.status = 'approved' 
                  ORDER BY r.created_at DESC";
$reviews_result = mysqli_query($conn, $reviews_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $product['product_name']; ?> - ShopSphere</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #3b82f6;
            --dark-navy: #1e293b;
            --soft-bg: #f8fafc;
            --card-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--soft-bg);
            color: #1e293b;
        }

        .product-details-container {
            max-width: 1400px;
            margin: 40px auto;
            padding: 0 40px;
        }

        /* Premium Breadcrumb */
        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 14px;
            font-weight: 600;
            color: #94a3b8;
            margin-bottom: 40px;
            background: white;
            padding: 15px 25px;
            border-radius: 50px;
            width: fit-content;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
        }

        .breadcrumb a {
            color: #64748b;
            text-decoration: none;
            transition: color 0.2s;
        }

        .breadcrumb a:hover {
            color: var(--primary-blue);
        }

        /* Layout Grid */
        .product-details-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            background: white;
            padding: 50px;
            border-radius: 32px;
            box-shadow: var(--card-shadow);
            margin-bottom: 60px;
        }

        /* Sophisticated Gallery */
        .product-gallery {
            position: sticky;
            top: 40px;
        }

        .main-image-wrapper {
            background: #f1f5f9;
            border-radius: 24px;
            padding: 40px;
            height: 550px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 25px;
            overflow: hidden;
            border: 1px solid #e2e8f0;
        }

        .main-image-wrapper img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .main-image-wrapper:hover img {
            transform: scale(1.1);
        }

        .thumbnail-images {
            display: flex;
            gap: 15px;
            justify-content: center;
        }

        .thumbnail-images img {
            width: 90px;
            height: 90px;
            border-radius: 16px;
            cursor: pointer;
            padding: 10px;
            background: #f1f5f9;
            border: 2px solid transparent;
            transition: all 0.3s;
            object-fit: contain;
        }

        .thumbnail-images img:hover, .thumbnail-images img.active {
            border-color: var(--primary-blue);
            background: white;
            box-shadow: 0 10px 15px -3px rgba(59, 130, 246, 0.2);
        }

        /* Product Info Styling */
        .product-info {
            display: flex;
            flex-direction: column;
        }

        .product-title {
            font-size: 36px;
            font-weight: 800;
            margin-bottom: 15px;
            color: var(--dark-navy);
            line-height: 1.2;
        }

        .product-meta {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .rating-stars {
            color: #fbbf24;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .reviews-count {
            color: #64748b;
            font-weight: 600;
            font-size: 14px;
        }

        .badge-info {
            padding: 6px 14px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 700;
            background: #f1f5f9;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .price-big-section {
            margin-bottom: 40px;
            display: flex;
            align-items: baseline;
            gap: 20px;
        }

        .current-price {
            font-size: 42px;
            font-weight: 800;
            color: var(--primary-blue);
        }

        .old-price {
            font-size: 20px;
            color: #94a3b8;
            text-decoration: line-through;
            font-weight: 600;
        }

        .discount-highlight {
            background: #fef2f2;
            color: #ef4444;
            padding: 6px 14px;
            border-radius: 50px;
            font-size: 14px;
            font-weight: 700;
        }

        .status-and-delivery {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-bottom: 40px;
        }

        .status-box {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
            font-size: 15px;
            padding: 12px 20px;
            border-radius: 12px;
            width: fit-content;
        }

        .status-in-stock { background: #f0fdf4; color: #15803d; }
        .status-low-stock { background: #fff7ed; color: #c2410c; }
        .status-out-stock { background: #fef2f2; color: #991b1b; }

        .delivery-info {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #475569;
            font-weight: 500;
            font-size: 15px;
        }

        .action-controls {
            display: flex;
            gap: 20px;
            margin-bottom: 50px;
            align-items: center;
        }

        .qty-box {
            display: flex;
            align-items: center;
            background: #f1f5f9;
            border-radius: 14px;
            padding: 5px;
            border: 1px solid #e2e8f0;
        }

        .qty-box button {
            width: 45px;
            height: 45px;
            border: none;
            background: white;
            border-radius: 10px;
            cursor: pointer;
            font-size: 18px;
            font-weight: 700;
            color: var(--dark-navy);
            transition: all 0.2s;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }

        .qty-box button:hover {
            background: var(--primary-blue);
            color: white;
        }

        .qty-box input {
            width: 60px;
            border: none;
            background: transparent;
            text-align: center;
            font-size: 18px;
            font-weight: 700;
            color: var(--dark-navy);
            outline: none;
        }

        .btn-action-main {
            flex: 1;
            padding: 18px 32px;
            border-radius: 16px;
            font-weight: 800;
            font-size: 16px;
            border: none;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .btn-add-cart {
            background: var(--dark-navy);
            color: white;
        }

        .btn-add-cart:hover {
            background: #0f172a;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px -5px rgba(30, 41, 59, 0.4);
        }

        .btn-fav {
            width: 58px;
            height: 58px;
            background: #f8fafc;
            color: #94a3b8;
            border: 2px solid #e2e8f0;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-fav:hover {
            border-color: #ef4444;
            color: #ef4444;
            background: #fff1f2;
            transform: scale(1.1);
        }

        /* High-End Tabs */
        .tabs-section {
            background: white;
            border-radius: 32px;
            padding: 50px;
            box-shadow: var(--card-shadow);
            margin-bottom: 60px;
        }

        .tabs-nav {
            display: flex;
            gap: 40px;
            border-bottom: 2px solid #f1f5f9;
            margin-bottom: 40px;
        }

        .tab-trigger {
            padding-bottom: 20px;
            font-size: 18px;
            font-weight: 700;
            color: #94a3b8;
            cursor: pointer;
            position: relative;
            background: none;
            border: none;
            outline: none;
        }

        .tab-trigger.active {
            color: var(--dark-navy);
        }

        .tab-trigger.active::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 100%;
            height: 4px;
            background: var(--primary-blue);
            border-radius: 50px;
        }

        .tab-panel {
            display: none;
            animation: fadeIn 0.4s ease-out;
        }

        .tab-panel.active {
            display: block;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Related Products Grid */
        .related-section h2 {
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 40px;
            text-align: center;
        }

        .product-modern-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 30px;
        }

        .mini-product-card {
            background: white;
            border-radius: 24px;
            padding: 20px;
            text-align: center;
            border: 1px solid #e2e8f0;
            transition: all 0.3s;
        }

        .mini-product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
        }

        .mini-product-card img {
            width: 100%;
            height: 180px;
            object-fit: contain;
            margin-bottom: 20px;
        }

        .mini-product-card h4 {
            font-weight: 700;
            margin-bottom: 10px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .product-details-grid { grid-template-columns: 1fr; padding: 30px; }
            .product-modern-grid { grid-template-columns: repeat(2, 1fr); }
            .product-details-container { padding: 0 20px; }
        }

        @media (max-width: 768px) {
            .action-controls { flex-direction: column; align-items: stretch; }
            .qty-box { justify-content: space-between; }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="product-details-container">
        <!-- Premium Breadcrumb -->
        <div class="breadcrumb">
            <a href="index.php"><i class="fas fa-home"></i> Home</a>
            <i class="fas fa-chevron-right" style="font-size: 10px;"></i>
            <a href="products.php?category=<?php echo $product['category_id']; ?>"><?php echo $product['category_name']; ?></a>
            <i class="fas fa-chevron-right" style="font-size: 10px;"></i>
            <span style="color: var(--dark-navy)"><?php echo $product['product_name']; ?></span>
        </div>

        <div class="product-details-grid">
            <!-- Sophisticated Gallery -->
            <div class="product-gallery">
                <div class="main-image-wrapper">
                    <img src="assets/images/products/<?php echo $product['product_image'] ?? 'default.jpg'; ?>" 
                         id="main-product-image" alt="<?php echo $product['product_name']; ?>">
                </div>
                <div class="thumbnail-images">
                    <img src="assets/images/products/<?php echo $product['product_image'] ?? 'default.jpg'; ?>" 
                         class="active" onclick="updateMainImage(this)">
                    <img src="assets/images/products/<?php echo $product['product_image'] ?? 'default.jpg'; ?>" 
                         onclick="updateMainImage(this)">
                    <img src="assets/images/products/<?php echo $product['product_image'] ?? 'default.jpg'; ?>" 
                         onclick="updateMainImage(this)">
                </div>
            </div>

            <!-- Product Info -->
            <div class="product-info">
                <span class="badge-info"><?php echo $product['category_name']; ?></span>
                <h1 class="product-title"><?php echo $product['product_name']; ?></h1>
                
                <div class="product-meta">
                    <div class="rating-stars">
                        <?php for($i = 1; $i <= 5; $i++): ?>
                            <?php if($i <= $product['product_rating']): ?>
                                <i class="fas fa-star"></i>
                            <?php elseif($i - 0.5 <= $product['product_rating']): ?>
                                <i class="fas fa-star-half-alt"></i>
                            <?php else: ?>
                                <i class="far fa-star"></i>
                            <?php endif; ?>
                        <?php endfor; ?>
                    </div>
                    <span class="reviews-count">(<?php echo mysqli_num_rows($reviews_result); ?> Reviews)</span>
                    <span class="badge-info" style="background:#eff6ff; color:#3b82f6;">SKU: SPH-<?php echo str_pad($product['product_id'], 5, '0', STR_PAD_LEFT); ?></span>
                </div>

                <div class="price-big-section">
                    <?php 
                    $discounted_price = $product['product_price'] - ($product['product_price'] * $product['product_discount'] / 100);
                    ?>
                    <span class="current-price">₹<?php echo number_format($discounted_price, 2); ?></span>
                    
                    <?php if($product['product_discount'] > 0): ?>
                        <span class="old-price">₹<?php echo number_format($product['product_price'], 2); ?></span>
                        <span class="discount-highlight">-<?php echo $product['product_discount']; ?>% OFF</span>
                    <?php endif; ?>
                </div>

                <div class="status-and-delivery">
                    <?php if($product['product_stock'] > 0): ?>
                        <div class="status-box <?php echo ($product['product_stock'] < 10) ? 'status-low-stock' : 'status-in-stock'; ?>">
                            <i class="fas <?php echo ($product['product_stock'] < 10) ? 'fa-exclamation-triangle' : 'fa-check-circle'; ?>"></i>
                            <?php echo ($product['product_stock'] < 10) ? 'Only ' . $product['product_stock'] . ' units left!' : 'In Stock & Ready to Ship'; ?>
                        </div>
                    <?php else: ?>
                        <div class="status-box status-out-stock">
                            <i class="fas fa-times-circle"></i> Out of Stock
                        </div>
                    <?php endif; ?>

                    <div class="delivery-info">
                        <i class="fas fa-truck-moving" style="color: var(--primary-blue)"></i>
                        <span>Free Express Delivery by <strong><?php echo date('d M, Y', strtotime('+4 days')); ?></strong></span>
                    </div>

                    <div class="delivery-info">
                        <i class="fas fa-shield-check" style="color: #10b981"></i>
                        <span>Secure Transaction & 30-Day Easy Returns</span>
                    </div>
                </div>

                <div class="action-controls">
                    <div class="qty-box">
                        <button onclick="changeQty(-1)"><i class="fas fa-minus"></i></button>
                        <input type="number" id="quantity" value="1" readonly>
                        <button onclick="changeQty(1)"><i class="fas fa-plus"></i></button>
                    </div>

                    <?php if($product['product_stock'] > 0): ?>
                        <button class="btn-action-main btn-add-cart" onclick="addToCartDetails(<?php echo $product['product_id']; ?>, this)">
                            <i class="fas fa-shopping-bag"></i> Add to Cart
                        </button>
                    <?php endif; ?>

                    <button class="btn-fav" onclick="addToWishlist(<?php echo $product['product_id']; ?>)">
                        <i class="far fa-heart"></i>
                    </button>
                </div>

                <div style="background: #f8fafc; border-radius: 20px; padding: 25px; border: 1px dashed #cbd5e1;">
                    <h4 style="margin-top:0; margin-bottom:15px; font-weight:700;">Key Attributes</h4>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; font-size: 14px;">
                        <span style="color: #64748b;"><i class="fas fa-certificate" style="color:#fbbf24; margin-right:8px;"></i> Certified Quality</span>
                        <span style="color: #64748b;"><i class="fas fa-leaf" style="color:#10b981; margin-right:8px;"></i> Eco-Friendly Pack</span>
                        <span style="color: #64748b;"><i class="fas fa-headset" style="color:#3b82f6; margin-right:8px;"></i> 24/7 Support</span>
                        <span style="color: #64748b;"><i class="fas fa-sync" style="color:#8b5cf6; margin-right:8px;"></i> Flash Shipping</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Premium Tabs -->
        <div class="tabs-section">
            <div class="tabs-nav">
                <button class="tab-trigger active" onclick="switchTab('details')">Description</button>
                <button class="tab-trigger" onclick="switchTab('specs')">Specifications</button>
                <button class="tab-trigger" onclick="switchTab('ratings')">Reviews (<?php echo mysqli_num_rows($reviews_result); ?>)</button>
            </div>

            <div class="tab-panel active" id="details-panel">
                <h3 style="font-weight: 800; margin-bottom: 20px;">Detailed Summary</h3>
                <div style="line-height: 1.8; color: #475569; font-size: 16px;">
                    <?php echo nl2br($product['product_description']); ?>
                </div>
            </div>

            <div class="tab-panel" id="specs-panel">
                <table style="width: 100%; border-collapse: collapse; overflow: hidden; border-radius: 12px;">
                    <tr style="background: #f8fafc;">
                        <th style="text-align: left; padding: 15px 25px; border-bottom: 1px solid #e2e8f0;">Module SKU</th>
                        <td style="padding: 15px 25px; border-bottom: 1px solid #e2e8f0;">SPH-<?php echo $product['product_id']; ?></td>
                    </tr>
                    <tr>
                        <th style="text-align: left; padding: 15px 25px; border-bottom: 1px solid #e2e8f0;">Brand Line</th>
                        <td style="padding: 15px 25px; border-bottom: 1px solid #e2e8f0;">ShopSphere Original</td>
                    </tr>
                    <tr style="background: #f8fafc;">
                        <th style="text-align: left; padding: 15px 25px; border-bottom: 1px solid #e2e8f0;">Category</th>
                        <td style="padding: 15px 25px; border-bottom: 1px solid #e2e8f0;"><?php echo $product['category_name']; ?></td>
                    </tr>
                    <tr>
                        <th style="text-align: left; padding: 15px 25px; border-bottom: 1px solid #e2e8f0;">Product Warranty</th>
                        <td style="padding: 15px 25px; border-bottom: 1px solid #e2e8f0;"><?php echo ($product['product_discount'] > 0) ? '1 Year' : '2 Years'; ?></td>
                    </tr>
                </table>
            </div>

            <div class="tab-panel" id="ratings-panel">
                <div style="display: flex; gap: 40px; margin-bottom: 40px;">
                    <div style="text-align: center; background: #f8fafc; padding: 30px; border-radius: 24px; min-width: 180px;">
                        <div style="font-size: 48px; font-weight: 800; color: var(--dark-navy);"><?php echo number_format($product['product_rating'], 1); ?></div>
                        <div class="rating-stars" style="justify-content: center; margin: 10px 0;">
                            <?php for($i=1; $i<=5; $i++) echo ($i <= $product['product_rating']) ? '<i class="fas fa-star"></i>' : '<i class="far fa-star"></i>'; ?>
                        </div>
                        <div style="font-size: 14px; font-weight: 600; color: #94a3b8;">Average Rating</div>
                    </div>
                </div>

                <div class="reviews-list">
                    <?php while($review = mysqli_fetch_assoc($reviews_result)): ?>
                        <div style="padding: 25px 0; border-bottom: 1px solid #f1f5f9;">
                            <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                                <strong style="font-size: 16px;"><?php echo $review['username']; ?></strong>
                                <span style="font-size: 14px; color: #94a3b8;"><?php echo date('d M Y', strtotime($review['created_at'])); ?></span>
                            </div>
                            <div class="rating-stars" style="margin-bottom: 12px; font-size: 12px;">
                                <?php for($i=1; $i<=5; $i++) echo ($i <= $review['rating']) ? '<i class="fas fa-star"></i>' : '<i class="far fa-star"></i>'; ?>
                            </div>
                            <p style="color: #475569; margin: 0; line-height: 1.6;"><?php echo $review['review_text']; ?></p>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>

        <!-- Related Products Section -->
        <div class="related-section">
            <h2>You May Also Like</h2>
            <div class="product-modern-grid">
                <?php while($related = mysqli_fetch_assoc($related_result)): ?>
                    <a href="product-details.php?id=<?php echo $related['product_id']; ?>" style="text-decoration: none; color: inherit;">
                        <div class="mini-product-card">
                            <img src="assets/images/products/<?php echo $related['product_image'] ?? 'default.jpg'; ?>" alt="">
                            <h4><?php echo $related['product_name']; ?></h4>
                            <div style="font-weight: 800; color: var(--primary-blue);">₹<?php echo number_format($related['product_price'], 2); ?></div>
                        </div>
                    </a>
                <?php endwhile; ?>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script>
        function updateMainImage(thumb) {
            document.getElementById('main-product-image').src = thumb.src;
            document.querySelectorAll('.thumbnail-images img').forEach(img => img.classList.remove('active'));
            thumb.classList.add('active');
        }

        function changeQty(amt) {
            const input = document.getElementById('quantity');
            let val = parseInt(input.value) + amt;
            const max = <?php echo $product['product_stock']; ?>;
            if(val >= 1 && val <= max) input.value = val;
        }

        function switchTab(tabId) {
            document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
            document.querySelectorAll('.tab-trigger').forEach(t => t.classList.remove('active'));
            document.getElementById(tabId + '-panel').classList.add('active');
            event.target.classList.add('active');
        }

        // Global functions for cart
        window.addToCartDetails = function(productId, btn) {
            const qty = document.getElementById('quantity').value;
            const originalHtml = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
            btn.disabled = true;

            fetch('ajax/add_to_cart.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ product_id: productId, quantity: qty })
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    showToast(data.message, 'success');
                    if(window.updateCartCount) updateCartCount(data.cart_count);
                } else {
                    showToast(data.message, 'error');
                }
            })
            .finally(() => {
                btn.innerHTML = originalHtml;
                btn.disabled = false;
            });
        }
    </script>
</body>
</html>