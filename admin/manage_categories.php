<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isAdmin()) {
    redirect('../login.php');
}

// Handle category deletion
if(isset($_GET['delete'])) {
    $category_id = (int)$_GET['delete'];
    
    // Check if category has products
    $check_products = mysqli_query($conn, "SELECT COUNT(*) as count FROM products WHERE category_id = $category_id");
    $product_count = mysqli_fetch_assoc($check_products)['count'];
    
    if($product_count > 0) {
        $_SESSION['error'] = 'Cannot delete category with existing products. Please reassign or delete products first.';
    } else {
        $delete = "DELETE FROM categories WHERE category_id = $category_id";
        if(mysqli_query($conn, $delete)) {
            $_SESSION['success'] = 'Category deleted successfully';
        } else {
            $_SESSION['error'] = 'Failed to delete category';
        }
    }
    redirect('admin/manage_categories.php');
}

// Get all categories
$categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Categories - ShopSphere</title>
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
        
        .page-title p {
            margin: 5px 0 0; 
            color: #6b7280;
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

        .category-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .category-thumb {
            width: 50px;
            height: 50px;
            border-radius: 8px;
            object-fit: cover;
            border: 1px solid var(--border-color);
            background-color: #f9fafb;
        }

        .category-details h4 {
            margin: 0 0 4px 0;
            font-size: 0.95rem;
            color: #1e293b;
        }
        
        .category-desc {
            font-size: 0.85rem;
            color: #64748b;
            max-width: 300px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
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
                    <h1>Categories <span class="count-badge"><?php echo mysqli_num_rows($categories); ?></span></h1>
                    <p>Organize your product catalog</p>
                </div>
                <a href="add_category.php" class="btn-add-new">
                    <i class="fas fa-plus"></i> Add Category
                </a>
            </div>
            
            <?php flashMessage(); ?>
            
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th width="10%">ID</th>
                            <th width="40%">Category Name</th>
                            <th width="30%">Description</th>
                            <th width="10%">Status</th>
                            <th width="10%" style="text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($categories) > 0): ?>
                            <?php while($category = mysqli_fetch_assoc($categories)): ?>
                            <tr>
                                <td>#<?php echo $category['category_id']; ?></td>
                                <td>
                                    <div class="category-info">
                                        <img src="../assets/images/categories/<?php echo $category['category_image'] ?? 'default.jpg'; ?>" 
                                             alt="<?php echo $category['category_name']; ?>" 
                                             class="category-thumb">
                                        <div class="category-details">
                                            <h4><?php echo $category['category_name']; ?></h4>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="category-desc" title="<?php echo htmlspecialchars($category['category_description']); ?>">
                                        <?php echo $category['category_description'] ? substr($category['category_description'], 0, 60) . '...' : '-'; ?>
                                    </div>
                                </td>
                                <td>
                                    <span class="status-badge status-<?php echo $category['status'] ? 'active' : 'inactive'; ?>">
                                        <?php echo $category['status'] ? 'Active' : 'Inactive'; ?>
                                    </span>
                                </td>
                                <td style="text-align: right;">
                                    <a href="edit_category.php?id=<?php echo $category['category_id']; ?>" 
                                       class="btn-action btn-edit" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="?delete=<?php echo $category['category_id']; ?>" 
                                       class="btn-action btn-delete"
                                       onclick="return confirm('Delete this category? This cannot be undone.')" title="Delete">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 3rem;">
                                    <div style="color: #64748b;">
                                        <i class="fas fa-folder-open" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.5;"></i>
                                        <p>No categories found.</p>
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
