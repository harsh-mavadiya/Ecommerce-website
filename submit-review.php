<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

if (!isLoggedIn()) {
    $_SESSION['error'] = 'Please login to submit a review';
    redirect('login.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_id = (int)$_POST['product_id'];
    $user_id = $_SESSION['user_id'];
    $rating = (int)$_POST['rating'];
    $title = sanitize($_POST['review_title']);
    $text = sanitize($_POST['review_text']);
    
    // Check if already reviewed
    $check = mysqli_query($conn, "SELECT * FROM reviews WHERE user_id = $user_id AND product_id = $product_id");
    if(mysqli_num_rows($check) > 0) {
        $_SESSION['error'] = 'You have already reviewed this product';
        redirect("product-details.php?id=$product_id");
    }
    
    $query = "INSERT INTO reviews (user_id, product_id, rating, review_title, review_text) 
              VALUES ($user_id, $product_id, $rating, '$title', '$text')";
              
    if(mysqli_query($conn, $query)) {
        $_SESSION['success'] = 'Review submitted successfully! It will be visible after approval.';
    } else {
        $_SESSION['error'] = 'Error submitting review: ' . mysqli_error($conn);
    }
    
    redirect("product-details.php?id=$product_id");
} else {
    redirect('index.php');
}
?>
