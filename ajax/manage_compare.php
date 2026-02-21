<?php
require_once '../config/database.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$product_id = isset($data['product_id']) ? (int)$data['product_id'] : 0;
$action = isset($data['action']) ? $data['action'] : 'add';

if ($product_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid product ID']);
    exit;
}

if (!isset($_SESSION['compare'])) {
    $_SESSION['compare'] = [];
}

if ($action === 'add') {
    // Check if already in compare list
    if (in_array($product_id, $_SESSION['compare'])) {
        echo json_encode(['success' => false, 'message' => 'Product already in comparison list']);
        exit;
    }

    // Limit to 3 items
    if (count($_SESSION['compare']) >= 3) {
        echo json_encode(['success' => false, 'message' => 'You can compare up to 3 products only']);
        exit;
    }

    $_SESSION['compare'][] = $product_id;
    echo json_encode(['success' => true, 'message' => 'Added to comparison list', 'count' => count($_SESSION['compare'])]);

} elseif ($action === 'remove') {
    if (($key = array_search($product_id, $_SESSION['compare'])) !== false) {
        unset($_SESSION['compare'][$key]);
        // Re-index array
        $_SESSION['compare'] = array_values($_SESSION['compare']);
        echo json_encode(['success' => true, 'message' => 'Removed from comparison list', 'count' => count($_SESSION['compare'])]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Product not found in comparison list']);
    }

} else {
    echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
?>
