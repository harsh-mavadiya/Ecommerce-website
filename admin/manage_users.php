<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isAdmin()) {
    redirect('admin/login.php');
}

// Handle Block/Unblock
if(isset($_GET['status']) && isset($_GET['id'])) {
    $uid = (int)$_GET['id'];
    $status = (int)$_GET['status'];
    $new_status = ($status == 1) ? 0 : 1;
    
    // Prevent blocking yourself if you accidentally listed admins (query filters customers only, but safely)
    if($uid != $_SESSION['user_id']) {
        mysqli_query($conn, "UPDATE users SET status = $new_status WHERE user_id = $uid");
        $_SESSION['success'] = "User status updated successfully";
    }
    redirect('manage_users.php');
}

// Handle Delete
if(isset($_GET['delete'])) {
    $uid = (int)$_GET['delete'];
    
    // Check if user has orders
    $check_orders = mysqli_query($conn, "SELECT order_id FROM orders WHERE user_id = $uid");
    
    if(mysqli_num_rows($check_orders) > 0) {
        // Soft delete or prevent? For now, prevent deletion if orders exist to maintain integrity
        $_SESSION['error'] = "Cannot delete user. This user has existing orders. Block them instead.";
    } else {
        mysqli_query($conn, "DELETE FROM users WHERE user_id = $uid");
        $_SESSION['success'] = "User deleted successfully";
    }
    redirect('manage_users.php');
}

// Build Query with Filters
$where_clauses = ["role = 'customer'"];

if(isset($_GET['search']) && !empty($_GET['search'])) {
    $search = sanitize($_GET['search']);
    $where_clauses[] = "(full_name LIKE '%$search%' OR email LIKE '%$search%' OR phone LIKE '%$search%')";
}

if(isset($_GET['status_filter']) && $_GET['status_filter'] !== '') {
    $status_filter = (int)$_GET['status_filter'];
    $where_clauses[] = "status = $status_filter";
}

