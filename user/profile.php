<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isLoggedIn()) {
    redirect('../login.php');
}

$user = getUserById($_SESSION['user_id']);
$message = '';
$error = '';

if (isset($_POST['update_profile'])) {
    $full_name = sanitize($_POST['full_name']);
    $phone = sanitize($_POST['phone']);
    $address = sanitize($_POST['address']);
    $city = sanitize($_POST['city']);
    $state = sanitize($_POST['state']);
    $pincode = sanitize($_POST['pincode']);

    $update_query = "UPDATE users SET full_name='$full_name', phone='$phone', address='$address', city='$city', state='$state', pincode='$pincode' WHERE user_id={$_SESSION['user_id']}";
    
    if (mysqli_query($conn, $update_query)) {
        $message = "Profile updated successfully!";
        $user = getUserById($_SESSION['user_id']);
    } else {
        $error = "Error updating profile: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Settings - ShopSphere</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --card-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
        }

        .dashboard-wrapper {
            padding: 60px 0;
            min-height: 85vh;
        }

        .dashboard-row {
            display: flex;
            align-items: stretch;
        }

        .content-card {
            background: white;
            border-radius: 24px;
            box-shadow: var(--card-shadow);
            border: 1px solid #e2e8f0;
            overflow: hidden;
            animation: fadeIn 0.5s ease-out;
            height: 100%;
            display: flex;
            flex-direction: column;
            padding: 40px;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .header-section {
            margin-bottom: 40px;
        }

        .header-section h1 {
            font-size: 28px;
            font-weight: 800;
            color: #1e293b;
            letter-spacing: -0.02em;
            margin: 0;
        }

        .header-section p {
            color: #64748b;
            margin-top: 8px;
            font-size: 16px;
        }

        .modern-form .form-group {
            margin-bottom: 25px;
        }

        .modern-form label {
            display: block;
            font-size: 14px;
            font-weight: 700;
            color: #475569;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .modern-form .form-control {
            width: 100%;
            padding: 14px 18px;
            border-radius: 12px;
            border: 1.5px solid #e2e8f0;
            background: #f8fafc;
            color: #1e293b;
            font-size: 15px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .modern-form .form-control:focus {
            outline: none;
            border-color: #3b82f6;
            background: white;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
        }

        .modern-form .form-control:disabled {
            background: #f1f5f9;
            color: #94a3b8;
            cursor: not-allowed;
        }

        .btn-update {
            background: #1e293b;
            color: white;
            padding: 16px 32px;
            border-radius: 14px;
            font-weight: 700;
            font-size: 16px;
            border: none;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-top: 10px;
        }

        .btn-update:hover {
            background: #0f172a;
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        .alert-modern {
            padding: 16px 20px;
            border-radius: 12px;
            margin-bottom: 30px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .alert-success { background: #f0fdf4; color: #15803d; border: 1px solid #dcfce7; }
        .alert-danger { background: #fef2f2; color: #b91c1c; border: 1px solid #fee2e2; }

        /* Sidebar Styling match */
        .user-sidebar {
            border-radius: 20px !important;
            border: 1px solid #e2e8f0 !important;
            box-shadow: var(--card-shadow) !important;
            overflow: hidden;
            background: white;
        }

        .user-sidebar .nav-link {
            padding: 15px 25px !important;
            font-weight: 600;
            color: #64748b;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-sidebar .nav-link:hover {
            background: #f8fafc;
            color: #3b82f6;
            padding-left: 30px !important;
        }

        .user-sidebar .nav-link.active {
            background: #f0f9ff !important;
            color: #0369a1 !important;
            border-left: 4px solid #0369a1;
        }

        .user-sidebar .nav-link.text-danger:hover {
            color: #3b82f6 !important;
            background: #fef2f2;
        }

        .row-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        @media (max-width: 768px) {
            .content-card { padding: 30px 20px; border-radius: 0; }
            .row-grid { grid-template-columns: 1fr; }
            .btn-update { width: 100%; justify-content: center; }
        }
    </style>
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <div class="container dashboard-wrapper">
        <div class="row gx-lg-5 dashboard-row">
            <div class="col-lg-3">
                <div style="height: 100%;">
                    <?php include 'includes/sidebar.php'; ?>
                </div>
            </div>
            <div class="col-lg-9 mt-4 mt-lg-0">
                <div class="content-card">
                    <div class="header-section">
                        <h1>Profile Settings</h1>
                        <p>Manage your account information and preferences.</p>
                    </div>
                    
                    <?php if($message): ?>
                        <div class="alert-modern alert-success">
                            <i class="fas fa-check-circle"></i>
                            <?php echo $message; ?>
                        </div>
                    <?php endif; ?>

                    <?php if($error): ?>
                        <div class="alert-modern alert-danger">
                            <i class="fas fa-exclamation-circle"></i>
                            <?php echo $error; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="" class="modern-form">
                        <div class="form-group">
                            <label>Full Name</label>
                            <input type="text" name="full_name" class="form-control" value="<?php echo htmlspecialchars($user['full_name']); ?>" placeholder="Enter your full name" required>
                        </div>

                        <div class="form-group">
                            <label>Email Address</label>
                            <input type="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
                            <small style="color: #94a3b8; margin-top: 5px; display: block;">Email address cannot be changed</small>
                        </div>

                        <div class="form-group">
                            <label>Phone Number</label>
                            <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone']); ?>" placeholder="Enter your phone number">
                        </div>

                        <div class="form-group">
                            <label>Complete Address</label>
                            <textarea name="address" class="form-control" rows="3" placeholder="Enter your full address"><?php echo htmlspecialchars($user['address']); ?></textarea>
                        </div>

                        <div class="row-grid">
                            <div class="form-group">
                                <label>City</label>
                                <input type="text" name="city" class="form-control" value="<?php echo htmlspecialchars($user['city']); ?>" placeholder="City">
                            </div>
                            <div class="form-group">
                                <label>State</label>
                                <input type="text" name="state" class="form-control" value="<?php echo htmlspecialchars($user['state']); ?>" placeholder="State">
                            </div>
                            <div class="form-group">
                                <label>Pincode</label>
                                <input type="text" name="pincode" class="form-control" value="<?php echo htmlspecialchars($user['pincode']); ?>" placeholder="Pincode">
                            </div>
                        </div>

                        <div style="margin-top: 20px;">
                            <button type="submit" name="update_profile" class="btn-update">
                                <i class="fas fa-save"></i>
                                Update Profile Settings
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>
