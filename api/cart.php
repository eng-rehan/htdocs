<?php
require_once '../config/config.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login first']);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);

switch ($method) {
    case 'POST':
        handlePost($input);
        break;
    case 'GET':
        handleGet();
        break;
    case 'PUT':
        handlePut($input);
        break;
    case 'DELETE':
        handleDelete($input);
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Method not allowed']);
        break;
}

function handlePost($input) {
    global $db;
    
    $action = $input['action'] ?? '';
    
    switch ($action) {
        case 'add':
            addToCart($input);
            break;
        case 'update':
            updateCart($input);
            break;
        case 'remove':
            removeFromCart($input);
            break;
        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
            break;
    }
}

function handleGet() {
    global $db;
    
    $userId = $_SESSION['user_id'];
    
    $cartItems = $db->fetchAll("
        SELECT c.*, p.title, p.price, p.slug, pi.image_path as primary_image
        FROM cart c
        LEFT JOIN products p ON c.product_id = p.id
        LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
        WHERE c.user_id = ?
        ORDER BY c.created_at DESC
    ", [$userId]);
    
    $total = 0;
    foreach ($cartItems as &$item) {
        $item['total_price'] = $item['price'] * $item['quantity'];
        $total += $item['total_price'];
    }
    
    echo json_encode([
        'success' => true,
        'items' => $cartItems,
        'total' => $total,
        'count' => count($cartItems)
    ]);
}

function addToCart($input) {
    global $db;
    
    $userId = $_SESSION['user_id'];
    $productId = (int)($input['product_id'] ?? 0);
    $quantity = (int)($input['quantity'] ?? 1);
    
    if (!$productId) {
        echo json_encode(['success' => false, 'message' => 'Product ID is required']);
        return;
    }
    
    // Check if product exists
    $product = $db->fetch("SELECT * FROM products WHERE id = ? AND status = 'active'", [$productId]);
    if (!$product) {
        echo json_encode(['success' => false, 'message' => 'Product not found']);
        return;
    }
    
    // Check if item already in cart
    $existingItem = $db->fetch("SELECT * FROM cart WHERE user_id = ? AND product_id = ?", [$userId, $productId]);
    
    if ($existingItem) {
        // Update quantity
        $newQuantity = $existingItem['quantity'] + $quantity;
        $db->update('cart', ['quantity' => $newQuantity], 'id = ?', [$existingItem['id']]);
    } else {
        // Add new item
        $db->insert('cart', [
            'user_id' => $userId,
            'product_id' => $productId,
            'quantity' => $quantity
        ]);
    }
    
    echo json_encode(['success' => true, 'message' => 'Product added to cart']);
}

function updateCart($input) {
    global $db;
    
    $userId = $_SESSION['user_id'];
    $cartId = (int)($input['cart_id'] ?? 0);
    $quantity = (int)($input['quantity'] ?? 1);
    
    if (!$cartId || $quantity < 1) {
        echo json_encode(['success' => false, 'message' => 'Invalid cart item or quantity']);
        return;
    }
    
    // Check if cart item belongs to user
    $cartItem = $db->fetch("SELECT * FROM cart WHERE id = ? AND user_id = ?", [$cartId, $userId]);
    if (!$cartItem) {
        echo json_encode(['success' => false, 'message' => 'Cart item not found']);
        return;
    }
    
    $db->update('cart', ['quantity' => $quantity], 'id = ?', [$cartId]);
    
    echo json_encode(['success' => true, 'message' => 'Cart updated']);
}

function removeFromCart($input) {
    global $db;
    
    $userId = $_SESSION['user_id'];
    $cartId = (int)($input['cart_id'] ?? 0);
    
    if (!$cartId) {
        echo json_encode(['success' => false, 'message' => 'Cart ID is required']);
        return;
    }
    
    // Check if cart item belongs to user
    $cartItem = $db->fetch("SELECT * FROM cart WHERE id = ? AND user_id = ?", [$cartId, $userId]);
    if (!$cartItem) {
        echo json_encode(['success' => false, 'message' => 'Cart item not found']);
        return;
    }
    
    $db->delete('cart', 'id = ?', [$cartId]);
    
    echo json_encode(['success' => true, 'message' => 'Item removed from cart']);
}

function handlePut($input) {
    updateCart($input);
}

function handleDelete($input) {
    removeFromCart($input);
}
?>
