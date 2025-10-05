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
            addToWishlist($input);
            break;
        case 'remove':
            removeFromWishlist($input);
            break;
        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
            break;
    }
}

function handleGet() {
    global $db;
    
    $userId = $_SESSION['user_id'];
    
    $wishlistItems = $db->fetchAll("
        SELECT w.*, p.title, p.price, p.slug, pi.image_path as primary_image
        FROM wishlist w
        LEFT JOIN products p ON w.product_id = p.id
        LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
        WHERE w.user_id = ?
        ORDER BY w.created_at DESC
    ", [$userId]);
    
    echo json_encode([
        'success' => true,
        'items' => $wishlistItems,
        'count' => count($wishlistItems)
    ]);
}

function addToWishlist($input) {
    global $db;
    
    $userId = $_SESSION['user_id'];
    $productId = (int)($input['product_id'] ?? 0);
    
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
    
    // Check if item already in wishlist
    $existingItem = $db->fetch("SELECT * FROM wishlist WHERE user_id = ? AND product_id = ?", [$userId, $productId]);
    
    if ($existingItem) {
        echo json_encode(['success' => false, 'message' => 'Product already in wishlist']);
        return;
    }
    
    // Add to wishlist
    $db->insert('wishlist', [
        'user_id' => $userId,
        'product_id' => $productId
    ]);
    
    echo json_encode(['success' => true, 'message' => 'Product added to wishlist']);
}

function removeFromWishlist($input) {
    global $db;
    
    $userId = $_SESSION['user_id'];
    $productId = (int)($input['product_id'] ?? 0);
    
    if (!$productId) {
        echo json_encode(['success' => false, 'message' => 'Product ID is required']);
        return;
    }
    
    // Check if wishlist item exists
    $wishlistItem = $db->fetch("SELECT * FROM wishlist WHERE user_id = ? AND product_id = ?", [$userId, $productId]);
    if (!$wishlistItem) {
        echo json_encode(['success' => false, 'message' => 'Item not in wishlist']);
        return;
    }
    
    $db->delete('wishlist', 'user_id = ? AND product_id = ?', [$userId, $productId]);
    
    echo json_encode(['success' => true, 'message' => 'Item removed from wishlist']);
}

function handleDelete($input) {
    removeFromWishlist($input);
}
?>
