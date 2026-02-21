<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 12;
$offset = ($page - 1) * $limit;

// Filters
$category_id = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$min_price = isset($_GET['min_price']) ? (int)$_GET['min_price'] : 0;
$max_price = isset($_GET['max_price']) ? (int)$_GET['max_price'] : 100000;
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'newest';

$where = "WHERE p.status = 1";
if($category_id > 0) {
    $where .= " AND p.category_id = $category_id";
}
$where .= " AND p.product_price BETWEEN $min_price AND $max_price";

// Count total
$count_query = "SELECT COUNT(*) as total FROM products p $where";
$count_result = mysqli_query($conn, $count_query);
$total_products = mysqli_fetch_assoc($count_result)['total'];
$total_pages = ceil($total_products / $limit);

// Order
switch($sort) {
    case 'price_low': $order = 'p.product_price ASC'; break;
    case 'price_high': $order = 'p.product_price DESC'; break;
    case 'popular': $order = 'p.product_rating DESC'; break;
    default: $order = 'p.created_at DESC';
}

$query = "SELECT p.*, c.category_name 
          FROM products p 
          LEFT JOIN categories c ON p.category_id = c.category_id 
          $where 
          ORDER BY $order 
          LIMIT $offset, $limit";
$products = mysqli_query($conn, $query);

