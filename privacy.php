<?php
require_once 'config/database.php';
require_once 'includes/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Privacy Policy - ShopSphere</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
<?php include 'includes/header.php'; ?>

<main class="container" style="padding: 4rem 0;">
    <div class="section-title">
        <h2>Privacy Policy</h2>
        <p>How we handle your personal information.</p>
    </div>
    
    <div class="content-container" style="background: #fff; padding: 2rem; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
        <h3>1. Information We Collect</h3>
        <p>We collect information to provide better services to all our users. We need to collect certain personal information directly from you, such as your name, email address, physical address, phone number, and payment information.</p>
        
        <h3>2. How We Use Your Information</h3>
        <p>We use the information we collect from all of our services to provide, maintain, protect and improve them, to develop new ones, and to protect ShopSphere and our users.</p>
        
        <h3>3. Sharing Your Information</h3>
        <p>We do not share your personal information with companies, organizations and individuals outside of ShopSphere unless one of the following circumstances applies.</p>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
</body>
</html>
