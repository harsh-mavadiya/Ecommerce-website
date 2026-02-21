<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

// Custom query to get categories with product count
$query = "SELECT c.*, COUNT(p.product_id) as product_count 
          FROM categories c 
          LEFT JOIN products p ON c.category_id = p.category_id 
          WHERE c.status = 1 
          GROUP BY c.category_id 
          ORDER BY c.category_name";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Explore Categories - ShopSphere</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #3b82f6;
            --dark-navy: #1e293b;
            --soft-bg: #f8fafc;
            --card-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --premium-gradient: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--soft-bg);
            color: var(--dark-navy);
        }

        /* Hero Section */
        .categories-hero {
            background: var(--premium-gradient);
            padding: 80px 20px;
            text-align: center;
            color: white;
            margin-bottom: 60px;
            position: relative;
            overflow: hidden;
        }

        .categories-hero::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: url('https://www.transparenttextures.com/patterns/cubes.png');
            opacity: 0.1;
        }

        .hero-content {
            position: relative;
            z-index: 1;
            max-width: 800px;
            margin: 0 auto;
        }

        .hero-content h1 {
            font-size: 48px;
            font-weight: 800;
            margin-bottom: 15px;
            letter-spacing: -0.02em;
        }

        .hero-content p {
            font-size: 18px;
            font-weight: 500;
            opacity: 0.9;
        }

        /* Categories Grid */
        .categories-page-wrapper {
            max-width: 1300px;
            margin: 0 auto;
            padding: 0 40px 80px;
        }

        .categories-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 35px;
        }

        .category-item {
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: var(--card-shadow);
            border: 1px solid #e2e8f0;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        .category-item:hover {
            transform: translateY(-12px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
            border-color: var(--primary-blue);
        }

        .category-img-container {
            height: 240px;
            width: 100%;
            overflow: hidden;
            background: #f1f5f9;
            position: relative;
        }

        .category-img-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s;
        }

        .category-item:hover .category-img-container img {
            transform: scale(1.1);
        }

        .product-count-badge {
            position: absolute;
            top: 20px;
            right: 20px;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(4px);
            color: var(--dark-navy);
            padding: 8px 16px;
            border-radius: 50px;
            font-size: 13px;
            font-weight: 700;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .category-body {
            padding: 30px;
            text-align: center;
            background: white;
            flex-grow: 1;
        }

        .category-body h3 {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 12px;
            color: var(--dark-navy);
            transition: color 0.3s;
        }

        .category-item:hover .category-body h3 {
            color: var(--primary-blue);
        }

        .explore-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--primary-blue);
            font-weight: 700;
            font-size: 15px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .explore-btn i {
            transition: transform 0.3s;
        }

        .category-item:hover .explore-btn i {
            transform: translateX(5px);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .categories-hero { padding: 60px 20px; }
            .hero-content h1 { font-size: 36px; }
            .categories-page-wrapper { padding: 0 20px 60px; }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <section class="categories-hero">
        <div class="hero-content">
            <h1>Discover Collections</h1>
            <p>Dive into our curated categories to find the perfect products for your lifestyle.</p>
        </div>
    </section>

    <div class="categories-page-wrapper">
        <div class="categories-grid">
            <?php while($cat = mysqli_fetch_assoc($result)): ?>
            <a href="products.php?category=<?php echo $cat['category_id']; ?>" class="category-item">
                <div class="category-img-container">
                    <img src="assets/images/categories/<?php echo $cat['category_image'] ?? 'default.jpg'; ?>" 
                         alt="<?php echo htmlspecialchars($cat['category_name']); ?>">
                    <span class="product-count-badge">
                        <i class="fas fa-box-open" style="margin-right: 5px; color: var(--primary-blue);"></i>
                        <?php echo $cat['product_count']; ?> Products
                    </span>
                </div>
                <div class="category-body">
                    <h3><?php echo htmlspecialchars($cat['category_name']); ?></h3>
                    <div class="explore-btn">
                        Explore Now <i class="fas fa-arrow-right"></i>
                    </div>
                </div>
            </a>
            <?php endwhile; ?>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
    <script src="assets/js/main.js"></script>
</body>
</html>
