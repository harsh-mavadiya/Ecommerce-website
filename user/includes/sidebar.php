<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<div class="user-sidebar card">
    <div class="card-body">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link <?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>" href="dashboard.php">
                    <i class="fas fa-home"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($current_page == 'my_orders.php' || $current_page == 'order_details.php') ? 'active' : ''; ?>" href="my_orders.php">
                    <i class="fas fa-box"></i> My Orders
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($current_page == 'wishlist.php') ? 'active' : ''; ?>" href="wishlist.php">
                    <i class="fas fa-heart"></i> Wishlist Items
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($current_page == 'profile.php') ? 'active' : ''; ?>" href="profile.php">
                    <i class="fas fa-user-cog"></i> Profile Settings
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-danger" href="../logout.php">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </li>
        </ul>
    </div>
</div>
