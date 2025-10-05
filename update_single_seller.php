<?php
// Security features
echo '<script>
document.addEventListener("contextmenu", function(e) { e.preventDefault(); });
document.addEventListener("copy", function(e) { e.preventDefault(); });
document.addEventListener("paste", function(e) { e.preventDefault(); });
document.addEventListener("cut", function(e) { e.preventDefault(); });
document.addEventListener("dragstart", function(e) { e.preventDefault(); });
document.addEventListener("keydown", function(e) {
    if (e.key === "F12" || 
        (e.ctrlKey && e.shiftKey && (e.key === "I" || e.key === "J")) ||
        (e.ctrlKey && (e.key === "U" || e.key === "S" || e.key === "P")) ||
        ((e.ctrlKey && (e.key === "C" || e.key === "A")) && e.target.tagName !== "INPUT")) {
        e.preventDefault();
    }
});
</script>
<style>
* { user-select: none; }
input, textarea { user-select: text; }
</style>';

require_once 'config/database.php';

$db = new Database();

try {
    echo "<h2>Updating Database for Single Seller Model</h2>";
    
    // Create admin seller account
    echo "<p>Creating admin seller account...</p>";
    
    $admin_seller_data = [
        'email' => 'admin@alibaba-clone.com',
        'password' => password_hash('admin123', PASSWORD_DEFAULT),
        'first_name' => 'Store',
        'last_name' => 'Owner',
        'company_name' => 'Alibaba Clone Store',
        'phone' => '+1-555-0123',
        'country' => 'United States',
        'trade_role' => 'seller',
        'is_verified' => true
    ];
    
    // Check if admin seller already exists
    $existing_admin = $db->fetch("SELECT id FROM users WHERE email = ?", [$admin_seller_data['email']]);
    
    if ($existing_admin) {
        $admin_seller_id = $existing_admin['id'];
        echo "<p>✓ Admin seller account already exists (ID: $admin_seller_id)</p>";
    } else {
        $admin_seller_id = $db->insert('users', $admin_seller_data);
        echo "<p>✓ Created admin seller account (ID: $admin_seller_id)</p>";
    }
    
    // Update all existing products to be owned by admin seller
    echo "<p>Updating product ownership...</p>";
    $products_updated = $db->update('products', 
        ['seller_id' => $admin_seller_id], 
        '1=1' // Update all products
    );
    echo "<p>✓ Updated $products_updated products to be owned by admin seller</p>";
    
    // Update existing seller accounts to be buyers (individual customers)
    echo "<p>Converting other seller accounts to buyers...</p>";
    $sellers_converted = $db->update('users', 
        ['trade_role' => 'buyer'], 
        'id != ?', 
        [$admin_seller_id]
    );
    echo "<p>✓ Converted $sellers_converted user accounts to buyers</p>";
    
    // Add some additional products owned by admin
    echo "<p>Adding additional products...</p>";
    
    $additional_products = [
        [
            'title' => 'Bluetooth Speaker Portable Waterproof',
            'slug' => 'bluetooth-speaker-portable-waterproof',
            'description' => 'High-quality portable Bluetooth speaker with waterproof design, 12-hour battery life, and crystal clear sound. Perfect for outdoor activities.',
            'short_description' => 'Portable waterproof Bluetooth speaker with long battery life.',
            'price' => 45.99,
            'min_order_quantity' => 50,
            'category_id' => 1, // Electronics & Accessories
            'seller_id' => $admin_seller_id,
            'featured' => true
        ],
        [
            'title' => 'Wireless Phone Charger Stand 15W Fast Charging',
            'slug' => 'wireless-phone-charger-stand-15w-fast',
            'description' => 'Fast wireless charging stand with 15W power output, LED indicator, and universal compatibility with Qi-enabled devices.',
            'short_description' => 'Fast wireless charging stand with LED indicator.',
            'price' => 32.99,
            'min_order_quantity' => 100,
            'category_id' => 1, // Electronics & Accessories
            'seller_id' => $admin_seller_id,
            'featured' => false
        ],
        [
            'title' => 'Laptop Backpack Business Travel 15.6 inch',
            'slug' => 'laptop-backpack-business-travel-15-6',
            'description' => 'Professional laptop backpack with multiple compartments, USB charging port, and anti-theft design. Perfect for business travel.',
            'short_description' => 'Professional laptop backpack with USB charging port.',
            'price' => 69.99,
            'min_order_quantity' => 25,
            'category_id' => 3, // Computers & Tablets
            'seller_id' => $admin_seller_id,
            'featured' => true
        ],
        [
            'title' => 'Mechanical Gaming Keyboard RGB Backlit',
            'slug' => 'mechanical-gaming-keyboard-rgb-backlit',
            'description' => 'High-performance mechanical gaming keyboard with RGB backlighting, customizable keys, and anti-ghosting technology.',
            'short_description' => 'RGB mechanical gaming keyboard with anti-ghosting.',
            'price' => 89.99,
            'min_order_quantity' => 30,
            'category_id' => 3, // Computers & Tablets
            'seller_id' => $admin_seller_id,
            'featured' => false
        ],
        [
            'title' => 'Gaming Mouse RGB 12000 DPI Optical Sensor',
            'slug' => 'gaming-mouse-rgb-12000-dpi-optical',
            'description' => 'Precision gaming mouse with 12000 DPI optical sensor, RGB lighting, programmable buttons, and ergonomic design.',
            'short_description' => 'High-precision gaming mouse with RGB lighting.',
            'price' => 54.99,
            'min_order_quantity' => 50,
            'category_id' => 3, // Computers & Tablets
            'seller_id' => $admin_seller_id,
            'featured' => false
        ],
        [
            'title' => 'Men\'s Casual Sneakers White Canvas',
            'slug' => 'mens-casual-sneakers-white-canvas',
            'description' => 'Classic white canvas sneakers for men. Comfortable, lightweight, and versatile for everyday wear.',
            'short_description' => 'Classic white canvas sneakers for men.',
            'price' => 39.99,
            'min_order_quantity' => 20,
            'category_id' => 4, // Fashion & Apparel
            'seller_id' => $admin_seller_id,
            'featured' => false
        ],
        [
            'title' => 'Women\'s Handbag Leather Crossbody Bag',
            'slug' => 'womens-handbag-leather-crossbody',
            'description' => 'Elegant leather crossbody handbag for women. Multiple compartments, adjustable strap, and premium quality leather.',
            'short_description' => 'Elegant leather crossbody handbag for women.',
            'price' => 79.99,
            'min_order_quantity' => 15,
            'category_id' => 4, // Fashion & Apparel
            'seller_id' => $admin_seller_id,
            'featured' => true
        ],
        [
            'title' => 'Smart Home Security Camera WiFi 1080P',
            'slug' => 'smart-home-security-camera-wifi-1080p',
            'description' => 'Wireless home security camera with 1080P HD recording, night vision, motion detection, and smartphone app control.',
            'short_description' => '1080P wireless security camera with night vision.',
            'price' => 59.99,
            'min_order_quantity' => 40,
            'category_id' => 5, // Home & Garden
            'seller_id' => $admin_seller_id,
            'featured' => false
        ]
    ];
    
    foreach ($additional_products as $product) {
        $product_id = $db->insert('products', $product);
        echo "<p>✓ Added: " . htmlspecialchars($product['title']) . " (ID: $product_id)</p>";
        
        // Add images for each product
        for ($i = 0; $i < 3; $i++) {
            $db->insert('product_images', [
                'product_id' => $product_id,
                'image_path' => 'assets/images/placeholder.jpg',
                'alt_text' => "Product image " . ($i + 1),
                'sort_order' => $i,
                'is_primary' => $i === 0
            ]);
        }
    }
    
    // Update product counts
    $total_products = $db->fetch("SELECT COUNT(*) as count FROM products WHERE seller_id = ?", [$admin_seller_id]);
    $total_categories = $db->fetch("SELECT COUNT(*) as count FROM categories WHERE is_active = 1");
    $total_users = $db->fetch("SELECT COUNT(*) as count FROM users WHERE trade_role = 'buyer'");
    
    echo "<h3>✅ Database Successfully Updated!</h3>";
    echo "<p><strong>Summary:</strong></p>";
    echo "<ul>";
    echo "<li>Admin Seller Account: admin@alibaba-clone.com (Password: admin123)</li>";
    echo "<li>Total Products: " . $total_products['count'] . " (all owned by admin)</li>";
    echo "<li>Categories: " . $total_categories['count'] . "</li>";
    echo "<li>Customer Accounts: " . $total_users['count'] . "</li>";
    echo "<li>All users are now individual customers (buyers)</li>";
    echo "</ul>";
    
    echo "<p><strong>Admin Seller Credentials:</strong></p>";
    echo "<p><strong>Email:</strong> admin@alibaba-clone.com</p>";
    echo "<p><strong>Password:</strong> admin123</p>";
    echo "<p><strong>Role:</strong> Store Owner (Seller)</p>";
    
    echo "<div style='background: #e8f4fd; padding: 15px; border-radius: 8px; margin: 20px 0;'>";
    echo "<h4>📋 What Changed:</h4>";
    echo "<ul>";
    echo "<li>✅ Removed buyer/seller selection from registration</li>";
    echo "<li>✅ All new users register as customers (buyers)</li>";
    echo "<li>✅ Created admin seller account</li>";
    echo "<li>✅ All products now owned by admin seller</li>";
    echo "<li>✅ Converted existing seller accounts to buyers</li>";
    echo "<li>✅ Added more products to inventory</li>";
    echo "</ul>";
    echo "</div>";
    
    echo "<div style='background: #d4edda; padding: 15px; border-radius: 8px; margin: 20px 0;'>";
    echo "<h4>🎯 Business Model:</h4>";
    echo "<p><strong>You (Admin):</strong> The only seller - manage all products, orders, and inventory</p>";
    echo "<p><strong>Customers:</strong> Individual buyers who purchase products from your store</p>";
    echo "<p><strong>Registration:</strong> Simple customer registration (no role selection)</p>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
?>
