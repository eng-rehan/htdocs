<?php
require_once 'config/config.php';
require_once 'config/database.php';

// Add a test product to cart
$db = new Database();

// Get first product from database
$product = $db->fetch("SELECT id, title, price FROM products WHERE status = 'active' LIMIT 1");

if ($product) {
    // Add to session cart (for guest user)
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    $_SESSION['cart'][$product['id']] = 2; // Add 2 items
    
    echo "<h1>✅ Product Added to Cart!</h1>";
    echo "<p>Product: " . htmlspecialchars($product['title']) . "</p>";
    echo "<p>Price: $" . number_format($product['price'], 2) . "</p>";
    echo "<p>Quantity: 2</p>";
    echo "<p><a href='cart.php' style='background: #ff6900; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>View Cart</a></p>";
} else {
    echo "<h1>❌ No Products Found</h1>";
    echo "<p>No products in database. Please add some products first.</p>";
}
?>

