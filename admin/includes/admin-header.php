<?php
// Admin header
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - ShopSphere</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Admin CSS -->
    <link rel="stylesheet" href="../assets/css/admin.css?v=<?php echo time(); ?>">
    <!-- Base CSS (for utility classes if needed, optional) -->
    <!-- <link rel="stylesheet" href="../assets/css/style.css"> -->
</head>
<body>
    
<header class="admin-header">
    <div class="header-left">
        <h2>Dashboard Overview</h2>
    </div>
    <div class="header-right">
        <div class="user-info" onclick="window.location.href='profile.php'">
            <div class="user-details">
                <span class="user-name"><?php echo htmlspecialchars($_SESSION['admin_name'] ?? $_SESSION['admin_username'] ?? 'Administrator'); ?></span>
                <span class="user-role"><?php echo ucfirst(str_replace('_', ' ', $_SESSION['admin_role'] ?? 'Admin')); ?></span>
            </div>
            <div class="user-avatar">
                <?php echo strtoupper(substr($_SESSION['admin_name'] ?? 'A', 0, 1)); ?>
            </div>
        </div>
    </div>
</header>