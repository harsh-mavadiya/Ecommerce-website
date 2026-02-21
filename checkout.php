<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

// Redirect if not logged in
if (!isLoggedIn()) {
    $_SESSION['error'] = 'Please login to checkout';
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];

// Get user details
$user_query = "SELECT * FROM users WHERE user_id = $user_id";
$user_result = mysqli_query($conn, $user_query);
$user = mysqli_fetch_assoc($user_result);

// Get cart items
$cart_query = "SELECT c.*, p.product_name, p.product_price, p.product_discount, p.product_stock
               FROM cart c
               JOIN products p ON c.product_id = p.product_id
               WHERE c.user_id = $user_id";
$cart_result = mysqli_query($conn, $cart_query);

$cart_items = [];
$subtotal = 0;

while($row = mysqli_fetch_assoc($cart_result)) {
    $price = $row['product_price'] - ($row['product_price'] * $row['product_discount'] / 100);
    $row['final_price'] = $price;
    $row['total'] = $price * $row['quantity'];
    $subtotal += $row['total'];
    $cart_items[] = $row;
}

// Redirect if cart is empty
if(empty($cart_items)) {
    $_SESSION['error'] = 'Your cart is empty';
    redirect('cart.php');
}

// Calculate totals
$shipping = $subtotal > 500 ? 0 : 50;
$gst = $subtotal * 0.18;
$gross_total = $subtotal + $shipping + $gst;
$discount_amount = 0;
$coupon_id = null;

// Apply Coupon Logic
if(isset($_SESSION['coupon'])) {
    $coupon_data = $_SESSION['coupon'];
    // Re-verify coupon (optional but recommended)
    $c_query = mysqli_query($conn, "SELECT * FROM coupons WHERE coupon_id = {$coupon_data['id']} AND status = 1");
    if(mysqli_num_rows($c_query) > 0) {
        $c_db = mysqli_fetch_assoc($c_query);
        $valid = true;
        if(strtotime($c_db['expiry_date']) < strtotime(date('Y-m-d'))) $valid = false;
        if($c_db['usage_limit'] > 0 && $c_db['used_count'] >= $c_db['usage_limit']) $valid = false;

        if($valid) {
            $coupon_id = $c_db['coupon_id'];
            if($c_db['discount_type'] == 'percentage') {
                $discount_amount = ($gross_total * $c_db['discount_value']) / 100;
            } else {
                $discount_amount = $c_db['discount_value'];
            }
            if($discount_amount > $gross_total) $discount_amount = $gross_total;
        } else {
            unset($_SESSION['coupon']); // Remove invalid coupon
        }
    } else {
        unset($_SESSION['coupon']);
    }
}

$total = $gross_total - $discount_amount;

