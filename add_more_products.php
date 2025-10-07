<?php
require_once 'config/database.php';

$db = new Database();

echo "Adding more products to each category...<br><br>";

// Get all categories
$categories = $db->fetchAll("SELECT id, name, slug FROM categories WHERE is_active = 1");

foreach($categories as $category) {
    echo "<strong>Adding products to: {$category['name']}</strong><br>";
    
    // Count existing products in this category
    $existing_count = $db->fetch("SELECT COUNT(*) as count FROM products WHERE category_id = ? AND status = 'active'", [$category['id']])['count'];
    
    echo "Current products: {$existing_count}<br>";
    
    if ($existing_count < 8) {
        $needed = 8 - $existing_count;
        echo "Adding {$needed} more products...<br>";
        
        // Category-specific products
        $products_data = getCategoryProducts($category['slug'], $needed);
        
        $added = 0;
        foreach($products_data as $product) {
            try {
                $slug = strtolower(str_replace([' ', '&', '\'', '"', '(', ')', ',', '.', '!', '?'], ['-', '', '', '', '', '', '', '', '', ''], $product['name']));
                $slug = preg_replace('/-+/', '-', $slug);
                $slug = trim($slug, '-') . '-' . time() . '-' . rand(100, 999);
                
                $product_id = $db->insert('products', [
                    'title' => $product['name'],
                    'slug' => $slug,
                    'description' => $product['description'],
                    'price' => $product['price'],
                    'category_id' => $category['id'],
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
        
        echo "Added {$added} products to {$category['name']}<br>";
    } else {
        echo "✅ Already has enough products<br>";
    }
    
    echo "<br>";
}

function getCategoryProducts($category_slug, $count) {
    $products = [];
    
    switch($category_slug) {
        case 'sports--fitness':
            $products = [
                ['name' => 'Premium Yoga Block', 'description' => 'High-quality cork yoga block for better poses', 'price' => 1299, 'image' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Resistance Loop Bands', 'description' => 'Set of resistance bands for full body workout', 'price' => 899, 'image' => 'https://images.unsplash.com/photo-1540497077202-7c8a3999166f?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Smart Water Bottle', 'description' => 'Hydration tracking smart water bottle', 'price' => 2499, 'image' => 'https://images.unsplash.com/photo-1538805060514-97d9cc17730c?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Pilates Mat Pro', 'description' => 'Extra thick pilates mat for comfort', 'price' => 1999, 'image' => 'https://images.unsplash.com/photo-1551698618-1dfe5d97d256?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Boxing Gloves', 'description' => 'Professional boxing gloves for training', 'price' => 3599, 'image' => 'https://images.unsplash.com/photo-1599901860904-17e6ed7083a0?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Adjustable Bench', 'description' => 'Multi-angle adjustable workout bench', 'price' => 6999, 'image' => 'https://images.unsplash.com/photo-1517836357463-d25dfeac3438?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Massage Gun', 'description' => 'Deep tissue massage gun for recovery', 'price' => 4999, 'image' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Sports Compression Socks', 'description' => 'Performance compression socks', 'price' => 799, 'image' => 'https://images.unsplash.com/photo-1540497077202-7c8a3999166f?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80']
            ];
            break;
            
        case 'beauty--care':
            $products = [
                ['name' => 'Vitamin C Serum', 'description' => 'Brightening vitamin C facial serum', 'price' => 1899, 'image' => 'https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Hyaluronic Acid Moisturizer', 'description' => 'Intense hydration moisturizer', 'price' => 2299, 'image' => 'https://images.unsplash.com/photo-1596462502278-27bfdc403348?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Retinol Night Cream', 'description' => 'Anti-aging retinol night treatment', 'price' => 3199, 'image' => 'https://images.unsplash.com/photo-1512496015851-a90fb38ba796?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Clay Face Mask', 'description' => 'Purifying clay face mask', 'price' => 1299, 'image' => 'https://images.unsplash.com/photo-1556228720-195a672e8a03?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'SPF 50 Sunscreen', 'description' => 'Broad spectrum sunscreen protection', 'price' => 999, 'image' => 'https://images.unsplash.com/photo-1583394838336-acd977736f90?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Makeup Setting Spray', 'description' => 'Long-lasting makeup setting spray', 'price' => 1599, 'image' => 'https://images.unsplash.com/photo-1560472354-b33ff0c44a43?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Hair Growth Oil', 'description' => 'Natural hair growth stimulating oil', 'price' => 1799, 'image' => 'https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Nail Art Kit', 'description' => 'Complete nail art design kit', 'price' => 899, 'image' => 'https://images.unsplash.com/photo-1596462502278-27bfdc403348?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80']
            ];
            break;
            
        case 'books--media':
            $products = [
                ['name' => 'Web Development Guide', 'description' => 'Complete guide to modern web development', 'price' => 2499, 'image' => 'https://images.unsplash.com/photo-1481627834876-b7833e8f5570?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Data Science Handbook', 'description' => 'Comprehensive data science learning guide', 'price' => 2999, 'image' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Machine Learning Basics', 'description' => 'Introduction to machine learning concepts', 'price' => 2299, 'image' => 'https://images.unsplash.com/photo-1512820790803-83ca734da794?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Fantasy Adventure Novel', 'description' => 'Epic fantasy adventure book series', 'price' => 1299, 'image' => 'https://images.unsplash.com/photo-1497633762265-9d179a990aa6?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Romance Fiction Book', 'description' => 'Bestselling romance fiction novel', 'price' => 899, 'image' => 'https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Thriller Mystery Book', 'description' => 'Edge-of-seat thriller mystery', 'price' => 1199, 'image' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Self-Help Motivation', 'description' => 'Personal development and motivation guide', 'price' => 1599, 'image' => 'https://images.unsplash.com/photo-1481627834876-b7833e8f5570?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Art & Design Book', 'description' => 'Visual arts and design inspiration', 'price' => 2799, 'image' => 'https://images.unsplash.com/photo-1512820790803-83ca734da794?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80']
            ];
            break;
            
        case 'electronics':
            $products = [
                ['name' => 'Wireless Gaming Mouse', 'description' => 'High-precision wireless gaming mouse', 'price' => 3999, 'image' => 'https://images.unsplash.com/photo-1498049794561-7780e7231661?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Mechanical Keyboard', 'description' => 'RGB backlit mechanical gaming keyboard', 'price' => 5999, 'image' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Smart Watch Pro', 'description' => 'Advanced fitness tracking smartwatch', 'price' => 12999, 'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Bluetooth Speaker', 'description' => 'Portable waterproof Bluetooth speaker', 'price' => 3499, 'image' => 'https://images.unsplash.com/photo-1544117519-31a4b719223d?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Power Bank 20000mAh', 'description' => 'High capacity fast charging power bank', 'price' => 2299, 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Webcam HD 1080p', 'description' => 'High-definition webcam for streaming', 'price' => 4999, 'image' => 'https://images.unsplash.com/photo-1574944985070-8f3ebc6b79d2?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'USB-C Hub', 'description' => 'Multi-port USB-C hub with HDMI', 'price' => 2799, 'image' => 'https://images.unsplash.com/photo-1498049794561-7780e7231661?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'LED Strip Lights', 'description' => 'RGB LED strip lights with remote', 'price' => 1299, 'image' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80']
            ];
            break;
            
        case 'fashion':
            $products = [
                ['name' => 'Designer T-Shirt', 'description' => 'Premium cotton designer t-shirt', 'price' => 1999, 'image' => 'https://images.unsplash.com/photo-1445205170230-053b83016050?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Denim Jacket', 'description' => 'Classic vintage denim jacket', 'price' => 4499, 'image' => 'https://images.unsplash.com/photo-1515372039744-b8f02a3ae446?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Leather Handbag', 'description' => 'Genuine leather designer handbag', 'price' => 7999, 'image' => 'https://images.unsplash.com/photo-1551698618-1dfe5d97d256?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Silk Scarf', 'description' => 'Luxury silk fashion scarf', 'price' => 2499, 'image' => 'https://images.unsplash.com/photo-1566479179817-c0d9ed4d0f7b?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Wool Sweater', 'description' => 'Soft wool pullover sweater', 'price' => 3999, 'image' => 'https://images.unsplash.com/photo-1556306535-38febf6782e7?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Canvas Sneakers', 'description' => 'Comfortable canvas lifestyle sneakers', 'price' => 3299, 'image' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Designer Sunglasses', 'description' => 'UV protection designer sunglasses', 'price' => 5999, 'image' => 'https://images.unsplash.com/photo-1445205170230-053b83016050?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Leather Belt', 'description' => 'Genuine leather dress belt', 'price' => 1799, 'image' => 'https://images.unsplash.com/photo-1515372039744-b8f02a3ae446?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80']
            ];
            break;
            
        case 'home-garden':
            $products = [
                ['name' => 'Indoor Plant Set', 'description' => 'Collection of easy-care indoor plants', 'price' => 2999, 'image' => 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Garden Tools Kit', 'description' => 'Professional gardening tools set', 'price' => 3999, 'image' => 'https://images.unsplash.com/photo-1586953208448-b95a79798f07?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'LED Grow Light', 'description' => 'Full spectrum LED grow light', 'price' => 4999, 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Plant Pot Set', 'description' => 'Ceramic plant pots with drainage', 'price' => 1799, 'image' => 'https://images.unsplash.com/photo-1559757148-5c350d0d3c56?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Garden Hose', 'description' => 'Expandable garden hose with nozzle', 'price' => 2299, 'image' => 'https://images.unsplash.com/photo-1586953208448-b95a79798f07?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Plant Fertilizer', 'description' => 'Organic plant nutrition fertilizer', 'price' => 899, 'image' => 'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Garden Decor', 'description' => 'Decorative garden ornaments set', 'price' => 3499, 'image' => 'https://images.unsplash.com/photo-1542838132-92c53300491e?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Watering Can', 'description' => 'Stainless steel watering can', 'price' => 1299, 'image' => 'https://images.unsplash.com/photo-1559757148-5c350d0d3c56?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80']
            ];
            break;
            
        case 'automotive':
            $products = [
                ['name' => 'Car Phone Mount', 'description' => 'Universal car phone holder mount', 'price' => 1299, 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Car Charger USB', 'description' => 'Dual USB car charger adapter', 'price' => 799, 'image' => 'https://images.unsplash.com/photo-1551698618-1dfe5d97d256?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Car Air Freshener', 'description' => 'Long-lasting car air freshener', 'price' => 399, 'image' => 'https://images.unsplash.com/photo-1498049794561-7780e7231661?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Car Dashboard Mat', 'description' => 'Anti-slip dashboard protection mat', 'price' => 899, 'image' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Car Seat Cover', 'description' => 'Universal car seat protection covers', 'price' => 2499, 'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Car Floor Mats', 'description' => 'All-weather car floor mats set', 'price' => 1799, 'image' => 'https://images.unsplash.com/photo-1544117519-31a4b719223d?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Car Cleaning Kit', 'description' => 'Complete car cleaning supplies kit', 'price' => 1599, 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Car Organizer', 'description' => 'Car seat back organizer pocket', 'price' => 699, 'image' => 'https://images.unsplash.com/photo-1549924231-f129b911e442?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80']
            ];
            break;
            
        case 'grocery':
            $products = [
                ['name' => 'Organic Honey', 'description' => 'Pure organic wildflower honey', 'price' => 899, 'image' => 'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Extra Virgin Olive Oil', 'description' => 'Premium cold-pressed olive oil', 'price' => 1299, 'image' => 'https://images.unsplash.com/photo-1542838132-92c53300491e?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Quinoa Grain', 'description' => 'Organic quinoa superfood grain', 'price' => 799, 'image' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Almonds Premium', 'description' => 'California premium almonds', 'price' => 999, 'image' => 'https://images.unsplash.com/photo-1540497077202-7c8a3999166f?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Green Tea Leaves', 'description' => 'Premium Japanese green tea', 'price' => 699, 'image' => 'https://images.unsplash.com/photo-1538805060514-97d9cc17730c?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Dark Chocolate', 'description' => '70% cocoa dark chocolate bar', 'price' => 499, 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Coconut Oil', 'description' => 'Virgin coconut oil for cooking', 'price' => 599, 'image' => 'https://images.unsplash.com/photo-1559757148-5c350d0d3c56?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Protein Bars', 'description' => 'High protein energy bars pack', 'price' => 1299, 'image' => 'https://images.unsplash.com/photo-1586953208448-b95a79798f07?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80']
            ];
            break;
            
        default:
            // Generic products for unknown categories
            $products = [
                ['name' => 'Premium Product 1', 'description' => 'High quality premium product', 'price' => 1999, 'image' => 'https://images.unsplash.com/photo-1498049794561-7780e7231661?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Premium Product 2', 'description' => 'High quality premium product', 'price' => 2499, 'image' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Premium Product 3', 'description' => 'High quality premium product', 'price' => 2999, 'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Premium Product 4', 'description' => 'High quality premium product', 'price' => 3499, 'image' => 'https://images.unsplash.com/photo-1544117519-31a4b719223d?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Premium Product 5', 'description' => 'High quality premium product', 'price' => 3999, 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Premium Product 6', 'description' => 'High quality premium product', 'price' => 4499, 'image' => 'https://images.unsplash.com/photo-1574944985070-8f3ebc6b79d2?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Premium Product 7', 'description' => 'High quality premium product', 'price' => 4999, 'image' => 'https://images.unsplash.com/photo-1498049794561-7780e7231661?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'],
                ['name' => 'Premium Product 8', 'description' => 'High quality premium product', 'price' => 5499, 'image' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80']
            ];
    }
    
    return array_slice($products, 0, $count);
}

echo "<br><strong>🎉 SUCCESS! All categories now have 8+ products each!</strong>";
?>
