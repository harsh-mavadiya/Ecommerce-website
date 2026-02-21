<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

// Redirect if not logged in
if (!isLoggedIn()) {
    $_SESSION['error'] = 'Please login to view cart';
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];

// Handle quantity updates
if(isset($_POST['update_cart'])) {
    $cart_id = $_POST['cart_id'];
    $quantity = $_POST['quantity'];
    
    if($quantity > 0) {
        $update = "UPDATE cart SET quantity = $quantity WHERE cart_id = $cart_id";
        mysqli_query($conn, $update);
    }
}

// Handle remove item
if(isset($_GET['remove'])) {
    $cart_id = $_GET['remove'];
    $delete = "DELETE FROM cart WHERE cart_id = $cart_id AND user_id = $user_id";
    mysqli_query($conn, $delete);
    redirect('cart.php');
}

// Handle clear cart
if(isset($_GET['clear']) && $_GET['clear'] == 'all') {
    $delete = "DELETE FROM cart WHERE user_id = $user_id";
    mysqli_query($conn, $delete);
    redirect('cart.php');
}

// Get cart items
$query = "SELECT c.*, p.product_name, p.product_price, p.product_image, p.product_discount, p.product_stock
          FROM cart c
          JOIN products p ON c.product_id = p.product_id
          WHERE c.user_id = $user_id";

$result = mysqli_query($conn, $query);
$cart_items = [];
$subtotal = 0;

while($row = mysqli_fetch_assoc($result)) {
    $discounted_price = $row['product_price'] - ($row['product_price'] * $row['product_discount'] / 100);
    $row['discounted_price'] = $discounted_price;
    $row['total'] = $discounted_price * $row['quantity'];
    $subtotal += $row['total'];
    $cart_items[] = $row;
}

// Handle Coupon Removal
if(isset($_GET['remove_coupon'])) {
    unset($_SESSION['coupon']);
    $_SESSION['success'] = 'Coupon removed successfully';
    redirect('cart.php');
}

// Calculate totals
$shipping = $subtotal > 500 ? 0 : 50;
$gst = $subtotal * 0.18;
$gross_total = $subtotal + $shipping + $gst;
$discount = 0;

// Apply Coupon
if(isset($_SESSION['coupon'])) {
    $coupon_code = $_SESSION['coupon']['code'];
    $coupon_query = "SELECT * FROM coupons WHERE coupon_code = '$coupon_code' AND status = 1";
    $coupon_result = mysqli_query($conn, $coupon_query);
    
    if($coupon_result && mysqli_num_rows($coupon_result) > 0) {
        $coupon = mysqli_fetch_assoc($coupon_result);
        
        // Check validity (expiry, limit)
        $valid = true;
        if(strtotime($coupon['expiry_date']) < strtotime(date('Y-m-d'))) $valid = false;
        if($coupon['usage_limit'] > 0 && $coupon['used_count'] >= $coupon['usage_limit']) $valid = false;
        
        if($valid) {
            if($coupon['discount_type'] == 'percentage') {
                $discount = ($gross_total * $coupon['discount_value']) / 100;
            } else {
                $discount = $coupon['discount_value'];
            }
            // Cap discount at total
            if($discount > $gross_total) $discount = $gross_total;
        } else {
            unset($_SESSION['coupon']);
            $error = "Coupon is no longer valid";
        }
    } else {
        unset($_SESSION['coupon']);
    }
}

