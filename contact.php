<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

$message_sent = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $message = sanitize($_POST['message']);

    $sql = "INSERT INTO messages (name, email, message) VALUES ('$name', '$email', '$message')";
    
    if(mysqli_query($conn, $sql)) {
        $message_sent = true;
    }
}

$site_address = getSetting('site_address') ?? '123 E-commerce Street, Digital City, India';
$site_phone = getSetting('site_phone') ?? '+91 98765 43210';
$site_email = getSetting('site_email') ?? 'support@shopsphere.com';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - ShopSphere</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #3b82f6;
            --dark-navy: #1e293b;
            --soft-bg: #f8fafc;
            --card-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            --premium-gradient: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--soft-bg);
            color: var(--dark-navy);
            line-height: 1.6;
        }

        /* Hero Section */
        .contact-hero {
            background: var(--premium-gradient);
            padding: 100px 20px;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .contact-hero::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: url('https://www.transparenttextures.com/patterns/cubes.png');
            opacity: 0.1;
        }

        .hero-content {
            position: relative;
            z-index: 1;
            max-width: 800px;
            margin: 0 auto;
        }

        .hero-content h1 {
            font-size: 56px;
            font-weight: 800;
            margin-bottom: 20px;
            letter-spacing: -0.02em;
        }

        .hero-content p {
            font-size: 20px;
            font-weight: 500;
            opacity: 0.95;
        }

        /* Contact Section */
        .contact-section {
            max-width: 1200px;
            margin: -60px auto 100px;
            padding: 0 20px;
            position: relative;
            z-index: 2;
        }

        .contact-wrapper {
            display: grid;
            grid-template-columns: 1fr 1.5fr;
            gap: 40px;
        }

        /* Contact Info Cards */
        .contact-info-column {
            display: flex;
            flex-direction: column;
            gap: 25px;
        }

        .info-card {
            background: white;
            padding: 35px;
            border-radius: 24px;
            box-shadow: var(--card-shadow);
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
            display: flex;
            align-items: flex-start;
            gap: 25px;
        }

        .info-card:hover {
            transform: translateY(-5px);
            border-color: var(--primary-blue);
        }

        .icon-box {
            width: 60px;
            height: 60px;
            background: #eff6ff;
            color: var(--primary-blue);
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            flex-shrink: 0;
        }

        .info-content h3 {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 8px;
            color: var(--dark-navy);
        }

        .info-content p {
            color: #64748b;
            font-size: 16px;
            margin: 0;
        }

        /* Contact Form */
        .contact-form-card {
            background: white;
            padding: 50px;
            border-radius: 32px;
            box-shadow: var(--card-shadow);
            border: 1px solid #e2e8f0;
        }

        .contact-form-card h2 {
            font-size: 28px;
            font-weight: 800;
            margin-bottom: 35px;
            color: var(--dark-navy);
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 0;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 700;
            color: #64748b;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .form-control {
            width: 100%;
            padding: 16px 20px;
            background: #f8fafc;
            border: 2px solid #f1f5f9;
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
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
        }

        .form-control::placeholder {
            color: #94a3b8;
        }

        textarea.form-control {
            resize: none;
            height: 160px;
        }

        .btn-submit {
            background: var(--dark-navy);
            color: white;
            padding: 18px 40px;
            border-radius: 18px;
            font-size: 16px;
            font-weight: 800;
            border: none;
            cursor: pointer;
            width: 100%;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-top: 30px;
        }

        .btn-submit:hover {
            background: var(--primary-blue);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px -5px rgba(59, 130, 246, 0.4);
        }

        .success-banner {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #15803d;
            padding: 20px;
            border-radius: 16px;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 15px;
            font-weight: 600;
        }

        .success-banner i {
            font-size: 24px;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .contact-wrapper {
                grid-template-columns: 1fr;
            }
            .contact-info-column {
                order: 2;
            }
            .contact-form-card {
                order: 1;
            }
        }

        @media (max-width: 768px) {
            .contact-hero { padding: 80px 20px; }
            .hero-content h1 { font-size: 40px; }
            .contact-form-card { padding: 30px; }
            .form-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <section class="contact-hero">
        <div class="hero-content">
            <h1>Get In Touch</h1>
            <p>Have a question or just want to say hello? Our team is here to help you 24/7.</p>
        </div>
    </section>

    <div class="contact-section">
        <div class="contact-wrapper">
            <!-- Contact Info -->
            <div class="contact-info-column">
                <div class="info-card">
                    <div class="icon-box">
                        <i class="fas fa-location-dot"></i>
                    </div>
                    <div class="info-content">
                        <h3>Our Headquarters</h3>
                        <p><?php echo htmlspecialchars($site_address); ?></p>
                    </div>
                </div>

                <div class="info-card">
                    <div class="icon-box">
                        <i class="fas fa-phone-volume"></i>
                    </div>
                    <div class="info-content">
                        <h3>Phone Support</h3>
                        <p><?php echo htmlspecialchars($site_phone); ?></p>
                    </div>
                </div>

                <div class="info-card">
                    <div class="icon-box">
                        <i class="fas fa-envelope-open-text"></i>
                    </div>
                    <div class="info-content">
                        <h3>Email Inquiry</h3>
                        <p><?php echo htmlspecialchars($site_email); ?></p>
                    </div>
                </div>

                <div class="info-card" style="background: var(--dark-navy); color: white; border: none;">
                    <div class="info-content" style="text-align: center; width: 100%;">
                        <h3 style="color: white; margin-bottom: 15px;">Follow Our Journey</h3>
                        <div style="display: flex; justify-content: center; gap: 15px;">
                            <a href="#" style="color: white; font-size: 20px;"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" style="color: white; font-size: 20px;"><i class="fab fa-twitter"></i></a>
                            <a href="#" style="color: white; font-size: 20px;"><i class="fab fa-instagram"></i></a>
                            <a href="#" style="color: white; font-size: 20px;"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="contact-form-card">
                <h2>Send us a Message</h2>
                
                <?php if($message_sent): ?>
                    <div class="success-banner">
                        <i class="fas fa-check-circle"></i>
                        <span>Your message has been received! Our team will contact you within 24 hours.</span>
                    </div>
                <?php endif; ?>

                <form method="POST" action="contact.php">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Your Name</label>
                            <input type="text" name="name" class="form-control" placeholder="John Doe" required>
                        </div>
                        <div class="form-group">
                            <label>Email Address</label>
                            <input type="email" name="email" class="form-control" placeholder="john@example.com" required>
                        </div>
                    </div>

                    <div class="form-group" style="margin-top: 25px;">
                        <label>What's on your mind?</label>
                        <textarea name="message" class="form-control" placeholder="Tell us how we can help you..." required></textarea>
                    </div>

                    <button type="submit" class="btn-submit">
                        <span>Send Message</span>
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
    <script src="assets/js/main.js"></script>
</body>
</html>
