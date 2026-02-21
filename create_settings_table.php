<?php
require_once 'config/database.php';

$sql = "CREATE TABLE IF NOT EXISTS settings (
    setting_key VARCHAR(100) PRIMARY KEY,
    setting_value TEXT NOT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if (mysqli_query($conn, $sql)) {
    echo "Settings table created successfully.\n";
    
    // Insert default settings if they do not exist
    $defaults = [
        'website_name' => 'ShopSphere',
        'contact_email' => 'admin@shopsphere.com',
        'contact_phone' => '+1234567890',
        'contact_address' => '123 E-commerce St, Web City',
        'facebook_link' => 'https://facebook.com',
        'twitter_link' => 'https://twitter.com',
        'instagram_link' => 'https://instagram.com',
        'smtp_host' => 'smtp.example.com',
        'smtp_port' => '587',
        'smtp_user' => 'user@example.com',
        'smtp_pass' => '',
        'logo_path' => 'assets/images/logo.png',
        'currency' => 'INR (₹)'
    ];
    
    foreach ($defaults as $key => $value) {
        $keyEscaped = mysqli_real_escape_string($conn, $key);
        $valueEscaped = mysqli_real_escape_string($conn, $value);
        $insert = "INSERT IGNORE INTO settings (setting_key, setting_value) VALUES ('$keyEscaped', '$valueEscaped')";
        mysqli_query($conn, $insert);
    }
    echo "Default settings inserted.\n";
} else {
    echo "Error creating table: " . mysqli_error($conn) . "\n";
}
?>
