<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

$type = isset($_GET['type']) ? $_GET['type'] : 'bestsellers';
$output = '';

$query = "SELECT * FROM products WHERE status = 1";

switch($type) {
    case 'bestsellers':
        $query .= " ORDER BY product_rating DESC LIMIT 8";
        break;
    case 'deals':
        $query .= " AND product_discount > 0 ORDER BY product_discount DESC LIMIT 8";
        break;
    case 'recommended':
        $query .= " ORDER BY RAND() LIMIT 8";
        break;
    default:
        $query .= " ORDER BY created_at DESC LIMIT 8";
}

$result = mysqli_query($conn, $query);

if(mysqli_num_rows($result) > 0) {
    while($product = mysqli_fetch_assoc($result)) {
        // Calculate discounted price
        $discounted_price = $product['product_price'] - ($product['product_price'] * $product['product_discount'] / 100);
        
        $output .= '<div class="product-card fade-in">';
        
        if($product['product_discount'] > 0) {
            $output .= '<div class="product-badge discount">-' . $product['product_discount'] . '%</div>';
        }
        
        $image = $product['product_image'] ?? 'default.jpg';
        $output .= '<img src="assets/images/products/' . $image . '" alt="' . $product['product_name'] . '" class="product-image">';
        
        $output .= '<div class="product-info">';
        $output .= '<h3 class="product-name">' . $product['product_name'] . '</h3>';
        
        $output .= '<div class="product-price">';
        $output .= formatPrice($discounted_price);
        if($product['product_discount'] > 0) {
            $output .= '<span class="product-old-price">' . formatPrice($product['product_price']) . '</span>';
        }
        $output .= '</div>';
        
        $output .= '<div class="product-rating">';
        for($i = 1; $i <= 5; $i++) {
            if($i <= $product['product_rating']) {
                $output .= '<i class="fas fa-star"></i>';
            } elseif($i - 0.5 <= $product['product_rating']) {
                $output .= '<i class="fas fa-star-half-alt"></i>';
            } else {
                $output .= '<i class="far fa-star"></i>';
            }
        }
        $output .= '<span>(' . rand(10, 100) . ' reviews)</span>';
        $output .= '</div>';
        
        $output .= '<div class="product-buttons">';
        $output .= '<a href="product-details.php?id=' . $product['product_id'] . '" class="btn btn-view">View</a>';
        $output .= '<button onclick="addToCart(' . $product['product_id'] . ')" class="btn btn-primary"><i class="fas fa-cart-plus"></i> Add</button>';
        $output .= '</div>'; // End product-buttons
        
        $output .= '</div>'; // End product-info
        $output .= '</div>'; // End product-card
    }
} else {
    $output = '<div class="no-products">No products found for this section.</div>';
}

echo $output;
?>
