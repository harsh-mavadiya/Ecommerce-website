<?php
require_once 'config/database.php';
require_once 'includes/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>24/7 Support - ShopSphere</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
<?php include 'includes/header.php'; ?>

<main class="container" style="padding: 4rem 0;">
    <div class="section-title">
        <h2>Customer Support</h2>
        <p>We're here to help you around the clock.</p>
    </div>
    
    <div class="content-container" style="background: #fff; padding: 3rem; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); max-width: 800px; margin: 0 auto;">
        <div style="text-align: center; margin-bottom: 2rem;">
            <i class="fas fa-headset" style="font-size: 4rem; color: #e67e22;"></i>
            <h3>Need Assistance?</h3>
            <p>Our support team is available 24 hours a day, 7 days a week.</p>
        </div>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
            <div style="padding: 1.5rem; border: 1px solid #ddd; border-radius: 8px; text-align: center;">
                <i class="fas fa-envelope" style="font-size: 2rem; color: #3498db; margin-bottom: 1rem;"></i>
                <h4>Email Support</h4>
                <p>Send us an email anytime and we'll get back to you within 24 hours.</p>
                <a href="mailto:support@shopsphere.com" style="color: #e67e22; font-weight: bold;">support@shopsphere.com</a>
            </div>
            
            <div style="padding: 1.5rem; border: 1px solid #ddd; border-radius: 8px; text-align: center;">
                <i class="fas fa-phone-alt" style="font-size: 2rem; color: #2ecc71; margin-bottom: 1rem;"></i>
                <h4>Phone Support</h4>
                <p>Call our dedicated support line for immediate assistance.</p>
                <a href="tel:+1234567890" style="color: #e67e22; font-weight: bold;">+1 234 567 890</a>
            </div>
        </div>
        
        <div style="margin-top: 3rem; text-align: center;">
            <p>Or visit our <a href="contact.php" style="color: #e67e22;">Contact Page</a> to send a message directly.</p>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
</body>
</html>
