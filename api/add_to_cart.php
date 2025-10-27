<?php
require_once '../config/config.php';
require_once '../config/database.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$productId = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
$quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

if ($productId <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid product ID']);
    exit;
}

if ($quantity <= 0) {
    $quantity = 1;
}

try {
    $db = new Database();
    
    // Check if product exists
    $query = "SELECT id, title, price FROM products WHERE id = ? AND status = 'active'";
    $product = $db->fetch($query, [$productId]);
    
    if (!$product) {
        echo json_encode(['success' => false, 'message' => 'Product not found']);
        exit;
    }
    
    if (isLoggedIn()) {
        // Logged-in user: Store in database
        $userId = $_SESSION['user_id'];
        
        // Check if product already in cart
        $checkQuery = "SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?";
        $cartItem = $db->fetch($checkQuery, [$userId, $productId]);
        
        if ($cartItem) {
            // Update quantity
            $newQuantity = $cartItem['quantity'] + $quantity;
            $db->update('cart', ['quantity' => $newQuantity], 'id = ?', [$cartItem['id']]);
        } else {
            // Insert new cart item
            $db->insert('cart', [
                'user_id' => $userId,
                'product_id' => $productId,
                'quantity' => $quantity
            ]);
        }
    } else {
        // Guest user: Store in session
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        
        if (isset($_SESSION['cart'][$productId])) {
            $_SESSION['cart'][$productId] += $quantity;
        } else {
            $_SESSION['cart'][$productId] = $quantity;
        }
    }
    
    $cartCount = getCartCount();
    
    echo json_encode([
        'success' => true,
        'message' => 'Product added to cart successfully!',
        'cart_count' => $cartCount,
        'product' => [
            'id' => $product['id'],
            'title' => $product['title'],
            'price' => $product['price']
        ]
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error adding product to cart: ' . $e->getMessage()
    ]);
}
?>

