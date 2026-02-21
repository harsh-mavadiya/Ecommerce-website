<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isAdmin()) {
    redirect('login.php');
}

$msg = '';
$edit_mode = false;
$coupon_data = [
    'coupon_code' => '',
    'discount_type' => 'percentage',
    'discount_value' => '',
    'expiry_date' => '',
    'usage_limit' => ''
];

// Handle Edit Mode
if(isset($_GET['edit'])) {
    $edit_mode = true;
    $id = intval($_GET['edit']);
    $query = mysqli_query($conn, "SELECT * FROM coupons WHERE coupon_id = $id");
    if(mysqli_num_rows($query) > 0) {
        $coupon_data = mysqli_fetch_assoc($query);
    } else {
        redirect('admin/manage_coupons.php');
    }
}

if (isset($_POST['save_coupon'])) {
    $code = strtoupper(trim(mysqli_real_escape_string($conn, $_POST['code'])));
    $type = mysqli_real_escape_string($conn, $_POST['type']);
    $value = floatval($_POST['value']);
    $expiry = mysqli_real_escape_string($conn, $_POST['expiry']);
    $limit = intval($_POST['limit']);
    
    // Check if code exists (exclude current if editing)
    $check_query = "SELECT * FROM coupons WHERE coupon_code = '$code'";
    if($edit_mode) {
        $check_query .= " AND coupon_id != " . intval($_GET['edit']);
    }
    
    $check = mysqli_query($conn, $check_query);
    
    if (mysqli_num_rows($check) > 0) {
        $msg = '<div class="alert alert-danger">Coupon code already exists!</div>';
    } else {
        if($edit_mode) {
            $id = intval($_GET['edit']);
            $update = "UPDATE coupons SET 
                       coupon_code = '$code', 
                       discount_type = '$type', 
                       discount_value = '$value', 
                       expiry_date = '$expiry', 
                       usage_limit = '$limit' 
                       WHERE coupon_id = $id";
            if (mysqli_query($conn, $update)) {
                $_SESSION['success'] = "Coupon updated successfully!";
                redirect('admin/manage_coupons.php');
            } else {
                $msg = '<div class="alert alert-danger">Error: ' . mysqli_error($conn) . '</div>';
            }
        } else {
            $insert = "INSERT INTO coupons (coupon_code, discount_type, discount_value, expiry_date, usage_limit, status) 
                       VALUES ('$code', '$type', '$value', '$expiry', '$limit', 1)";
            
            if (mysqli_query($conn, $insert)) {
                $_SESSION['success'] = "Coupon created successfully!";
                redirect('admin/manage_coupons.php');
            } else {
                $msg = '<div class="alert alert-danger">Error: ' . mysqli_error($conn) . '</div>';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $edit_mode ? 'Edit' : 'Add'; ?> Coupon - ShopSphere Admin</title>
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
                <h1><?php echo $edit_mode ? 'Edit' : 'Add New'; ?> Coupon</h1>
                <a href="manage_coupons.php" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Back</a>
            </div>
            
            <?php echo $msg; ?>
            
            <div class="card">
                <form method="POST" action="">
                    <div class="form-group">
                        <label>Coupon Code</label>
                        <input type="text" name="code" placeholder="e.g. WELCOME10" required 
                               value="<?php echo $coupon_data['coupon_code']; ?>"
                               style="text-transform: uppercase;">
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Discount Type</label>
                            <select name="type" required>
                                <option value="percentage" <?php echo $coupon_data['discount_type'] == 'percentage' ? 'selected' : ''; ?>>Percentage (%)</option>
                                <option value="fixed" <?php echo $coupon_data['discount_type'] == 'fixed' ? 'selected' : ''; ?>>Fixed Amount (₹)</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Discount Value</label>
                            <input type="number" name="value" step="0.01" min="0" required
                                   value="<?php echo $coupon_data['discount_value']; ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Expiry Date</label>
                            <input type="date" name="expiry" required 
                                   value="<?php echo $coupon_data['expiry_date']; ?>"
                                   min="<?php echo date('Y-m-d'); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label>Usage Limit</label>
                            <input type="number" name="limit" min="0" placeholder="0 for unlimited"
                                   value="<?php echo $coupon_data['usage_limit']; ?>">
                            <small>Leave 0 for unlimited usage</small>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" name="save_coupon" class="btn btn-primary">
                            <?php echo $edit_mode ? 'Update' : 'Create'; ?> Coupon
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
