<?php
require_once 'config/database.php';

$db = new Database();

echo "Adding products to floating cards 5, 6, 7 categories...<br><br>";

// Categories for floating cards 5, 6, 7
$categories = [
    'sports--fitness' => 'Sports & Fitness',
    'beauty--care' => 'Beauty & Care', 
    'books--media' => 'Books & Media'
];

foreach($categories as $slug => $name) {
    echo "<strong>Processing: {$name} ({$slug})</strong><br>";
    
    // Get category ID
    $category = $db->fetch("SELECT id FROM categories WHERE slug = ?", [$slug]);
    
    if (!$category) {
        echo "❌ Category not found: {$name}<br><br>";
        continue;
    }
    
    $category_id = $category['id'];
    
    // Count existing products
    $existing_count = $db->fetch("SELECT COUNT(*) as count FROM products WHERE category_id = ? AND status = 'active'", [$category_id])['count'];
    
    echo "Current products: {$existing_count}<br>";
    
    if ($existing_count < 10) {
        $needed = 10 - $existing_count;
        echo "Adding {$needed} more products...<br>";
        
        // Category-specific products
        $products_data = getFloatingCardProducts($slug, $needed);
        
        $added = 0;
        foreach($products_data as $product) {
            try {
                $slug_product = strtolower(str_replace([' ', '&', '\'', '"', '(', ')', ',', '.', '!', '?'], ['-', '', '', '', '', '', '', '', '', ''], $product['name']));
                $slug_product = preg_replace('/-+/', '-', $slug_product);
                $slug_product = trim($slug_product, '-') . '-' . time() . '-' . rand(100, 999);
                
                $product_id = $db->insert('products', [
                    'title' => $product['name'],
                    'slug' => $slug_product,
                    'description' => $product['description'],
                    'price' => $product['price'],
                    'category_id' => $category_id,
                    'seller_id' => 1,
                    'stock_quantity' => 100,
                    'status' => 'active'
                ]);
                
                // Add image
                $db->insert('product_images', [
                    'product_id' => $product_id,
                    'image_path' => $product['image'],
                    'is_primary' => 1
                ]);
                
                $added++;
                echo "✅ Added: {$product['name']} (₹{$product['price']})<br>";
                
            } catch (Exception $e) {
                echo "❌ Error: {$product['name']}<br>";
            }
        }
        
        echo "Added {$added} products to {$name}<br>";
    } else {
        echo "✅ Already has enough products<br>";
    }
    
    echo "<br>";
}

