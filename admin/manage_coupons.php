<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isAdmin()) {
    redirect('login.php');
}

// Handle Delete
if(isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM coupons WHERE coupon_id = $id");
    redirect('admin/manage_coupons.php');
}

// Handle Status Toggle (Optional but good)
if(isset($_GET['status'])) {
    $id = intval($_GET['status']);
    $current = mysqli_fetch_assoc(mysqli_query($conn, "SELECT status FROM coupons WHERE coupon_id=$id"));
    $new_status = $current['status'] ? 0 : 1;
    mysqli_query($conn, "UPDATE coupons SET status=$new_status WHERE coupon_id=$id");
    redirect('admin/manage_coupons.php');
}

$coupons = mysqli_query($conn, "SELECT * FROM coupons ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Coupons - ShopSphere</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.8em;
            font-weight: bold;
        }
        .badge-success { background: #d4edda; color: #155724; }
        .badge-danger { background: #f8d7da; color: #721c24; }
        .badge-info { background: #cce5ff; color: #004085; }
    </style>
</head>
<body>
    <?php include 'includes/admin-header.php'; ?>
    
    <div class="admin-container">
        <?php include 'includes/admin-sidebar.php'; ?>
        
        <main class="admin-content">
            <div class="page-header">
                <h1>Coupon / Discount System</h1>
                <a href="add_coupon.php" class="btn btn-primary"><i class="fas fa-plus"></i> Add Coupon</a>
            </div>
            
            <?php if(isset($_SESSION['success'])): ?>
                <div class="alert alert-success">
                    <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>
            
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Type</th>
                            <th>Value</th>
                            <th>Expiry</th>
                            <th>Usage</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if($coupons && mysqli_num_rows($coupons) > 0): ?>
                            <?php while($c = mysqli_fetch_assoc($coupons)): ?>
                            <tr>
                                <td><strong><?php echo $c['coupon_code']; ?></strong></td>
                                <td>
                                    <?php if($c['discount_type'] == 'percentage'): ?>
                                        <span class="badge badge-info">Percentage</span>
                                    <?php else: ?>
                                        <span class="badge badge-info">Fixed</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php echo $c['discount_type'] == 'percentage' ? $c['discount_value'] . '%' : '₹' . $c['discount_value']; ?>
                                </td>
                                <td>
                                    <?php 
                                    $expiry = strtotime($c['expiry_date']);
                                    $is_expired = time() > $expiry;
                                    echo date('d M Y', $expiry);
                                    if($is_expired) echo ' <span class="text-danger">(Expired)</span>';
                                    ?>
                                </td>
                                <td><?php echo $c['used_count']; ?> / <?php echo $c['usage_limit'] > 0 ? $c['usage_limit'] : '∞'; ?></td>
                                <td>
                                    <a href="?status=<?php echo $c['coupon_id']; ?>" 
                                       class="badge <?php echo $c['status'] && !$is_expired ? 'badge-success' : 'badge-danger'; ?>">
                                        <?php echo $c['status'] ? 'Active' : 'Inactive'; ?>
                                    </a>
                                </td>
                                <td>
                                    <a href="add_coupon.php?edit=<?php echo $c['coupon_id']; ?>" class="btn btn-sm btn-info"><i class="fas fa-edit"></i></a>
                                    <a href="?delete=<?php echo $c['coupon_id']; ?>" 
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('Delete this coupon?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="7" class="text-center">No coupons found</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
