<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isAdmin()) {
    redirect('../login.php');
}

$error = '';
if(isset($_POST['submit'])) {
    $name = sanitize($_POST['name']);
    $description = sanitize($_POST['description']);
    $status = isset($_POST['status']) ? 1 : 0;
    
    // Image upload handling
    $image = 'default.jpg';
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $filename = $_FILES['image']['name'];
        $filetype = pathinfo($filename, PATHINFO_EXTENSION);
        if(in_array(strtolower($filetype), $allowed)) {
            $new_filename = uniqid() . '.' . $filetype;
            if(move_uploaded_file($_FILES['image']['tmp_name'], '../assets/images/categories/' . $new_filename)) {
                $image = $new_filename;
            }
        } else {
            $error = 'Invalid file type. Only JPG, PNG, GIF, and WebP are allowed.';
        }
    }
    
    if(empty($error)) {
        $query = "INSERT INTO categories (category_name, category_description, category_image, status) 
                  VALUES ('$name', '$description', '$image', $status)";
        
        if(mysqli_query($conn, $query)) {
            $_SESSION['success'] = 'Category added successfully';
            redirect('admin/manage_categories.php');
        } else {
            $error = 'Failed to add category: ' . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Category - ShopSphere</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/admin-header.php'; ?>
    <div class="admin-container">
        <?php include 'includes/admin-sidebar.php'; ?>
        <main class="admin-content">
            <h1 class="mb-4">Add New Category</h1>
            
            <?php if($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <div class="card p-4">
                <form method="post" enctype="multipart/form-data">
                    <div class="form-group mb-3">
                        <label>Category Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    
                    <div class="form-group mb-3">
                        <label>Description</label>
                        <textarea name="description" class="form-control" rows="4"></textarea>
                    </div>
                    
                    <div class="form-group mb-3">
                        <label>Category Image</label>
                        <input type="file" name="image" class="form-control">
                        <small class="text-muted">Allowed formats: JPG, PNG, GIF, WebP</small>
                    </div>
                    
                    <div class="form-group mb-3">
                        <label>
                            <input type="checkbox" name="status" checked> Active
                        </label>
                    </div>
                    
                    <button type="submit" name="submit" class="btn btn-primary">Add Category</button>
                    <a href="manage_categories.php" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
