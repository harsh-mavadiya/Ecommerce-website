<aside class="admin-sidebar">
    <div class="sidebar-header">
        <a href="dashboard.php" class="logo">Shop<span>Sphere</span></a>
    </div>
    
    <?php
    $current_page = basename($_SERVER['PHP_SELF']);
    function isActive($page) {
        global $current_page;
        return $current_page === $page ? 'active' : '';
    }
    ?>
    
    <ul class="sidebar-menu">
        <li>
            <a href="dashboard.php" class="<?php echo isActive('dashboard.php'); ?>">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
        </li>
        
        <li class="menu-header" style="padding: 15px 15px 5px; font-size: 0.75rem; text-transform: uppercase; color: #6c757d; font-weight: 600;">Store</li>
        
        <li>
            <a href="manage_products.php" class="<?php echo isActive('manage_products.php'); ?>">
                <i class="fas fa-box"></i> Products
            </a>
        </li>
        <li>
            <a href="manage_categories.php" class="<?php echo isActive('manage_categories.php'); ?>">
                <i class="fas fa-tags"></i> Categories
            </a>
        </li>
        <li>
            <a href="manage_inventory.php" class="<?php echo isActive('manage_inventory.php'); ?>">
                <i class="fas fa-warehouse"></i> Inventory
                <?php
                if(isset($conn)) {
                    $l_q = mysqli_query($conn, "SELECT COUNT(*) as total FROM products WHERE product_stock < 10");
                    if($l_q) {
                        $l_c = mysqli_fetch_assoc($l_q)['total'];
                        if($l_c > 0) echo "<span class='badge badge-danger' style='margin-left: auto;'>$l_c</span>";
                    }
                }
                ?>
            </a>
        </li>
        
        <li class="menu-header" style="padding: 15px 15px 5px; font-size: 0.75rem; text-transform: uppercase; color: #6c757d; font-weight: 600;">Sales</li>
        
        <li>
            <a href="manage_orders.php" class="<?php echo isActive('manage_orders.php'); ?>">
                <i class="fas fa-shopping-cart"></i> Orders
            </a>
        </li>
        <li>
            <a href="manage_payments.php" class="<?php echo isActive('manage_payments.php'); ?>">
                <i class="fas fa-money-bill-wave"></i> Payments
            </a>
        </li>
        <li>
            <a href="manage_coupons.php" class="<?php echo isActive('manage_coupons.php'); ?>">
                <i class="fas fa-ticket-alt"></i> Coupons
            </a>
        </li>
        
        <li class="menu-header" style="padding: 15px 15px 5px; font-size: 0.75rem; text-transform: uppercase; color: #6c757d; font-weight: 600;">Users & Feedback</li>
        
        <li>
            <a href="manage_users.php" class="<?php echo isActive('manage_users.php'); ?>">
                <i class="fas fa-users"></i> Users
            </a>
        </li>
        <li>
            <a href="manage_reviews.php" class="<?php echo isActive('manage_reviews.php'); ?>">
                <i class="fas fa-star"></i> Reviews
            </a>
        </li>
        
        <li class="menu-header" style="padding: 15px 15px 5px; font-size: 0.75rem; text-transform: uppercase; color: #6c757d; font-weight: 600;">System</li>
        
        <li>
            <a href="reports.php" class="<?php echo isActive('reports.php'); ?>">
                <i class="fas fa-chart-line"></i> Analytics
            </a>
        </li>
        
        <?php if(hasRole('super_admin')): ?>
        <li>
            <a href="manage_admins.php" class="<?php echo isActive('manage_admins.php'); ?>">
                <i class="fas fa-user-shield"></i> Team
            </a>
        </li>
        <?php endif; ?>
        
        <?php if(!hasRole('sub_admin')): ?>
        <li>
            <a href="settings.php" class="<?php echo isActive('settings.php'); ?>">
                <i class="fas fa-cog"></i> Settings
            </a>
        </li>
        <?php endif; ?>
        
        <li>
            <a href="profile.php" class="<?php echo isActive('profile.php'); ?>">
                <i class="fas fa-user-circle"></i> My Profile
            </a>
        </li>
        
        <li style="margin-top: 20px; border-top: 1px solid rgba(255,255,255,0.05); padding-top: 10px;">
            <a href="../index.php" target="_blank">
                <i class="fas fa-external-link-alt"></i> Visit Store
            </a>
        </li>
        <li>
            <a href="logout.php" style="color: #ef4444;">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </li>
    </ul>
</aside>