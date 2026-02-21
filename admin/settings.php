<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isAdmin()) {
    redirect('admin/login.php');
}

// Restrict access: Sub Admins cannot access settings
if (hasRole('sub_admin')) {
    $_SESSION['error'] = "Access Denied. Sub Admins cannot modify website settings.";
    redirect('admin/dashboard.php');
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_settings'])) {
    $text_settings = [
        'website_name', 'contact_email', 'contact_phone', 'contact_address',
        'facebook_link', 'twitter_link', 'instagram_link',
        'smtp_host', 'smtp_port', 'smtp_user', 'currency'
    ];

    foreach ($text_settings as $key) {
        if (isset($_POST[$key])) {
            updateSetting($key, $_POST[$key]);
        }
    }

    if (!empty($_POST['smtp_pass'])) {
        updateSetting('smtp_pass', $_POST['smtp_pass']);
    }

    // Handle Logo Upload
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'svg', 'gif', 'webp'];
        $filename = $_FILES['logo']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            // Ensure assets/images directory exists
            if (!is_dir('../assets/images')) {
                mkdir('../assets/images', 0777, true);
            }
            $new_filename = 'logo_' . time() . '.' . $ext;
            $dest = '../assets/images/' . $new_filename;
            
            if (move_uploaded_file($_FILES['logo']['tmp_name'], $dest)) {
                updateSetting('logo_path', 'assets/images/' . $new_filename);
            } else {
                $_SESSION['error'] = "Failed to upload logo.";
            }
        } else {
            $_SESSION['error'] = "Invalid image type for logo.";
        }
    }
    
    if (!isset($_SESSION['error'])) {
        $_SESSION['success'] = "Settings updated successfully!";
    }
    
    // Refresh page to load new settings
    redirect('admin/settings.php');
}

// Get current setting values
$settings = [
    'website_name' => getSetting('website_name'),
    'contact_email' => getSetting('contact_email'),
    'contact_phone' => getSetting('contact_phone'),
    'contact_address' => getSetting('contact_address'),
    'facebook_link' => getSetting('facebook_link'),
    'twitter_link' => getSetting('twitter_link'),
    'instagram_link' => getSetting('instagram_link'),
    'smtp_host' => getSetting('smtp_host'),
    'smtp_port' => getSetting('smtp_port'),
    'smtp_user' => getSetting('smtp_user'),
    'currency' => getSetting('currency'),
    'logo_path' => getSetting('logo_path'),
];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Settings - ShopSphere</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/admin-header.php'; ?>
    <div class="admin-container">
        <?php include 'includes/admin-sidebar.php'; ?>
        <main class="admin-content">
            <h1>Website Settings</h1>
            
            <div style="margin-bottom: 20px;">
                <?php flashMessage(); ?>
            </div>

            <div class="card p-4">
                <form action="settings.php" method="POST" enctype="multipart/form-data">
                    <h4 style="margin-bottom: 15px; border-bottom: 1px solid #444; padding-bottom: 10px;">General Settings</h4>
                    <div class="form-group mb-3">
                        <label>Website Name</label>
                        <input type="text" name="website_name" class="form-control" value="<?php echo htmlspecialchars($settings['website_name'] ?? ''); ?>" required>
                    </div>
                    
                    <div class="form-group mb-3">
                        <label>Logo</label>
                        <?php if(!empty($settings['logo_path']) && file_exists('../' . $settings['logo_path'])): ?>
                            <div style="margin-bottom: 10px;">
                                <img src="../<?php echo htmlspecialchars($settings['logo_path']); ?>" alt="Current Logo" style="max-height: 60px; background: #fff; padding: 5px; border-radius: 4px;">
                            </div>
                        <?php endif; ?>
                        <input type="file" name="logo" class="form-control" accept="image/*">
                    </div>

                    <div class="form-group mb-4">
                        <label>Currency</label>
                        <select name="currency" class="form-control">
                            <option value="INR (₹)" <?php echo (($settings['currency'] ?? '') == 'INR (₹)') ? 'selected' : ''; ?>>INR (₹)</option>
                            <option value="USD ($)" <?php echo (($settings['currency'] ?? '') == 'USD ($)') ? 'selected' : ''; ?>>USD ($)</option>
                        </select>
                    </div>

                    <h4 style="margin-top: 30px; margin-bottom: 15px; border-bottom: 1px solid #444; padding-bottom: 10px;">Contact Information</h4>
                    <div class="form-group mb-3">
                        <label>Contact Email</label>
                        <input type="email" name="contact_email" class="form-control" value="<?php echo htmlspecialchars($settings['contact_email'] ?? ''); ?>" required>
                    </div>
                    <div class="form-group mb-3">
                        <label>Contact Phone</label>
                        <input type="text" name="contact_phone" class="form-control" value="<?php echo htmlspecialchars($settings['contact_phone'] ?? ''); ?>">
                    </div>
                    <div class="form-group mb-4">
                        <label>Contact Address</label>
                        <textarea name="contact_address" class="form-control" rows="3"><?php echo htmlspecialchars($settings['contact_address'] ?? ''); ?></textarea>
                    </div>

                    <h4 style="margin-top: 30px; margin-bottom: 15px; border-bottom: 1px solid #444; padding-bottom: 10px;">Social Media Links</h4>
                    <div class="form-group mb-3">
                        <label>Facebook Link</label>
                        <input type="url" name="facebook_link" class="form-control" value="<?php echo htmlspecialchars($settings['facebook_link'] ?? ''); ?>">
                    </div>
                    <div class="form-group mb-3">
                        <label>Twitter Link</label>
                        <input type="url" name="twitter_link" class="form-control" value="<?php echo htmlspecialchars($settings['twitter_link'] ?? ''); ?>">
                    </div>
                    <div class="form-group mb-4">
                        <label>Instagram Link</label>
                        <input type="url" name="instagram_link" class="form-control" value="<?php echo htmlspecialchars($settings['instagram_link'] ?? ''); ?>">
                    </div>

                    <h4 style="margin-top: 30px; margin-bottom: 15px; border-bottom: 1px solid #444; padding-bottom: 10px;">SMTP Email Settings</h4>
                    <div class="form-group mb-3">
                        <label>SMTP Host</label>
                        <input type="text" name="smtp_host" class="form-control" value="<?php echo htmlspecialchars($settings['smtp_host'] ?? ''); ?>">
                    </div>
                    <div class="form-group mb-3">
                        <label>SMTP Port</label>
                        <input type="text" name="smtp_port" class="form-control" value="<?php echo htmlspecialchars($settings['smtp_port'] ?? ''); ?>">
                    </div>
                    <div class="form-group mb-3">
                        <label>SMTP Username</label>
                        <input type="email" name="smtp_user" class="form-control" value="<?php echo htmlspecialchars($settings['smtp_user'] ?? ''); ?>">
                    </div>
                    <div class="form-group mb-4">
                        <label>SMTP Password</label>
                        <input type="password" name="smtp_pass" class="form-control" placeholder="Leave blank to keep existing password">
                    </div>

                    <button type="submit" name="update_settings" class="btn btn-primary" style="margin-top: 10px;">Save Settings</button>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
