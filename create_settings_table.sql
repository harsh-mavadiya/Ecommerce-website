CREATE TABLE IF NOT EXISTS settings (
    setting_key VARCHAR(100) PRIMARY KEY,
    setting_value TEXT NOT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT IGNORE INTO settings (setting_key, setting_value) VALUES 
('website_name', 'ShopSphere'),
('contact_email', 'admin@shopsphere.com'),
('contact_phone', '+1234567890'),
('contact_address', '123 E-commerce St, Web City'),
('facebook_link', 'https://facebook.com'),
('twitter_link', 'https://twitter.com'),
('instagram_link', 'https://instagram.com'),
('smtp_host', 'smtp.example.com'),
('smtp_port', '587'),
('smtp_user', 'user@example.com'),
('smtp_pass', ''),
('logo_path', 'assets/images/logo.png'),
('currency', 'INR (₹)');
