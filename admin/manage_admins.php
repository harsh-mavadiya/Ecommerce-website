<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

// Check if user is logged in
if (!isAdmin()) {
    redirect('admin/login.php');
}

// Check if user is Super Admin
if ($_SESSION['admin_role'] !== 'super_admin') {
    $_SESSION['error'] = "Access Denied. You do not have permission to view this page.";
    redirect('admin/dashboard.php');
}

// Handle Add Admin
if (isset($_POST['add_admin'])) {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];
    
    // Check if email already exists
    $check = mysqli_query($conn, "SELECT * FROM admins WHERE email = '$email'");
    if (mysqli_num_rows($check) > 0) {
        $_SESSION['error'] = "Email already exists!";
    } else {
        $query = "INSERT INTO admins (full_name, email, password, role) VALUES ('$name', '$email', '$password', '$role')";
        if (mysqli_query($conn, $query)) {
            $_SESSION['success'] = "New admin added successfully";
        } else {
            $_SESSION['error'] = "Failed to add admin";
        }
    }
    redirect('admin/manage_admins.php');
}

// Handle Delete Admin
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    // Prevent deleting self
    if ($id == $_SESSION['admin_id']) {
        $_SESSION['error'] = "You cannot delete your own account!";
    } else {
        mysqli_query($conn, "DELETE FROM admins WHERE admin_id = $id");
        $_SESSION['success'] = "Admin deleted successfully";
    }
    redirect('admin/manage_admins.php');
}

$admins = mysqli_query($conn, "SELECT * FROM admins ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Admins - ShopSphere</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/admin-header.php'; ?>
    
    <div class="admin-container">
        <?php include 'includes/admin-sidebar.php'; ?>
        
        <main class="admin-content">
            <div class="page-header">
                <h1>Manage Admin Team</h1>
                <button onclick="document.getElementById('addAdminModal').style.display='block'" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add New Admin
                </button>
            </div>
            
            <?php flashMessage(); ?>
            
            <div class="card">
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Created At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = mysqli_fetch_assoc($admins)): ?>
                            <tr>
                                <td><?php echo $row['full_name']; ?></td>
                                <td><?php echo $row['email']; ?></td>
                                <td>
                                    <span class="badge badge-<?php 
                                        echo ($row['role'] == 'super_admin') ? 'danger' : (($row['role'] == 'admin') ? 'primary' : 'info'); 
                                    ?>">
                                        <?php echo ucwords(str_replace('_', ' ', $row['role'])); ?>
                                    </span>
                                </td>
                                <td><?php echo date('d M Y', strtotime($row['created_at'])); ?></td>
                                <td>
                                    <?php if($row['admin_id'] != $_SESSION['admin_id']): ?>
                                    <a href="?delete=<?php echo $row['admin_id']; ?>" 
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('Delete this admin user? This cannot be undone.')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                    <?php else: ?>
                                    <span class="text-muted">Current User</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- Add Admin Modal -->
    <div id="addAdminModal" class="modal" style="display:none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5);">
        <div class="modal-content" style="background: white; width: 400px; margin: 10% auto; padding: 20px; border-radius: 8px;">
            <div style="display: flex; justify-content: space-between; margin-bottom: 20px;">
                <h2>Add New Admin</h2>
                <span onclick="document.getElementById('addAdminModal').style.display='none'" style="cursor: pointer; font-size: 24px;">&times;</span>
            </div>
            
            <form method="POST">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="name" required class="form-control" style="width: 100%; padding: 8px; margin-bottom: 10px;">
                </div>
                
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" required class="form-control" style="width: 100%; padding: 8px; margin-bottom: 10px;">
                </div>
                
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required class="form-control" style="width: 100%; padding: 8px; margin-bottom: 10px;">
                </div>
                
                <div class="form-group">
                    <label>Role</label>
                    <select name="role" class="form-control" style="width: 100%; padding: 8px; margin-bottom: 20px;">
                        <option value="sub_admin">Sub Admin (Limited Access)</option>
                        <option value="admin" selected>Admin (Full Access except Team)</option>
                        <option value="super_admin">Super Admin (Can manage Team)</option>
                    </select>
                </div>
                
                <button type="submit" name="add_admin" class="btn btn-primary btn-block">Create Account</button>
            </form>
        </div>
    </div>
</body>
</html>
