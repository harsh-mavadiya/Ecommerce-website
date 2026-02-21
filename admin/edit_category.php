<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isAdmin()) {
    redirect('../login.php');
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$query = "SELECT * FROM categories WHERE category_id = $id";
$result = mysqli_query($conn, $query);
$category = mysqli_fetch_assoc($result);

if(!$category) {
    redirect('manage_categories.php');
}

$error = '';
if(isset($_POST['submit'])) {
    $name = sanitize($_POST['name']);
    $description = sanitize($_POST['description']);
    $status = isset($_POST['status']) ? 1 : 0;
    
    // Image handling
    $image_query = "";
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $filename = $_FILES['image']['name'];
        $filetype = pathinfo($filename, PATHINFO_EXTENSION);
        if(in_array(strtolower($filetype), $allowed)) {
            $new_filename = uniqid() . '.' . $filetype;
            if(move_uploaded_file($_FILES['image']['tmp_name'], '../assets/images/categories/' . $new_filename)) {
                $image_query = ", category_image = '$new_filename'";
            }
        } else {
            $error = 'Invalid file type. Only JPG, PNG, GIF, and WebP are allowed.';
        }
    }
    
    if(empty($error)) {
        $update_query = "UPDATE categories SET 
                         category_name = '$name', 
                         category_description = '$description', 
                         status = $status 
                         $image_query 
                         WHERE category_id = $id";
        
        if(mysqli_query($conn, $update_query)) {
            $_SESSION['success'] = 'Category updated successfully';
            redirect('admin/manage_categories.php');
        } else {
            $error = 'Failed to update category: ' . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Category - ShopSphere</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-bg: #f3f4f6;
            --card-bg: #ffffff;
            --text-main: #1f2937;
            --text-light: #6b7280;
            --border-color: #e5e7eb;
            --accent-color: #3b82f6;
            --success-color: #10b981;
        }

        body {
            background-color: var(--primary-bg);
            color: var(--text-main);
            font-family: 'Segoe UI', system-ui, sans-serif;
        }

        .admin-content {
            padding: 2rem;
            max-width: 1200px;
            margin: 0 auto;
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
            gap: 15px;
        }

        .page-title p {
            margin: 5px 0 0; 
            color: #6b7280;
            font-size: 0.95rem;
        }

        .btn-back {
            background: white;
            border: 1px solid var(--border-color);
            color: var(--text-main);
            padding: 0.6rem 1.2rem;
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            font-weight: 500;
            transition: 0.3s;
        }

        .btn-back:hover {
            background-color: #f9fafb;
            color: var(--accent-color);
            border-color: var(--accent-color);
        }

        /* Card Layout */
        .card {
            background: var(--card-bg);
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            padding: 2rem;
            margin-bottom: 2rem;
            border: 1px solid var(--border-color);
        }

        .form-section-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 1.5rem;
            padding-bottom: 0.75rem;
            border-bottom: 1px solid #f3f4f6;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Form Controls */
        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: #4b5563;
            font-size: 0.95rem;
        }

        .form-control {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            font-size: 0.95rem;
            transition: border-color 0.2s, box-shadow 0.2s;
            background-color: #f9fafb;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--accent-color);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
            background-color: white;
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
            padding-left: 2.5rem !important;
        }

        /* Image Upload */
        .image-upload-container {
            border: 2px dashed #d1d5db;
            border-radius: 12px;
            padding: 2rem;
            text-align: center;
            background-color: #f9fafb;
            cursor: pointer;
            transition: 0.3s;
            position: relative;
            min-height: 200px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .image-upload-container:hover {
            border-color: var(--accent-color);
            background-color: #eff6ff;
        }

        .upload-icon {
            font-size: 2.5rem;
            color: #9ca3af;
            margin-bottom: 1rem;
        }
        
        .upload-text {
            color: #6b7280;
            font-size: 0.9rem;
        }

        #imagePreview {
            max-width: 100%;
            max-height: 200px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            object-fit: contain;
        }

        /* Toggle Switch */
        .toggle-switch {
            position: relative;
            display: inline-block;
            width: 50px;
            height: 26px;
        }

        .toggle-switch input {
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
            background-color: #e5e7eb;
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
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        input:checked + .slider {
            background-color: var(--success-color);
        }

        input:checked + .slider:before {
            transform: translateX(24px);
        }

        /* Action Bar */
        .action-bar {
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid var(--border-color);
        }

        .btn-submit {
            background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%);
            color: white;
            padding: 0.75rem 2rem;
            border-radius: 8px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            box-shadow: 0 4px 6px -1px rgba(59, 130, 246, 0.5);
            transition: transform 0.2s, box-shadow 0.2s;
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 8px -1px rgba(59, 130, 246, 0.6);
        }

        .btn-cancel {
            background: white;
            color: #4b5563;
            border: 1px solid #d1d5db;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            transition: 0.2s;
        }

        .btn-cancel:hover {
            background-color: #f3f4f6;
            color: #111827;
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
                    <h1>Edit Category</h1>
                    <p>Update category details and settings</p>
                </div>
                <a href="manage_categories.php" class="btn-back">
                    <i class="fas fa-arrow-left mr-2"></i> Back to Categories
                </a>
            </div>

            <?php if(!empty($error)) echo "<div class='alert alert-danger mb-4'><i class='fas fa-exclamation-circle mr-2'></i>$error</div>"; ?>

            <form method="post" enctype="multipart/form-data">
                <div class="row">
                    <!-- Left Column: Main Info -->
                    <div class="col-lg-8">
                        <div class="card">
                            <h3 class="form-section-title"><i class="fas fa-info-circle text-primary"></i> Basic Information</h3>
                            
                            <div class="form-group">
                                <label>Category Name</label>
                                <div class="input-group">
                                    <i class="fas fa-tag input-icon"></i>
                                    <input type="text" name="name" class="form-control input-with-icon" value="<?php echo htmlspecialchars($category['category_name']); ?>" required>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label>Description</label>
                                <textarea name="description" class="form-control" rows="6"><?php echo htmlspecialchars($category['category_description']); ?></textarea>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Right Column: status & image -->
                    <div class="col-lg-4">
                        <div class="card">
                            <h3 class="form-section-title"><i class="fas fa-cog text-primary"></i> Settings</h3>
                            
                            <div class="form-group">
                                <label class="d-flex justify-content-between align-items-center">
                                    Status
                                    <span class="text-xs text-gray-500 font-normal">Category visibility</span>
                                </label>
                                <div class="d-flex align-items-center gap-3 p-3 bg-gray-50 rounded-lg border border-gray-100">
                                    <label class="toggle-switch">
                                        <input type="checkbox" name="status" <?php echo ($category['status'] == 1) ? 'checked' : ''; ?>>
                                        <span class="slider"></span>
                                    </label>
                                    <span class="text-sm font-medium text-gray-700">Active Category</span>
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <h3 class="form-section-title"><i class="fas fa-image text-primary"></i> Category Image</h3>
                            <div class="form-group">
                                <label>Image Preview</label>
                                <div class="image-upload-container" onclick="document.getElementById('imageInput').click()" style="<?php echo !empty($category['category_image']) ? 'padding: 1rem;' : ''; ?>">
                                    <input type="file" name="image" id="imageInput" class="d-none" onchange="previewImage(this)">
                                    
                                    <div id="uploadPlaceholder" style="display: <?php echo !empty($category['category_image']) ? 'none' : 'block'; ?>">
                                        <i class="fas fa-cloud-upload-alt upload-icon"></i>
                                        <p class="upload-text">Click to upload or drag and drop</p>
                                    </div>
                                    
                                    <img id="imagePreview" src="<?php echo !empty($category['category_image']) ? '../assets/images/categories/' . $category['category_image'] : '#'; ?>" 
                                         alt="Category Preview" 
                                         style="display: <?php echo !empty($category['category_image']) ? 'block' : 'none'; ?>">
                                </div>
                                <p class="text-gray-500 mt-2 text-center" style="font-size: 0.85rem;">Click to change image</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="action-bar header-btn">
                     <a href="manage_categories.php" class="btn-cancel">Cancel</a>
                    <button type="submit" name="submit" class="btn-submit">
                        <i class="fas fa-save"></i> Update Category
                    </button>
                </div>
            </form>
        </main>
    </div>

    <script>
        function previewImage(input) {
            const preview = document.getElementById('imagePreview');
            const placeholder = document.getElementById('uploadPlaceholder');
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                    if(placeholder) placeholder.style.display = 'none';
                }
                
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>
</html>
