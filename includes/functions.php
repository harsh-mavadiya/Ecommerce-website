<?php
// Include database connection
require_once __DIR__ . '/../config/database.php';

// Function to sanitize input data
function sanitize($data) {
    global $conn;
    return mysqli_real_escape_string($conn, htmlspecialchars(trim($data)));
}

// Function to check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Function to check if user is admin
function isAdmin() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

// Function to check admin role
function hasRole($role) {
    if (!isAdmin()) return false;
    
    // Super Admin has all permissions
    if ($_SESSION['admin_role'] === 'super_admin') return true;
    
    return $_SESSION['admin_role'] === $role;
}

// Function to redirect
function redirect($url) {
    header("Location: " . BASE_URL . $url);
    exit();
}

// Function to display flash messages
function flashMessage() {
    if (isset($_SESSION['success'])) {
        echo '<div class="alert alert-success">' . $_SESSION['success'] . '</div>';
        unset($_SESSION['success']);
    }
    if (isset($_SESSION['error'])) {
        echo '<div class="alert alert-danger">' . $_SESSION['error'] . '</div>';
        unset($_SESSION['error']);
    }
}

// Function to get cart count
function getCartCount($user_id) {
    global $conn;
    $query = "SELECT SUM(quantity) as total FROM cart WHERE user_id = $user_id";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    return $row['total'] ?? 0;
}

// Function to format price
function formatPrice($price) {
    return '₹' . number_format($price, 2);
}

// Function to get products with optional filters
function getProducts($limit = null, $category = null, $featured = null) {
    global $conn;
    
    $sql = "SELECT p.*, c.category_name 
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.category_id 
            WHERE p.status = 1";
    
    if ($category) {
        $sql .= " AND p.category_id = " . intval($category);
    }
    
    if ($featured) {
        $sql .= " AND p.featured = 1";
    }
    
    $sql .= " ORDER BY p.created_at DESC";
    
    if ($limit) {
        $sql .= " LIMIT " . intval($limit);
    }
    
    $result = mysqli_query($conn, $sql);
    $products = [];
    
    while ($row = mysqli_fetch_assoc($result)) {
        $products[] = $row;
    }
    
    return $products;
}

// Function to get product by ID
function getProductById($product_id) {
    global $conn;
    $query = "SELECT p.*, c.category_name 
              FROM products p 
              LEFT JOIN categories c ON p.category_id = c.category_id 
              WHERE p.product_id = " . intval($product_id);
    $result = mysqli_query($conn, $query);
    return mysqli_fetch_assoc($result);
}

// Function to add item to cart
function addToCart($user_id, $product_id, $quantity = 1) {
    global $conn;
    
    // Check if product already in cart
    $check = "SELECT * FROM cart WHERE user_id = $user_id AND product_id = $product_id";
    $result = mysqli_query($conn, $check);
    
    if (mysqli_num_rows($result) > 0) {
        // Update quantity
        $row = mysqli_fetch_assoc($result);
        $new_quantity = $row['quantity'] + $quantity;
        $update = "UPDATE cart SET quantity = $new_quantity WHERE cart_id = " . $row['cart_id'];
        return mysqli_query($conn, $update);
    } else {
        // Insert new
        $insert = "INSERT INTO cart (user_id, product_id, quantity) VALUES ($user_id, $product_id, $quantity)";
        return mysqli_query($conn, $insert);
    }
}

// Function to get user by ID
function getUserById($user_id) {
    global $conn;
    $query = "SELECT * FROM users WHERE user_id = " . intval($user_id);
    $result = mysqli_query($conn, $query);
    return mysqli_fetch_assoc($result);
}

// Function to update user profile
function updateUserProfile($user_id, $data) {
    global $conn;
    $sets = [];
    foreach ($data as $key => $value) {
        if ($key != 'user_id' && $key != 'password') {
            $sets[] = "$key = '" . sanitize($value) . "'";
        }
    }
    if (!empty($sets)) {
        $sql = "UPDATE users SET " . implode(', ', $sets) . " WHERE user_id = $user_id";
        return mysqli_query($conn, $sql);
    }
    return false;
}

// Function to get categories
function getCategories() {
    global $conn;
    $query = "SELECT * FROM categories WHERE status = 1 ORDER BY category_name";
    $result = mysqli_query($conn, $query);
    $categories = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $categories[] = $row;
    }
    return $categories;
}

// Function to get a setting value
function getSetting($key) {
    global $conn;
    $query = "SELECT setting_value FROM settings WHERE setting_key = '" . sanitize($key) . "'";
    $result = mysqli_query($conn, $query);
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        return $row['setting_value'];
    }
    return null;
}

// Function to update a setting value
function updateSetting($key, $value) {
    global $conn;
    $key = sanitize($key);
    $value = sanitize($value);
    $query = "INSERT INTO settings (setting_key, setting_value) VALUES ('$key', '$value') 
              ON DUPLICATE KEY UPDATE setting_value = '$value'";
    return mysqli_query($conn, $query);
}
?>