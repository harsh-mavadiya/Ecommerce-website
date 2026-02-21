<?php
// Get cart count for logged in user
$cart_count = 0;
if(isset($_SESSION['user_id'])) {
    $cart_count = getCartCount($_SESSION['user_id']);
}
?>
<header>
    <div class="header-container">
        <a href="<?php echo BASE_URL; ?>index.php" class="logo">Shop<span>Sphere</span></a>

        <nav>
            <ul>
                <li><a href="<?php echo BASE_URL; ?>index.php">Home</a></li>
                <li><a href="<?php echo BASE_URL; ?>products.php">Products</a></li>
                <li><a href="<?php echo BASE_URL; ?>categories.php">Categories</a></li>
                <li><a href="<?php echo BASE_URL; ?>offers.php">Offers</a></li>
                <li><a href="<?php echo BASE_URL; ?>contact.php">Contact</a></li>
            </ul>
        </nav>
        
        <div class="header-icons">
            <a href="<?php echo BASE_URL; ?>cart.php" class="cart-icon">
                <i class="fas fa-shopping-cart"></i>
                <?php if($cart_count > 0): ?>
                <span class="cart-count"><?php echo $cart_count; ?></span>
                <?php endif; ?>
            </a>
            
            <?php if(isset($_SESSION['user_id'])): ?>
            <div class="user-dropdown">
                <a href="#" class="user-icon">
                    <i class="fas fa-user"></i>
                    <?php echo $_SESSION['username']; ?>
                </a>
                <div class="dropdown-content">
                    <a href="<?php echo BASE_URL; ?>user/dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>

                    <a href="<?php echo BASE_URL; ?>user/my_orders.php"><i class="fas fa-box"></i> My Orders</a>
                    <a href="<?php echo BASE_URL; ?>user/wishlist.php"><i class="fas fa-heart"></i> Wishlist</a>
                    <a href="<?php echo BASE_URL; ?>user/profile.php"><i class="fas fa-user-cog"></i> Profile</a>
                    <a href="<?php echo BASE_URL; ?>logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </div>
            </div>
            <?php else: ?>
            <a href="<?php echo BASE_URL; ?>login.php" class="btn btn-primary">Login</a>
            <a href="<?php echo BASE_URL; ?>register.php" class="btn btn-outline">Register</a>
            <?php endif; ?>
        </div>
    </div>
</header>
<main>