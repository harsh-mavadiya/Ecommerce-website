<?php
require_once '../config/database.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

if (!isset($_POST['coupon_code'])) {
    echo json_encode(['success' => false, 'message' => 'Coupon code is required']);
    exit;
}

$code = strtoupper(trim(mysqli_real_escape_string($conn, $_POST['coupon_code'])));
$cart_total = floatval($_POST['cart_total']);

// Check if coupon exists
$query = "SELECT * FROM coupons WHERE coupon_code = '$code' AND status = 1";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) === 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid or inactive coupon code']);
    exit;
}

$coupon = mysqli_fetch_assoc($result);

// Check expiry
if (strtotime($coupon['expiry_date']) < strtotime(date('Y-m-d'))) {
    echo json_encode(['success' => false, 'message' => 'This coupon has expired']);
    exit;
}

// Check usage limit
if ($coupon['usage_limit'] > 0 && $coupon['used_count'] >= $coupon['usage_limit']) {
    echo json_encode(['success' => false, 'message' => 'This coupon usage limit has been reached']);
    exit;
}

// Calculate discount
$discount_amount = 0;
if ($coupon['discount_type'] === 'percentage') {
    $discount_amount = ($cart_total * $coupon['discount_value']) / 100;
} else {
    $discount_amount = $coupon['discount_value'];
}

// Ensure discount doesn't exceed total
if ($discount_amount > $cart_total) {
    $discount_amount = $cart_total;
}

// Store in session
$_SESSION['coupon'] = [
    'code' => $coupon['coupon_code'],
    'id' => $coupon['coupon_id'],
    'type' => $coupon['discount_type'],
    'value' => $coupon['discount_value'],
    'discount_amount' => $discount_amount
];

echo json_encode([
    'success' => true,
    'message' => 'Coupon applied successfully!',
    'discount_amount' => $discount_amount,
    'code' => $coupon['coupon_code']
]);
?>