$total = $gross_total - $discount;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - ShopSphere</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; background-color: #f8fafc; }
        .cart-page { max-width: 1200px; margin: 40px auto; padding: 0 20px; display: grid; grid-template-columns: 2fr 1fr; gap: 30px; }
        .cart-items { background: white; border-radius: 16px; padding: 25px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; }
        .cart-summary { background: white; border-radius: 16px; padding: 25px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; height: fit-content; position: sticky; top: 100px; }
        
        .cart-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 2px solid #f1f5f9; }
        .cart-header h2 { font-size: 1.5rem; color: #1e293b; margin: 0; }
        
        .cart-item { display: flex; gap: 20px; padding: 20px 0; border-bottom: 1px solid #f1f5f9; align-items: center; }
        .cart-item img { width: 100px; height: 100px; object-fit: contain; background: #f8fafc; border-radius: 8px; padding: 10px; }
        .item-details { flex-grow: 1; }
        .item-details h3 { margin: 0 0 10px; font-size: 1.1rem; color: #1e293b; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .item-price { font-weight: 700; color: #3b82f6; font-size: 1.2rem; }
        
        .quantity-control { display: flex; align-items: center; gap: 10px; margin-top: 10px; }
        .quantity-control input { width: 60px; text-align: center; padding: 6px; border: 1px solid #cbd5e1; border-radius: 6px; font-weight: 500; font-family: 'Outfit', sans-serif;}
        .quantity-control button { background: #f1f5f9; border: 1px solid #cbd5e1; padding: 6px 12px; border-radius: 6px; cursor: pointer; color: #475569; font-weight: 600; }
        .quantity-control button:hover { background: #e2e8f0; }
        
        .remove-btn { color: #ef4444; border: none; background: none; cursor: pointer; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; padding: 8px; border-radius: 8px; transition: background 0.2s; }
        .remove-btn:hover { text-decoration: none; background: #fee2e2; }
        .cart-header .remove-btn { font-size: 0.9rem; padding: 8px 15px; }
        
        .summary-row { display: flex; justify-content: space-between; margin-bottom: 15px; font-size: 1.05rem; color: #475569; }
        .summary-row.total { font-size: 1.3rem; font-weight: 700; color: #1e293b; border-top: 2px solid #f1f5f9; padding-top: 15px; margin-top: 10px; }
        .summary-row.discount { color: #10b981; }
        
        .checkout-btn { display: block; width: 100%; padding: 15px; background: #3b82f6; color: white; text-align: center; text-decoration: none; border-radius: 8px; font-weight: 700; font-size: 1.1rem; margin-top: 25px; transition: background 0.3s; box-shadow: 0 4px 6px -1px rgba(59, 130, 246, 0.3); }
        .checkout-btn:hover { background: #2563eb; transform: translateY(-2px); box-shadow: 0 10px 15px -3px rgba(59, 130, 246, 0.4); }
        
        .coupon-section { margin-top: 25px; border-top: 1px dashed #cbd5e1; padding-top: 25px; }
        .coupon-section .input-group { display: flex; gap: 10px; }
        .coupon-section input { flex-grow: 1; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; outline: none; font-family: 'Outfit', sans-serif;}
        .coupon-section button { padding: 12px 20px; background: #1e293b; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; font-family: 'Outfit', sans-serif; transition: background 0.2s;}
        .coupon-section button:hover { background: #334155; }
        
        @media (max-width: 768px) {
            .cart-page { grid-template-columns: 1fr; }
            .cart-item { flex-direction: column; text-align: center; gap: 15px; }
            .quantity-control { justify-content: center; }
            .cart-summary { position: static; }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="cart-page">
        <div class="cart-items">
            <div class="cart-header">
                <h2>Shopping Cart (<?php echo count($cart_items); ?>)</h2>
                <?php if(count($cart_items) > 0): ?>
                    <a href="?clear=all" class="remove-btn"><i class="fas fa-trash-alt" style="margin-right: 5px;"></i> Clear Cart</a>
                <?php endif; ?>
            </div>
            
            <?php if(count($cart_items) > 0): ?>
                <?php foreach($cart_items as $item): ?>
                <div class="cart-item">
                    <img src="assets/images/products/<?php echo $item['product_image'] ?? 'default.jpg'; ?>" alt="<?php echo htmlspecialchars($item['product_name']); ?>">
                    <div class="item-details">
                        <h3><a href="product-details.php?id=<?php echo $item['product_id']; ?>" style="color: inherit; text-decoration: none; transition: color 0.2s;" onmouseover="this.style.color='#3b82f6'" onmouseout="this.style.color='inherit'"><?php echo htmlspecialchars($item['product_name']); ?></a></h3>
                        <div class="item-price"><?php echo formatPrice($item['discounted_price']); ?></div>
                        
                        <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-top: 15px;">
                            <form method="POST" class="quantity-control">
                                <input type="hidden" name="cart_id" value="<?php echo $item['cart_id']; ?>">
                                <button type="button" onclick="this.parentNode.querySelector('input[type=number]').stepDown(); this.parentNode.submit();">-</button>
                                <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1" max="<?php echo $item['product_stock'] > 0 ? $item['product_stock'] : 1; ?>" onchange="this.form.submit()">
                                <button type="button" onclick="this.parentNode.querySelector('input[type=number]').stepUp(); this.parentNode.submit();">+</button>
                                <input type="hidden" name="update_cart" value="true">
                            </form>
                            
                            <a href="?remove=<?php echo $item['cart_id']; ?>" class="remove-btn" title="Remove Item"><i class="fas fa-trash"></i></a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="text-align: center; padding: 60px 20px;">
                    <div style="width: 100px; height: 100px; background: #f1f5f9; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                        <i class="fas fa-shopping-cart" style="font-size: 3rem; color: #94a3b8;"></i>
                    </div>
                    <h3 style="color: #1e293b; margin-bottom: 15px; font-size: 1.5rem;">Your cart is empty</h3>
                    <p style="color: #64748b; margin-bottom: 30px;">Looks like you haven't added anything to your cart yet.</p>
                    <a href="products.php" style="display: inline-block; padding: 12px 30px; background: #3b82f6; color: white; text-decoration: none; border-radius: 8px; font-weight: 600; transition: background 0.3s;">Start Shopping</a>
                </div>
            <?php endif; ?>
        </div>
        
        <?php if(count($cart_items) > 0): ?>
        <div class="cart-summary">
            <h3 style="margin: 0 0 20px; padding-bottom: 15px; border-bottom: 2px solid #f1f5f9; font-size: 1.3rem; color: #1e293b;">Order Summary</h3>
            
            <div class="summary-row">
                <span>Subtotal</span>
                <span style="font-weight: 500; color: #1e293b;"><?php echo formatPrice($subtotal); ?></span>
            </div>
            
            <div class="summary-row">
                <span>Shipping</span>
                <span style="font-weight: 500; color: #1e293b;"><?php echo $shipping == 0 ? '<span style="color: #10b981;">Free</span>' : formatPrice($shipping); ?></span>
            </div>
            
            <div class="summary-row">
                <span>GST (18%)</span>
                <span style="font-weight: 500; color: #1e293b;"><?php echo formatPrice($gst); ?></span>
            </div>
            
            <?php if($discount > 0): ?>
            <div class="summary-row discount">
                <span>Discount (<?php echo htmlspecialchars($_SESSION['coupon']['code']); ?>)</span>
                <span style="font-weight: 600;">-<?php echo formatPrice($discount); ?> 
                    <a href="?remove_coupon=true" class="remove-btn" style="padding: 0; margin-left: 5px; font-size: 0.9rem;" title="Remove Coupon"><i class="fas fa-times"></i></a>
                </span>
            </div>
            <?php endif; ?>
            
            <div class="summary-row total">
                <span>Total</span>
                <span><?php echo formatPrice($total); ?></span>
            </div>
            
            <a href="checkout.php" class="checkout-btn">Proceed to Checkout</a>
            
            <div class="coupon-section">
                <?php if(!isset($_SESSION['coupon'])): ?>
                <div class="input-group">
                    <input type="text" placeholder="Enter promo code" id="coupon-code">
                    <button onclick="applyCoupon()">Apply</button>
                </div>
                <div id="coupon-message" style="margin-top: 10px; font-size: 0.95rem;"></div>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
    
    <?php include 'includes/footer.php'; ?>
    
    <script>
    function applyCoupon() {
        let code = document.getElementById('coupon-code').value;
        let total = <?php echo isset($gross_total) ? $gross_total : 0; ?>;
        
        if(!code) {
             document.getElementById('coupon-message').innerHTML = '<span style="color: #ef4444; font-weight: 500;">Please enter a code</span>';
             return;
        }

        fetch('ajax/apply_coupon.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'coupon_code=' + encodeURIComponent(code) + '&cart_total=' + total
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                location.reload(); 
            } else {
                document.getElementById('coupon-message').innerHTML = '<span style="color: #ef4444; font-weight: 500;">' + data.message + '</span>';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('coupon-message').innerHTML = '<span style="color: #ef4444; font-weight: 500;">An error occurred</span>';
        });
    }
    </script>
</body>
</html>