// Process order
if(isset($_POST['place_order'])) {
    // ... existing variables ...
    $payment_method = $_POST['payment_method'];
    $email = sanitize($_POST['shipping_email']);
    $shipping_address = $_POST['address'] . ', ' . $_POST['city'] . ', ' . $_POST['state'] . ' - ' . $_POST['pincode'];
    
    // Generate unique order number
    $order_number = 'ORD' . strtoupper(uniqid());
    
    // Insert order
    $order_query = "INSERT INTO orders (user_id, order_number, email, total_amount, discount_amount, 
                    shipping_amount, tax_amount, grand_total, payment_method, shipping_address, order_status) 
                    VALUES ($user_id, '$order_number', '$email', $subtotal, $discount_amount, $shipping, $gst, $total, 
                    '$payment_method', '$shipping_address', 'pending')";
    
    if(mysqli_query($conn, $order_query)) {
        $order_id = mysqli_insert_id($conn);
        
        // Update Coupon Usage
        if($coupon_id) {
            mysqli_query($conn, "UPDATE coupons SET used_count = used_count + 1 WHERE coupon_id = $coupon_id");
            unset($_SESSION['coupon']); 
        }

        // Insert order items
        // ... existing item insertion ...
        foreach($cart_items as $item) {
            $item_query = "INSERT INTO order_items (order_id, product_id, quantity, price, total_price) 
                          VALUES ($order_id, {$item['product_id']}, {$item['quantity']}, 
                          {$item['final_price']}, {$item['total']})";
            mysqli_query($conn, $item_query);
            
            // Update stock
            $stock_update = "UPDATE products SET product_stock = product_stock - {$item['quantity']} 
                            WHERE product_id = {$item['product_id']}";
            mysqli_query($conn, $stock_update);
        }
        
        // Insert payment
        // ... existing payment insertion ...
        $payment_query = "INSERT INTO payments (order_id, user_id, payment_amount, payment_method, payment_status) 
                         VALUES ($order_id, $user_id, $total, '$payment_method', 'pending')";
        mysqli_query($conn, $payment_query);
        
        // Clear cart
        // ... existing clear cart ...
        $clear_cart = "DELETE FROM cart WHERE user_id = $user_id";
        mysqli_query($conn, $clear_cart);
        
        $_SESSION['success'] = 'Order placed successfully!';
        redirect('order-confirmation.php?order=' . $order_number);
    } else {
        $_SESSION['error'] = 'Failed to place order. Please try again.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - ShopSphere</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; background-color: #f8fafc; color: #1e293b; }
        .checkout-container { max-width: 1200px; margin: 40px auto; padding: 0 20px; }
        .checkout-layout { display: grid; grid-template-columns: 1.5fr 1fr; gap: 30px; }
        
        .checkout-main { display: block; position: relative; }
        .step-indicators { display: flex; justify-content: space-between; margin: 0 auto 40px; position: relative; max-width: 500px; width: 100%; height: 32px; z-index: 10; padding: 0 20px; }
        .step-indicators::before { display: none !important; }
        .checkout-steps { background: white; border-radius: 16px; padding: 40px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; width: 100%; display: block; position: relative; }
        .checkout-steps::before { display: none !important; }
        .step { position: relative; z-index: 2; background: white; width: 32px; height: 32px; border-radius: 50%; border: 2px solid #e2e8f0; display: flex; align-items: center; justify-content: center; font-weight: 700; color: #64748b; font-size: 0.9rem; transition: all 0.3s; }
        .step.active { border-color: #3b82f6; background: #3b82f6; color: white; box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.2); }
        .step.completed { border-color: #10b981; background: #10b981; color: white; }
        .step-label { position: absolute; top: 40px; left: 50%; transform: translateX(-50%); font-size: 0.85rem; font-weight: 600; color: #64748b; white-space: nowrap; }
        .step.active .step-label { color: #3b82f6; }
        .step.completed .step-label { color: #10b981; }

        .form-section { display: none; }
        .form-section.active { display: block; animation: fadeIn 0.4s ease-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        
        .section-title { font-size: 1.5rem; margin-bottom: 30px; display: flex; align-items: center; gap: 12px; color: #1e293b; padding-bottom: 0; border: none; }
        .section-title i { color: #3b82f6; }
        
        .form-group { margin-bottom: 25px; }
        .form-group label { display: block; margin-bottom: 10px; font-weight: 600; color: #475569; font-size: 0.95rem; }
        .form-control { width: 100%; padding: 14px 18px; border: 2px solid #e2e8f0; border-radius: 12px; font-family: inherit; font-size: 1rem; transition: all 0.2s; background: #fff; color: #1e293b; }
        .form-control:focus { outline: none; border-color: #3b82f6; box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1); }
        .form-control::placeholder { color: #94a3b8; }
        
        /* Definitive fix for stray horizontal lines */
        .checkout-steps *, .form-section, .form-group, .grid-2 { border-top: none !important; border-bottom: none !important; }
        .form-control { border: 2px solid #e2e8f0 !important; }
        .payment-option { border: 2px solid #e2e8f0 !important; }
        .sidebar-card { border: 1px solid #e2e8f0 !important; }
        
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        
        .payment-options { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; }
        .payment-option { border: 2px solid #e2e8f0; border-radius: 12px; padding: 20px; cursor: pointer; display: flex; align-items: center; gap: 15px; transition: all 0.2s; position: relative; width: 100%; box-sizing: border-box; }
        .payment-option:hover { border-color: #94a3b8; background: #f8fafc; }
        .payment-option.selected { border-color: #3b82f6; background: rgba(59, 130, 246, 0.05); }
        .payment-option.selected::after { content: '\f058'; font-family: 'Font Awesome 5 Free'; font-weight: 900; position: absolute; right: 15px; top: 15px; color: #3b82f6; font-size: 1.1rem; }
        .payment-option i { font-size: 1.5rem; color: #64748b; width: 35px; text-align: center; flex-shrink: 0; }
        .payment-option.selected i { color: #3b82f6; }
        .option-details { flex-grow: 1; padding-right: 20px; }
        .option-price { font-weight: 700; color: #1e293b; white-space: nowrap; margin-left: auto; }
        
        .btn-group { display: flex; justify-content: space-between; margin-top: 30px; padding-top: 25px; border: none; }
        .btn { padding: 12px 25px; border-radius: 10px; font-weight: 600; cursor: pointer; transition: all 0.2s; font-family: inherit; border: none; font-size: 1rem; display: inline-flex; align-items: center; gap: 8px; }
        .btn-primary { background: #3b82f6; color: white; }
        .btn-primary:hover { background: #2563eb; transform: translateY(-1px); }
        .btn-secondary { background: #f1f5f9; color: #475569; }
        .btn-secondary:hover { background: #e2e8f0; }

        .checkout-sidebar { display: flex; flex-direction: column; gap: 25px; }
        .sidebar-card { background: white; border-radius: 16px; padding: 25px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; }
        
        .order-summary-title { font-size: 1.2rem; margin-bottom: 20px; padding-bottom: 12px; border-bottom: 2px solid #f1f5f9; }
        .summary-row { display: flex; justify-content: space-between; margin-bottom: 12px; color: #64748b; font-size: 0.95rem; }
        .summary-row.total { color: #1e293b; font-weight: 700; font-size: 1.25rem; margin-top: 10px; padding-top: 15px; border-top: 1px solid #f1f5f9; }
        
        .mini-cart-item { display: flex; gap: 12px; margin-bottom: 15px; }
        .mini-cart-item:last-child { margin-bottom: 0; }
        .item-info h5 { margin: 0; font-size: 0.9rem; color: #1e293b; line-height: 1.4; }
        .item-info p { margin: 3px 0 0; font-size: 0.8rem; color: #64748b; }
        
        .secure-badge { display: flex; align-items: center; gap: 12px; color: #10b981; font-size: 0.85rem; font-weight: 600; background: rgba(16, 185, 129, 0.1); padding: 12px; border-radius: 10px; }
        
        @media (max-width: 992px) {
            .checkout-layout { grid-template-columns: 1fr; }
            .checkout-sidebar { order: -1; }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="checkout-container">
        <form id="checkoutForm" method="POST" action="checkout.php">
            <div class="checkout-layout">
                <div class="checkout-main">
                    <div class="step-indicators">
                        <div class="step active" id="indicator-0">1<span class="step-label">Address</span></div>
                        <div class="step" id="indicator-1">2<span class="step-label">Delivery</span></div>
                        <div class="step" id="indicator-2">3<span class="step-label">Payment</span></div>
                    </div>
                    <div class="checkout-steps">

                        <!-- Step 0: Address -->
                        <div class="form-section active" id="section-0">
                            <h3 class="section-title">
                                <i class="fas fa-map-marker-alt"></i> 
                                Shipping Address
                            </h3>
                            
                            <div class="grid-2">
                                <div class="form-group">
                                    <label for="full_name">Full Name</label>
                                    <input type="text" id="full_name" name="full_name" class="form-control" value="<?php echo htmlspecialchars($user['full_name'] ?: $user['username']); ?>" placeholder="Enter your full name" required>
                                </div>
                                <div class="form-group">
                                    <label for="shipping_email">Email Address</label>
                                    <input type="email" id="shipping_email" name="shipping_email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" placeholder="Email for order tracking" required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="address">Street Address</label>
                                <textarea id="address" name="address" class="form-control" rows="3" placeholder="Flat No, Building Name, Street, Landmark" required><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                            </div>

                            <div class="grid-2">
                                <div class="form-group">
                                    <label for="city">City</label>
                                    <input type="text" id="city" name="city" class="form-control" value="<?php echo htmlspecialchars($user['city'] ?? ''); ?>" placeholder="City" required>
                                </div>
                                <div class="form-group">
                                    <label for="state">State</label>
                                    <input type="text" id="state" name="state" class="form-control" value="<?php echo htmlspecialchars($user['state'] ?? ''); ?>" placeholder="State" required>
                                </div>
                            </div>

                            <div class="grid-2">
                                <div class="form-group">
                                    <label for="pincode">Pincode</label>
                                    <input type="text" id="pincode" name="pincode" class="form-control" value="<?php echo htmlspecialchars($user['pincode'] ?? ''); ?>" maxlength="6" pattern="[0-9]{6}" placeholder="6-digit Pincode" required>
                                </div>
                                <div class="form-group">
                                    <label for="phone">Phone Number</label>
                                    <input type="tel" id="phone" name="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" placeholder="10-digit mobile number" required>
                                </div>
                            </div>
                            <div class="btn-group">
                                <div></div>
                                <button type="button" class="btn btn-primary" onclick="goToStep(1)">
                                    Continue to Delivery <i class="fas fa-arrow-right"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Step 1: Delivery -->
                        <div class="form-section" id="section-1">
                            <h3 class="section-title"><i class="fas fa-truck"></i> Delivery Method</h3>
                            <div class="payment-options">
                                <div class="payment-option selected" onclick="selectDelivery('standard')">
                                    <i class="fas fa-box"></i>
                                    <div class="option-details">
                                        <strong>Standard Delivery</strong>
                                        <p style="margin: 0; font-size: 0.8rem; color: #64748b;">Delivered within 3-5 business days</p>
                                    </div>
                                    <div class="option-price"><?php echo $shipping > 0 ? formatPrice($shipping) : 'FREE'; ?></div>
                                </div>
                                <div class="payment-option" onclick="selectDelivery('express')">
                                    <i class="fas fa-bolt"></i>
                                    <div class="option-details">
                                        <strong>Express Delivery</strong>
                                        <p style="margin: 0; font-size: 0.8rem; color: #64748b;">Delivered within 1-2 business days</p>
                                    </div>
                                    <div class="option-price">+₹100.00</div>
                                </div>
                            </div>
                            <div class="btn-group">
                                <button type="button" class="btn btn-secondary" onclick="goToStep(0)">
                                    <i class="fas fa-arrow-left"></i> Back
                                </button>
                                <button type="button" class="btn btn-primary" onclick="goToStep(2)">
                                    Continue to Payment <i class="fas fa-arrow-right"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Step 2: Payment -->
                        <div class="form-section" id="section-2">
                            <h3 class="section-title"><i class="fas fa-credit-card"></i> Payment Method</h3>
                            <input type="hidden" name="payment_method" id="payment_method" value="cod">
                            
                            <div class="payment-options">
                                <div class="payment-option selected" id="opt-cod" onclick="selectPayment('cod')">
                                    <i class="fas fa-money-bill-wave"></i>
                                    <div class="option-details">
                                        <strong>Cash on Delivery</strong>
                                        <p style="margin: 0; font-size: 0.8rem; color: #64748b;">Pay when you receive the package</p>
                                    </div>
                                </div>
                                <div class="payment-option" id="opt-upi" onclick="selectPayment('upi')">
                                    <i class="fas fa-mobile-alt"></i>
                                    <div class="option-details">
                                        <strong>UPI Payment</strong>
                                        <p style="margin: 0; font-size: 0.8rem; color: #64748b;">Pay using Google Pay, PhonePe, or Paytm</p>
                                    </div>
                                </div>
                                <div class="payment-option" id="opt-card" onclick="selectPayment('card')">
                                    <i class="fas fa-credit-card"></i>
                                    <div class="option-details">
                                        <strong>Credit / Debit Card</strong>
                                        <p style="margin: 0; font-size: 0.8rem; color: #64748b;">Safe payment with secure gateway</p>
                                    </div>
                                </div>
                            </div>

                            <div id="payment-details-cod" style="margin-top: 20px; padding: 15px; background: #f8fafc; border-radius: 10px; color: #64748b; font-size: 0.9rem;">
                                <i class="fas fa-info-circle"></i> Service charge may apply for COD in some areas.
                            </div>

                            <div id="payment-details-upi" style="display: none; margin-top: 20px;">
                                <div class="form-group">
                                    <label>UPI ID</label>
                                    <input type="text" class="form-control" placeholder="yourname@bank">
                                </div>
                            </div>

                            <div id="payment-details-card" style="display: none; margin-top: 20px;">
                                <div class="form-group">
                                    <label>Card Number</label>
                                    <input type="text" class="form-control" placeholder="XXXX XXXX XXXX XXXX">
                                </div>
                                <div class="grid-2">
                                    <div class="form-group">
                                        <label>Expiry Date</label>
                                        <input type="text" class="form-control" placeholder="MM/YY">
                                    </div>
                                    <div class="form-group">
                                        <label>CVV</label>
                                        <input type="password" class="form-control" placeholder="123">
                                    </div>
                                </div>
                            </div>

                            <div class="btn-group">
                                <button type="button" class="btn btn-secondary" onclick="goToStep(1)">
                                    <i class="fas fa-arrow-left"></i> Back
                                </button>
                                <button type="submit" name="place_order" class="btn btn-primary">
                                    Confirm Order <i class="fas fa-check-circle"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="checkout-sidebar">
                    <div class="sidebar-card">
                        <h4 class="order-summary-title">Order Summary</h4>
                        <div class="summary-row">
                            <span>Subtotal (<?php echo count($cart_items); ?> items)</span>
                            <span><?php echo formatPrice($subtotal); ?></span>
                        </div>
                        <div class="summary-row">
                            <span>Shipping</span>
                            <span><?php echo $shipping > 0 ? formatPrice($shipping) : 'FREE'; ?></span>
                        </div>
                        <div class="summary-row">
                            <span>GST (18%)</span>
                            <span><?php echo formatPrice($gst); ?></span>
                        </div>
                        <?php if($discount_amount > 0): ?>
                        <div class="summary-row" style="color: #10b981;">
                            <span>Discount Applied</span>
                            <span>-<?php echo formatPrice($discount_amount); ?></span>
                        </div>
                        <?php endif; ?>
                        <div class="summary-row total">
                            <span>Total</span>
                            <span><?php echo formatPrice($total); ?></span>
                        </div>
                    </div>

                    <div class="sidebar-card">
                        <h4 class="order-summary-title">Your Items</h4>
                        <div class="mini-items-list">
                            <?php foreach($cart_items as $item): ?>
                            <div class="mini-cart-item">
                                <div class="item-info">
                                    <h5><?php echo htmlspecialchars($item['product_name']); ?></h5>
                                    <p>Qty: <?php echo $item['quantity']; ?> × <?php echo formatPrice($item['final_price']); ?></p>
                                </div>
                                <div style="margin-left: auto; font-weight: 600; font-size: 0.9rem;"><?php echo formatPrice($item['total']); ?></div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="secure-badge">
                        <i class="fas fa-shield-alt"></i>
                        <span>Secure SSL Encrypted Checkout</span>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script>
    let currentStep = 0;
    
    function goToStep(step) {
        // Validation before moving forward
        if (step > currentStep) {
            const currentInputs = document.querySelectorAll(`#section-${currentStep} [required]`);
            for (let input of currentInputs) {
                if (!input.value.trim()) {
                    input.style.borderColor = '#ef4444';
                    input.focus();
                    return;
                }
                input.style.borderColor = '#e2e8f0';
            }
        }

        // Hide all sections
        document.querySelectorAll('.form-section').forEach(s => s.classList.remove('active'));
        // Show target section
        document.getElementById(`section-${step}`).classList.add('active');
        
        // Update indicators
        document.querySelectorAll('.step').forEach((s, idx) => {
            s.classList.remove('active', 'completed');
            if (idx < step) s.classList.add('completed');
            if (idx === step) s.classList.add('active');
        });
        
        currentStep = step;
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
    
    function selectDelivery(method) {
        document.querySelectorAll('#section-1 .payment-option').forEach(opt => {
            opt.classList.remove('selected');
        });
        event.currentTarget.classList.add('selected');
    }
    
    function selectPayment(method) {
        document.getElementById('payment_method').value = method;
        
        document.querySelectorAll('#section-2 .payment-option').forEach(opt => {
            opt.classList.remove('selected');
        });
        document.getElementById(`opt-${method}`).classList.add('selected');
        
        // Hide all payment details
        document.getElementById('payment-details-cod').style.display = 'none';
        document.getElementById('payment-details-upi').style.display = 'none';
        document.getElementById('payment-details-card').style.display = 'none';
        
        // Show selected
        document.getElementById(`payment-details-${method}`).style.display = 'block';
    }
    </script>

    <?php include 'includes/footer.php'; ?>
</body>
</html>