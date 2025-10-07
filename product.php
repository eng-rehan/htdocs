<?php
require_once 'config/config.php';

$productId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$productId) {
    redirect('index.php');
}

// Get product details
$product = $db->fetch("
    SELECT p.*, c.name as category_name, c.slug as category_slug,
           u.company_name as seller_name, u.first_name, u.last_name
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    LEFT JOIN users u ON p.seller_id = u.id
    WHERE p.id = ? AND p.status = 'active'
", [$productId]);

if (!$product) {
    redirect('index.php');
}

// Get product images
$images = $db->fetchAll("
    SELECT * FROM product_images 
    WHERE product_id = ? 
    ORDER BY is_primary DESC, sort_order ASC
", [$productId]);

// Get product attributes
$attributes = $db->fetchAll("
    SELECT * FROM product_attributes 
    WHERE product_id = ? 
    ORDER BY attribute_name
", [$productId]);

// Get related products
$relatedProducts = $db->fetchAll("
    SELECT p.*, pi.image_path as primary_image
    FROM products p 
    LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
    WHERE p.category_id = ? AND p.id != ? AND p.status = 'active'
    ORDER BY p.created_at DESC 
    LIMIT 8
", [$product['category_id'], $productId]);

// Get reviews
$reviews = $db->fetchAll("
    SELECT r.*, u.first_name, u.last_name
    FROM reviews r 
    LEFT JOIN users u ON r.user_id = u.id
    WHERE r.product_id = ? AND r.is_approved = 1
    ORDER BY r.created_at DESC
", [$productId]);

// Calculate average rating
$avgRating = $db->fetch("
    SELECT AVG(rating) as avg_rating, COUNT(*) as total_reviews
    FROM reviews 
    WHERE product_id = ? AND is_approved = 1
", [$productId]);

$csrfToken = generateCSRFToken();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['title']); ?> - <?php echo SITE_NAME; ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($product['meta_description'] ?: $product['description']); ?>">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- Security Scripts -->
    <script>
        document.addEventListener('contextmenu', function(e) { return true; });
        document.addEventListener('copy', function(e) { e.preventDefault(); });
        document.addEventListener('paste', function(e) { e.preventDefault(); });
        document.addEventListener('cut', function(e) { e.preventDefault(); });
        document.addEventListener('dragstart', function(e) { e.preventDefault(); });
        document.addEventListener('keydown', function(e) {
            if (e.key === 'F12' || 
                (e.ctrlKey && e.shiftKey && (e.key === 'I' || e.key === 'J')) ||
                (e.ctrlKey && e.key === 'u') ||
                (e.ctrlKey && e.key === 's')) {
                e.preventDefault();
            }
            if ((e.ctrlKey && (e.key === 'c' || e.key === 'a' || e.key === 'p')) && 
                !['INPUT', 'TEXTAREA'].includes(e.target.tagName)) {
                e.preventDefault();
            }
        });
    </script>

    <!-- Header -->
    <header class="header">
        <!-- Top Header -->
        <div class="header-top">
            <div class="container">
                <div class="header-top-left">
                    <span>Welcome to Alibaba Clone</span>
                    <span>|</span>
                    <span>Global B2B sourcing platform</span>
                </div>
                <div class="header-top-right">
                    <span>Help Center</span>
                    <span>|</span>
                    <span>Contact Us</span>
                </div>
            </div>
        </div>

        <!-- Main Header -->
        <div class="header-main">
            <div class="container">
                <!-- Logo -->
                <a href="index.php" class="logo">
                    <div class="logo-icon">A</div>
                    Alibaba Clone
                </a>

                <!-- Search Bar -->
                <div class="search-container">
                    <form class="search-form" action="index.php" method="GET">
                        <input type="text" name="search" class="search-input" 
                               placeholder="Search for products, suppliers, manufacturers...">
                        <button type="submit" class="search-button">
                            <i class="fas fa-search"></i>
                            Search
                        </button>
                    </form>
                </div>

                <!-- Header Actions -->
                <div class="header-actions">
                    <div class="delivery-info">
                        <i class="fas fa-flag"></i>
                        <span>Deliver to: IN</span>
                    </div>
                    <div class="language-selector">
                        <i class="fas fa-globe"></i>
                        <span>English-INR</span>
                    </div>
                    <div class="header-icons">
                        <i class="fas fa-shopping-cart header-icon"></i>
                        <i class="fas fa-heart header-icon"></i>
                    </div>
                    <div class="auth-buttons">
                        <?php if (isLoggedIn()): ?>
                            <a href="profile.php" class="btn-signin">
                                <i class="fas fa-user"></i>
                                My Account
                            </a>
                            <a href="logout.php" class="btn-signin">Logout</a>
                        <?php else: ?>
                            <a href="login.php" class="btn-signin">
                                <i class="fas fa-user"></i>
                                Sign in
                            </a>
                            <a href="register.php" class="btn-register">Create account</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="navbar">
            <div class="container">
                <div class="nav-left">
                    <a href="#" class="nav-item">
                        <i class="fas fa-bars"></i>
                        All categories
                    </a>
                    <a href="#" class="nav-item">Featured selections</a>
                    <a href="#" class="nav-item">Order protections</a>
                </div>
                <div class="nav-right">
                    <a href="#" class="nav-item">AI sourcing agent</a>
                    <a href="#" class="nav-item">Buyer Central</a>
                    <a href="#" class="nav-item">Help Center</a>
                    <a href="#" class="nav-item">App & extension</a>
                    <a href="#" class="nav-item">Become a supplier</a>
                </div>
            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <!-- Breadcrumb -->
            <div class="breadcrumb">
                <a href="index.php">Home</a>
                <span> > </span>
                <a href="index.php?category=<?php echo $product['category_slug']; ?>"><?php echo htmlspecialchars($product['category_name']); ?></a>
                <span> > </span>
                <span><?php echo htmlspecialchars($product['title']); ?></span>
            </div>

            <!-- Product Details -->
            <div class="product-detail-container">
                <div class="product-images">
                    <div class="main-image">
                        <?php if (!empty($images)): ?>
                            <?php if (strpos($images[0]['image_path'], 'http') === 0): ?>
                                <img id="mainImage" src="<?php echo htmlspecialchars($images[0]['image_path']); ?>" 
                                     alt="<?php echo htmlspecialchars($product['title']); ?>">
                            <?php else: ?>
                                <img id="mainImage" src="uploads/<?php echo htmlspecialchars($images[0]['image_path']); ?>" 
                                     alt="<?php echo htmlspecialchars($product['title']); ?>">
                            <?php endif; ?>
                        <?php else: ?>
                            <img id="mainImage" src="assets/images/placeholder.jpg" 
                                 alt="<?php echo htmlspecialchars($product['title']); ?>">
                        <?php endif; ?>
                        <div class="image-zoom">
                            <i class="fas fa-search-plus"></i>
                        </div>
                    </div>
                    
                    <?php if (count($images) > 1): ?>
                        <div class="thumbnail-images">
                            <?php foreach ($images as $index => $image): ?>
                                <?php if (strpos($image['image_path'], 'http') === 0): ?>
                                    <img src="<?php echo htmlspecialchars($image['image_path']); ?>" 
                                         alt="<?php echo htmlspecialchars($image['alt_text'] ?: $product['title']); ?>"
                                         class="thumbnail <?php echo $index === 0 ? 'active' : ''; ?>"
                                         onclick="changeMainImage(this)">
                                <?php else: ?>
                                    <img src="uploads/<?php echo htmlspecialchars($image['image_path']); ?>" 
                                         alt="<?php echo htmlspecialchars($image['alt_text'] ?: $product['title']); ?>"
                                         class="thumbnail <?php echo $index === 0 ? 'active' : ''; ?>"
                                         onclick="changeMainImage(this)">
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="product-info">
                    <h1 class="product-title"><?php echo htmlspecialchars($product['title']); ?></h1>
                    
                    <!-- Rating and Reviews -->
                    <div class="product-rating-section">
                        <div class="rating-stars">
                            <?php 
                            $rating = round($avgRating['avg_rating'] ?? 0);
                            for ($i = 1; $i <= 5; $i++): 
                            ?>
                                <i class="fas fa-star <?php echo $i <= $rating ? 'star-filled' : 'star-empty'; ?>"></i>
                            <?php endfor; ?>
                            <span class="rating-text">(<?php echo $avgRating['total_reviews'] ?? 0; ?> reviews)</span>
                        </div>
                    </div>

                    <!-- Price -->
                    <div class="product-price-section">
                        <div class="price-main">
                            <?php echo formatPrice($product['price']); ?>
                            <?php if ($product['max_order_quantity']): ?>
                                - <?php echo formatPrice($product['max_order_quantity']); ?>
                            <?php endif; ?>
                        </div>
                        <div class="price-unit">per piece</div>
                    </div>

                    <!-- Product Attributes -->
                    <?php if (!empty($attributes)): ?>
                        <div class="product-attributes">
                            <h3>Product Details</h3>
                            <div class="attributes-grid">
                                <?php foreach ($attributes as $attr): ?>
                                    <div class="attribute-item">
                                        <span class="attr-name"><?php echo htmlspecialchars($attr['attribute_name']); ?>:</span>
                                        <span class="attr-value"><?php echo htmlspecialchars($attr['attribute_value']); ?></span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Quantity and Order -->
                    <div class="product-order">
                        <div class="quantity-selector">
                            <label>Quantity:</label>
                            <div class="quantity-input">
                                <button type="button" onclick="decreaseQuantity()">-</button>
                                <input type="number" id="quantity" value="<?php echo $product['min_order_quantity']; ?>" 
                                       min="<?php echo $product['min_order_quantity']; ?>"
                                       max="<?php echo $product['max_order_quantity'] ?: 9999; ?>">
                                <button type="button" onclick="increaseQuantity()">+</button>
                            </div>
                            <span class="min-order">Min. Order: <?php echo $product['min_order_quantity']; ?> pieces</span>
                        </div>

                        <div class="order-buttons">
                            <button class="btn btn-primary btn-large" onclick="addToCart()">
                                <i class="fas fa-shopping-cart"></i>
                                Add to Cart
                            </button>
                            <button class="btn btn-outline btn-large" onclick="addToWishlist()">
                                <i class="fas fa-heart"></i>
                                Add to Wishlist
                            </button>
                            <button class="btn btn-secondary btn-large" onclick="contactSupplier()">
                                <i class="fas fa-envelope"></i>
                                Contact Supplier
                            </button>
                        </div>
                    </div>

                    <!-- Seller Info -->
                    <div class="seller-info">
                        <h3>Seller Information</h3>
                        <div class="seller-details">
                            <div class="seller-name"><?php echo htmlspecialchars($product['seller_name']); ?></div>
                            <div class="seller-contact">
                                <span><?php echo htmlspecialchars($product['first_name'] . ' ' . $product['last_name']); ?></span>
                                <button class="btn btn-outline btn-small">View Profile</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Product Tabs -->
            <div class="product-tabs">
                <div class="tab-headers">
                    <button class="tab-header active" onclick="showTab('description')">Description</button>
                    <button class="tab-header" onclick="showTab('specifications')">Specifications</button>
                    <button class="tab-header" onclick="showTab('reviews')">Reviews (<?php echo $avgRating['total_reviews'] ?? 0; ?>)</button>
                    <button class="tab-header" onclick="showTab('shipping')">Shipping & Payment</button>
                </div>

                <div class="tab-content">
                    <div id="description" class="tab-panel active">
                        <h3>Product Description</h3>
                        <div class="description-content">
                            <?php echo nl2br(htmlspecialchars($product['description'])); ?>
                        </div>
                    </div>

                    <div id="specifications" class="tab-panel">
                        <h3>Specifications</h3>
                        <div class="specifications-content">
                            <?php if (!empty($attributes)): ?>
                                <table class="specs-table">
                                    <?php foreach ($attributes as $attr): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($attr['attribute_name']); ?></td>
                                            <td><?php echo htmlspecialchars($attr['attribute_value']); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </table>
                            <?php else: ?>
                                <p>No specifications available.</p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div id="reviews" class="tab-panel">
                        <h3>Customer Reviews</h3>
                        <div class="reviews-content">
                            <?php if (!empty($reviews)): ?>
                                <?php foreach ($reviews as $review): ?>
                                    <div class="review-item">
                                        <div class="review-header">
                                            <div class="reviewer-name"><?php echo htmlspecialchars($review['first_name'] . ' ' . $review['last_name']); ?></div>
                                            <div class="review-rating">
                                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                                    <i class="fas fa-star <?php echo $i <= $review['rating'] ? 'star-filled' : 'star-empty'; ?>"></i>
                                                <?php endfor; ?>
                                            </div>
                                            <div class="review-date"><?php echo timeAgo($review['created_at']); ?></div>
                                        </div>
                                        <?php if ($review['title']): ?>
                                            <h4 class="review-title"><?php echo htmlspecialchars($review['title']); ?></h4>
                                        <?php endif; ?>
                                        <div class="review-comment"><?php echo nl2br(htmlspecialchars($review['comment'])); ?></div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p>No reviews yet. Be the first to review this product!</p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div id="shipping" class="tab-panel">
                        <h3>Shipping & Payment</h3>
                        <div class="shipping-content">
                            <div class="shipping-info">
                                <h4>Shipping Information</h4>
                                <ul>
                                    <li>Free shipping on orders over $100</li>
                                    <li>Standard shipping: 5-7 business days</li>
                                    <li>Express shipping: 2-3 business days</li>
                                    <li>Worldwide shipping available</li>
                                </ul>
                            </div>
                            <div class="payment-info">
                                <h4>Payment Methods</h4>
                                <ul>
                                    <li>Credit Card (Visa, Mastercard, American Express)</li>
                                    <li>PayPal</li>
                                    <li>Bank Transfer</li>
                                    <li>Alibaba Trade Assurance</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Related Products -->
            <?php if (!empty($relatedProducts)): ?>
                <div class="related-products">
                    <h2>Related Products</h2>
                    <div class="product-grid">
                        <?php foreach ($relatedProducts as $related): ?>
                            <div class="product-card" onclick="viewProduct(<?php echo $related['id']; ?>)">
                                <div class="product-image">
                                    <?php if ($related['primary_image']): ?>
                                        <?php if (strpos($related['primary_image'], 'http') === 0): ?>
                                            <img src="<?php echo htmlspecialchars($related['primary_image']); ?>" 
                                                 alt="<?php echo htmlspecialchars($related['title']); ?>">
                                        <?php else: ?>
                                            <img src="uploads/<?php echo htmlspecialchars($related['primary_image']); ?>" 
                                                 alt="<?php echo htmlspecialchars($related['title']); ?>">
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <img src="assets/images/placeholder.jpg" 
                                             alt="<?php echo htmlspecialchars($related['title']); ?>">
                                    <?php endif; ?>
                                </div>
                                <div class="product-info">
                                    <h3 class="product-title"><?php echo htmlspecialchars($related['title']); ?></h3>
                                    <div class="product-price">
                                        <?php echo formatPrice($related['price']); ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Get support</h3>
                    <ul>
                        <li><a href="#">Help Center</a></li>
                        <li><a href="#">Live chat</a></li>
                        <li><a href="#">Check order status</a></li>
                        <li><a href="#">Refunds</a></li>
                        <li><a href="#">Report abuse</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Payments and protections</h3>
                    <ul>
                        <li><a href="#">Safe and easy payments</a></li>
                        <li><a href="#">Money-back policy</a></li>
                        <li><a href="#">On-time shipping</a></li>
                        <li><a href="#">After-sales protections</a></li>
                        <li><a href="#">Product monitoring services</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Source on Alibaba.com</h3>
                    <ul>
                        <li><a href="#">Request for Quotation</a></li>
                        <li><a href="#">Membership program</a></li>
                        <li><a href="#">Sales tax and VAT</a></li>
                        <li><a href="#">Alibaba.com Reads</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Sell on Alibaba.com</h3>
                    <ul>
                        <li><a href="#">Start selling</a></li>
                        <li><a href="#">Seller Central</a></li>
                        <li><a href="#">Become a Verified Supplier</a></li>
                        <li><a href="#">Partnerships</a></li>
                        <li><a href="#">Download the app for suppliers</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Get to know us</h3>
                    <ul>
                        <li><a href="#">About Alibaba.com</a></li>
                        <li><a href="#">Corporate responsibility</a></li>
                        <li><a href="#">News center</a></li>
                        <li><a href="#">Careers</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2024 Alibaba Clone. All rights reserved.</p>
                <p>
                    <a href="#">Legal Notice</a> |
                    <a href="#">Product Listing Policy</a> |
                    <a href="#">Intellectual Property Protection</a> |
                    <a href="#">Privacy Policy</a> |
                    <a href="#">Terms of Use</a>
                </p>
            </div>
        </div>
    </footer>

    <style>
        .product-detail-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin: 30px 0;
        }

        .product-images {
            position: sticky;
            top: 100px;
        }

        .main-image {
            position: relative;
            width: 100%;
            height: 400px;
            border: 1px solid #e5e5e5;
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 15px;
        }

        .main-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .image-zoom {
            position: absolute;
            top: 10px;
            right: 10px;
            background: rgba(0,0,0,0.7);
            color: white;
            padding: 8px;
            border-radius: 4px;
            cursor: pointer;
        }

        .thumbnail-images {
            display: flex;
            gap: 10px;
            overflow-x: auto;
        }

        .thumbnail {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border: 2px solid transparent;
            border-radius: 4px;
            cursor: pointer;
            transition: border-color 0.3s;
        }

        .thumbnail.active {
            border-color: #ff6600;
        }

        .product-info {
            padding: 20px 0;
        }

        .product-title {
            font-size: 24px;
            font-weight: bold;
            color: #333;
            margin-bottom: 15px;
            line-height: 1.3;
        }

        .product-rating-section {
            margin-bottom: 20px;
        }

        .rating-stars {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .star-filled {
            color: #ffc107;
        }

        .star-empty {
            color: #ddd;
        }

        .rating-text {
            margin-left: 10px;
            color: #666;
            font-size: 14px;
        }

        .product-price-section {
            margin-bottom: 30px;
        }

        .price-main {
            font-size: 28px;
            font-weight: bold;
            color: #ff6600;
            margin-bottom: 5px;
        }

        .price-unit {
            color: #666;
            font-size: 14px;
        }

        .product-attributes {
            margin-bottom: 30px;
            padding: 20px;
            background: #f8f8f8;
            border-radius: 8px;
        }

        .product-attributes h3 {
            margin-bottom: 15px;
            color: #333;
        }

        .attributes-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .attribute-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #e5e5e5;
        }

        .attr-name {
            font-weight: 500;
            color: #666;
        }

        .attr-value {
            color: #333;
        }

        .product-order {
            margin-bottom: 30px;
            padding: 20px;
            background: #f8f8f8;
            border-radius: 8px;
        }

        .quantity-selector {
            margin-bottom: 20px;
        }

        .quantity-selector label {
            display: block;
            margin-bottom: 10px;
            font-weight: 500;
        }

        .quantity-input {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
        }

        .quantity-input button {
            width: 35px;
            height: 35px;
            border: 1px solid #ddd;
            background: white;
            cursor: pointer;
            border-radius: 4px;
        }

        .quantity-input input {
            width: 80px;
            text-align: center;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .min-order {
            font-size: 12px;
            color: #666;
        }

        .order-buttons {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .seller-info {
            padding: 20px;
            background: #f8f8f8;
            border-radius: 8px;
        }

        .seller-info h3 {
            margin-bottom: 15px;
            color: #333;
        }

        .seller-name {
            font-weight: bold;
            margin-bottom: 10px;
        }

        .seller-contact {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .product-tabs {
            margin: 40px 0;
        }

        .tab-headers {
            display: flex;
            border-bottom: 1px solid #e5e5e5;
            margin-bottom: 20px;
        }

        .tab-header {
            padding: 15px 25px;
            border: none;
            background: none;
            cursor: pointer;
            font-size: 16px;
            color: #666;
            border-bottom: 2px solid transparent;
            transition: all 0.3s;
        }

        .tab-header.active {
            color: #ff6600;
            border-bottom-color: #ff6600;
        }

        .tab-panel {
            display: none;
            padding: 20px 0;
        }

        .tab-panel.active {
            display: block;
        }

        .specs-table {
            width: 100%;
            border-collapse: collapse;
        }

        .specs-table td {
            padding: 10px;
            border-bottom: 1px solid #e5e5e5;
        }

        .specs-table td:first-child {
            font-weight: 500;
            color: #666;
            width: 30%;
        }

        .review-item {
            padding: 20px 0;
            border-bottom: 1px solid #e5e5e5;
        }

        .review-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .reviewer-name {
            font-weight: bold;
        }

        .review-date {
            color: #666;
            font-size: 14px;
        }

        .review-title {
            margin-bottom: 10px;
            color: #333;
        }

        .review-comment {
            color: #666;
            line-height: 1.6;
        }

        .shipping-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }

        .shipping-info h4, .payment-info h4 {
            margin-bottom: 15px;
            color: #333;
        }

        .shipping-info ul, .payment-info ul {
            list-style: none;
            padding: 0;
        }

        .shipping-info li, .payment-info li {
            padding: 5px 0;
            color: #666;
        }

        .related-products {
            margin: 40px 0;
        }

        .related-products h2 {
            margin-bottom: 20px;
            color: #333;
        }

        @media (max-width: 768px) {
            .product-detail-container {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .product-images {
                position: static;
            }

            .attributes-grid {
                grid-template-columns: 1fr;
            }

            .shipping-content {
                grid-template-columns: 1fr;
            }

            .tab-headers {
                flex-wrap: wrap;
            }

            .tab-header {
                padding: 10px 15px;
                font-size: 14px;
            }
        }
    </style>

    <script>
        function changeMainImage(thumbnail) {
            const mainImage = document.getElementById('mainImage');
            mainImage.src = thumbnail.src;
            
            // Update active thumbnail
            document.querySelectorAll('.thumbnail').forEach(t => t.classList.remove('active'));
            thumbnail.classList.add('active');
        }

        function increaseQuantity() {
            const quantityInput = document.getElementById('quantity');
            const currentValue = parseInt(quantityInput.value);
            const maxValue = parseInt(quantityInput.max);
            if (currentValue < maxValue) {
                quantityInput.value = currentValue + 1;
            }
        }

        function decreaseQuantity() {
            const quantityInput = document.getElementById('quantity');
            const currentValue = parseInt(quantityInput.value);
            const minValue = parseInt(quantityInput.min);
            if (currentValue > minValue) {
                quantityInput.value = currentValue - 1;
            }
        }

        function showTab(tabName) {
            // Hide all tab panels
            document.querySelectorAll('.tab-panel').forEach(panel => {
                panel.classList.remove('active');
            });
            
            // Remove active class from all headers
            document.querySelectorAll('.tab-header').forEach(header => {
                header.classList.remove('active');
            });
            
            // Show selected tab panel
            document.getElementById(tabName).classList.add('active');
            
            // Add active class to clicked header
            event.target.classList.add('active');
        }

        function addToCart() {
            const quantity = document.getElementById('quantity').value;
            const productId = <?php echo $productId; ?>;
            
            if (!<?php echo isLoggedIn() ? 'true' : 'false'; ?>) {
                alert('Please login to add items to cart');
                window.location.href = 'login.php';
                return;
            }
            
            // AJAX call to add to cart
            fetch('api/cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: 'add',
                    product_id: productId,
                    quantity: quantity
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Product added to cart successfully!');
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                alert('Error adding to cart');
            });
        }

        function addToWishlist() {
            const productId = <?php echo $productId; ?>;
            
            if (!<?php echo isLoggedIn() ? 'true' : 'false'; ?>) {
                alert('Please login to add items to wishlist');
                window.location.href = 'login.php';
                return;
            }
            
            // AJAX call to add to wishlist
            fetch('api/wishlist.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: 'add',
                    product_id: productId
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Product added to wishlist successfully!');
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                alert('Error adding to wishlist');
            });
        }

        function contactSupplier() {
            alert('Contact supplier functionality would be implemented here');
        }

        function viewProduct(productId) {
            window.location.href = 'product.php?id=' + productId;
        }
    </script>
</body>
</html>
