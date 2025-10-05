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
    echo "<h2>Adding Products to Alibaba Clone Database</h2>";
    
    // First, add more categories
    $categories = [
        ['Electronics & Accessories', 'electronics-accessories', 'Electronic devices and accessories', null],
        ['Mobile Phones & Accessories', 'mobile-phones-accessories', 'Smartphones and mobile accessories', 1],
        ['Computers & Tablets', 'computers-tablets', 'Laptops, desktops and tablets', 1],
        ['Fashion & Apparel', 'fashion-apparel', 'Clothing and fashion accessories', null],
        ['Home & Garden', 'home-garden', 'Home improvement and garden supplies', null],
        ['Automotive', 'automotive', 'Car parts and accessories', null],
        ['Industrial Equipment', 'industrial-equipment', 'Machinery and industrial tools', null],
        ['Health & Beauty', 'health-beauty', 'Health and beauty products', null],
        ['Sports & Entertainment', 'sports-entertainment', 'Sports equipment and entertainment', null],
        ['Food & Beverage', 'food-beverage', 'Food and beverage products', null]
    ];
    
    echo "<p>Adding categories...</p>";
    foreach ($categories as $category) {
        $db->query("INSERT IGNORE INTO categories (name, slug, description, parent_id) VALUES (?, ?, ?, ?)", $category);
    }
    
    // Create sample sellers
    $sellers = [
        ['Shenzhen Tech Co.', 'shenzhen@tech.com', password_hash('seller123', PASSWORD_DEFAULT), 'Li', 'Wei', 'Shenzhen Tech Co.', '+86-755-12345678', 'China', 'seller'],
        ['Guangzhou Electronics Ltd.', 'guangzhou@electronics.com', password_hash('seller123', PASSWORD_DEFAULT), 'Wang', 'Ming', 'Guangzhou Electronics Ltd.', '+86-20-87654321', 'China', 'seller'],
        ['Shanghai Fashion Group', 'shanghai@fashion.com', password_hash('seller123', PASSWORD_DEFAULT), 'Chen', 'Xiaoli', 'Shanghai Fashion Group', '+86-21-11223344', 'China', 'seller'],
        ['Dongguan Industrial Corp.', 'dongguan@industrial.com', password_hash('seller123', PASSWORD_DEFAULT), 'Zhang', 'Hao', 'Dongguan Industrial Corp.', '+86-769-55667788', 'China', 'seller']
    ];
    
    echo "<p>Creating seller accounts...</p>";
    $seller_ids = [];
    foreach ($sellers as $seller) {
        $seller_id = $db->insert('users', [
            'email' => $seller[1],
            'password' => $seller[2],
            'first_name' => $seller[3],
            'last_name' => $seller[4],
            'company_name' => $seller[5],
            'phone' => $seller[6],
            'country' => $seller[7],
            'trade_role' => $seller[8],
            'is_verified' => true
        ]);
        $seller_ids[] = $seller_id;
    }
    
    // Get category IDs
    $categories_data = $db->fetchAll("SELECT id, name FROM categories ORDER BY id");
    $cat_map = [];
    foreach ($categories_data as $cat) {
        $cat_map[$cat['name']] = $cat['id'];
    }
    
    // Add diverse products
    $products = [
        // Electronics & Accessories
        [
            'title' => 'Wireless Bluetooth Earbuds with Noise Cancellation',
            'slug' => 'wireless-bluetooth-earbuds-noise-cancellation',
            'description' => 'High-quality wireless earbuds featuring active noise cancellation, 8-hour battery life, and premium sound quality. Perfect for music lovers and professionals.',
            'short_description' => 'Premium wireless earbuds with noise cancellation technology.',
            'price' => 29.99,
            'min_order_quantity' => 100,
            'category_id' => $cat_map['Electronics & Accessories'],
            'seller_id' => $seller_ids[0],
            'featured' => true
        ],
        [
            'title' => 'Smart Watch with Heart Rate Monitor and GPS',
            'slug' => 'smart-watch-heart-rate-monitor-gps',
            'description' => 'Advanced smartwatch with heart rate monitoring, GPS tracking, water resistance, and 7-day battery life. Compatible with iOS and Android.',
            'short_description' => 'Feature-rich smartwatch with health monitoring capabilities.',
            'price' => 89.99,
            'min_order_quantity' => 50,
            'category_id' => $cat_map['Electronics & Accessories'],
            'seller_id' => $seller_ids[0],
            'featured' => true
        ],
        
        // Mobile Phones & Accessories
        [
            'title' => 'iPhone 14 Pro Max Case with MagSafe Support',
            'slug' => 'iphone-14-pro-max-case-magsafe-support',
            'description' => 'Premium protective case for iPhone 14 Pro Max with MagSafe compatibility, wireless charging support, and military-grade protection.',
            'short_description' => 'Protective case with MagSafe compatibility for iPhone 14 Pro Max.',
            'price' => 12.99,
            'min_order_quantity' => 200,
            'category_id' => $cat_map['Mobile Phones & Accessories'],
            'seller_id' => $seller_ids[1],
            'featured' => false
        ],
        [
            'title' => 'Samsung Galaxy S23 Ultra Screen Protector Tempered Glass',
            'slug' => 'samsung-galaxy-s23-ultra-screen-protector',
            'description' => 'High-quality tempered glass screen protector for Samsung Galaxy S23 Ultra. Crystal clear, bubble-free installation, and scratch-resistant.',
            'short_description' => 'Premium tempered glass screen protector for Galaxy S23 Ultra.',
            'price' => 8.99,
            'min_order_quantity' => 500,
            'category_id' => $cat_map['Mobile Phones & Accessories'],
            'seller_id' => $seller_ids[1],
            'featured' => false
        ],
        
        // Computers & Tablets
        [
            'title' => 'Gaming Laptop 15.6" RTX 4060 16GB RAM 1TB SSD',
            'slug' => 'gaming-laptop-15-6-rtx-4060-16gb-ram',
            'description' => 'High-performance gaming laptop with NVIDIA RTX 4060 graphics, Intel i7 processor, 16GB RAM, and 1TB SSD storage. Perfect for gaming and professional work.',
            'short_description' => 'Powerful gaming laptop with RTX 4060 graphics card.',
            'price' => 1299.99,
            'min_order_quantity' => 10,
            'category_id' => $cat_map['Computers & Tablets'],
            'seller_id' => $seller_ids[0],
            'featured' => true
        ],
        [
            'title' => 'iPad Air 5th Gen 10.9" 64GB WiFi Space Gray',
            'slug' => 'ipad-air-5th-gen-10-9-64gb-wifi',
            'description' => 'Latest iPad Air with M1 chip, 10.9-inch Liquid Retina display, 64GB storage, and WiFi connectivity. Perfect for productivity and creativity.',
            'short_description' => 'iPad Air with M1 chip and Liquid Retina display.',
            'price' => 599.99,
            'min_order_quantity' => 25,
            'category_id' => $cat_map['Computers & Tablets'],
            'seller_id' => $seller_ids[0],
            'featured' => false
        ],
        
        // Fashion & Apparel
        [
            'title' => 'Men\'s Cotton T-Shirt Bulk Pack - 20 Pieces',
            'slug' => 'mens-cotton-tshirt-bulk-pack-20-pieces',
            'description' => 'Premium cotton men\'s t-shirts in various colors. Soft, comfortable, and durable. Perfect for wholesale orders and retail businesses.',
            'short_description' => 'Bulk pack of premium cotton men\'s t-shirts.',
            'price' => 89.99,
            'min_order_quantity' => 20,
            'category_id' => $cat_map['Fashion & Apparel'],
            'seller_id' => $seller_ids[2],
            'featured' => false
        ],
        [
            'title' => 'Women\'s Summer Dress Collection - 10 Styles',
            'slug' => 'womens-summer-dress-collection-10-styles',
            'description' => 'Beautiful collection of women\'s summer dresses in various styles and colors. Made from breathable fabric, perfect for warm weather.',
            'short_description' => 'Stylish women\'s summer dress collection.',
            'price' => 199.99,
            'min_order_quantity' => 10,
            'category_id' => $cat_map['Fashion & Apparel'],
            'seller_id' => $seller_ids[2],
            'featured' => true
        ],
        
        // Home & Garden
        [
            'title' => 'LED Strip Lights RGB Color Changing - 16.4ft',
            'slug' => 'led-strip-lights-rgb-color-changing-16-4ft',
            'description' => 'Smart LED strip lights with RGB color changing, remote control, and smartphone app control. Perfect for home decoration and ambient lighting.',
            'short_description' => 'Smart RGB LED strip lights with remote control.',
            'price' => 24.99,
            'min_order_quantity' => 100,
            'category_id' => $cat_map['Home & Garden'],
            'seller_id' => $seller_ids[0],
            'featured' => false
        ],
        [
            'title' => 'Garden Hose 50ft Expandable with Spray Nozzle',
            'slug' => 'garden-hose-50ft-expandable-spray-nozzle',
            'description' => 'Expandable garden hose that extends to 50 feet when in use and contracts when not in use. Includes 8-function spray nozzle and storage bag.',
            'short_description' => 'Expandable garden hose with multi-function spray nozzle.',
            'price' => 19.99,
            'min_order_quantity' => 50,
            'category_id' => $cat_map['Home & Garden'],
            'seller_id' => $seller_ids[3],
            'featured' => false
        ],
        
        // Automotive
        [
            'title' => 'Car Phone Mount Dashboard Magnetic Holder',
            'slug' => 'car-phone-mount-dashboard-magnetic-holder',
            'description' => 'Strong magnetic car phone mount with dashboard adhesive. 360-degree rotation, one-hand operation, and compatible with all smartphones.',
            'short_description' => 'Magnetic car phone mount with dashboard mounting.',
            'price' => 15.99,
            'min_order_quantity' => 200,
            'category_id' => $cat_map['Automotive'],
            'seller_id' => $seller_ids[1],
            'featured' => false
        ],
        [
            'title' => 'Car LED Headlight Bulbs H11 H8 H16 6000K White',
            'slug' => 'car-led-headlight-bulbs-h11-h8-h16-6000k',
            'description' => 'High-performance LED headlight bulbs with 6000K white light, 300% brighter than halogen bulbs, and 50,000-hour lifespan.',
            'short_description' => 'High-performance LED headlight bulbs 6000K white.',
            'price' => 39.99,
            'min_order_quantity' => 100,
            'category_id' => $cat_map['Automotive'],
            'seller_id' => $seller_ids[1],
            'featured' => true
        ],
        
        // Industrial Equipment
        [
            'title' => 'Professional Drill Set 20 Pieces with Case',
            'slug' => 'professional-drill-set-20-pieces-case',
            'description' => 'Complete professional drill bit set with 20 high-speed steel bits in various sizes. Includes storage case and organizer.',
            'short_description' => 'Professional drill bit set with storage case.',
            'price' => 49.99,
            'min_order_quantity' => 50,
            'category_id' => $cat_map['Industrial Equipment'],
            'seller_id' => $seller_ids[3],
            'featured' => false
        ],
        
        // Health & Beauty
        [
            'title' => 'Facial Cleansing Brush Electric with 3 Speeds',
            'slug' => 'facial-cleansing-brush-electric-3-speeds',
            'description' => 'Electric facial cleansing brush with 3 speed settings, waterproof design, and replaceable brush heads. Deep cleansing for healthier skin.',
            'short_description' => 'Electric facial cleansing brush with multiple speeds.',
            'price' => 34.99,
            'min_order_quantity' => 100,
            'category_id' => $cat_map['Health & Beauty'],
            'seller_id' => $seller_ids[2],
            'featured' => false
        ],
        
        // Sports & Entertainment
        [
            'title' => 'Yoga Mat Non-Slip Exercise Mat 6mm Thick',
            'slug' => 'yoga-mat-non-slip-exercise-mat-6mm',
            'description' => 'Premium yoga mat with non-slip surface, 6mm thickness for comfort, and carrying strap. Perfect for yoga, pilates, and fitness.',
            'short_description' => 'Non-slip yoga mat with carrying strap.',
            'price' => 28.99,
            'min_order_quantity' => 100,
            'category_id' => $cat_map['Sports & Entertainment'],
            'seller_id' => $seller_ids[2],
            'featured' => false
        ],
        
        // Food & Beverage
        [
            'title' => 'Green Tea Bags Organic Premium Quality - 1000 Pieces',
            'slug' => 'green-tea-bags-organic-premium-1000-pieces',
            'description' => 'Premium organic green tea bags, individually wrapped, perfect for restaurants, cafes, and wholesale distribution.',
            'short_description' => 'Premium organic green tea bags bulk pack.',
            'price' => 89.99,
            'min_order_quantity' => 1000,
            'category_id' => $cat_map['Food & Beverage'],
            'seller_id' => $seller_ids[3],
            'featured' => false
        ]
    ];
    
    echo "<p>Adding products...</p>";
    $product_ids = [];
    foreach ($products as $product) {
        $product_id = $db->insert('products', $product);
        $product_ids[] = $product_id;
        echo "<p>✓ Added: " . htmlspecialchars($product['title']) . " (ID: $product_id)</p>";
    }
    
    // Add product images
    echo "<p>Adding product images...</p>";
    $sample_images = [
        'assets/images/placeholder.jpg',
        'assets/images/placeholder.jpg',
        'assets/images/placeholder.jpg'
    ];
    
    foreach ($product_ids as $index => $product_id) {
        foreach ($sample_images as $img_index => $image_path) {
            $db->insert('product_images', [
                'product_id' => $product_id,
                'image_path' => $image_path,
                'alt_text' => "Product image " . ($img_index + 1),
                'sort_order' => $img_index,
                'is_primary' => $img_index === 0
            ]);
        }
    }
    
    // Add product attributes
    echo "<p>Adding product attributes...</p>";
    $attributes = [
        // Electronics attributes
        ['Wireless Bluetooth Earbuds with Noise Cancellation', [
            ['Battery Life', '8 hours'],
            ['Bluetooth Version', '5.0'],
            ['Charging Time', '1.5 hours'],
            ['Weight', '50g'],
            ['Water Resistance', 'IPX5']
        ]],
        ['Smart Watch with Heart Rate Monitor and GPS', [
            ['Display Size', '1.4 inch'],
            ['Battery Life', '7 days'],
            ['Water Resistance', '5ATM'],
            ['Sensors', 'Heart Rate, GPS, Accelerometer'],
            ['Compatibility', 'iOS & Android']
        ]],
        
        // Mobile accessories attributes
        ['iPhone 14 Pro Max Case with MagSafe Support', [
            ['Material', 'Silicone'],
            ['Compatibility', 'iPhone 14 Pro Max'],
            ['Protection', 'Military Grade'],
            ['Features', 'MagSafe Compatible'],
            ['Colors', 'Black, Blue, Red, Clear']
        ]],
        
        // Fashion attributes
        ['Men\'s Cotton T-Shirt Bulk Pack - 20 Pieces', [
            ['Material', '100% Cotton'],
            ['Sizes', 'S, M, L, XL, XXL'],
            ['Colors', 'White, Black, Navy, Gray'],
            ['Care Instructions', 'Machine Washable'],
            ['Pack Quantity', '20 Pieces']
        ]],
        
        // Automotive attributes
        ['Car LED Headlight Bulbs H11 H8 H16 6000K White', [
            ['Bulb Type', 'H11/H8/H16'],
            ['Color Temperature', '6000K'],
            ['Lifespan', '50,000 hours'],
            ['Power', '30W'],
            ['Brightness', '300% Brighter than Halogen']
        ]]
    ];
    
    foreach ($attributes as $attr_data) {
        $product_title = $attr_data[0];
        $product_attrs = $attr_data[1];
        
        // Find product ID by title
        $product = $db->fetch("SELECT id FROM products WHERE title = ?", [$product_title]);
        if ($product) {
            foreach ($product_attrs as $attr) {
                $db->insert('product_attributes', [
                    'product_id' => $product['id'],
                    'attribute_name' => $attr[0],
                    'attribute_value' => $attr[1]
                ]);
            }
        }
    }
    
    // Add some reviews
    echo "<p>Adding product reviews...</p>";
    $review_data = [
        ['Wireless Bluetooth Earbuds with Noise Cancellation', 5, 'Excellent sound quality', 'Great earbuds with amazing noise cancellation. Battery life is as advertised.'],
        ['Wireless Bluetooth Earbuds with Noise Cancellation', 4, 'Good value for money', 'Good quality earbuds, easy to use, comfortable fit.'],
        ['Smart Watch with Heart Rate Monitor and GPS', 5, 'Perfect fitness companion', 'Love this smartwatch! GPS is accurate and heart rate monitoring works great.'],
        ['iPhone 14 Pro Max Case with MagSafe Support', 4, 'Solid protection', 'Case fits perfectly and MagSafe works without issues.'],
        ['Men\'s Cotton T-Shirt Bulk Pack - 20 Pieces', 5, 'High quality cotton', 'Soft cotton t-shirts, great for bulk orders.'],
        ['Car LED Headlight Bulbs H11 H8 H16 6000K White', 5, 'Very bright lights', 'Much brighter than stock halogen bulbs. Easy installation.'],
        ['Gaming Laptop 15.6" RTX 4060 16GB RAM 1TB SSD', 5, 'Gaming powerhouse', 'Excellent gaming performance, runs all modern games smoothly.'],
        ['Yoga Mat Non-Slip Exercise Mat 6mm Thick', 4, 'Comfortable and grippy', 'Good thickness, non-slip surface works well during workouts.']
    ];
    
    // Create some sample users for reviews
    $review_users = [
        ['john@example.com', password_hash('user123', PASSWORD_DEFAULT), 'John', 'Smith', 'Tech Buyer Inc.', '+1-555-0123', 'United States', 'buyer'],
        ['sarah@example.com', password_hash('user123', PASSWORD_DEFAULT), 'Sarah', 'Johnson', 'Fashion Retail Co.', '+1-555-0456', 'United States', 'buyer'],
        ['mike@example.com', password_hash('user123', PASSWORD_DEFAULT), 'Mike', 'Wilson', 'Auto Parts Ltd.', '+1-555-0789', 'Canada', 'buyer']
    ];
    
    $user_ids = [];
    foreach ($review_users as $user) {
        $user_id = $db->insert('users', [
            'email' => $user[0],
            'password' => $user[1],
            'first_name' => $user[2],
            'last_name' => $user[3],
            'company_name' => $user[4],
            'phone' => $user[5],
            'country' => $user[6],
            'trade_role' => $user[7],
            'is_verified' => true
        ]);
        $user_ids[] = $user_id;
    }
    
    foreach ($review_data as $review) {
        $product = $db->fetch("SELECT id FROM products WHERE title = ?", [$review[0]]);
        if ($product) {
            $db->insert('reviews', [
                'product_id' => $product['id'],
                'user_id' => $user_ids[array_rand($user_ids)],
                'rating' => $review[1],
                'title' => $review[2],
                'comment' => $review[3],
                'is_approved' => true
            ]);
        }
    }
    
    echo "<h3>✅ Successfully added products to database!</h3>";
    echo "<p><strong>Summary:</strong></p>";
    echo "<ul>";
    echo "<li>Categories: " . count($categories) . " added</li>";
    echo "<li>Sellers: " . count($sellers) . " created</li>";
    echo "<li>Products: " . count($products) . " added</li>";
    echo "<li>Product Images: " . (count($products) * 3) . " added</li>";
    echo "<li>Product Attributes: Multiple attributes per product</li>";
    echo "<li>Reviews: " . count($review_data) . " added</li>";
    echo "<li>Review Users: " . count($review_users) . " created</li>";
    echo "</ul>";
    
    echo "<p><strong>Sample Seller Credentials:</strong></p>";
    echo "<ul>";
    echo "<li>Email: shenzhen@tech.com, Password: seller123</li>";
    echo "<li>Email: guangzhou@electronics.com, Password: seller123</li>";
    echo "<li>Email: shanghai@fashion.com, Password: seller123</li>";
    echo "<li>Email: dongguan@industrial.com, Password: seller123</li>";
    echo "</ul>";
    
    echo "<p><strong>Sample Buyer Credentials:</strong></p>";
    echo "<ul>";
    echo "<li>Email: john@example.com, Password: user123</li>";
    echo "<li>Email: sarah@example.com, Password: user123</li>";
    echo "<li>Email: mike@example.com, Password: user123</li>";
    echo "</ul>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
?>
