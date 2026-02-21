<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isAdmin()) {
    redirect('../login.php');
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE product_id = $id"));

if(!$product) {
    redirect('manage_products.php');
}

// Get categories
$categories = mysqli_query($conn, "SELECT * FROM categories");

if(isset($_POST['update'])) {
    $name = sanitize($_POST['name']);
    $price = (float)$_POST['price'];
    $category = (int)$_POST['category'];
    $stock = (int)$_POST['stock'];
    $desc = sanitize($_POST['description']);
    $discount = (int)$_POST['discount'];
    $status = isset($_POST['status']) ? 1 : 0;
    
    // Image handling
    $image_query = "";
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $filename = $_FILES['image']['name'];
        $filetype = pathinfo($filename, PATHINFO_EXTENSION);
        if(in_array(strtolower($filetype), $allowed)) {
            $new_filename = uniqid() . '.' . $filetype;
            if(move_uploaded_file($_FILES['image']['tmp_name'], '../assets/images/products/' . $new_filename)) {
                $image_query = ", product_image = '$new_filename'";
            }
        }
    }

    $query = "UPDATE products SET 
              category_id = $category, 
              product_name = '$name', 
              product_description = '$desc', 
              product_price = $price, 
              product_discount = $discount, 
              product_stock = $stock, 
              status = $status 
              $image_query 
              WHERE product_id = $id";

    if(mysqli_query($conn, $query)) {
        $_SESSION['success'] = 'Product updated successfully';
        redirect('admin/manage_products.php');
    } else {
        $error = 'Failed to update: ' . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product - ShopSphere</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --input-bg: #f8f9fa;
            --input-border: #e9ecef;
            --input-focus: #2ecc71;
            --card-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }

        .admin-content {
            background-color: #f3f4f6;
            min-height: 100vh;
            padding: 2rem;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            background: white;
            padding: 1rem 2rem;
            border-radius: 12px;
            box-shadow: var(--card-shadow);
        }

        .page-title h1 {
            font-size: 1.5rem;
            color: #1f2937;
            margin: 0;
            font-weight: 700;
        }

        .page-title span {
            color: #6b7280;
            font-size: 0.9rem;
            font-weight: 400;
            display: block;
            margin-top: 0.25rem;
        }

        .edit-container {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 2rem;
            max-width: 1400px;
            margin: 0 auto;
        }

        .card {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: var(--card-shadow);
            height: fit-content;
        }

        .form-section-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 1.5rem;
            padding-bottom: 0.75rem;
            border-bottom: 2px solid #f3f4f6;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: #374151;
            font-size: 0.95rem;
        }

        .form-control {
            display: block;
            width: 100%;
            padding: 0.75rem 1rem;
            font-size: 0.95rem;
            line-height: 1.5;
            color: #1f2937;
            background-color: var(--input-bg);
            border: 1px solid var(--input-border);
            border-radius: 8px;
            transition: all 0.2s ease-in-out;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--input-focus);
            background-color: white;
            box-shadow: 0 0 0 3px rgba(46, 204, 113, 0.1);
        }

        .input-group {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
        }

        .input-with-icon {
            padding-left: 3rem !important;
        }

        .image-preview-area {
            background-color: #f9fafb;
            border: 2px dashed #d1d5db;
            border-radius: 12px;
            padding: 2rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s;
            position: relative;
            overflow: hidden;
        }

        .image-preview-area:hover {
            border-color: var(--input-focus);
            background-color: #f0fdf4;
        }

        .current-image {
            max-width: 100%;
            max-height: 200px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            margin-bottom: 1rem;
        }

        .upload-placeholder {
            color: #6b7280;
        }

        .upload-placeholder i {
            display: block;
            font-size: 2rem;
            margin-bottom: 0.5rem;
            color: #9ca3af;
        }

        .switch-group {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1rem;
            background-color: #f8f9fa;
            border-radius: 8px;
            cursor: pointer;
        }

        .switch-label {
            margin: 0;
            font-weight: 500;
        }

        /* Custom Toggle Switch */
        .switch {
            position: relative;
            display: inline-block;
            width: 50px;
            height: 26px;
        }

        .switch input { 
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: .4s;
            border-radius: 34px;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 20px;
            width: 20px;
            left: 3px;
            bottom: 3px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }

        input:checked + .slider {
            background-color: var(--input-focus);
        }

        input:checked + .slider:before {
            transform: translateX(24px);
        }

        .action-bar {
            grid-column: 1 / -1;
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
            margin-top: 1rem;
        }

        @media (max-width: 768px) {
            .edit-container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/admin-header.php'; ?>
    <div class="admin-container">
        <?php include 'includes/admin-sidebar.php'; ?>
        <main class="admin-content">
            <div class="page-header">
                <div class="page-title">
                    <h1>Edit Product</h1>
                    <span>Update product information and inventory</span>
                </div>
                <a href="manage_products.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to List
                </a>
            </div>

            <?php if(isset($error)) echo "<div class='alert alert-danger mb-4'><i class='fas fa-exclamation-circle'></i> $error</div>"; ?>

            <form method="post" enctype="multipart/form-data">
                <div class="edit-container">
                    <!-- Left Column: Product Details -->
                    <div class="card">
                        <h3 class="form-section-title"><i class="fas fa-info-circle mr-2"></i> Product Information</h3>
                        
                        <div class="form-group">
                            <label class="form-label">Product Name</label>
                            <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($product['product_name']); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="6"><?php echo htmlspecialchars($product['product_description']); ?></textarea>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Category</label>
                            <select name="category" class="form-control">
                                <?php while($c = mysqli_fetch_assoc($categories)): ?>
                                <option value="<?php echo $c['category_id']; ?>" <?php echo ($c['category_id'] == $product['category_id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($c['category_name']); ?>
                                </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>

                    <!-- Right Column: Pricing & Meta -->
                    <div class="card">
                        <h3 class="form-section-title"><i class="fas fa-tag mr-2"></i> Pricing & Inventory</h3>
                        
                        <div class="form-group">
                            <label class="form-label">Price</label>
                            <div class="input-group">
                                <i class="fas fa-rupee-sign input-icon"></i>
                                <input type="number" step="0.01" name="price" class="form-control input-with-icon" value="<?php echo $product['product_price']; ?>" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Discount (%)</label>
                            <div class="input-group">
                                <i class="fas fa-percent input-icon"></i>
                                <input type="number" name="discount" class="form-control input-with-icon" value="<?php echo $product['product_discount']; ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Stock Quantity</label>
                            <div class="input-group">
                                <i class="fas fa-cubes input-icon"></i>
                                <input type="number" name="stock" class="form-control input-with-icon" value="<?php echo $product['product_stock']; ?>" required>
                            </div>
                        </div>

                        <h3 class="form-section-title mt-4"><i class="fas fa-image mr-2"></i> Media</h3>
                        
                        <div class="form-group">
                            <div class="image-preview-area" onclick="document.getElementById('productImage').click()">
                                <img src="../assets/images/products/<?php echo $product['product_image'] ?? 'default.jpg'; ?>" class="current-image" alt="Product Image">
                                <div class="upload-placeholder">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                    <span>Click to change image</span>
                                </div>
                                <input type="file" name="image" id="productImage" style="display: none" onchange="previewImage(this)">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="switch-group">
                                <span class="switch-label">Active Status</span>
                                <label class="switch">
                                    <input type="checkbox" name="status" <?php echo ($product['status'] == 1) ? 'checked' : ''; ?>>
                                    <span class="slider"></span>
                                </label>
                            </label>
                        </div>
                    </div>
                    
                    <div class="action-bar">
                        <a href="manage_products.php" class="btn btn-secondary">Cancel</a>
                        <button type="submit" name="update" class="btn btn-primary btn-large">
                            <i class="fas fa-save mr-2"></i> Update Product
                        </button>
                    </div>
                </div>
            </form>
        </main>
    </div>

    <script>
        function previewImage(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    document.querySelector('.current-image').src = e.target.result;
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>
</html>
