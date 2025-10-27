<?php
require_once '../config/config.php';
require_once '../config/database.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$productId = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;

if ($productId <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid product ID']);
    exit;
}

try {
    $db = new Database();
    
    if (isLoggedIn()) {
        // Logged-in user: Remove from database
        $userId = $_SESSION['user_id'];
        
        $rowCount = $db->delete('cart', 'user_id = ? AND product_id = ?', [$userId, $productId]);
        
        if ($rowCount > 0) {
            echo json_encode([
                'success' => true,
                'message' => 'Item removed from cart',
                'cart_count' => getCartCount()
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Cart item not found']);
        }
    } else {
        // Guest user: Remove from session
        if (isset($_SESSION['cart'][$productId])) {
            unset($_SESSION['cart'][$productId]);
            echo json_encode([
                'success' => true,
                'message' => 'Item removed from cart',
                'cart_count' => getCartCount()
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Cart item not found']);
        }
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error removing item from cart: ' . $e->getMessage()
    ]);
}
?>

