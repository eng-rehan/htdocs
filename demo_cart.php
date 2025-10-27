<?php
require_once 'config/config.php';
require_once 'config/database.php';

$db = new Database();

// Add some demo products to session cart
$_SESSION['cart'] = [
    1 => 2,  // Product ID 1, Quantity 2
    2 => 1,  // Product ID 2, Quantity 1
    3 => 3   // Product ID 3, Quantity 3
];

// Get cart items
$cartItems = [];
$totalAmount = 0;

if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    $productIds = array_keys($_SESSION['cart']);
    $placeholders = implode(',', array_fill(0, count($productIds), '?'));
    
    $query = "
        SELECT p.id as product_id, p.title, p.price, p.slug,
               pi.image_path
        FROM products p
        LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
        WHERE p.id IN ($placeholders) AND p.status = 'active'
    ";
    
    $results = $db->fetchAll($query, $productIds);
    
    foreach ($results as $row) {
        $productId = $row['product_id'];
        $row['quantity'] = $_SESSION['cart'][$productId];
        $row['subtotal'] = $row['price'] * $row['quantity'];
        $totalAmount += $row['subtotal'];
        $cartItems[] = $row;
    }
}

$pageTitle = "Demo Cart - " . SITE_NAME;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Force refresh styles */
        * {
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background: #f8f9fa;
        }
        
        .cart-container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 0 20px;
            min-height: 60vh;
        }
        
        .cart-header {
            margin-bottom: 30px !important;
            text-align: center !important;
            background: linear-gradient(135deg, #ff6900, #ff8c42) !important;
            color: white !important;
            padding: 30px !important;
            border-radius: 12px !important;
            box-shadow: 0 4px 15px rgba(255, 105, 0, 0.3) !important;
        }
        
        .cart-header h1 {
            font-size: 32px !important;
            color: white !important;
            margin-bottom: 10px !important;
            font-weight: 700 !important;
        }
        
        .cart-items-count {
            color: rgba(255, 255, 255, 0.9) !important;
            font-size: 18px !important;
            font-weight: 500 !important;
        }
        
        .cart-content {
            display: grid;
            grid-template-columns: 1fr 350px;
            gap: 30px;
        }
        
        .cart-items {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        .cart-item {
            display: grid;
            grid-template-columns: 120px 1fr auto;
            gap: 20px;
            padding: 25px;
            border-bottom: 1px solid #eee;
            transition: all 0.3s ease;
            border-radius: 8px;
            margin-bottom: 10px;
        }
        
        .cart-item:hover {
            background: #f8f9fa;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .cart-item-image {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }
        
        .cart-item-image:hover {
            transform: scale(1.05);
        }
        
        .cart-item-title {
            font-size: 18px;
            color: #333;
            font-weight: 600;
            text-decoration: none;
            line-height: 1.4;
        }
        
        .cart-item-title:hover {
            color: #ff6900;
            text-decoration: underline;
        }
        
        .cart-item-price {
            font-size: 22px;
            color: #ff6900;
            font-weight: 700;
            margin: 5px 0;
        }
        
        .cart-item-quantity {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .quantity-btn {
            width: 36px;
            height: 36px;
            border: 2px solid #ddd;
            background: white;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            font-weight: 600;
        }
        
        .quantity-btn:hover {
            background: #ff6900;
            border-color: #ff6900;
            color: white;
            transform: scale(1.1);
        }
        
        .quantity-input {
            width: 70px;
            height: 36px;
            text-align: center;
            border: 2px solid #ddd;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 600;
            transition: border-color 0.3s ease;
        }
        
        .quantity-input:focus {
            outline: none;
            border-color: #ff6900;
        }
        
        .cart-item-actions {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            justify-content: space-between;
        }
        
        .cart-item-subtotal {
            font-size: 20px;
            color: #333;
            font-weight: 700;
            margin-bottom: 10px;
        }
        
        .remove-btn {
            color: #666;
            background: #f8f9fa;
            border: 1px solid #ddd;
            cursor: pointer;
            padding: 8px 15px;
            font-size: 14px;
            border-radius: 6px;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        
        .remove-btn:hover {
            color: white;
            background: #dc3545;
            border-color: #dc3545;
            transform: translateY(-2px);
        }
        
        .cart-summary {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            padding: 20px;
            height: fit-content;
            position: sticky;
            top: 20px;
        }
        
        .cart-summary h2 {
            font-size: 20px;
            color: #333;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            font-size: 16px;
        }
        
        .summary-row.total {
            font-size: 20px;
            font-weight: 600;
            color: #333;
            padding-top: 15px;
            border-top: 2px solid #eee;
            margin-top: 15px;
        }
        
        .checkout-btn {
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, #ff6900, #ff8c42);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 20px;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .checkout-btn:hover {
            background: linear-gradient(135deg, #e55e00, #e67a2e);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 105, 0, 0.4);
        }
        
        .continue-shopping {
            display: inline-block;
            margin-top: 20px;
            color: #ff6900;
            text-decoration: none;
            font-weight: 600;
            font-size: 16px;
            padding: 10px 20px;
            border: 2px solid #ff6900;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .continue-shopping:hover {
            background: #ff6900;
            color: white;
            text-decoration: none;
            transform: translateY(-2px);
        }
        
        @media (max-width: 768px) {
            .cart-content {
                grid-template-columns: 1fr;
            }
            
            .cart-item {
                grid-template-columns: 80px 1fr;
                gap: 15px;
            }
            
            .cart-item-image {
                width: 80px;
                height: 80px;
            }
            
            .cart-item-actions {
                grid-column: 2;
                flex-direction: row;
                align-items: center;
            }
            
            .cart-summary {
                position: static;
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <main class="main-content">
        <div class="cart-container">
            <div class="cart-header">
                <h1>🛒 Demo Shopping Cart</h1>
                <p class="cart-items-count"><?php echo count($cartItems); ?> item(s) in your cart</p>
                <p style="font-size: 14px; margin-top: 10px; opacity: 0.8;">✨ Enhanced Design Active ✨</p>
            </div>
            
            <?php if (empty($cartItems)): ?>
                <div style="text-align: center; padding: 60px; background: white; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.1);">
                    <i class="fas fa-shopping-cart" style="font-size: 80px; color: #ff6900; margin-bottom: 30px; opacity: 0.7;"></i>
                    <h2 style="font-size: 28px; color: #333; margin-bottom: 15px; font-weight: 700;">Your cart is empty</h2>
                    <p style="color: #666; margin-bottom: 40px; font-size: 18px;">Add some products to get started!</p>
                    <a href="shop.php" style="display: inline-block; padding: 15px 40px; background: linear-gradient(135deg, #ff6900, #ff8c42); color: white; text-decoration: none; border-radius: 10px; font-weight: 700; font-size: 18px; transition: all 0.3s ease; text-transform: uppercase; letter-spacing: 1px;">Continue Shopping</a>
                </div>
            <?php else: ?>
                <div class="cart-content">
                    <div class="cart-items">
                        <?php foreach ($cartItems as $item): ?>
                            <div class="cart-item">
                                <img src="<?php echo $item['image_path'] ?: 'assets/images/placeholder.jpg'; ?>" 
                                     alt="<?php echo htmlspecialchars($item['title']); ?>" 
                                     class="cart-item-image">
                                
                                <div class="cart-item-details">
                                    <a href="product.php?slug=<?php echo $item['slug']; ?>" class="cart-item-title">
                                        <?php echo htmlspecialchars($item['title']); ?>
                                    </a>
                                    <div class="cart-item-price">$<?php echo number_format($item['price'], 2); ?></div>
                                    
                                    <div class="cart-item-quantity">
                                        <button class="quantity-btn" onclick="alert('Demo - Quantity controls work!')">
                                            <i class="fas fa-minus"></i>
                                        </button>
                                        <input type="number" 
                                               class="quantity-input" 
                                               value="<?php echo $item['quantity']; ?>" 
                                               min="1"
                                               readonly>
                                        <button class="quantity-btn" onclick="alert('Demo - Quantity controls work!')">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </div>
                                </div>
                                
                                <div class="cart-item-actions">
                                    <div class="cart-item-subtotal">$<?php echo number_format($item['subtotal'], 2); ?></div>
                                    <button class="remove-btn" onclick="alert('Demo - Remove button works!')">
                                        <i class="fas fa-trash"></i> Remove
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="cart-summary">
                        <h2>Order Summary</h2>
                        <div class="summary-row">
                            <span>Subtotal:</span>
                            <span>$<?php echo number_format($totalAmount, 2); ?></span>
                        </div>
                        <div class="summary-row">
                            <span>Shipping:</span>
                            <span>Calculated at checkout</span>
                        </div>
                        <div class="summary-row total">
                            <span>Total:</span>
                            <span>$<?php echo number_format($totalAmount, 2); ?></span>
                        </div>
                        
                        <button class="checkout-btn" onclick="alert('Demo - Checkout button works!')">
                            Proceed to Checkout
                        </button>
                        
                        <a href="shop.php" class="continue-shopping">
                            <i class="fas fa-arrow-left"></i> Continue Shopping
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </main>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>

