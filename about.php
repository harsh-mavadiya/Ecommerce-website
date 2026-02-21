<?php
require_once 'config/database.php';
require_once 'includes/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>About Us - ShopSphere</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
<?php include 'includes/header.php'; ?>

<main class="container" style="padding: 4rem 0;">
    <div class="section-title">
        <h2>About Us</h2>
        <p>Learn more about our story and mission.</p>
    </div>

    <div class="content-container" style="background: #fff; padding: 2rem; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
        <p>Welcome to ShopSphere, your number one source for all things electronically. We're dedicated to giving you the best of products, with a focus on dependability, customer service, and uniqueness.</p>
        <p>Founded in 2024, ShopSphere has come a long way from its beginnings. When we first started out, our passion for eco-friendly products drove us to do intense research, and gave us the impetus to turn hard work and inspiration into to a booming online store.</p>
        <p>We hope you enjoy our products as much as we enjoy offering them to you. If you have any questions or comments, please don't hesitate to contact us.</p>
        <p>Sincerely,<br>The ShopSphere Team</p>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
</body>
</html>
