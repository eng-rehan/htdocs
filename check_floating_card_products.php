<?php
require_once 'config/database.php';

$db = new Database();

echo "<h2>🔍 Checking Floating Card Products</h2>";

// Check products in each floating card category
$floating_categories = [
    'electronics' => 'Card 1 - Electronics',
    'fashion' => 'Card 2 - Fashion', 
    'home-garden' => 'Card 3 - Home & Garden',
    'automotive' => 'Card 4 - Automotive',
    'sports--fitness' => 'Card 5 - Sports & Fitness',
    'beauty--care' => 'Card 6 - Beauty & Care',
    'books--media' => 'Card 7 - Books & Media',
    'grocery' => 'Card 8 - Grocery'
];

foreach($floating_categories as $slug => $card_name) {
    echo "<h3>{$card_name}</h3>";
    
    // Get category
    $category = $db->fetch("SELECT id, name FROM categories WHERE slug = ?", [$slug]);
    
    if (!$category) {
        echo "❌ Category not found: {$slug}<br><br>";
        continue;
    }
    
    echo "Category ID: {$category['id']} | Name: {$category['name']}<br>";
    
    // Get products count
    $count = $db->fetch("SELECT COUNT(*) as count FROM products WHERE category_id = ? AND status = 'active'", [$category['id']])['count'];
    echo "Total Products: <strong>{$count}</strong><br>";
    
    // Show first 5 products
    $products = $db->fetchAll("SELECT id, title, price, status FROM products WHERE category_id = ? AND status = 'active' ORDER BY id DESC LIMIT 5", [$category['id']]);
    
    if ($products) {
        echo "<strong>Recent Products:</strong><br>";
        foreach($products as $product) {
            echo "✅ ID: {$product['id']} | {$product['title']} | ₹{$product['price']} | {$product['status']}<br>";
        }
    } else {
        echo "❌ No products found!<br>";
    }
    
    echo "<br>";
}

echo "<h3>🔗 Testing Navigation Links</h3>";
echo "Test these URLs in your browser:<br>";
echo "<a href='shop.php?category=electronics' target='_blank'>shop.php?category=electronics</a> (Card 1)<br>";
echo "<a href='shop.php?category=fashion' target='_blank'>shop.php?category=fashion</a> (Card 2)<br>";
echo "<a href='shop.php?category=home-garden' target='_blank'>shop.php?category=home-garden</a> (Card 3)<br>";
echo "<a href='shop.php?category=automotive' target='_blank'>shop.php?category=automotive</a> (Card 4)<br>";
echo "<a href='shop.php?category=sports--fitness' target='_blank'>shop.php?category=sports--fitness</a> (Card 5)<br>";
echo "<a href='shop.php?category=beauty--care' target='_blank'>shop.php?category=beauty--care</a> (Card 6)<br>";
echo "<a href='shop.php?category=books--media' target='_blank'>shop.php?category=books--media</a> (Card 7)<br>";
echo "<a href='shop.php?category=grocery' target='_blank'>shop.php?category=grocery</a> (Card 8)<br>";
?>
