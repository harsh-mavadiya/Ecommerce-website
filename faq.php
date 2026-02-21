<?php
require_once 'config/database.php';
require_once 'includes/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>FAQ - ShopSphere</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .accordion {
            background-color: #eee;
            color: #444;
            cursor: pointer;
            padding: 18px;
            width: 100%;
            border: none;
            text-align: left;
            outline: none;
            font-size: 15px;
            transition: 0.4s;
            margin-bottom: 5px;
            border-radius: 5px;
        }

        .active, .accordion:hover {
            background-color: #ccc; 
        }

        .panel {
            padding: 0 18px;
            display: none;
            background-color: white;
            overflow: hidden;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
<?php include 'includes/header.php'; ?>

<main class="container" style="padding: 4rem 0;">
    <div class="section-title">
        <h2>Frequently Asked Questions</h2>
        <p>Find answers to common questions.</p>
    </div>
    
    <div class="content-container" style="max-width: 800px; margin: 0 auto;">
        <button class="accordion">What is your return policy?</button>
        <div class="panel">
          <p>We accept returns within 30 days of purchase. Please visit our Return Policy page for more details.</p>
        </div>

        <button class="accordion">How long does shipping take?</button>
        <div class="panel">
          <p>Shipping typically takes 3-5 business days for standard delivery, and 1-2 business days for express delivery.</p>
        </div>

        <button class="accordion">Do you ship internationally?</button>
        <div class="panel">
          <p>Yes, we ship to most countries worldwide. Shipping costs will apply, and will be added at checkout.</p>
        </div>
        
        <script>
        var acc = document.getElementsByClassName("accordion");
        var i;

        for (i = 0; i < acc.length; i++) {
          acc[i].addEventListener("click", function() {
            this.classList.toggle("active");
            var panel = this.nextElementSibling;
            if (panel.style.display === "block") {
              panel.style.display = "none";
            } else {
              panel.style.display = "block";
            }
          });
        }
        </script>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
</body>
</html>
