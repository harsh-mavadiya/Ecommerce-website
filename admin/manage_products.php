<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isAdmin()) {
    redirect('admin/login.php');
}

// Handle product actions
if(isset($_GET['delete'])) {
    $product_id = $_GET['delete'];
    $delete = "DELETE FROM products WHERE product_id = $product_id";
    if(mysqli_query($conn, $delete)) {
        $_SESSION['success'] = 'Product deleted successfully';
    }
    redirect('admin/manage_products.php');
}

// Get all products
// Get all products with filters
$where = "1=1";
if(isset($_GET['search']) && !empty($_GET['search'])) {
    $search = sanitize($_GET['search']);
    $where .= " AND p.product_name LIKE '%$search%'";
}
if(isset($_GET['category']) && !empty($_GET['category'])) {
    $cat_id = (int)$_GET['category'];
    $where .= " AND p.category_id = $cat_id";
}
if(isset($_GET['status']) && $_GET['status'] !== '') {
    $status = (int)$_GET['status'];
    $where .= " AND p.status = $status";
}

$products = mysqli_query($conn, "SELECT p.*, c.category_name 
                                 FROM products p 
                                 LEFT JOIN categories c ON p.category_id = c.category_id 
                                 WHERE $where
                                 ORDER BY p.product_id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products - ShopSphere</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-bg: #f3f4f6;
            --card-bg: #ffffff;
            --text-main: #1f2937;
            --text-light: #6b7280;
            --accent-color: #3b82f6;
            --border-color: #e5e7eb;
            --success-color: #10b981;
            --danger-color: #ef4444;
        }

        body {
            background-color: var(--primary-bg);
            color: var(--text-main);
            font-family: 'Segoe UI', system-ui, sans-serif;
        }

        .admin-content {
            padding: 2rem;
        }

        /* Header */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .page-title h1 {
            font-size: 1.8rem;
            font-weight: 700;
            color: #111827;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .count-badge {
            background: #e0e7ff;
            color: #4338ca;
            font-size: 0.9rem;
            padding: 4px 12px;
            border-radius: 99px;
            font-weight: 600;
        }

        .btn-add-new {
            background: linear-gradient(135deg, #4f46e5, #4338ca);
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 10px;
            font-weight: 500;
            text-decoration: none;
            box-shadow: 0 4px 10px rgba(79, 70, 229, 0.2);
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-add-new:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(79, 70, 229, 0.3);
            color: white;
        }

        /* Filter Section */
        .filter-card {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            margin-bottom: 2rem;
            border: 1px solid var(--border-color);
        }

        .search-box {
            position: relative;
        }

        .search-box i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
        }

        .form-control-custom {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--border-color);
            border-radius: 10px;
            background-color: #f9fafb;
            transition: 0.3s;
        }

        .search-box .form-control-custom {
            padding-left: 40px;
        }

        .form-control-custom:focus {
            background-color: white;
            border-color: var(--accent-color);
            outline: none;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        /* Table Styling */
        .table-wrapper {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            border: 1px solid var(--border-color);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead tr {
            background-color: #f8fafc;
            border-bottom: 1px solid var(--border-color);
        }

        th {
            text-align: left;
            padding: 1rem 1.5rem;
            color: #64748b;
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        td {
            padding: 1.2rem 1.5rem;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
            color: #334155;
        }

        tbody tr:hover {
            background-color: #f8fafc;
        }

        .product-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .product-thumb {
            width: 60px;
            height: 60px;
            border-radius: 10px;
            object-fit: cover;
            border: 1px solid var(--border-color);
        }

        .product-details h4 {
            margin: 0 0 4px 0;
            font-size: 0.95rem;
            color: #1e293b;
        }

        .product-category {
            font-size: 0.85rem;
            color: #64748b;
            background: #f1f5f9;
            padding: 2px 8px;
            border-radius: 6px;
        }

        .price-tag {
            font-weight: 600;
            color: #10b981;
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .status-active {
            background-color: #dcfce7;
            color: #166534;
        }

        .status-inactive {
            background-color: #fee2e2;
            color: #991b1b;
        }

        .stock-level {
            font-weight: 600;
        }
        .stock-low { color: #ef4444; }
        .stock-medium { color: #f59e0b; }
        .stock-high { color: #10b981; }

        .btn-action {
            width: 36px;
            height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            transition: 0.2s;
            color: #64748b;
            border: 1px solid transparent;
        }

        .btn-action:hover {
            background-color: #f1f5f9;
            color: #0f172a;
        }
        
        .btn-edit:hover { background: #eff6ff; color: #3b82f6; }
        .btn-delete:hover { background: #fef2f2; color: #ef4444; }
        
    </style>
</head>
<body>
    <?php include 'includes/admin-header.php'; ?>
    <div class="admin-container">
        <?php include 'includes/admin-sidebar.php'; ?>
        <main class="admin-content">
            
            <div class="page-header">
                <div class="page-title">
                    <h1>Products <span class="count-badge"><?php echo mysqli_num_rows($products); ?></span></h1>
                    <p style="margin: 5px 0 0; color: #6b7280;">Manage your product catalog and inventory</p>
                </div>
                <a href="add-product.php" class="btn-add-new">
                    <i class="fas fa-plus"></i> Add Product
                </a>
            </div>
            
            <?php flashMessage(); ?>
            
            <!-- Filters -->
            <div class="filter-card">
                <form method="get" class="row align-items-center">
                    <div class="col-md-4 mb-3 mb-md-0">
                        <div class="search-box">
                            <i class="fas fa-search"></i>
                            <input type="text" name="search" class="form-control-custom" placeholder="Search products..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                        </div>
                    </div>
                    <div class="col-md-3 mb-3 mb-md-0">
                        <select name="category" class="form-control-custom">
                            <option value="">All Categories</option>
                            <?php 
                            // Reset pointer or fetch again if pointer at end?
                            // Best to re-query for categories to be safe or assuming pointer is fine.
                            // The PHP logic for getting $cat_query is inside the HTML body in previous version.
                            // I need to fetch it here.
                            $cat_query = mysqli_query($conn, "SELECT * FROM categories ORDER BY category_name");
                            while($c = mysqli_fetch_assoc($cat_query)): 
                            ?>
                            <option value="<?php echo $c['category_id']; ?>" <?php echo (isset($_GET['category']) && $_GET['category'] == $c['category_id']) ? 'selected' : ''; ?>>
                                <?php echo $c['category_name']; ?>
                            </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-2 mb-3 mb-md-0">
                        <select name="status" class="form-control-custom">
                            <option value="">Status</option>
                            <option value="1" <?php echo (isset($_GET['status']) && $_GET['status'] == '1') ? 'selected' : ''; ?>>Active</option>
                            <option value="0" <?php echo (isset($_GET['status']) && $_GET['status'] == '0') ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary btn-block" style="border-radius: 10px; padding: 12px;">
                            Apply Filters
                        </button>
                    </div>
                </form>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th width="5%">ID</th>
                            <th width="40%">Product</th>
                            <th width="15%">Price</th>
                            <th width="10%">Stock</th>
                            <th width="10%">Status</th>
                            <th width="15%" style="text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        // Reset products pointer just in case, though query is fresh
                        if(mysqli_num_rows($products) > 0):
                            while($product = mysqli_fetch_assoc($products)): 
                                $percent = $product['product_discount'];
                                $final_price = $product['product_price'] - ($product['product_price'] * ($percent/100));
                        ?>
                        <tr>
                            <td>#<?php echo $product['product_id']; ?></td>
                            <td>
                                <div class="product-info">
                                    <img src="../assets/images/products/<?php echo $product['product_image'] ?? 'default.jpg'; ?>" 
                                         alt="<?php echo $product['product_name']; ?>" 
                                         class="product-thumb">
                                    <div class="product-details">
                                        <h4><?php echo $product['product_name']; ?></h4>
                                        <span class="product-category"><?php echo $product['category_name']; ?></span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="price-tag">₹<?php echo number_format($final_price, 2); ?></div>
                                <?php if($percent > 0): ?>
                                    <small style="text-decoration: line-through; color: #94a3b8;">₹<?php echo number_format($product['product_price'], 2); ?></small>
                                    <span style="color: #ef4444; font-size: 0.8rem;">-<?php echo $percent; ?>%</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="stock-level <?php echo $product['product_stock'] < 10 ? 'stock-low' : 'stock-high'; ?>">
                                    <?php echo $product['product_stock']; ?>
                                </span>
                            </td>
                            <td>
                                <span class="status-badge status-<?php echo $product['status'] ? 'active' : 'inactive'; ?>">
                                    <?php echo $product['status'] ? 'Active' : 'Inactive'; ?>
                                </span>
                            </td>
                            <td style="text-align: right;">
                                <a href="../product-details.php?id=<?php echo $product['product_id']; ?>" 
                                   class="btn-action" target="_blank" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="edit-product.php?id=<?php echo $product['product_id']; ?>" 
                                   class="btn-action btn-edit" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <?php if(!hasRole('sub_admin')): ?>
                                <a href="?delete=<?php echo $product['product_id']; ?>" 
                                   class="btn-action btn-delete"
                                   onclick="return confirm('Delete this product?')" title="Delete">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 3rem;">
                                    <div style="color: #64748b;">
                                        <i class="fas fa-box-open" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.5;"></i>
                                        <p>No products found matching your criteria.</p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>