<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isAdmin()) {
    redirect('admin/login.php');
}

// Handle Stock Update
if(isset($_POST['update_stock'])) {
    $id = intval($_POST['product_id']);
    $stock = intval($_POST['stock']);
    
    if($stock < 0) $stock = 0;
    
    $update = "UPDATE products SET product_stock = $stock WHERE product_id = $id";
    if(mysqli_query($conn, $update)) {
        $_SESSION['success'] = "Stock level updated successfully!";
    } else {
        $_SESSION['error'] = "Failed to update stock.";
    }
    
    // Redirect to avoid form resubmission
    $url = 'manage_inventory.php';
    if(isset($_GET['low_stock'])) $url .= '?low_stock=true';
    redirect('admin/' . $url);
}

// Handle Filter
$show_low_stock = isset($_GET['low_stock']);
$where_clause = "WHERE 1";
if($show_low_stock) {
    $where_clause .= " AND p.product_stock < 10";
}

// Fetch Products
$query = "SELECT p.*, c.category_name 
          FROM products p 
          LEFT JOIN categories c ON p.category_id = c.category_id 
          $where_clause 
          ORDER BY p.product_stock ASC";
$result = mysqli_query($conn, $query);

// Get low stock count for banner
$low_stock_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM products WHERE product_stock < 10");
$low_stock_count = mysqli_fetch_assoc($low_stock_query)['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Management - ShopSphere Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .stock-input {
            width: 80px;
            padding: 5px;
            border: 1px solid #ddd;
            border-radius: 4px;
            text-align: center;
        }
        .btn-update {
            padding: 5px 10px;
            font-size: 0.85rem;
        }
        .status-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        .status-ok { background: #d4edda; color: #155724; }
        .status-low { background: #fff3cd; color: #856404; }
        .status-out { background: #f8d7da; color: #721c24; }
        
        .alert-banner {
            background-color: #fff3cd;
            color: #856404;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            border: 1px solid #ffeeba;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        /* Ensure text-danger is visible inside buttons */
        .btn .text-danger {
            color: #dc3545 !important;
            font-weight: bold;
        }
        .btn-secondary-outline {
            border: 2px solid #ddd;
            background: white;
            color: #555;
            cursor: pointer;
            transition: all 0.2s;
        }
        .btn-secondary-outline:hover {
            border-color: #bbb;
            background: #f8f9fa;
            color: #333;
        }
    </style>
</head>
<body>
    <?php include 'includes/admin-header.php'; ?>
    
    <div class="admin-container">
        <?php include 'includes/admin-sidebar.php'; ?>
        
        <main class="admin-content">
            <div class="page-header">
                <h1>Inventory Management</h1>
                
                <div class="header-actions">
                     <a href="manage_inventory.php" class="btn <?php echo !$show_low_stock ? 'btn-primary' : 'btn-secondary-outline'; ?>">
                        All Products
                    </a>
                    <a href="?low_stock=true" class="btn <?php echo $show_low_stock ? 'btn-primary' : 'btn-secondary-outline'; ?>">
                        Low Stock (<span class="text-danger"><?php echo $low_stock_count; ?></span>)
                    </a>
                </div>
            </div>
            
            <?php if($low_stock_count > 0 && !$show_low_stock): ?>
            <div class="alert-banner">
                <div>
                    <i class="fas fa-exclamation-triangle"></i> 
                    <strong>Attention Needed:</strong> There are <?php echo $low_stock_count; ?> products with low stock levels.
                </div>
                <a href="?low_stock=true" class="btn btn-sm btn-outline">View Items</a>
            </div>
            <?php endif; ?>
            
            <?php if(isset($_SESSION['success'])): ?>
                <div class="alert alert-success">
                    <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>
            
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Product Name</th>
                            <th>Category</th>
                            <th>Current Stock</th>
                            <th>Status</th>
                            <th>Update Stock</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($result) > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td>
                                    <div style="font-weight: 600;"><?php echo $row['product_name']; ?></div>
                                    <small class="text-muted">SKU: PROD-<?php echo $row['product_id']; ?></small>
                                </td>
                                <td><?php echo $row['category_name']; ?></td>
                                <td>
                                    <span style="font-weight: bold; font-size: 1.1em;">
                                        <?php echo $row['product_stock']; ?>
                                    </span>
                                </td>
                                <td>
                                    <?php 
                                    if($row['product_stock'] <= 0) {
                                        echo '<span class="status-badge status-out">Out of Stock</span>';
                                    } elseif($row['product_stock'] < 10) {
                                        echo '<span class="status-badge status-low">Low Stock</span>';
                                    } else {
                                        echo '<span class="status-badge status-ok">In Stock</span>';
                                    }
                                    ?>
                                </td>
                                <td>
                                    <form method="POST" action="" style="display: flex; gap: 5px; align-items: center;">
                                        <input type="hidden" name="product_id" value="<?php echo $row['product_id']; ?>">
                                        <input type="number" name="stock" class="stock-input" 
                                               value="<?php echo $row['product_stock']; ?>" min="0">
                                        <button type="submit" name="update_stock" class="btn btn-primary btn-update">
                                            <i class="fas fa-save"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="5" class="text-center">No products found matching your criteria.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
