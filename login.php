<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

if (isset($_SESSION['user_id'])) {
    redirect('index.php');
}

$error = '';

if (isset($_POST['login'])) {
    $email = sanitize($_POST['email']);
    $password = trim($_POST['password']);
    
    // Query to find user by email
    $query = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $query);
    
    if ($result && mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        
        if ($user['status'] == 0) {
            $error = 'Your account has been blocked. Please contact support.';
        } elseif (password_verify($password, $user['password'])) {
            if ($user['role'] == 'admin' || $user['role'] == 'super_admin') {
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_id'] = $user['user_id'];
                $_SESSION['admin_username'] = $user['username'];
                $_SESSION['admin_role'] = $user['role'];
                $_SESSION['success'] = 'Welcome back to the command center, ' . $user['username'] . '!';
                redirect('admin/dashboard.php');
            } else {
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['user_role'] = $user['role'];
                $_SESSION['success'] = 'Welcome back, ' . $user['username'] . '!';
                redirect('index.php');
            }
        } else {
            $error = 'Invalid email or password';
        }
    } else {
        $error = 'Invalid email or password';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - ShopSphere</title>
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

        .login-page-wrapper {
            display: grid;
            grid-template-columns: 1.1fr 1fr;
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
            background: url('https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?q=80&w=2070&auto=format&fit=crop') center/cover;
            opacity: 0.3;
            z-index: 0;
        }

        .branding-side::after {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: linear-gradient(to bottom, rgba(15, 23, 42, 0.4), var(--dark-navy));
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

        .feature-list {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 15px;
            font-weight: 600;
        }

        .feature-item i {
            width: 40px;
            height: 40px;
            background: rgba(59, 130, 246, 0.1);
            border: 1px solid rgba(59, 130, 246, 0.2);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-blue);
        }

        /* Form Side */
        .form-side {
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px;
            position: relative;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
        }

        .form-header {
            margin-bottom: 40px;
        }

        .form-header h2 {
            font-size: 32px;
            font-weight: 800;
            color: var(--dark-navy);
            margin-bottom: 10px;
            letter-spacing: -0.02em;
        }

        .form-header p {
            color: #64748b;
            font-weight: 500;
        }

        .form-group {
            margin-bottom: 25px;
            position: relative;
        }

        .form-group label {
            display: block;
            font-size: 14px;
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
            padding: 16px 20px 16px 50px;
            background: #f1f5f9;
            border: 2px solid transparent;
            border-radius: 16px;
            font-family: inherit;
            font-size: 16px;
            font-weight: 500;
            color: var(--dark-navy);
            transition: all 0.3s;
            outline: none;
        }

        .form-control:focus {
            background: white;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 5px rgba(59, 130, 246, 0.1);
        }

        .form-control:focus + i {
            color: var(--primary-blue);
        }

        .forgot-pass {
            display: block;
            text-align: right;
            font-size: 14px;
            font-weight: 700;
            color: var(--primary-blue);
            text-decoration: none;
            margin-top: -15px;
            margin-bottom: 30px;
        }

        .btn-login {
            width: 100%;
            padding: 18px;
            background: var(--dark-navy);
            color: white;
            border: none;
            border-radius: 18px;
            font-size: 16px;
            font-weight: 800;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
        }

        .btn-login:hover {
            background: var(--primary-blue);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px -5px rgba(59, 130, 246, 0.4);
        }

        .btn-login i {
            transition: transform 0.3s;
        }

        .btn-login:hover i {
            transform: translateX(5px);
        }

        .register-link {
            text-align: center;
            margin-top: 40px;
            font-size: 15px;
            color: #64748b;
            font-weight: 500;
        }

        .register-link a {
            color: var(--primary-blue);
            text-decoration: none;
            font-weight: 700;
        }

        .error-toast {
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
            animation: shake 0.5s cubic-bezier(.36,.07,.19,.97) both;
        }

        @keyframes shake {
            10%, 90% { transform: translate3d(-1px, 0, 0); }
            20%, 80% { transform: translate3d(2px, 0, 0); }
            30%, 50%, 70% { transform: translate3d(-4px, 0, 0); }
            40%, 60% { transform: translate3d(4px, 0, 0); }
        }

        @media (max-width: 1024px) {
            .branding-side { display: none; }
            .login-page-wrapper { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="login-page-wrapper">
        <div class="branding-side">
            <div class="branding-content">
                <span class="brand-logo">ShopSphere</span>
                <h1>Intelligence Meets Style.</h1>
                <p>Access your curated universe of premium products, exclusive rewards, and personalized shopping experiences.</p>
                
                <div class="feature-list">
                    <div class="feature-item">
                        <i class="fas fa-microchip"></i>
                        <span>Smart Recommendations</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-shield-alt"></i>
                        <span>End-to-End Secure Shopping</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-truck-fast"></i>
                        <span>Priority Global Shipping</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="form-side">
            <div class="login-card">
                <div class="form-header">
                    <h2>Welcome back</h2>
                    <p>Enter your credentials to access your account</p>
                </div>

                <?php if (!empty($error)): ?>
                    <div class="error-toast">
                        <i class="fas fa-exclamation-circle"></i>
                        <span><?php echo $error; ?></span>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="form-group">
                        <label>Email Address</label>
                        <div class="input-icon-wrapper">
                            <input type="email" name="email" class="form-control" placeholder="name@company.com" required>
                            <i class="fas fa-envelope"></i>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <div class="input-icon-wrapper">
                            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                            <i class="fas fa-lock"></i>
                        </div>
                    </div>

                    <a href="#" class="forgot-pass">Forgot password?</a>

                    <button type="submit" name="login" class="btn-login">
                        <span>Sign In</span>
                        <i class="fas fa-arrow-right"></i>
                    </button>

                    <div class="register-link">
                        Don't have an account? <a href="register.php">Create Account</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>