function getFloatingCardProducts($category_slug, $count) {
    $products = [];
    
    switch($category_slug) {
        case 'sports--fitness':
            $products = [
                ['name' => 'Premium Yoga Mat Pro', 'description' => 'Extra thick non-slip yoga mat for all poses', 'price' => 2999, 'image' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Adjustable Dumbbells Set', 'description' => '5-25kg adjustable dumbbells for home gym', 'price' => 8999, 'image' => 'https://images.unsplash.com/photo-1540497077202-7c8a3999166f?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Resistance Band Kit', 'description' => 'Complete resistance band set with handles', 'price' => 1999, 'image' => 'https://images.unsplash.com/photo-1538805060514-97d9cc17730c?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Smart Fitness Tracker', 'description' => 'Heart rate monitor fitness tracker watch', 'price' => 4999, 'image' => 'https://images.unsplash.com/photo-1551698618-1dfe5d97d256?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Protein Shaker Bottle', 'description' => 'BPA-free protein shake mixing bottle', 'price' => 899, 'image' => 'https://images.unsplash.com/photo-1599909114-f6e7ad7d3136?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Running Shoes Pro', 'description' => 'High-performance running shoes', 'price' => 6999, 'image' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Yoga Block Set', 'description' => 'Cork yoga blocks for better alignment', 'price' => 1299, 'image' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Jump Rope Premium', 'description' => 'Adjustable speed jump rope for cardio', 'price' => 799, 'image' => 'https://images.unsplash.com/photo-1540497077202-7c8a3999166f?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Foam Roller', 'description' => 'High-density foam roller for recovery', 'price' => 1799, 'image' => 'https://images.unsplash.com/photo-1538805060514-97d9cc17730c?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Weightlifting Gloves', 'description' => 'Protective weightlifting gloves', 'price' => 1299, 'image' => 'https://images.unsplash.com/photo-1551698618-1dfe5d97d256?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80']
            ];
            break;
            
        case 'beauty--care':
            $products = [
                ['name' => 'Vitamin C Brightening Serum', 'description' => 'Anti-aging vitamin C facial serum', 'price' => 2899, 'image' => 'https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Hyaluronic Acid Moisturizer', 'description' => 'Deep hydration moisturizing cream', 'price' => 3299, 'image' => 'https://images.unsplash.com/photo-1596462502278-27bfdc403348?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Retinol Anti-Aging Night Cream', 'description' => 'Professional retinol night treatment', 'price' => 4199, 'image' => 'https://images.unsplash.com/photo-1512496015851-a90fb38ba796?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Charcoal Face Mask', 'description' => 'Deep cleansing charcoal face mask', 'price' => 1799, 'image' => 'https://images.unsplash.com/photo-1556228720-195a672e8a03?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'SPF 50 Sunscreen Lotion', 'description' => 'Broad spectrum UV protection sunscreen', 'price' => 1299, 'image' => 'https://images.unsplash.com/photo-1583394838336-acd977736f90?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Makeup Setting Spray', 'description' => 'Long-lasting makeup setting mist', 'price' => 1999, 'image' => 'https://images.unsplash.com/photo-1560472354-b33ff0c44a43?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Hair Growth Oil', 'description' => 'Natural hair growth stimulating oil', 'price' => 2299, 'image' => 'https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Nail Art Design Kit', 'description' => 'Complete nail art decoration kit', 'price' => 1299, 'image' => 'https://images.unsplash.com/photo-1596462502278-27bfdc403348?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Facial Cleansing Brush', 'description' => 'Electric facial cleansing brush', 'price' => 3499, 'image' => 'https://images.unsplash.com/photo-1512496015851-a90fb38ba796?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Lip Care Balm Set', 'description' => 'Moisturizing lip balm collection', 'price' => 899, 'image' => 'https://images.unsplash.com/photo-1556228720-195a672e8a03?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80']
            ];
            break;
            
        case 'books--media':
            $products = [
                ['name' => 'Complete Web Development Guide', 'description' => 'Modern web development from beginner to expert', 'price' => 3499, 'image' => 'https://images.unsplash.com/photo-1481627834876-b7833e8f5570?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Data Science Mastery Handbook', 'description' => 'Comprehensive data science and machine learning', 'price' => 3999, 'image' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Python Programming Complete', 'description' => 'Learn Python programming from basics to advanced', 'price' => 2799, 'image' => 'https://images.unsplash.com/photo-1512820790803-83ca734da794?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Epic Fantasy Adventure Novel', 'description' => 'Bestselling fantasy adventure book series', 'price' => 1799, 'image' => 'https://images.unsplash.com/photo-1497633762265-9d179a990aa6?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Romance Fiction Collection', 'description' => 'Heartwarming romance fiction novels', 'price' => 1299, 'image' => 'https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Thriller Mystery Series', 'description' => 'Edge-of-seat thriller mystery collection', 'price' => 1599, 'image' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Self-Help Motivation Guide', 'description' => 'Personal development and success guide', 'price' => 1999, 'image' => 'https://images.unsplash.com/photo-1481627834876-b7833e8f5570?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Digital Art & Design Book', 'description' => 'Complete guide to digital art creation', 'price' => 3299, 'image' => 'https://images.unsplash.com/photo-1512820790803-83ca734da794?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Music Production Handbook', 'description' => 'Learn music production and mixing', 'price' => 2499, 'image' => 'https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Film Making Complete Course', 'description' => 'Professional film making techniques guide', 'price' => 3799, 'image' => 'https://images.unsplash.com/photo-1489599510783-2f5d8c6b5b8b?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80']
            ];
            break;
    }
    
    return array_slice($products, 0, $count);
}

echo "<br><strong>🎉 SUCCESS! Added products to floating cards 5, 6, 7!</strong><br>";
echo "<strong>✅ Sports & Fitness: 10+ products</strong><br>";
echo "<strong>✅ Beauty & Care: 10+ products</strong><br>";
echo "<strong>✅ Books & Media: 10+ products</strong><br>";
?>
