<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isLoggedIn()) {
    redirect('../login.php');
}

$user_id = $_SESSION['user_id'];

// Handle Remove
if (isset($_GET['remove'])) {
    $product_id = (int)$_GET['remove'];
    $delete = "DELETE FROM wishlist WHERE user_id = $user_id AND product_id = $product_id";
    if(mysqli_query($conn, $delete)) {
        $_SESSION['success'] = "Item removed from wishlist";
    }
    header("Location: wishlist.php");
    exit();
}

// Get Wishlist Items
$query = "SELECT w.*, p.*, c.category_name 
          FROM wishlist w 
          JOIN products p ON w.product_id = p.product_id 
          LEFT JOIN categories c ON p.category_id = c.category_id 
          WHERE w.user_id = $user_id 
          ORDER BY w.created_at DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Wishlist - ShopSphere</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --card-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --primary-blue: #3b82f6;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
        }

        .dashboard-wrapper {
            padding: 60px 0;
            min-height: 85vh;
        }

        .dashboard-row {
            display: flex;
            align-items: stretch;
        }

        .content-card {
            background: white;
            border-radius: 24px;
            box-shadow: var(--card-shadow);
            border: 1px solid #e2e8f0;
            overflow: hidden;
            animation: fadeIn 0.5s ease-out;
            height: 100%;
            display: flex;
            flex-direction: column;
            padding: 40px;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .header-section {
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header-section h1 {
            font-size: 28px;
            font-weight: 800;
            color: #1e293b;
            letter-spacing: -0.02em;
            margin: 0;
        }

        .wishlist-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
        }

        .wishlist-card {
            background: white;
            border-radius: 18px;
            overflow: hidden;
            border: 1px solid #f1f5f9;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }

        .wishlist-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }

        .wishlist-img-wrapper {
            position: relative;
            height: 220px;
            overflow: hidden;
        }

        .wishlist-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }

        .wishlist-card:hover .wishlist-img {
            transform: scale(1.1);
        }

        .remove-overlay {
            position: absolute;
            top: 15px;
            right: 15px;
            z-index: 10;
        }

        .btn-remove-alt {
            width: 35px;
            height: 35px;
            background: rgba(255, 255, 255, 0.9);
            color: #ef4444;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: all 0.2s;
            backdrop-filter: blur(4px);
            border: 1px solid #fee2e2;
        }

        .btn-remove-alt:hover {
            background: #ef4444;
            color: white;
            transform: rotate(90deg);
        }

        .wishlist-info {
            padding: 20px;
        }

        .wishlist-info .category {
            font-size: 12px;
            font-weight: 700;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-bottom: 8px;
            display: block;
        }

        .wishlist-info h3 {
            font-size: 18px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 15px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .price-wrapper {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .price-now {
            font-size: 20px;
            font-weight: 800;
            color: var(--primary-blue);
        }

        .price-was {
            font-size: 15px;
            color: #94a3b8;
            text-decoration: line-through;
        }

        .wishlist-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .btn-modern {
            padding: 10px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 14px;
            text-align: center;
            text-decoration: none;
            transition: all 0.2s;
            cursor: pointer;
            border: none;
        }

        .btn-cart-modern {
            background: #1e293b;
            color: white;
        }

        .btn-cart-modern:hover {
            background: #0f172a;
        }

        .btn-view-modern {
            background: #f1f5f9;
            color: #1e293b;
            border: 1px solid #e2e8f0;
        }

        .btn-view-modern:hover {
            background: #e2e8f0;
        }

        .empty-state {
            padding: 80px 40px;
            text-align: center;
        }

        .empty-icon {
            font-size: 60px;
            color: #cbd5e1;
            margin-bottom: 25px;
        }

        .empty-state h2 { font-weight: 800; color: #1e293b; margin-bottom: 10px; }
        .empty-state p { color: #64748b; font-size: 16px; margin-bottom: 30px; }

        .btn-shop {
            background: var(--primary-blue);
            color: white;
            padding: 14px 28px;
            border-radius: 12px;
            font-weight: 700;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
        }

        .btn-shop:hover {
            background: #2563eb;
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(59, 130, 246, 0.3);
        }

        /* Sidebar Styling match */
        .user-sidebar {
            border-radius: 20px !important;
            border: 1px solid #e2e8f0 !important;
            box-shadow: var(--card-shadow) !important;
            overflow: hidden;
            background: white;
        }

        .user-sidebar .nav-link {
            padding: 15px 25px !important;
            font-weight: 600;
            color: #64748b;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-sidebar .nav-link:hover {
            background: #f8fafc;
            color: var(--primary-blue);
            padding-left: 30px !important;
        }

        .user-sidebar .nav-link.active {
            background: #f0f9ff !important;
            color: #0369a1 !important;
            border-left: 4px solid #0369a1;
        }

        .user-sidebar .nav-link.text-danger:hover {
            color: var(--primary-blue) !important;
            background: #fef2f2;
        }

        @media (max-width: 1024px) {
            .dashboard-row { flex-direction: column; }
            .content-card { padding: 30px 20px; border-radius: 0; }
        }
    </style>
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <div class="container dashboard-wrapper">
        <div class="row gx-lg-5 dashboard-row">
            <div class="col-lg-3">
                <div style="height: 100%;">
                    <?php include 'includes/sidebar.php'; ?>
                </div>
            </div>
            <div class="col-lg-9 mt-4 mt-lg-0">
                <div class="content-card">
                    <div class="header-section">
                        <h1>My Wishlist</h1>
                        <span class="badge" style="background: #f1f5f9; color: #64748b; padding: 8px 16px; border-radius: 50px; font-weight: 600;">
                            <?php echo mysqli_num_rows($result); ?> Items
                        </span>
                    </div>

                    <?php if(mysqli_num_rows($result) > 0): ?>
                        <div class="wishlist-grid">
                            <?php while($item = mysqli_fetch_assoc($result)): 
                                 $discounted = $item['product_price'] - ($item['product_price'] * $item['product_discount'] / 100);
                            ?>
                            <div class="wishlist-card">
                                <div class="remove-overlay">
                                    <a href="?remove=<?php echo $item['product_id']; ?>" class="btn-remove-alt" onclick="return confirm('Remove from wishlist?')">
                                        <i class="fas fa-times"></i>
                                    </a>
                                </div>
                                
                                <div class="wishlist-img-wrapper">
                                    <img src="../assets/images/products/<?php echo $item['product_image'] ?? 'default.jpg'; ?>" 
                                         class="wishlist-img" alt="<?php echo $item['product_name']; ?>">
                                </div>
                                
                                <div class="wishlist-info">
                                    <span class="category"><?php echo $item['category_name']; ?></span>
                                    <h3><?php echo $item['product_name']; ?></h3>
                                    
                                    <div class="price-wrapper">
                                        <span class="price-now">₹<?php echo number_format($discounted, 2); ?></span>
                                        <?php if($item['product_discount'] > 0): ?>
                                            <span class="price-was">₹<?php echo number_format($item['product_price'], 2); ?></span>
                                        <?php endif; ?>
                                    </div>

                                    <div class="wishlist-actions">
                                        <a href="../product-details.php?id=<?php echo $item['product_id']; ?>" class="btn-modern btn-view-modern">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                        <button onclick="addToCart(<?php echo $item['product_id']; ?>)" class="btn-modern btn-cart-modern">
                                            <i class="fas fa-cart-plus"></i> Add
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <?php endwhile; ?>
                        </div>
                    <?php else: ?>
                        <div class="empty-state">
                            <div class="empty-icon">
                                <i class="far fa-heart"></i>
                            </div>
                            <h2>Your wishlist is empty</h2>
                            <p>Save items you love so you can easily find them later.</p>
                            <a href="../products.php" class="btn-shop">
                                <i class="fas fa-shopping-bag"></i> Start Shopping
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
    <script src="../assets/js/main.js"></script>
    <script>
        window.addToCart = function(productId, quantity = 1) {
            fetch('../ajax/add_to_cart.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ product_id: productId, quantity: quantity })
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    showToast('Product added to cart!', 'success');
                    location.reload(); 
                } else {
                    showToast(data.message || 'Error', 'error');
                }
            })
            .catch(err => console.error(err));
        };
    </script>
</body>
</html>
