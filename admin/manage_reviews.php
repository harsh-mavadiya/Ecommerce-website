<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isAdmin()) {
    redirect('admin/login.php');
}

// Handle Approve
if(isset($_GET['approve'])) {
    $id = intval($_GET['approve']);
    mysqli_query($conn, "UPDATE reviews SET status = 'approved' WHERE review_id = $id");
    $_SESSION['success'] = "Review approved successfully.";
    redirect('admin/manage_reviews.php');
}

// Handle Hide (Reject/Hide)
if(isset($_GET['hide'])) {
    $id = intval($_GET['hide']);
    mysqli_query($conn, "UPDATE reviews SET status = 'hidden' WHERE review_id = $id");
    $_SESSION['success'] = "Review hidden successfully.";
    redirect('admin/manage_reviews.php');
}

// Handle Delete
if(isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM reviews WHERE review_id = $id");
    $_SESSION['success'] = "Review deleted successfully.";
    redirect('admin/manage_reviews.php');
}

// Fetch Reviews
$query = "SELECT r.*, p.product_name, u.full_name 
          FROM reviews r 
          JOIN products p ON r.product_id = p.product_id 
          JOIN users u ON r.user_id = u.user_id 
          ORDER BY r.created_at DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Reviews - ShopSphere Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .star-rating { color: #f39c12; }
        .review-text { max-width: 300px; }
        .status-badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.8rem;
            font-weight: bold;
            display: inline-block;
        }
        .status-pending { background: #ffeeba; color: #856404; }
        .status-approved { background: #d4edda; color: #155724; }
        .status-hidden { background: #e2e3e5; color: #383d41; }
        
        .action-btn {
            padding: 5px 10px;
            border-radius: 4px;
            color: white;
            text-decoration: none;
            margin-right: 5px;
            display: inline-block;
        }
        .btn-approve { background-color: #28a745; }
        .btn-hide { background-color: #6c757d; }
        .btn-delete { background-color: #dc3545; }
        
        .btn-approve:hover { background-color: #218838; }
        .btn-hide:hover { background-color: #5a6268; }
        .btn-delete:hover { background-color: #c82333; }
    </style>
</head>
<body>
    <?php include 'includes/admin-header.php'; ?>
    
    <div class="admin-container">
        <?php include 'includes/admin-sidebar.php'; ?>
        
        <main class="admin-content">
            <div class="page-header">
                <h1>Review Management</h1>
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
                            <th>Product</th>
                            <th>User</th>
                            <th>Rating</th>
                            <th>Review</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($result) > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($row['product_name']); ?></strong>
                                </td>
                                <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                                <td>
                                    <div class="star-rating">
                                        <?php 
                                        for($i=1; $i<=5; $i++) {
                                            echo $i <= $row['rating'] ? '<i class="fas fa-star"></i>' : '<i class="far fa-star"></i>';
                                        }
                                        ?>
                                    </div>
                                </td>
                                <td class="review-text">
                                    <strong><?php echo htmlspecialchars($row['review_title']); ?></strong><br>
                                    <span class="text-muted"><?php echo htmlspecialchars($row['review_text']); ?></span>
                                </td>
                                <td><?php echo date('d M Y', strtotime($row['created_at'])); ?></td>
                                <td>
                                    <?php 
                                    $status_class = 'status-' . strtolower($row['status']);
                                    // Handle 'rejected' as 'hidden' for compatibility if needed, or stick to 'hidden'
                                    if($row['status'] == 'rejected') $status_class = 'status-hidden'; 
                                    ?>
                                    <span class="status-badge <?php echo $status_class; ?>">
                                        <?php echo ucfirst($row['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if($row['status'] != 'approved'): ?>
                                    <a href="?approve=<?php echo $row['review_id']; ?>" class="action-btn btn-approve" title="Approve">
                                        <i class="fas fa-check"></i>
                                    </a>
                                    <?php endif; ?>
                                    
                                    <?php if($row['status'] != 'hidden' && $row['status'] != 'rejected'): ?>
                                    <a href="?hide=<?php echo $row['review_id']; ?>" class="action-btn btn-hide" title="Hide/Reject">
                                        <i class="fas fa-eye-slash"></i>
                                    </a>
                                    <?php endif; ?>
                                    
                                    <a href="?delete=<?php echo $row['review_id']; ?>" class="action-btn btn-delete" 
                                       onclick="return confirm('Are you sure you want to delete this review?')" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="7" class="text-center">No reviews found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
