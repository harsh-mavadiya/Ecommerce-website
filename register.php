<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

if(isset($_SESSION['user_id'])) {
    redirect('index.php');
}

$error_msg = '';

if(isset($_POST['register'])) {
    $username = sanitize($_POST['username']);
    $email = sanitize($_POST['email']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    $full_name = sanitize($_POST['full_name']);
    $phone = sanitize($_POST['phone']);
    
    // Validation
    $errors = [];
    
    if($password != $confirm_password) {
        $errors[] = "Passwords do not match";
    }
    
    if(strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters";
    }
    
    // Check if email exists
    $check_email = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email'");
    if(mysqli_num_rows($check_email) > 0) {
        $errors[] = "Email already registered";
    }
    
    // Check if username exists
    $check_username = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    if(mysqli_num_rows($check_username) > 0) {
        $errors[] = "Username already taken";
    }
    
    if(empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $query = "INSERT INTO users (username, email, password, full_name, phone, role) 
                  VALUES ('$username', '$email', '$hashed_password', '$full_name', '$phone', 'customer')";
        
        if(mysqli_query($conn, $query)) {
            $_SESSION['success'] = 'Account created successfully! Welcome to ShopSphere.';
            redirect('login.php');
        } else {
            $error_msg = 'Registration failed. Please try again.';
        }
    } else {
        $error_msg = implode('. ', $errors);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account - ShopSphere</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #3b82f6;
            --dark-navy: #0f172a;
            --soft-bg: #f8fafc;
            --card-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            --premium-gradient: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
        }

        body, html {
            height: 100%;
            margin: 0;
            font-family: 'Outfit', sans-serif;
            background-color: var(--soft-bg);
            overflow: hidden;
        }

        .register-page-wrapper {
            display: grid;
            grid-template-columns: 0.9fr 1.1fr;
            height: 100vh;
        }

        /* Branding Side */
        .branding-side {
            background: var(--dark-navy);
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            color: white;
            padding: 60px;
        }

        .branding-side::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: url('https://images.unsplash.com/photo-1441986300917-64674bd600d8?q=80&w=2070&auto=format&fit=crop') center/cover;
            opacity: 0.2;
            z-index: 0;
        }

        .branding-side::after {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: linear-gradient(to bottom, rgba(15, 23, 42, 0.6), var(--dark-navy));
            z-index: 1;
        }

        .branding-content {
            position: relative;
            z-index: 2;
            max-width: 500px;
        }

        .brand-logo {
            font-size: 36px;
            font-weight: 800;
            margin-bottom: 30px;
            display: inline-block;
            background: var(--premium-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .branding-content h1 {
            font-size: 48px;
            line-height: 1.1;
            margin-bottom: 25px;
            font-weight: 800;
        }

        .branding-content p {
            font-size: 18px;
            color: #94a3b8;
            margin-bottom: 40px;
        }

        .step-list {
            display: flex;
            flex-direction: column;
            gap: 25px;
        }

        .step-item {
            display: flex;
            align-items: flex-start;
            gap: 20px;
        }

        .step-number {
            width: 32px;
            height: 32px;
            background: rgba(59, 130, 246, 0.2);
            border: 1px solid var(--primary-blue);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-blue);
            font-weight: 800;
            font-size: 14px;
            flex-shrink: 0;
        }

        .step-text h4 {
            font-weight: 700;
            margin-bottom: 5px;
            font-size: 16px;
        }

        .step-text p {
            font-size: 14px;
            color: #94a3b8;
            margin: 0;
        }

        /* Form Side */
        .form-side {
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 60px;
            position: relative;
            overflow-y: auto;
        }

        .register-card {
            width: 100%;
            max-width: 550px;
            padding: 40px 0;
        }

        .form-header {
            margin-bottom: 35px;
        }

        .form-header h2 {
            font-size: 32px;
            font-weight: 800;
            color: var(--dark-navy);
            margin-bottom: 8px;
            letter-spacing: -0.02em;
        }

        .form-header p {
            color: #64748b;
            font-weight: 500;
        }

        /* Layout for rows */
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 20px;
            position: relative;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #64748b;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .input-icon-wrapper {
            position: relative;
        }

        .input-icon-wrapper i {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            transition: color 0.3s;
        }

        .form-control {
            width: 100%;
            padding: 14px 20px 14px 48px;
            background: #f1f5f9;
            border: 2px solid transparent;
            border-radius: 14px;
            font-family: inherit;
            font-size: 15px;
            font-weight: 500;
            color: var(--dark-navy);
            transition: all 0.3s;
            outline: none;
        }

        .form-control:focus {
            background: white;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
        }

        .form-control:focus + i {
            color: var(--primary-blue);
        }

        .btn-register {
            width: 100%;
            padding: 16px;
            background: var(--dark-navy);
            color: white;
            border: none;
            border-radius: 16px;
            font-size: 16px;
            font-weight: 800;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-top: 20px;
        }

        .btn-register:hover {
            background: var(--primary-blue);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px -5px rgba(59, 130, 246, 0.4);
        }

        .login-link {
            text-align: center;
            margin-top: 30px;
            font-size: 15px;
            color: #64748b;
            font-weight: 500;
        }

        .login-link a {
            color: var(--primary-blue);
            text-decoration: none;
            font-weight: 700;
        }

        .alert-error {
            background: #fef2f2;
            border: 1px solid #fee2e2;
            color: #dc2626;
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 600;
            font-size: 14px;
        }

        @media (max-width: 1024px) {
            .branding-side { display: none; }
            .register-page-wrapper { grid-template-columns: 1fr; }
            .form-side { padding: 40px 20px; }
            .form-row { grid-template-columns: 1fr; gap: 0; }
        }
    </style>
</head>
<body>
    <div class="register-page-wrapper">
        <div class="branding-side">
            <div class="branding-content">
                <span class="brand-logo">ShopSphere</span>
                <h1>Join the Elite ShopSphere Community.</h1>
                <p>Create your account and unlock a world of bespoke shopping, tier-based rewards, and instant checkout.</p>
                
                <div class="step-list">
                    <div class="step-item">
                        <div class="step-number">1</div>
                        <div class="step-text">
                            <h4>Personal Details</h4>
                            <p>Tell us a bit about yourself to curate your feed.</p>
                        </div>
                    </div>
                    <div class="step-item">
                        <div class="step-number">2</div>
                        <div class="step-text">
                            <h4>Verify Account</h4>
                            <p>Secure your identity with our encrypted system.</p>
                        </div>
                    </div>
                    <div class="step-item">
                        <div class="step-number">3</div>
                        <div class="step-text">
                            <h4>Start Shopping</h4>
                            <p>Enjoy global access to premium collections.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="form-side">
            <div class="register-card">
                <div class="form-header">
                    <h2>Create Account</h2>
                    <p>Experience the future of intelligent commerce</p>
                </div>

                <?php if (!empty($error_msg)): ?>
                    <div class="alert-error">
                        <i class="fas fa-exclamation-circle"></i>
                        <span><?php echo $error_msg; ?></span>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Full Name</label>
                            <div class="input-icon-wrapper">
                                <input type="text" name="full_name" class="form-control" placeholder="John Doe" required>
                                <i class="fas fa-user"></i>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Username</label>
                            <div class="input-icon-wrapper">
                                <input type="text" name="username" class="form-control" placeholder="johndoe88" required>
                                <i class="fas fa-at"></i>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Email Address</label>
                        <div class="input-icon-wrapper">
                            <input type="email" name="email" class="form-control" placeholder="john@company.com" required>
                            <i class="fas fa-envelope"></i>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Phone Number</label>
                        <div class="input-icon-wrapper">
                            <input type="tel" name="phone" class="form-control" placeholder="+91 98765 43210" required>
                            <i class="fas fa-phone"></i>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Password</label>
                            <div class="input-icon-wrapper">
                                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                                <i class="fas fa-lock"></i>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Confirm Password</label>
                            <div class="input-icon-wrapper">
                                <input type="password" name="confirm_password" class="form-control" placeholder="••••••••" required>
                                <i class="fas fa-shield-check"></i>
                            </div>
                        </div>
                    </div>

                    <div class="form-group terms" style="display: flex; align-items: center; gap: 10px; margin-top: 10px;">
                        <input type="checkbox" id="terms" required style="width: 18px; height: 18px; cursor: pointer;">
                        <label for="terms" style="margin: 0; text-transform: none; font-weight: 500; font-size: 14px;"> I agree to the <a href="#" style="color: var(--primary-blue); font-weight: 700;">Terms</a> and <a href="#" style="color: var(--primary-blue); font-weight: 700;">Privacy Policy</a></label>
                    </div>

                    <button type="submit" name="register" class="btn-register">
                        <span>Create Account</span>
                        <i class="fas fa-user-plus"></i>
                    </button>

                    <div class="login-link">
                        Already have an account? <a href="login.php">Sign In</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>