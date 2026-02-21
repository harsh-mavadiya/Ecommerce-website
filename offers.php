<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

// Fetch products with discounts
$offers_query = "SELECT p.*, c.category_name 
                 FROM products p 
                 LEFT JOIN categories c ON p.category_id = c.category_id 
                 WHERE p.status = 1 AND p.product_discount > 0 
                 ORDER BY p.product_discount DESC";
$offers_result = mysqli_query($conn, $offers_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exclusive Offers - ShopSphere</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #3b82f6;
            --accent-red: #ef4444;
            --dark-navy: #1e293b;
            --soft-bg: #f8fafc;
            --card-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --offer-gradient: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            --premium-gradient: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--soft-bg);
            color: var(--dark-navy);
        }

        /* Hero Section */
        .offers-hero {
            background: var(--premium-gradient);
            padding: 100px 20px;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
            margin-bottom: 60px;
        }

        .offers-hero::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: url('https://www.transparenttextures.com/patterns/cubes.png');
            opacity: 0.05;
        }

        .hero-content {
            position: relative;
            z-index: 1;
            max-width: 800px;
            margin: 0 auto;
        }

        .badge-promo {
            background: var(--offer-gradient);
            padding: 8px 20px;
            border-radius: 50px;
            font-size: 14px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-bottom: 20px;
            display: inline-block;
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
        }

        .hero-content h1 {
            font-size: 56px;
            font-weight: 800;
            margin-bottom: 15px;
            letter-spacing: -0.02em;
        }

        .hero-content p {
            font-size: 20px;
            opacity: 0.9;
            font-weight: 400;
        }

        /* Offers Grid */
        .offers-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 40px 100px;
        }

        .offers-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 40px;
        }

        .offer-card {
            background: white;
            border-radius: 28px;
            overflow: hidden;
            box-shadow: var(--card-shadow);
            border: 1px solid #e2e8f0;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            display: flex;
            flex-direction: column;
            text-decoration: none;
            color: inherit;
        }

        .offer-card:hover {
            transform: translateY(-12px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.12);
            border-color: var(--primary-blue);
        }

        .img-wrapper {
            height: 280px;
            position: relative;
            overflow: hidden;
            background: #f1f5f9;
        }

        .img-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s;
        }

        .offer-card:hover .img-wrapper img {
            transform: scale(1.1);
        }

        .discount-tag {
            position: absolute;
            top: 20px;
            left: 20px;
            background: var(--accent-red);
            color: white;
            padding: 8px 16px;
            border-radius: 14px;
            font-weight: 800;
            font-size: 14px;
            z-index: 2;
            box-shadow: 0 4px 10px rgba(239, 68, 68, 0.3);
        }

        .card-body {
            padding: 30px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .category-tag {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            color: var(--primary-blue);
            letter-spacing: 0.05em;
            margin-bottom: 10px;
        }

        .product-name {
            font-size: 20px;
            font-weight: 800;
            margin-bottom: 15px;
            color: var(--dark-navy);
            line-height: 1.4;
        }

        .price-wrapper {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-top: auto;
        }

        .current-price {
            font-size: 24px;
            font-weight: 800;
            color: var(--accent-red);
        }

        .old-price {
            font-size: 16px;
            text-decoration: line-through;
            color: #94a3b8;
            font-weight: 600;
        }

        .savings-hint {
            margin-top: 15px;
            font-size: 14px;
            color: #059669;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        /* Empty State */
        .empty-offers {
            text-align: center;
            padding: 100px 20px;
            background: white;
            border-radius: 40px;
            box-shadow: var(--card-shadow);
            max-width: 800px;
            margin: 0 auto;
        }

        .empty-icon {
            width: 120px;
            height: 120px;
            background: #fef2f2;
            color: var(--accent-red);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
            margin: 0 auto 30px;
        }

        .empty-offers h2 {
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 15px;
        }

        .empty-offers p {
            color: #64748b;
            font-size: 18px;
            margin-bottom: 40px;
        }

        .btn-shop {
            background: var(--dark-navy);
            color: white;
            padding: 18px 40px;
            border-radius: 18px;
            font-weight: 800;
            text-decoration: none;
            transition: all 0.3s;
            display: inline-block;
        }

        .btn-shop:hover {
            background: var(--primary-blue);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(59, 130, 246, 0.3);
        }

        @media (max-width: 768px) {
            .hero-content h1 { font-size: 40px; }
            .offers-container { padding: 0 20px 60px; }
            .offers-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <section class="offers-hero">
        <div class="hero-content">
            <span class="badge-promo">Limited Time Only</span>
            <h1>Exclusive Deals</h1>
            <p>Premium quality products at prices you'll love. Don't miss out on our best offers of the season.</p>
        </div>
    </section>

    <div class="offers-container">
        <?php if(mysqli_num_rows($offers_result) > 0): ?>
            <div class="offers-grid">
                <?php while($product = mysqli_fetch_assoc($offers_result)): 
                    $discount_pct = $product['product_discount'];
                    $discounted_price = $product['product_price'] - ($product['product_price'] * $product['product_discount'] / 100);
                    $savings = $product['product_price'] - $discounted_price;
                ?>
                    <a href="product-details.php?id=<?php echo $product['product_id']; ?>" class="offer-card">
                        <div class="img-wrapper">
                            <img src="assets/images/products/<?php echo $product['product_image'] ?? 'default.jpg'; ?>" alt="<?php echo htmlspecialchars($product['product_name']); ?>">
                            <div class="discount-tag"><?php echo $discount_pct; ?>% OFF</div>
                        </div>
                        <div class="card-body">
                            <span class="category-tag"><?php echo htmlspecialchars($product['category_name']); ?></span>
                            <h3 class="product-name"><?php echo htmlspecialchars($product['product_name']); ?></h3>
                            <div class="price-wrapper">
                                <span class="current-price"><?php echo formatPrice($discounted_price); ?></span>
                                <span class="old-price"><?php echo formatPrice($product['product_price']); ?></span>
                            </div>
                            <div class="savings-hint">
                                <i class="fas fa-piggy-bank"></i>
                                Save <?php echo formatPrice($savings); ?> instantly
                            </div>
                        </div>
                    </a>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="empty-offers">
                <div class="empty-icon">
                    <i class="fas fa-tags"></i>
                </div>
                <h2>No Active Offers</h2>
                <p>We're currently refilling our shelves with amazing new deals. Please check back later for exciting discounts!</p>
                <a href="products.php" class="btn-shop">Shop All Collections</a>
            </div>
        <?php endif; ?>
    </div>

    <?php include 'includes/footer.php'; ?>
    <script src="assets/js/main.js"></script>
</body>
</html>
