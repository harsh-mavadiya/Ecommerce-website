<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please login first']);
    exit();
}

$data = json_decode(file_get_contents('php://input'), true);

if (!$data || !isset($data['product_id'])) {
    echo json_encode([
        'success' => false, 
        'message' => 'Invalid data received',
        'debug' => file_get_contents('php://input')
    ]);
    exit();
}

$user_id = $_SESSION['user_id'];
$product_id = (int)$data['product_id'];
$quantity = isset($data['quantity']) ? (int)$data['quantity'] : 1;

if ($quantity < 1) $quantity = 1;

// Check if product exists and has stock
$product_check = mysqli_query($conn, "SELECT * FROM products WHERE product_id = $product_id");
if(mysqli_num_rows($product_check) == 0) {
    echo json_encode(['success' => false, 'message' => 'Product not found']);
    exit();
}

$product = mysqli_fetch_assoc($product_check);
if($product['product_stock'] < $quantity) {
    echo json_encode(['success' => false, 'message' => 'Insufficient stock']);
    exit();
}

// Check if already in cart
$cart_check = mysqli_query($conn, "SELECT * FROM cart WHERE user_id = $user_id AND product_id = $product_id");

if(mysqli_num_rows($cart_check) > 0) {
    // Update quantity
    $cart_item = mysqli_fetch_assoc($cart_check);
    $new_quantity = $cart_item['quantity'] + $quantity;
    
    if($new_quantity > $product['product_stock']) {
        $new_quantity = $product['product_stock'];
    }
    
    $update = "UPDATE cart SET quantity = $new_quantity WHERE cart_id = {$cart_item['cart_id']}";
    mysqli_query($conn, $update);
} else {
    // Insert new
    $insert = "INSERT INTO cart (user_id, product_id, quantity) VALUES ($user_id, $product_id, $quantity)";
    mysqli_query($conn, $insert);
}

// Get updated cart count
$cart_count = getCartCount($user_id);

echo json_encode([
    'success' => true,
    'message' => 'Product added to cart',
    'cart_count' => $cart_count
]);
?>