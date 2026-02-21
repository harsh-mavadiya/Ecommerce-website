<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isAdmin()) {
    redirect('admin/login.php');
}

$admin_id = $_SESSION['admin_id'];
$message = '';
$error = '';

// Fetch current admin details
$query = "SELECT * FROM admins WHERE admin_id = $admin_id";
$result = mysqli_query($conn, $query);
$admin = mysqli_fetch_assoc($result);

// Handle Profile Update
if (isset($_POST['update_profile'])) {
    $full_name = sanitize($_POST['full_name']);
    $email = sanitize($_POST['email']);
    
    // Check if email is already taken by another admin
    $check_email = mysqli_query($conn, "SELECT * FROM admins WHERE email = '$email' AND admin_id != $admin_id");
    if (mysqli_num_rows($check_email) > 0) {
        $error = "Email address is already used by another admin.";
    } else {
        $update_query = "UPDATE admins SET full_name = '$full_name', email = '$email' WHERE admin_id = $admin_id";
        if (mysqli_query($conn, $update_query)) {
            $_SESSION['admin_name'] = $full_name; // Update session name
            $message = "Profile updated successfully!";
            // Refresh data
            $admin['full_name'] = $full_name;
            $admin['email'] = $email;
        } else {
            $error = "Failed to update profile.";
        }
    }
}

// Handle Password Change
if (isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    if (password_verify($current_password, $admin['password'])) {
        if ($new_password === $confirm_password) {
            if (strlen($new_password) >= 6) {
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $update_pass = "UPDATE admins SET password = '$hashed_password' WHERE admin_id = $admin_id";
                if (mysqli_query($conn, $update_pass)) {
                    $message = "Password changed successfully!";
                    // Update the local $admin variable's password hash to prevent issues if needed immediately
                    $admin['password'] = $hashed_password;
                } else {
                    $error = "Failed to update password.";
                }
            } else {
                $error = "New password must be at least 6 characters long.";
            }
        } else {
            $error = "New passwords do not match.";
        }
    } else {
        $error = "Current password is incorrect.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - ShopSphere Admin</title>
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
                <h1>My Profile</h1>
            </div>
            
            <?php if ($message): ?>
                <div class="alert alert-success"><?php echo $message; ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <div class="row">
                <!-- Profile Information -->
                <div class="col-md-6" style="flex: 1; padding: 10px;">
                    <div class="card">
                        <div class="card-header">
                            <h3><i class="fas fa-user-edit"></i> Edit Profile</h3>
                        </div>
                        <div class="card-body">
                            <form method="POST">
                                <div class="form-group mb-3">
                                    <label>Full Name</label>
                                    <input type="text" name="full_name" class="form-control" value="<?php echo htmlspecialchars($admin['full_name']); ?>" required>
                                </div>
                                
                                <div class="form-group mb-3">
                                    <label>Email Address</label>
                                    <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($admin['email']); ?>" required>
                                </div>
                                
                                <div class="form-group mb-3">
                                    <label>Role</label>
                                    <input type="text" class="form-control" value="<?php echo ucfirst(str_replace('_', ' ', $admin['role'])); ?>" disabled>
                                    <small class="text-muted">Role cannot be changed here.</small>
                                </div>
                                
                                <button type="submit" name="update_profile" class="btn btn-primary">Update Profile</button>
                            </form>
                        </div>
                    </div>
                </div>
                
                <!-- Change Password -->
                <div class="col-md-6" style="flex: 1; padding: 10px;">
                    <div class="card">
                        <div class="card-header">
                            <h3><i class="fas fa-lock"></i> Change Password</h3>
                        </div>
                        <div class="card-body">
                            <form method="POST">
                                <div class="form-group mb-3">
                                    <label>Current Password</label>
                                    <input type="password" name="current_password" class="form-control" required>
                                </div>
                                
                                <div class="form-group mb-3">
                                    <label>New Password</label>
                                    <input type="password" name="new_password" class="form-control" required>
                                </div>
                                
                                <div class="form-group mb-3">
                                    <label>Confirm New Password</label>
                                    <input type="password" name="confirm_password" class="form-control" required>
                                </div>
                                
                                <button type="submit" name="change_password" class="btn btn-danger">Change Password</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