$where_sql = implode(' AND ', $where_clauses);
$query = "SELECT * FROM users WHERE $where_sql ORDER BY created_at DESC";
$users = mysqli_query($conn, $query);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - ShopSphere</title>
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
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
        }

        body {
            background-color: var(--primary-bg);
            color: var(--text-main);
            font-family: 'Segoe UI', system-ui, sans-serif;
        }

        .admin-content {
            padding: 2rem;
            max-width: 1400px;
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

        /* Filter Section */
        .filter-card {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            margin-bottom: 2rem;
            border: 1px solid var(--border-color);
        }

        .form-control-custom {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--border-color);
            border-radius: 10px;
            background-color: #f9fafb;
            transition: 0.3s;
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

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-avatar {
            width: 45px;
            height: 45px;
            background: #e0e7ff;
            color: #4338ca;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 1.1rem;
        }

        .user-details h4 {
            margin: 0 0 4px 0;
            font-size: 0.95rem;
            color: #1e293b;
        }

        .user-email {
            font-size: 0.85rem;
            color: #64748b;
        }

        /* Status Badges */
        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .status-active { background-color: #ecfdf5; color: #059669; }
        .status-blocked { background-color: #fef2f2; color: #dc2626; }

        /* Actions */
        .action-buttons {
            display: flex;
            gap: 8px;
            justify-content: flex-end;
        }

        .btn-action {
            width: 36px;
            height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            transition: 0.2s;
            border: 1px solid transparent;
            cursor: pointer;
            text-decoration: none;
            color: #6b7280;
            background: #f3f4f6;
        }

        .btn-action:hover {
            background: #e5e7eb;
            color: var(--text-main);
        }

        .btn-view:hover { background: #e0e7ff; color: #4338ca; border-color: #c7d2fe; }
        .btn-ban:hover { background: #fee2e2; color: #dc2626; border-color: #fecaca; }
        .btn-unblock:hover { background: #d1fae5; color: #059669; border-color: #a7f3d0; }
        .btn-delete:hover { background: #fee2e2; color: #dc2626; border-color: #fecaca; }

    </style>
</head>
<body>
    <?php include 'includes/admin-header.php'; ?>
    <div class="admin-container">
        <?php include 'includes/admin-sidebar.php'; ?>
        <main class="admin-content">
            <div class="page-header">
                <div class="page-title">
                    <h1>Users <span class="count-badge"><?php echo mysqli_num_rows($users); ?></span></h1>
                    <p>Manage customer accounts and access</p>
                </div>
            </div>
            
            <?php flashMessage(); ?>
            <?php if(isset($_SESSION['error'])): ?>
                <div class="alert alert-danger mb-4"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
            <?php endif; ?>
            
            <div class="filter-card">
                <form method="get" class="row align-items-center">
                    <div class="col-md-5 mb-3 mb-md-0">
                        <input type="text" name="search" class="form-control-custom" placeholder="Search by name, email, or phone..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                    </div>
                    <div class="col-md-4 mb-3 mb-md-0">
                        <select name="status_filter" class="form-control-custom">
                            <option value="">All Statuses</option>
                            <option value="1" <?php echo (isset($_GET['status_filter']) && $_GET['status_filter'] == '1') ? 'selected' : ''; ?>>Active</option>
                            <option value="0" <?php echo (isset($_GET['status_filter']) && $_GET['status_filter'] == '0') ? 'selected' : ''; ?>>Blocked</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary btn-block" style="border-radius: 10px; padding: 12px;">
                            <i class="fas fa-filter mr-2"></i> Filter Users
                        </button>
                    </div>
                </form>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th width="30%">User</th>
                            <th width="20%">Phone</th>
                            <th width="15%">Joined Date</th>
                            <th width="15%">Status</th>
                            <th width="20%" style="text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($user = mysqli_fetch_assoc($users)): 
                            $status = isset($user['status']) ? $user['status'] : 1;
                            $initials = strtoupper(substr($user['full_name'], 0, 1));
                        ?>
                        <tr>
                            <td>
                                <div class="user-info">
                                    <div class="user-avatar"><?php echo $initials; ?></div>
                                    <div class="user-details">
                                        <h4><?php echo $user['full_name']; ?></h4>
                                        <span class="user-email"><?php echo $user['email']; ?></span>
                                    </div>
                                </div>
                            </td>
                            <td><?php echo $user['phone'] ? $user['phone'] : '<span class="text-muted">N/A</span>'; ?></td>
                            <td><?php echo date('d M Y', strtotime($user['created_at'])); ?></td>
                            <td>
                                <span class="status-badge status-<?php echo $status ? 'active' : 'blocked'; ?>">
                                    <?php echo $status ? 'Active' : 'Blocked'; ?>
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="user_details.php?id=<?php echo $user['user_id']; ?>" class="btn-action btn-view" title="View Profile & Orders">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    
                                    <a href="?id=<?php echo $user['user_id']; ?>&status=<?php echo $status; ?>" 
                                       class="btn-action <?php echo $status ? 'btn-ban' : 'btn-unblock'; ?>"
                                       title="<?php echo $status ? 'Block User' : 'Unblock User'; ?>"
                                       onclick="return confirm('Note: Blocking a user will prevent them from logging in. Continue?')">
                                        <i class="fas <?php echo $status ? 'fa-ban' : 'fa-check-circle'; ?>"></i>
                                    </a>

                                    <a href="?delete=<?php echo $user['user_id']; ?>" 
                                       class="btn-action btn-delete" 
                                       title="Delete User"
                                       onclick="return confirm('DANGER: This will permanently delete the user. \n\nIf they have orders, this action will be prevented. Are you sure?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        
                        <?php if(mysqli_num_rows($users) == 0): ?>
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 3rem; color: #6b7280;">
                                <i class="fas fa-users" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.5;"></i>
                                <p>No users found matching your criteria.</p>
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
