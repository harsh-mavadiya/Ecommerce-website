<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

// Get featured products
$featured_products = getProducts(8, null, true);
$categories = mysqli_query($conn, "SELECT * FROM categories WHERE status = 1");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShopSphere - Smart Shopping Starts Here</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* New Modern UI Overrides */
        body { font-family: 'Outfit', sans-serif; background-color: #f8fafc; }
        
        .hero {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            padding: 100px 20px;
            color: #fff;
            text-align: center;
            border-bottom: 5px solid #3b82f6;
        }
        .hero h1 { font-size: 3.5rem; font-weight: 800; margin-bottom: 20px; letter-spacing: -1px; }
        .hero h1 span { color: #3b82f6; }
        .hero p { font-size: 1.3rem; color: #94a3b8; max-width: 600px; margin: 0 auto 40px; }
        
        .hero-features { display: flex; justify-content: center; gap: 30px; margin-bottom: 40px; }
        .hero-features span { display: flex; align-items: center; gap: 8px; font-weight: 500; color: #cbd5e1; }
        .hero-features span i { color: #3b82f6; font-size: 1.2rem; }
        
        .btn-modern {
            padding: 15px 35px;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-block;
        }
        .btn-modern.primary {
            background: #3b82f6;
            color: white;
            box-shadow: 0 10px 20px -10px rgba(59, 130, 246, 0.5);
        }
        .btn-modern.primary:hover { transform: translateY(-3px); background: #2563eb; box-shadow: 0 15px 25px -10px rgba(59, 130, 246, 0.7); }
        .btn-modern.secondary {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
        }
        .btn-modern.secondary:hover { background: rgba(255, 255, 255, 0.2); transform: translateY(-3px); }
        
        .section-title h2 { text-align: center; font-size: 2.5rem; font-weight: 700; color: #1e293b; margin-bottom: 15px; }
        .section-title p { text-align: center; color: #64748b; font-size: 1.1rem; margin-bottom: 40px; }
        
        /* Modern Categories */
        .categories { padding: 80px 20px; max-width: 1200px; margin: 0 auto; }
        .category-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; }
        .modern-category-card {
            background: white; border-radius: 16px; padding: 25px; text-align: center;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease; border: 1px solid #e2e8f0; text-decoration: none; color: #1e293b;
        }
        .modern-category-card:hover { transform: translateY(-10px); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1); border-color: #3b82f6; }
        .modern-category-card .category-image { width: 80px; height: 80px; margin: 0 auto 15px; border-radius: 50%; overflow: hidden; background: #f8fafc; display: flex; align-items: center; justify-content: center; border: 2px solid #e2e8f0; }
        .modern-category-card:hover .category-image { border-color: #3b82f6; }
        .modern-category-card .category-image img { width: 100%; height: 100%; object-fit: cover; }
        .modern-category-card h3 { font-size: 1.2rem; font-weight: 600; margin: 0; }
        
        /* Modern Products */
        .products { padding: 50px 20px 80px; background: #fff; }
        .modern-product-grid { max-width: 1200px; margin: 0 auto; display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 30px; }
        .modern-product-card {
            background: #fff; border-radius: 16px; overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); border: 1px solid #e2e8f0;
            transition: all 0.3s ease; position: relative;
        }
        .modern-product-card:hover { transform: translateY(-5px); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1); }
        .product-image-wrap { position: relative; height: 250px; background: #f1f5f9; padding: 20px; display: flex; align-items: center; justify-content: center; }
        .product-image-wrap img { max-height: 100%; max-width: 100%; object-fit: contain; transition: transform 0.3s; }
        .modern-product-card:hover .product-image-wrap img { transform: scale(1.05); }
        .discount-badge { position: absolute; top: 15px; right: 15px; background: #ef4444; color: white; padding: 5px 10px; border-radius: 20px; font-weight: 700; font-size: 0.8rem; z-index: 10; }
        .modern-product-info { padding: 25px; }
        .modern-product-info h3 { font-size: 1.1rem; font-weight: 600; margin: 0 0 10px; color: #1e293b; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .price-row { display: flex; align-items: center; gap: 10px; margin-bottom: 15px; }
        .price-new { font-size: 1.4rem; font-weight: 700; color: #3b82f6; }
        .price-old { font-size: 1rem; color: #94a3b8; text-decoration: line-through; }
        
        .action-tray { display: flex; gap: 10px; }
        .btn-action {
            flex: 1; padding: 12px; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; justify-content: center; gap: 8px;
        }
        .add-cart { background: #1e293b; color: white; }
        .add-cart:hover { background: #3b82f6; }
        .view-btn { background: #f1f5f9; color: #475569; text-decoration: none; }
        .view-btn:hover { background: #e2e8f0; }

        /* Trust Section */
        .trust-section { background: #f8fafc; padding: 60px 20px; border-top: 1px solid #e2e8f0; }
        .trust-grid { max-width: 1200px; margin: 0 auto; display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 30px; }
        .trust-item { text-align: center; }
        .trust-item i { font-size: 2.5rem; color: #3b82f6; margin-bottom: 15px; }
        .trust-item h4 { font-size: 1.1rem; font-weight: 700; color: #1e293b; margin-bottom: 5px; }
        .trust-item p { color: #64748b; font-size: 0.95rem; }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Upgrade Your Lifestyle with <span>ShopSphere</span></h1>
            <p>Discover an unparalleled shopping experience with our exclusive collection of premium products, fast shipping, and unparalleled support.</p>
            <div class="hero-features">
                <span><i class="fas fa-gem"></i> Premium Selection</span>
                <span><i class="fas fa-bolt"></i> Fast Delivery</span>
                <span><i class="fas fa-shield-check"></i> Secure Checkout</span>
            </div>
            <div class="hero-buttons">
                <a href="products.php" class="btn-modern primary">Shop Now <i class="fas fa-arrow-right" style="margin-left: 5px;"></i></a>
                <a href="#categories" class="btn-modern secondary">Browse Categories</a>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section id="categories" class="categories">
        <div class="section-title">
            <h2>Explore Categories</h2>
            <p>Find exactly what you're looking for curated just for you</p>
        </div>
        <div class="category-grid">
            <?php 
            while($category = mysqli_fetch_assoc($categories)): 
                // Using actual photo from the database
                $cat_image = !empty($category['category_image']) ? $category['category_image'] : 'default.jpg';
            ?>
            <a href="products.php?category=<?php echo $category['category_id']; ?>" class="modern-category-card">
                <div class="category-image">
                    <img src="assets/images/categories/<?php echo $cat_image; ?>" alt="<?php echo htmlspecialchars($category['category_name']); ?>">
                </div>
                <h3><?php echo htmlspecialchars($category['category_name']); ?></h3>
            </a>
            <?php endwhile; ?>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="products">
        <div class="section-title">
            <h2>Trending Now</h2>
            <p>Our top-rated products that customers are loving right now</p>
        </div>
        
        <div class="modern-product-grid">
            <?php foreach($featured_products as $product): ?>
            <div class="modern-product-card">
                <div class="product-image-wrap">
                    <?php if($product['product_discount'] > 0): ?>
                        <div class="discount-badge">-<?php echo $product['product_discount']; ?>%</div>
                    <?php endif; ?>
                    <img src="assets/images/products/<?php echo $product['product_image'] ?? 'default.jpg'; ?>" alt="<?php echo htmlspecialchars($product['product_name']); ?>">
                </div>
                
                <div class="modern-product-info">
                    <h3><?php echo htmlspecialchars($product['product_name']); ?></h3>
                    <div class="price-row">
                        <?php 
                        $discounted_price = $product['product_price'] - ($product['product_price'] * $product['product_discount'] / 100);
                        ?>
                        <span class="price-new"><?php echo formatPrice($discounted_price); ?></span>
                        <?php if($product['product_discount'] > 0): ?>
                            <span class="price-old"><?php echo formatPrice($product['product_price']); ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="action-tray">
                        <a href="product-details.php?id=<?php echo $product['product_id']; ?>" class="btn-action view-btn"><i class="fas fa-eye"></i> Details</a>
                        <button onclick="addToCart(<?php echo $product['product_id']; ?>)" class="btn-action add-cart">
                            <i class="fas fa-shopping-cart"></i> Add
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Trust Section -->
    <section class="trust-section">
        <div class="trust-grid">
            <div class="trust-item">
                <i class="fas fa-certificate"></i>
                <h4>Genuine Products</h4>
                <p>100% authentic and verified</p>
            </div>
            <div class="trust-item">
                <i class="fas fa-box-open"></i>
                <h4>Easy Returns</h4>
                <p>30-day hassle-free return policy</p>
            </div>
            <div class="trust-item">
                <i class="fas fa-lock"></i>
                <h4>Secure Payments</h4>
                <p>Encrypted and safe checkout</p>
            </div>
            <div class="trust-item">
                <i class="fas fa-headset"></i>
                <h4>24/7 Support</h4>
                <p>Always here to help you</p>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
    
    <script src="assets/js/main.js"></script>
</body>
</html>