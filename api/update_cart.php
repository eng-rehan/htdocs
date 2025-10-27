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

if ($quantity < 1) {
    echo json_encode(['success' => false, 'message' => 'Quantity must be at least 1']);
    exit;
}

try {
    $db = new Database();
    
    if (isLoggedIn()) {
        // Logged-in user: Update in database
        $userId = $_SESSION['user_id'];
        
        $rowCount = $db->update('cart', ['quantity' => $quantity], 'user_id = ? AND product_id = ?', [$userId, $productId]);
        
        if ($rowCount > 0) {
            echo json_encode([
                'success' => true,
                'message' => 'Cart updated successfully',
                'cart_count' => getCartCount()
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Cart item not found']);
        }
    } else {
        // Guest user: Update in session
        if (isset($_SESSION['cart'][$productId])) {
            $_SESSION['cart'][$productId] = $quantity;
            echo json_encode([
                'success' => true,
                'message' => 'Cart updated successfully',
                'cart_count' => getCartCount()
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Cart item not found']);
        }
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error updating cart: ' . $e->getMessage()
    ]);
}
?>