$categories = getCategories();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Products - ShopSphere</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* Modern UI Overrides for Products Page */
        body { font-family: 'Outfit', sans-serif; background-color: #f8fafc; }
        .products-page { padding: 0 40px 40px 0; width: 100%; }
        .products-layout { display: flex; gap: 30px; align-items: flex-start; }
        
        .filters { background: white; padding: 25px; border-radius: 0 16px 16px 0; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); border: 1px solid #e2e8f0; border-left: none; width: 260px; flex-shrink: 0; position: sticky; top: 0; }
        .filters h3 { font-size: 1.1rem; color: #1e293b; margin-bottom: 15px; border-bottom: 2px solid #f1f5f9; padding-bottom: 10px; font-weight: 700; }
        .filters ul { list-style: none; padding: 0; margin-bottom: 30px; }
        .filters ul li { margin-bottom: 5px; }
        .filters ul a { text-decoration: none; color: #64748b; font-weight: 500; transition: all 0.2s; display: block; padding: 10px 15px; border-radius: 8px; }
        .filters ul a:hover, .filters ul a.active { background: #f1f5f9; color: #3b82f6; font-weight: 600; }
        
        .price-filter { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 30px; align-items: center; }
        .price-filter input { width: 80px; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; outline: none; font-family: 'Outfit', sans-serif; }
        .price-filter button { padding: 10px 15px; background: #3b82f6; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; width: 100%; transition: background 0.2s; font-family: 'Outfit', sans-serif;}
        .price-filter button:hover { background: #2563eb; }
        .filters select { width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; outline: none; background: #f8fafc; font-weight: 500; color: #1e293b; cursor: pointer; margin-bottom: 10px; font-family: 'Outfit', sans-serif; }
        
        /* Product Grid Match */
        .products-grid { flex: 1; display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 30px; align-items: stretch; }
        .modern-product-card { background: #fff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); border: 1px solid #e2e8f0; transition: all 0.3s ease; position: relative; display: flex; flex-direction: column; }
        .modern-product-card:hover { transform: translateY(-5px); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1); }
        .product-image-wrap { position: relative; height: 250px; background: #f1f5f9; padding: 20px; display: flex; align-items: center; justify-content: center; overflow: hidden; }
        .product-image-wrap img { max-height: 100%; max-width: 100%; object-fit: contain; transition: transform 0.3s; }
        .modern-product-card:hover .product-image-wrap img { transform: scale(1.05); }
        .discount-badge { position: absolute; top: 15px; right: 15px; background: #ef4444; color: white; padding: 5px 10px; border-radius: 20px; font-weight: 700; font-size: 0.8rem; z-index: 10; }
        
        .modern-product-info { padding: 25px; flex-grow: 1; display: flex; flex-direction: column; }
        .modern-product-info h3 { font-size: 1.1rem; font-weight: 600; margin: 0 0 10px; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .modern-product-info h3 a { color: #1e293b; text-decoration: none; transition: color 0.2s; }
        .modern-product-info h3 a:hover { color: #3b82f6; }
        
        .price-row { display: flex; align-items: center; gap: 10px; margin-bottom: 20px; margin-top: auto; }
        .price-new { font-size: 1.4rem; font-weight: 700; color: #3b82f6; }
        .price-old { font-size: 1rem; color: #94a3b8; text-decoration: line-through; }
        
        .action-tray { display: flex; gap: 10px; }
        .btn-action { flex: 1; padding: 12px; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; justify-content: center; gap: 8px; text-decoration: none; font-size: 0.95rem; font-family: 'Outfit', sans-serif;}
        .add-cart { background: #1e293b; color: white; }
        .add-cart:hover { background: #3b82f6; }
        .view-btn { background: #f1f5f9; color: #475569; }
        .view-btn:hover { background: #e2e8f0; }
        
        /* Pagination */
        .pagination { display: flex; gap: 8px; justify-content: center; margin-top: 40px; grid-column: 1 / -1; }
        .pagination a { padding: 10px 18px; border-radius: 8px; background: white; color: #1e293b; text-decoration: none; font-weight: 600; border: 1px solid #e2e8f0; transition: all 0.2s; }
        .pagination a:hover, .pagination a.active { background: #3b82f6; color: white; border-color: #3b82f6; box-shadow: 0 4px 6px -1px rgba(59, 130, 246, 0.3); }
        .no-products { text-align: center; color: #64748b; font-size: 1.2rem; padding: 50px; grid-column: 1 / -1; background: white; border-radius: 16px; border: 1px solid #e2e8f0; }
    </style>
</head>
<body>
<?php include 'includes/header.php'; ?>

<div class="products-page">




    <div class="products-layout">
        <!-- Sidebar Filters -->
        <aside class="filters">
            <h3>Categories</h3>
            <ul>
                <li><a href="products.php" <?php echo !$category_id ? 'class="active"' : ''; ?>>All Categories</a></li>
                <?php foreach($categories as $cat): ?>
                <li><a href="products.php?category=<?php echo $cat['category_id']; ?>" <?php echo $category_id==$cat['category_id'] ? 'class="active"' : ''; ?>><?php echo $cat['category_name']; ?></a></li>
                <?php endforeach; ?>
            </ul>

            <h3>Price Range</h3>
            <form method="GET" class="price-filter">
                <input type="number" name="min_price" placeholder="Min" value="<?php echo $min_price; ?>">
                <span>-</span>
                <input type="number" name="max_price" placeholder="Max" value="<?php echo $max_price; ?>">
                <button type="submit" class="btn btn-small">Apply</button>
            </form>

            <h3>Sort By</h3>
            <select onchange="location = this.value;">
                <option value="?sort=newest" <?php echo $sort=='newest'?'selected':''; ?>>Newest</option>
                <option value="?sort=price_low" <?php echo $sort=='price_low'?'selected':''; ?>>Price: Low to High</option>
                <option value="?sort=price_high" <?php echo $sort=='price_high'?'selected':''; ?>>Price: High to Low</option>
                <option value="?sort=popular" <?php echo $sort=='popular'?'selected':''; ?>>Most Popular</option>
            </select>
        </aside>

        <!-- Products Grid -->
        <main class="products-grid">
            <?php if(mysqli_num_rows($products) > 0): ?>
                <?php while($product = mysqli_fetch_assoc($products)): 
                    $discounted = $product['product_price'] * (100 - $product['product_discount']) / 100;
                ?>
                <div class="modern-product-card">
                    <div class="product-image-wrap">
                        <?php if($product['product_discount'] > 0): ?>
                            <div class="discount-badge">-<?php echo $product['product_discount']; ?>%</div>
                        <?php endif; ?>
                        <img src="assets/images/products/<?php echo $product['product_image'] ?? 'default.jpg'; ?>" alt="<?php echo htmlspecialchars($product['product_name']); ?>">
                    </div>
                    <div class="modern-product-info">
                        <h3><a href="product-details.php?id=<?php echo $product['product_id']; ?>"><?php echo htmlspecialchars($product['product_name']); ?></a></h3>
                        <div class="price-row">
                            <span class="price-new"><?php echo formatPrice($discounted); ?></span>
                            <?php if($product['product_discount'] > 0): ?>
                                <span class="price-old"><?php echo formatPrice($product['product_price']); ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="action-tray">
                            <a href="product-details.php?id=<?php echo $product['product_id']; ?>" class="btn-action view-btn"><i class="fas fa-eye"></i> View</a>
                            <button class="btn-action add-cart" onclick="addToCart(<?php echo $product['product_id']; ?>)">
                                <i class="fas fa-shopping-cart"></i> Add
                            </button>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>


                <!-- Pagination -->
                <?php if($total_pages > 1): ?>
                <div class="pagination">
                    <?php for($i=1; $i<=$total_pages; $i++): ?>
                        <a href="?page=<?php echo $i; ?>&category=<?php echo $category_id; ?>&min_price=<?php echo $min_price; ?>&max_price=<?php echo $max_price; ?>&sort=<?php echo $sort; ?>" class="<?php echo $i==$page?'active':''; ?>"><?php echo $i; ?></a>
                    <?php endfor; ?>
                </div>
                <?php endif; ?>

            <?php else: ?>
                <p class="no-products">No products found.</p>
            <?php endif; ?>
        </main>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
<script src="assets/js/main.js"></script>
</body>
</html>