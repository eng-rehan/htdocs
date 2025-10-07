<?php
require_once 'config/config.php';

// Get featured products for homepage
$featuredProducts = $db->fetchAll("
    SELECT p.*, c.name as category_name, 
               pi.image_path as primary_image
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id 
        LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
    WHERE p.status = 'active' AND p.featured = 1
        ORDER BY p.created_at DESC 
    LIMIT 8
");

// Get categories for homepage
$categories = $db->fetchAll("SELECT * FROM categories WHERE is_active = 1 ORDER BY sort_order, name LIMIT 8");

// Security token
$csrfToken = generateCSRFToken();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - Global B2B Sourcing Platform</title>
    <meta name="description" content="<?php echo SITE_DESCRIPTION; ?>">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- Security Scripts -->
    <script>
        // Force enable right-click - completely remove all blocks
        document.addEventListener('contextmenu', function(e) {
            e.stopPropagation();
            e.stopImmediatePropagation();
            return true;
        }, true);

        // Override any existing blocks
        document.oncontextmenu = null;
        document.body.oncontextmenu = null;
        
        // Force enable
        document.oncontextmenu = function() {
            return true;
        };

        // Additional override for stubborn blocks
        window.addEventListener('load', function() {
            document.oncontextmenu = function() { return true; };
            document.body.oncontextmenu = function() { return true; };
            document.documentElement.oncontextmenu = function() { return true; };
        });

        // Keep other security features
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

    <!-- Mobile Header -->
    <div class="flipkart-mobile-header">
        <!-- Hamburger Menu (Left) -->
        <button class="flipkart-menu-btn" id="flipkartMobileMenuToggle">
            <i class="fas fa-bars"></i>
        </button>
        
        <!-- Logo -->
        <a href="index.php" class="flipkart-logo">
            <div class="flipkart-logo-icon">A</div>
            <span class="logo-text">Alibaba</span>
        </a>
        
        <!-- Blank Space (flex-grow) -->
        <div class="header-spacer"></div>
        
        <!-- Login Icon with Text -->
        <?php if (isLoggedIn()): ?>
            <a href="profile.php" class="mobile-login-btn">
                <i class="fas fa-user"></i>
                <span>Account</span>
            </a>
        <?php else: ?>
            <a href="login.php" class="mobile-login-btn">
                <i class="fas fa-sign-in-alt"></i>
                <span>Login</span>
            </a>
        <?php endif; ?>
        
        <!-- Cart Icon -->
        <a href="cart.php" class="flipkart-cart-btn">
            <i class="fas fa-shopping-cart"></i>
            <span class="flipkart-cart-count">0</span>
        </a>
    </div>

    <!-- Header -->
    <header class="header">
        <!-- Top Header -->
        <div class="header-top">
            <div class="container">
                <div class="header-top-left">
                    <span>🛍️ Welcome to <?php echo SITE_NAME; ?></span>
                    <span>|</span>
                    <span>Your favorite online shopping destination</span>
                </div>
                <div class="header-top-right">
                    <a href="#">Help Center</a>
                    <span>|</span>
                    <a href="#">Track Your Order</a>
                    <span>|</span>
                    <a href="#">Contact Us</a>
                </div>
            </div>
        </div>

        <!-- Main Header -->
        <div class="header-main">
            <!-- Search Bar -->
            <div class="search-container">
                <form class="search-form" action="shop.php" method="GET">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" name="search" class="search-input" 
                           placeholder="Search for products, suppliers, manufacturers...">
                </form>
            </div>
        </div>

        <!-- Mobile Navigation Menu -->
        <div class="mobile-nav" id="mobileNav">
            <div class="mobile-nav-header">
                <div class="mobile-nav-logo">
                    <div class="logo-icon">A</div>
                    <?php echo SITE_NAME; ?>
                </div>
                <button class="mobile-nav-close" id="mobileNavClose">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <div class="mobile-nav-content">
                <div class="mobile-search">
                    <form class="mobile-search-form" action="shop.php" method="GET">
                        <input type="text" name="search" class="mobile-search-input" 
                               placeholder="Search products...">
                        <button type="submit" class="mobile-search-button">
                            <i class="fas fa-search"></i>
                        </button>
                    </form>
                </div>
                
                <div class="mobile-nav-links">
                    <a href="index.php" class="mobile-nav-link">
                        <i class="fas fa-home"></i>
                        Home
                    </a>
                    <a href="shop.php" class="mobile-nav-link">
                        <i class="fas fa-shopping-bag"></i>
                        Shop
                    </a>
                </div>
                
                <!-- Alibaba-style Navigation Menu -->
                <div class="mobile-alibaba-nav">
                    <h3 class="mobile-nav-section-title">Navigation</h3>
                    <div class="mobile-nav-section">
                        <a href="#" class="mobile-nav-item">
                            <i class="fas fa-th-large"></i>
                            All categories
                        </a>
                        <a href="#" class="mobile-nav-item">
                            <i class="fas fa-star"></i>
                            Featured selections
                        </a>
                    </div>
                    
                    <div class="mobile-nav-section">
                        <a href="#" class="mobile-nav-item">
                            <i class="fas fa-shield-alt"></i>
                            Order protections
                        </a>
                        <a href="#" class="mobile-nav-item">
                            <i class="fas fa-robot"></i>
                            AI sourcing agent
                        </a>
                        <a href="#" class="mobile-nav-item">
                            <i class="fas fa-user-tie"></i>
                            Buyer Central
                        </a>
                    </div>
                    
                    <div class="mobile-nav-section">
                        <a href="#" class="mobile-nav-item">
                            <i class="fas fa-mobile-alt"></i>
                            App & extension
                        </a>
                        <a href="#" class="mobile-nav-item">
                            <i class="fas fa-store"></i>
                            Become a supplier
                        </a>
                        <a href="#" class="mobile-nav-item">
                            <i class="fas fa-question-circle"></i>
                            Help Center
                        </a>
                    </div>
                </div>
                
                <!-- Mobile Categories -->
                <div class="mobile-categories">
                    <h3 class="mobile-categories-title">Categories</h3>
                    <div class="mobile-categories-grid">
                        <a href="shop.php?category=electronics" class="mobile-category-item">
                            <div class="mobile-category-image">
                                <img src="https://images.unsplash.com/photo-1498049794561-7780e7231661?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80" alt="Electronics">
                            </div>
                            <span>Electronics</span>
                        </a>
                        <a href="shop.php?category=fashion" class="mobile-category-item">
                            <div class="mobile-category-image">
                                <img src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80" alt="Fashion">
                            </div>
                            <span>Fashion</span>
                        </a>
                        <a href="shop.php?category=home-garden" class="mobile-category-item">
                            <div class="mobile-category-image">
                                <img src="https://images.unsplash.com/photo-1586023492125-27b2c045efd7?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80" alt="Home & Garden">
                            </div>
                            <span>Home & Garden</span>
                        </a>
                        <a href="shop.php?category=sports-fitness" class="mobile-category-item">
                            <div class="mobile-category-image">
                                <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80" alt="Sports & Fitness">
                            </div>
                            <span>Sports & Fitness</span>
                        </a>
                        <a href="shop.php?category=beauty-care" class="mobile-category-item">
                            <div class="mobile-category-image">
                                <img src="https://images.unsplash.com/photo-1596462502278-27bfdc403348?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80" alt="Beauty & Care">
                            </div>
                            <span>Beauty & Care</span>
                        </a>
                        <a href="shop.php?category=books-media" class="mobile-category-item">
                            <div class="mobile-category-image">
                                <img src="https://images.unsplash.com/photo-1481627834876-b7833e8f5570?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80" alt="Books & Media">
                            </div>
                            <span>Books & Media</span>
                        </a>
                        <a href="shop.php?category=automotive" class="mobile-category-item">
                            <div class="mobile-category-image">
                                <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80" alt="Automotive">
                            </div>
                            <span>Automotive</span>
                        </a>
                        <a href="shop.php?category=grocery" class="mobile-category-item">
                            <div class="mobile-category-image">
                                <img src="https://images.unsplash.com/photo-1542838132-92c53300491e?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80" alt="Grocery">
                            </div>
                            <span>Grocery</span>
                        </a>
                    </div>
                </div>
                
                <div class="mobile-nav-auth">
                    <?php if (isLoggedIn()): ?>
                        <a href="profile.php" class="mobile-auth-btn mobile-profile">
                            <i class="fas fa-user"></i>
                            My Account
                        </a>
                        <a href="logout.php" class="mobile-auth-btn mobile-logout">
                            <i class="fas fa-sign-out-alt"></i>
                            Logout
                        </a>
                    <?php else: ?>
                        <a href="login.php" class="mobile-auth-btn mobile-login">
                            <i class="fas fa-sign-in-alt"></i>
                            Sign In
                        </a>
                        <a href="register.php" class="mobile-auth-btn mobile-register">
                            <i class="fas fa-user-plus"></i>
                            Create Account
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>


    <!-- Image Slider -->
    <section class="image-slider">
        <div class="slider-container">
            <div class="slider-wrapper">
                <div class="slide active">
                    <img src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80" alt="Shopping Experience">
                    <div class="slide-content">
                        <h2>Electronics & Gadgets</h2>
                        <p>Latest smartphones, laptops, and tech accessories</p>
                        <a href="shop.php" class="slide-btn">Shop Now</a>
                </div>
                </div>
                <div class="slide">
                    <img src="https://images.unsplash.com/photo-1445205170230-053b83016050?ixlib=rb-4.0.3&auto=format&fit=crop&w=2071&q=80" alt="Fashion Collection">
                    <div class="slide-content">
                        <h2>Fashion & Style</h2>
                        <p>Trendy clothing and accessories for every season</p>
                        <a href="shop.php" class="slide-btn">Shop Now</a>
                    </div>
                </div>
                <div class="slide">
                    <img src="https://images.unsplash.com/photo-1586023492125-27b2c045efd7?ixlib=rb-4.0.3&auto=format&fit=crop&w=2058&q=80" alt="Home Decor">
                    <div class="slide-content">
                        <h2>Home & Garden</h2>
                        <p>Beautiful furniture and home decoration items</p>
                        <a href="shop.php" class="slide-btn">Shop Now</a>
                    </div>
                </div>
                <div class="slide">
                    <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80" alt="Sports & Fitness">
                    <div class="slide-content">
                        <h2>Sports & Fitness</h2>
                        <p>Gear up for your fitness journey</p>
                        <a href="shop.php" class="slide-btn">Shop Now</a>
                    </div>
                </div>
                <div class="slide">
                    <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?ixlib=rb-4.0.3&auto=format&fit=crop&w=2069&q=80" alt="Automotive">
                    <div class="slide-content">
                        <h2>Automotive</h2>
                        <p>Car accessories and automotive parts</p>
                        <a href="shop.php" class="slide-btn">Shop Now</a>
                    </div>
                </div>
            </div>

            <!-- Slider Navigation -->
            <div class="slider-nav">
                <button class="nav-btn prev-btn" onclick="changeSlide(-1)">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button class="nav-btn next-btn" onclick="changeSlide(1)">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
            
            <!-- Slider Indicators -->
            <div class="slider-indicators">
                <span class="indicator active" onclick="currentSlide(1)"></span>
                <span class="indicator" onclick="currentSlide(2)"></span>
                <span class="indicator" onclick="currentSlide(3)"></span>
                <span class="indicator" onclick="currentSlide(4)"></span>
                <span class="indicator" onclick="currentSlide(5)"></span>
                        </div>
        </div>
    </section>

    <!-- Alert Messages -->
    <?php if (isset($_SESSION['login_success'])): ?>
        <div class="alert-container">
            <div class="alert alert-success alert-dismissible">
                <i class="fas fa-check-circle"></i>
                <span><?php echo htmlspecialchars($_SESSION['login_success']); ?></span>
                <button type="button" class="alert-close" onclick="this.parentElement.parentElement.remove();">
                    <i class="fas fa-times"></i>
                </button>
                        </div>
        </div>
        <?php unset($_SESSION['login_success']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['logout_success'])): ?>
        <div class="alert-container">
            <div class="alert alert-info alert-dismissible">
                <i class="fas fa-info-circle"></i>
                <span><?php echo htmlspecialchars($_SESSION['logout_success']); ?></span>
                <button type="button" class="alert-close" onclick="this.parentElement.parentElement.remove();">
                    <i class="fas fa-times"></i>
                </button>
                        </div>
        </div>
        <?php unset($_SESSION['logout_success']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['register_success'])): ?>
        <div class="alert-container">
            <div class="alert alert-success alert-dismissible">
                <i class="fas fa-check-circle"></i>
                <span><?php echo htmlspecialchars($_SESSION['register_success']); ?></span>
                <button type="button" class="alert-close" onclick="this.parentElement.parentElement.remove();">
                    <i class="fas fa-times"></i>
                </button>
                        </div>
        </div>
        <?php unset($_SESSION['register_success']); ?>
    <?php endif; ?>

    <!-- Flipkart Style Text Content -->
    <section class="flipkart-text-content">
        <div class="text-content-container">
            <div class="text-block">
                <h3>Shop Smart, Save More</h3>
                <p>Discover amazing deals on millions of products across all categories. From electronics to fashion, home to beauty - find everything you need at unbeatable prices.</p>
                        </div>
            <div class="text-block">
                <h3>Free Delivery</h3>
                <p>Enjoy free shipping on orders above ₹499. Fast and reliable delivery to your doorstep with our trusted logistics partners.</p>
                    </div>
            <div class="text-block">
                <h3>Easy Returns</h3>
                <p>Not satisfied with your purchase? Return any item within 30 days for a full refund. No questions asked policy.</p>
            </div>
            <div class="text-block">
                <h3>Secure Shopping</h3>
                <p>Your personal information and payments are protected with bank-level security encryption. Shop with confidence.</p>
            </div>
            <div class="text-block">
                <h3>24/7 Support</h3>
                <p>Our customer support team is available round the clock to help you with any queries or concerns.</p>
            </div>
            <div class="text-block">
                <h3>Best Prices</h3>
                <p>Find amazing discounts and deals every day. Save more on your favorite products with our competitive pricing.</p>
            </div>
        </div>
    </section>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-background">
            <div class="hero-overlay"></div>
                        </div>
        <div class="hero-content">
                <div class="hero-left">
                    <h1 class="hero-title">
                        <span class="hero-highlight">Shop Smart</span><br>
                        Save More, Live Better
                    </h1>
                    <p class="hero-subtitle">
                        Discover amazing deals on quality products. From electronics to fashion, find everything you need at unbeatable prices with fast delivery.
                    </p>
                    <div class="hero-stats">
                        <div class="stat-item">
                            <div class="stat-number">1M+</div>
                            <div class="stat-label">Happy Customers</div>
                            </div>
                        <div class="stat-item">
                            <div class="stat-number">50K+</div>
                            <div class="stat-label">Products</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">24/7</div>
                            <div class="stat-label">Support</div>
                    </div>
                    </div>
                    <div class="hero-buttons">
                        <a href="shop.php" class="btn btn-primary btn-large">
                            <i class="fas fa-search"></i>
                            Start Shopping
                        </a>
                        <a href="register.php" class="btn btn-outline btn-large">
                            <i class="fas fa-user-plus"></i>
                            Join Free
                        </a>
                    </div>
                </div>
                <div class="hero-right">
                    <div class="hero-image">
                        <div class="floating-card card-1" data-category="electronics" onclick="navigateToCategory('electronics')">
                            <i class="fas fa-mobile-alt"></i>
                            <span>Electronics</span>
                            <div class="card-categories">
                                <span class="mini-cat">📱 Phones</span>
                                <span class="mini-cat">💻 Laptops</span>
                                <span class="mini-cat">🎧 Audio</span>
                            </div>
                        </div>
                        <div class="floating-card card-2" data-category="fashion" onclick="navigateToCategory('fashion')">
                            <i class="fas fa-tshirt"></i>
                            <span>Fashion</span>
                            <div class="card-categories">
                                <span class="mini-cat">👕 Clothing</span>
                                <span class="mini-cat">👟 Shoes</span>
                                <span class="mini-cat">💍 Accessories</span>
                            </div>
                        </div>
                        <div class="floating-card card-3" data-category="home-garden" onclick="navigateToCategory('home-garden')">
                            <i class="fas fa-home"></i>
                            <span>Home & Garden</span>
                            <div class="card-categories">
                                <span class="mini-cat">🏠 Furniture</span>
                                <span class="mini-cat">🌱 Garden</span>
                                <span class="mini-cat">🛏️ Bedding</span>
                            </div>
                        </div>
                        <div class="floating-card card-4" data-category="automotive" onclick="navigateToCategory('automotive')">
                            <i class="fas fa-car"></i>
                            <span>Automotive</span>
                            <div class="card-categories">
                                <span class="mini-cat">🚗 Cars</span>
                                <span class="mini-cat">🛠️ Parts</span>
                                <span class="mini-cat">⛽ Accessories</span>
                            </div>
                        </div>
                        <div class="floating-card card-5" data-category="sports--fitness" onclick="navigateToCategory('sports--fitness')">
                            <i class="fas fa-futbol"></i>
                            <span>Sports & Fitness</span>
                            <div class="card-categories">
                                <span class="mini-cat">⚽ Sports</span>
                                <span class="mini-cat">💪 Fitness</span>
                                <span class="mini-cat">🏃 Outdoor</span>
                            </div>
                        </div>
                        <div class="floating-card card-6" data-category="beauty--care" onclick="navigateToCategory('beauty--care')">
                            <i class="fas fa-palette"></i>
                            <span>Beauty & Care</span>
                            <div class="card-categories">
                                <span class="mini-cat">💄 Makeup</span>
                                <span class="mini-cat">🧴 Skincare</span>
                                <span class="mini-cat">💅 Beauty</span>
                            </div>
                        </div>
                        <div class="floating-card card-7" data-category="books--media" onclick="navigateToCategory('books--media')">
                            <i class="fas fa-book"></i>
                            <span>Books & Media</span>
                            <div class="card-categories">
                                <span class="mini-cat">📚 Books</span>
                                <span class="mini-cat">🎵 Music</span>
                                <span class="mini-cat">🎬 Movies</span>
                            </div>
                        </div>
                        <div class="floating-card card-8" data-category="grocery" onclick="navigateToCategory('grocery')">
                            <i class="fas fa-shopping-basket"></i>
                            <span>Grocery</span>
                            <div class="card-categories">
                                <span class="mini-cat">🥗 Food</span>
                                <span class="mini-cat">🥤 Beverages</span>
                                <span class="mini-cat">🧴 Household</span>
                            </div>
                        </div>
                    </div>
                </div>
        </div>
    </section>


    <!-- Featured Products Section -->
    <section class="featured-section">
        <div class="section-header">
            <h2 class="section-title">Featured Products</h2>
            <p class="section-subtitle">Handpicked products from verified suppliers</p>
            <a href="shop.php" class="view-all">View All Products <i class="fas fa-arrow-right"></i></a>
                            </div>
        <div class="products-grid">
            <?php foreach ($featuredProducts as $product): ?>
                                <div class="product-card" onclick="viewProduct(<?php echo $product['id']; ?>)">
                                    <div class="product-image">
                                        <?php if ($product['primary_image']): ?>
                                            <img src="uploads/<?php echo htmlspecialchars($product['primary_image']); ?>" 
                                                 alt="<?php echo htmlspecialchars($product['title']); ?>">
                                        <?php else: ?>
                                            <img src="assets/images/placeholder.jpg" 
                                                 alt="<?php echo htmlspecialchars($product['title']); ?>">
                                        <?php endif; ?>
                        <div class="product-overlay">
                            <button class="btn-icon" title="Add to Wishlist">
                                <i class="fas fa-heart"></i>
                            </button>
                            <button class="btn-icon" title="Quick View">
                                <i class="fas fa-eye"></i>
                            </button>
                                        </div>
                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-title"><?php echo htmlspecialchars($product['title']); ?></h3>
                        <div class="product-category"><?php echo htmlspecialchars($product['category_name']); ?></div>
                                        <div class="product-price">
                                            <?php echo formatPrice($product['price']); ?>
                                        </div>
                                            <div class="product-rating">
                            <div class="stars">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                            </div>
                            <span class="rating-text">(4.5)</span>
                                        </div>
                                        <div class="product-actions">
                                            <button class="btn-add-cart" onclick="addToCart(<?php echo $product['id']; ?>)">
                                                <i class="fas fa-shopping-cart"></i>
                                                Add to Cart
                                            </button>
                                            <button class="btn-buy-now" onclick="buyNow(<?php echo $product['id']; ?>)">
                                                <i class="fas fa-bolt"></i>
                                                Buy Now
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                    </div>
    </section>


    <!-- CTA Section -->
    <section class="cta-section">
        <div class="cta-content">
            <h2 class="cta-title">Ready to Start Shopping?</h2>
            <p class="cta-subtitle">Join millions of happy customers who love shopping with us</p>
            <div class="cta-buttons">
                <a href="register.php" class="btn btn-primary btn-large">
                    <i class="fas fa-user-plus"></i>
                    Create Free Account
                </a>
                <a href="shop.php" class="btn btn-outline btn-large">
                    <i class="fas fa-search"></i>
                    Browse Products
                </a>
            </div>
        </div>
    </section>

    <!-- Flipkart-style Footer Content -->
    <section class="flipkart-footer-content">
        <div class="footer-content-container">
            <!-- Top Stories Section -->
            <div class="footer-section">
                <div class="footer-header">
                    <h3>Top Stories :</h3>
                    <a href="/brands" class="footer-link">Brand Directory</a>
                        </div>
                <div class="footer-links-grid">
                    <span class="footer-label">Most searched for on Alibaba:</span>
                    <a href="/big-festive-diwali-sale-store" class="footer-link">Big Festive Diwali Sale</a>
                    <a href="/apple-iphone-17-black-256-gb" class="footer-link">iPhone 17</a>
                    <a href="/apple-iphone-air-space-black-256-gb" class="footer-link">iPhone Air</a>
                    <a href="/apple-iphone-17-pro-cosmic-orange-256-gb" class="footer-link">iPhone 17 Pro</a>
                    <a href="/apple-iphone-17-pro-max-cosmic-orange-256-gb" class="footer-link">iPhone 17 Pro Max</a>
                    <a href="/offers-store" class="footer-link">Sale Offers Live</a>
                    <a href="/google-pixel-10-obsidian-256-gb" class="footer-link">Google Pixel 10</a>
                    <a href="/google-pixel-10-pro-obsidian-256-gb" class="footer-link">Google Pixel 10 Pro</a>
                    <a href="/google-pixel-10-pro-xl-obsidian-256-gb" class="footer-link">Google Pixel 10 Pro XL</a>
                    <a href="/gifts-offers-store" class="footer-link">Gifting Offers</a>
                    <a href="/karva-chauth-offers-store" class="footer-link">Karva Chauth Offers</a>
                    <a href="/durga-puja-offers-store" class="footer-link">Durga Puja Sale</a>
                    <a href="/dussehra-offers-store" class="footer-link">Dussehra Sale</a>
                </div>
            </div>

            <!-- Mobile Phones Section -->
            <div class="footer-section">
                <a href="/mobiles" class="footer-category-title">Mobiles</a>
                <div class="footer-links-grid">
                    <a href="/infinix-smart-10" class="footer-link">Infinix SMART 10</a>
                    <a href="/oppo-reno14-pro-5g" class="footer-link">OPPO Reno 14 Pro</a>
                    <a href="/motorola-g64-5g" class="footer-link">Motorola g64 5G</a>
                    <a href="/oppo-reno-12-5g" class="footer-link">OPPO Reno 12</a>
                    <a href="/motorola-g45-5g" class="footer-link">Motorola G45 5G</a>
                    <a href="/motorola-edge-50-fusion" class="footer-link">Motorola Edge 50 Fusion</a>
                    <a href="/redmi-12-5g" class="footer-link">REDMI 12 5G</a>
                    <a href="/redmi-note-13-5g" class="footer-link">REDMI Note 13 5G</a>
                    <a href="/realme-12-5g" class="footer-link">Realme 12+ 5G</a>
                    <a href="/poco-c65" class="footer-link">POCO C65</a>
                    <a href="/motorola-g84-5g" class="footer-link">Motorola G84</a>
                    <a href="/realme-c53" class="footer-link">Realme C53</a>
                    <a href="/infinix-smart-8" class="footer-link">Infinix Smart 8</a>
                    <a href="/samsung-galaxy-s23-5g" class="footer-link">Samsung Galaxy S23 5G</a>
                    <a href="/samsung-galaxy-s21-fe-5g" class="footer-link">Samsung Galaxy S21 FE 5G</a>
                    <a href="/vivo-v30-5g" class="footer-link">vivo V30</a>
                    <a href="/samsung-galaxy-s24-5g" class="footer-link">Samsung Galaxy S24 5G</a>
                    <a href="/infinix-hot-30i" class="footer-link">Infinix HOT 30i</a>
                    <a href="/realme-10-pro-5g" class="footer-link">Realme 10 Pro 5G</a>
                    <a href="/redmi-note-12-pro-5g" class="footer-link">REDMI Note 12 Pro 5G</a>
                    <a href="/motorola-5g-phone" class="footer-link">Motorola 5g Phone</a>
                    <a href="/realme-5g-smartphone" class="footer-link">Realme 5g Smartphone</a>
                    <a href="/apple-5g-phone" class="footer-link">Apple 5g Phone</a>
                    <a href="/iqoo-5g-phones" class="footer-link">Iqoo 5g Phones</a>
                    <a href="/oneplus-5g-phones" class="footer-link">Oneplus 5g Phones</a>
                    <a href="/vivo-5g-phones" class="footer-link">Vivo 5g Phones</a>
                    <a href="/oppo-5g-smart-phones" class="footer-link">Oppo 5g Smart Phones</a>
                    <a href="/4g-mobile-phones-store" class="footer-link">4G Mobile</a>
                    <a href="/nokia-mobile-phones-store" class="footer-link">Nokia Mobile</a>
                    <a href="/samsung-mobile-store" class="footer-link">Samsung Mobile</a>
                    <a href="/oppo-mobile-phones-store" class="footer-link">Oppo Mobile</a>
                    <a href="/mobiles/vivo" class="footer-link">Vivo Mobile</a>
                    <a href="/mobiles/apple" class="footer-link">Apple Mobile</a>
        </div>
            </div>

            <!-- Camera Section -->
            <div class="footer-section">
                <a href="/cameras" class="footer-category-title">Camera</a>
                <div class="footer-links-grid">
                    <a href="/gopro-hero-sports-action-camera" class="footer-link">GoPro Action Camera</a>
                    <a href="/cameras/nikon" class="footer-link">Nikon Camera</a>
                    <a href="/cameras/canon" class="footer-link">Canon Camera</a>
                    <a href="/sony-cameras" class="footer-link">Sony Camera</a>
                    <a href="/canon-dslr-cameras" class="footer-link">Canon DSLR</a>
                    <a href="/cameras/dslr-mirrorless/nikon" class="footer-link">Nikon DSLR</a>
                </div>
            </div>

            <!-- Laptops Section -->
            <div class="footer-section">
                <a href="/laptops" class="footer-category-title">Laptops</a>
                <div class="footer-links-grid">
                    <a href="/asus-rog-ally" class="footer-link">Asus ROG Ally</a>
                    <a href="/apple-2022-macbook-pro-m2" class="footer-link">MacBook Pro M2</a>
                    <a href="/premium-laptops" class="footer-link">Premium Laptop</a>
                    <a href="/asus-rog-strix-scar-16-2023" class="footer-link">ASUS ROG Strix SCAR 16 (2023)</a>
                    <a href="/asus-rog-zephyrus-m16-2023" class="footer-link">ASUS ROG Zephyrus M16 (2023)</a>
                    <a href="/asus-zenbook-14-oled-2022" class="footer-link">ASUS Zenbook 14 OLED (2022)</a>
                    <a href="/realme-book-prime" class="footer-link">Realme Book Prime Core i5 11th Gen</a>
                    <a href="/microsoft-surface-go" class="footer-link">Microsoft Surface Go Pentium 128GB</a>
                    <a href="/laptops/apple" class="footer-link">Apple Laptops</a>
                    <a href="/laptops/acer" class="footer-link">Acer Laptops</a>
                    <a href="/laptops/lenovo" class="footer-link">Lenovo Laptops</a>
                    <a href="/laptops/dell" class="footer-link">Dell Laptops</a>
                    <a href="/laptops/asus" class="footer-link">Asus Laptops</a>
                    <a href="/laptops/hp" class="footer-link">HP Laptops</a>
                    <a href="/gaming-laptops-store" class="footer-link">Gaming Laptops</a>
                    <a href="/laptops/2-in-1-laptops" class="footer-link">2 in 1 Laptops</a>
                    <a href="/laptops-store" class="footer-link">Laptops</a>
                    <a href="/dell-latest-laptops-2022" class="footer-link">Dell latest laptops 2022</a>
                    <a href="/hp-latest-laptops-2022" class="footer-link">HP latest laptops 2022</a>
                    <a href="/infinix-inbook-y1-plus" class="footer-link">Infinix INBook Y1 Plus</a>
                    <a href="/samsung-galaxy-book3" class="footer-link">SAMSUNG Galaxy Book3</a>
                    <a href="/12th-gen-intel-core-laptops" class="footer-link">12th Gen Intel Core Laptops</a>
                </div>
            </div>

            <!-- TVs Section -->
            <div class="footer-section">
                <a href="/televisions" class="footer-category-title">TVs</a>
                <div class="footer-links-grid">
                    <a href="/television-store" class="footer-link">TV</a>
                    <a href="/televisions/lg" class="footer-link">LG TV</a>
                    <a href="/televisions/sony" class="footer-link">Sony TV</a>
                    <a href="/televisions/samsung" class="footer-link">Samsung TV</a>
                    <a href="/televisions/tcl" class="footer-link">TCL TV</a>
                    <a href="/televisions/mi" class="footer-link">Mi TV</a>
                    <a href="/televisions/panasonic" class="footer-link">Panasonic TV</a>
                    <a href="/televisions/oneplus" class="footer-link">OnePlus TVs</a>
                    <a href="/televisions/iffalcon" class="footer-link">Iffalcon Tv</a>
                    <a href="/32-inches-led-tv" class="footer-link">32 Inch TV</a>
                    <a href="/40-inches-led-tv" class="footer-link">40 Inch TV</a>
                    <a href="/43-inch-smart-tv" class="footer-link">43 Inch TV</a>
                    <a href="/50-inches-led-tv" class="footer-link">50 Inch TV</a>
                    <a href="/55-inches-led-tv" class="footer-link">55 Inch TV</a>
                    <a href="/65-inch-led-tv" class="footer-link">65 Inch TV</a>
                    <a href="/75-inch-tv" class="footer-link">75 Inch TV</a>
                    <a href="/televisions/led" class="footer-link">LED TV</a>
                    <a href="/televisions/oled-tvs" class="footer-link">OLED TV</a>
                    <a href="/qled-tv" class="footer-link">QLED TV</a>
                </div>
            </div>

            <!-- Large Appliances Section -->
            <div class="footer-section">
                <span class="footer-label">Large Appliances:</span>
                <div class="footer-links-grid">
                    <a href="/television-store" class="footer-link">Television</a>
                    <a href="/washing-machines" class="footer-link">Washing Machines</a>
                    <a href="/refrigerators" class="footer-link">Refrigerators</a>
                    <a href="/air-conditioners" class="footer-link">Air Conditioners</a>
                    <a href="/coffee-makers" class="footer-link">Coffee Machine</a>
                    <a href="/electric-cookers" class="footer-link">Electric Cookers</a>
                    <a href="/electric-jugheatertravel-kettles" class="footer-link">Electric Jug(Heater) / Travel Kettles</a>
                    <a href="/induction-cooktops" class="footer-link">Induction Cooktops</a>
                    <a href="/inverters" class="footer-link">Inverters / stabilizer</a>
                    <a href="/iron" class="footer-link">Irons / Iron Box</a>
                    <a href="/mixerjuicergrinders" class="footer-link">Mixer Grinder Juicer</a>
                    <a href="/wet-grinders" class="footer-link">Wet Grinders</a>
                    <a href="/french-press" class="footer-link">French Press</a>
                    <a href="/coffee-frother" class="footer-link">Milk/Coffee Frother</a>
                    <a href="/chimney" class="footer-link">Chimneys</a>
                    <a href="/microwave-ovens" class="footer-link">Microwave Ovens</a>
                    <a href="/vacuum-cleaners" class="footer-link">Vacuum Cleaners</a>
                    <a href="/water-purifiers" class="footer-link">Water Purifier</a>
                    <a href="/fans" class="footer-link">Fan</a>
                </div>
            </div>

            <!-- Clothing Section -->
            <div class="footer-section">
                <a href="/clothing" class="footer-category-title">Clothing</a>
                <div class="footer-links-grid">
                    <a href="/sarees-store" class="footer-link">Sarees</a>
                    <a href="/mens-jeans-store" class="footer-link">Men's Jeans</a>
                    <a href="/lehenga-online-at-store" class="footer-link">Lehenga</a>
                    <a href="/womens-tops" class="footer-link">Tops</a>
                    <a href="/apron-for-doctors" class="footer-link">Apron for Doctors</a>
                    <a href="/mens-footwear" class="footer-link">Mens Footwear</a>
                    <a href="/shacket" class="footer-link">Shacket</a>
                    <a href="/sunglasses" class="footer-link">Sunglasses</a>
                    <a href="/bridal-blouse" class="footer-link">Bridal Blouse</a>
                    <a href="/mens-jackets" class="footer-link">Men's Jackets</a>
                    <a href="/half-saree-blouse-designs" class="footer-link">Half saree blouse designs</a>
                    <a href="/designer-blouses" class="footer-link">Designer blouses</a>
                    <a href="/haldi-outfit-for-women" class="footer-link">Women's Haldi Dress</a>
                    <a href="/mehndi-outfit-women" class="footer-link">Women's Mehndi Dress</a>
                    <a href="/lavender-colour-saree" class="footer-link">Lavender Saree</a>
                    <a href="/blouse-designs" class="footer-link">Blouse designs</a>
                    <a href="/mens-shirts" class="footer-link">Shirts</a>
                    <a href="/cotton-saree-blouse-designs" class="footer-link">Cotton saree blouse designs</a>
                    <a href="/mens-tshirts" class="footer-link">Tshirts</a>
                    <a href="/womens-dresses" class="footer-link">Dresses</a>
                    <a href="/one-pieces" class="footer-link">One pieces</a>
                    <a href="/ready-to-wear-saree" class="footer-link">Readymade saree</a>
                    <a href="/groom-wedding-sherwani" class="footer-link">Groom wedding sherwani</a>
                    <a href="/designer-salwar-suits" class="footer-link">Designer Salwar Suits</a>
                    <a href="/bras" class="footer-link">Bra</a>
                    <a href="/cotton-simple-blouse-designs" class="footer-link">Cotton simple blouse designs</a>
                    <a href="/banarasi-saree-blouse-designs" class="footer-link">Banarasi saree blouse designs</a>
                    <a href="/stylish-blouse-astin-design" class="footer-link">Stylish blouse astin design</a>
                    <a href="/mens-track-pants" class="footer-link">Track Pant</a>
                    <a href="/blouse-neck-designs" class="footer-link">Blouse neck designs</a>
                    <a href="/kurta-for-men" class="footer-link">Mens Kurta</a>
                    <a href="/womens-dresses/party" class="footer-link">Party Dresses</a>
                    <a href="/womens-ethnic-sets/kurta-and-palazzo-set" class="footer-link">Palazzo Suits</a>
                    <a href="/womens-kurtas-kurtis/anarkali" class="footer-link">Anarkali</a>
                    <a href="/womens-gowns" class="footer-link">Gowns</a>
                    <a href="/cut-out-dress" class="footer-link">Cut out dress</a>
                    <a href="/salwar-suit" class="footer-link">Salwar Suits</a>
                    <a href="/womens-kurtas-kurtis" class="footer-link">Kurtis</a>
                    <a href="/designer-sarees" class="footer-link">Designer Sarees</a>
                    <a href="/leggings" class="footer-link">Leggings</a>
                    <a href="/mens-shorts" class="footer-link">Shorts</a>
                    <a href="/georgette-sarees" class="footer-link">Georgette Sarees</a>
                    <a href="/ethnic-wear" class="footer-link">Ethnic Wear</a>
                    <a href="/uppada-pattu-sarees" class="footer-link">uppada pattu sarees</a>
                    <a href="/blouse-back-design" class="footer-link">Blouse back design</a>
                    <a href="/jodhpur-pants" class="footer-link">Jodhpur pants</a>
                </div>
            </div>

            <!-- Footwear Section -->
            <div class="footer-section">
                <span class="footer-label">Footwear:</span>
                <div class="footer-links-grid">
                    <a href="/mens-footwear/sports-shoes/adidas" class="footer-link">Adidas Shoes</a>
                    <a href="/mens-footwear/reebok" class="footer-link">Reebok Shoes</a>
                    <a href="/mens-footwear/nike" class="footer-link">Nike Shoes</a>
                    <a href="/mens-footwear/puma" class="footer-link">Puma Shoes</a>
                    <a href="/mens-footwear/casual-shoes/boots" class="footer-link">Boots</a>
                    <a href="/bata-shoes" class="footer-link">Bata Shoes</a>
                    <a href="/crocs" class="footer-link">Crocs</a>
                    <a href="/woodland-shoes" class="footer-link">Woodland Shoes</a>
                    <a href="/mens-footwear/skechers" class="footer-link">Skechers Shoes</a>
                    <a href="/mens-footwear/casual-shoes/sneakers" class="footer-link">Sneakers</a>
                    <a href="/womens-footwear/boots" class="footer-link">Womens Boots</a>
                    <a href="/mens-footwear/sports-shoes" class="footer-link">Sports Shoes</a>
                    <a href="/mens-footwear/casual-shoes/loafers" class="footer-link">Loafers</a>
                    <a href="/mens-footwear/sandals-floaters" class="footer-link">Sandals</a>
                    <a href="/mens-footwear/sports-shoes/lotto" class="footer-link">Lotto Sports Shoes</a>
                    <a href="/mens-footwear/casual-shoes" class="footer-link">Casual Shoes</a>
                    <a href="/womens-footwear/skechers" class="footer-link">Womens Skechers Shoes</a>
                    <a href="/mens-footwear/sports-shoes/asics" class="footer-link">Asics Sports Shoes</a>
                    <a href="/mens-footwear/formal-shoes" class="footer-link">Formal Shoes</a>
                    <a href="/school-shoes" class="footer-link">School Shoes</a>
                </div>
            </div>

            <!-- Groceries Section -->
            <div class="footer-section">
                <a href="/grocery-supermart-store" class="footer-category-title">Groceries</a>
                <div class="footer-links-grid">
                    <a href="/redeem-alibaba-grocery-coupon-voucher" class="footer-link">PhonePe Grocery Voucher</a>
                    <a href="/grocery/personal-baby-care/soaps-body-wash/hand-wash" class="footer-link">Hand Wash</a>
                    <a href="/grocery/personal-baby-care/soaps-body-wash/soaps" class="footer-link">Soap</a>
                    <a href="/grocery/staples/dry-fruits-nuts-seeds/cashew-nuts" class="footer-link">Cashew Nuts</a>
                    <a href="/grocery/staples/ghee-oils/sunflower-oil" class="footer-link">Sunflower Oil</a>
                    <a href="/grocery/dairy-eggs/eggs" class="footer-link">Eggs</a>
                    <a href="/grocery/household-care/floor-other-cleaners/toilet-cleaners" class="footer-link">Toilet Cleaner</a>
                    <a href="/grocery/household-care/floor-other-cleaners/toilet-cleaners/harpic" class="footer-link">Harpic Toilet Cleaner</a>
                    <a href="/grocery/personal-baby-care/soaps-body-wash/soaps/dettol" class="footer-link">Dettol Soap</a>
                    <a href="/grocery/staples/ghee-oils/mustard-oil" class="footer-link">Mustard Oil</a>
                    <a href="/grocery/snacks-beverages/biscuits" class="footer-link">Biscuits</a>
                    <a href="/grocery/dairy-eggs/dairy/cheese" class="footer-link">Cheese</a>
                    <a href="/grocery/staples/atta-flours/wheat-atta/patanjali" class="footer-link">Patanjali Atta</a>
                    <a href="/grocery/staples/ghee-oils/sunflower-oil/fortune" class="footer-link">Fortune Oil</a>
                    <a href="/grocery/staples/atta-flours/wheat-atta/aashirvaad" class="footer-link">Aashirvaad Atta</a>
                    <a href="/grocery/snacks-beverages/tea" class="footer-link">Tea</a>
                </div>
            </div>

            <!-- Best Selling Section -->
            <div class="footer-section">
                <a href="/" class="footer-category-title">Best Selling on Alibaba</a>
                <div class="footer-links-grid">
                    <a href="/headphones-store" class="footer-link">Headphones</a>
                    <a href="/best-gas-geyser" class="footer-link">Best Gas Geyser</a>
                    <a href="/kitchen-geyser" class="footer-link">Kitchen Geyser</a>
                    <a href="/nutri-blenders" class="footer-link">Nutri Blenders</a>
                    <a href="/portable-air-cooler" class="footer-link">Portable Air Cooler</a>
                    <a href="/best-air-cooler" class="footer-link">Best Air Cooler</a>
                    <a href="/bags-online-store" class="footer-link">Bags</a>
                    <a href="/hitachi-refrigerator-3-door" class="footer-link">Hitachi Refrigerator 3 Door</a>
                    <a href="/books-store" class="footer-link">Books</a>
                    <a href="/toys-online-store" class="footer-link">Toys</a>
                    <a href="/home-decor/diyas-candles-holders/candles" class="footer-link">Candles</a>
                    <a href="/jewellery-store" class="footer-link">Jewellery</a>
                    <a href="/automotive/car-bike-accessories/helmets-riding-gear/helmets" class="footer-link">Helmets</a>
                    <a href="/home-decor/clocks/wall-clocks" class="footer-link">Wall Clocks</a>
                    <a href="/baby-care/baby-food" class="footer-link">Baby Food</a>
                    <a href="/rings-store" class="footer-link">Rings</a>
                    <a href="/food-nutrition/confectioneries-sweets/chocolates" class="footer-link">Chocolates</a>
                    <a href="/sports/cycling/cycles" class="footer-link">Cycles</a>
                    <a href="/buy-calculators-at-store" class="footer-link">Calculators</a>
                    <a href="/beauty-and-grooming/makeup/lips/lipstick" class="footer-link">Lipsticks</a>
                    <a href="/health-care/home-medical-supplies/health-monitors/pollution-masks" class="footer-link">Mask</a>
                    <a href="/bangles-store" class="footer-link">Bangles</a>
                    <a href="/laptop-accessories/ups" class="footer-link">Vertiv UPS</a>
                    <a href="/watches/fastrack" class="footer-link">Fastrack Watches</a>
                    <a href="/bags-wallets-belts/wallets-clutches/wallets" class="footer-link">Wallets</a>
                    <a href="/earrings-store" class="footer-link">Earrings</a>
                    <a href="/jewellery/gold-coins" class="footer-link">Gold Coins</a>
                    <a href="/realme-pad-mini" class="footer-link">Realme Pad Mini</a>
                    <a href="/handbags" class="footer-link">Handbags</a>
                    <a href="/conekt-sw2-smartwatch" class="footer-link">conekt SW2 Smartwatch</a>
                    <a href="/mivi-duopods-a350" class="footer-link">Mivi DuoPods a350</a>
                    <a href="/mobile-speaker-cleaner" class="footer-link">Speaker Cleaner</a>
                </div>
            </div>

            <!-- Furniture Section -->
            <div class="footer-section">
                <a href="/furniture" class="footer-category-title">Furniture</a>
                <div class="footer-links-grid">
                    <a href="/furniture-store" class="footer-link">Furniture</a>
                    <a href="/furniture/sofas/sofa-sets" class="footer-link">Sofas</a>
                    <a href="/furniture/beds" class="footer-link">Beds</a>
                    <a href="/furniture/dining-tables-sets" class="footer-link">Dining sets</a>
                    <a href="/furniture/wardrobes" class="footer-link">Wardrobes</a>
                    <a href="/furniture/mattresses" class="footer-link">Mattresses</a>
                    <a href="/furniture/tv-units-cabinets" class="footer-link">TV Units</a>
                    <a href="/furniture/tables" class="footer-link">Tables</a>
                    <a href="/furniture/chairs" class="footer-link">Chairs</a>
                    <a href="/furniture/shelves" class="footer-link">Shelves</a>
                    <a href="/furniture/bean-bags" class="footer-link">Bean Bags</a>
                    <a href="/furniture/chairs/office-study-chairs" class="footer-link">Office Chairs</a>
                    <a href="/computer-tables" class="footer-link">Computer Table</a>
                    <a href="/furniture/tables/office-study-table" class="footer-link">Office Tables</a>
                    <a href="/furniture/sofas/sofa-sets/red" class="footer-link">Red Sofa</a>
                    <a href="/furniture/beds/beds/wakefit" class="footer-link">Wakefit Beds</a>
                    <a href="/furniture/sofas/sofa-sets/white" class="footer-link">White Sofa</a>
                    <a href="/furniture/mattresses/wakefit" class="footer-link">Wakefit Mattress</a>
                    <a href="/furniture/sofas/sofa-sets/green" class="footer-link">Green Sofa</a>
                    <a href="/furniture/sofas/sofa-sets/black" class="footer-link">Black Sofa</a>
                    <a href="/furniture/sofas/sofa-sets/brown" class="footer-link">Brown Sofa</a>
                </div>
            </div>

            <!-- BGMH Section -->
            <div class="footer-section">
                <span class="footer-label">BGMH:</span>
                <div class="footer-links-grid">
                    <a href="/car-accessories-at-store" class="footer-link">Car Accessories</a>
                    <a href="/bike-accessories-at-store" class="footer-link">Bike Accessories</a>
                    <a href="/automotive-accessories/vehicle-safety-security-and-guards/car-security-cameras" class="footer-link">Car Dashcams</a>
                    <a href="/automotive-accessories/spares-tools-and-maintenance-service-parts/vehicle-batteries" class="footer-link">Vehicle Battery</a>
                    <a href="/automotive-accessories/oils-and-lubricants/engine-oil" class="footer-link">Engine Oil</a>
                    <a href="/automotive-accessories/car-air-purifiers-and-air-fresheners" class="footer-link">Car Air Fresheners</a>
                    <a href="/beauty-and-grooming/hair-care/shampoo" class="footer-link">Shampoo</a>
                    <a href="/health-care/health-supplements/protein-supplement/whey-protein" class="footer-link">Whey Protein</a>
                    <a href="/health-care/home-medicines/general-wellness/homeopathy" class="footer-link">Homeopathy</a>
                    <a href="/sports/cricket" class="footer-link">Cricket</a>
                    <a href="/sports/cycling/cycles" class="footer-link">Cycles</a>
                    <a href="/sports/football/footballs" class="footer-link">Footballs</a>
                    <a href="/exercise-fitness/fitness-equipment/treadmills" class="footer-link">Treadmills</a>
                    <a href="/exercise-fitness/fitness-accessories" class="footer-link">Fitness Accessories</a>
                    <a href="/online-guitar" class="footer-link">Online Guitar</a>
                    <a href="/books-store" class="footer-link">Books Store</a>
                    <a href="/musical-instruments-store" class="footer-link">Musical Instrument Store</a>
                    <a href="/health-care/health-supplements/energy-drinks" class="footer-link">Energy Drinks</a>
                    <a href="/toys-online-store" class="footer-link">Toys</a>
                    <a href="/health-care/health-supplements/milk-drink-mixes" class="footer-link">Milk Drink Mixes</a>
                    <a href="/health-care/health-supplements/protein-supplement" class="footer-link">Protein Supplements</a>
                </div>
            </div>
        </div>
    </section>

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
                    <h3>Source on <?php echo SITE_NAME; ?></h3>
                    <ul>
                        <li><a href="#">Request for Quotation</a></li>
                        <li><a href="#">Membership program</a></li>
                        <li><a href="#">Sales tax and VAT</a></li>
                        <li><a href="#">Reads</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Sell on <?php echo SITE_NAME; ?></h3>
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
                        <li><a href="#">About <?php echo SITE_NAME; ?></a></li>
                        <li><a href="#">Corporate responsibility</a></li>
                        <li><a href="#">News center</a></li>
                        <li><a href="#">Careers</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2024 <?php echo SITE_NAME; ?>. All rights reserved.</p>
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

    <script>
        // Security Features
        // Disable right-click
        document.addEventListener('contextmenu', function(e) {
            e.preventDefault();
        });

        // Disable copy, paste, cut
        document.addEventListener('copy', function(e) {
            e.preventDefault();
        });
        document.addEventListener('paste', function(e) {
            e.preventDefault();
        });
        document.addEventListener('cut', function(e) {
            e.preventDefault();
        });

        // Disable drag
        document.addEventListener('dragstart', function(e) {
            e.preventDefault();
        });

        // Disable keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // F12, Ctrl+Shift+I, Ctrl+Shift+J, Ctrl+U, Ctrl+S
            if (e.key === 'F12' || 
                (e.ctrlKey && e.shiftKey && (e.key === 'I' || e.key === 'J')) ||
                (e.ctrlKey && e.key === 'u') ||
                (e.ctrlKey && e.key === 's')) {
                e.preventDefault();
            }
            
            // Ctrl+C, Ctrl+A, Ctrl+P (except in inputs)
            if ((e.ctrlKey && (e.key === 'c' || e.key === 'a' || e.key === 'p')) && 
                !['INPUT', 'TEXTAREA'].includes(e.target.tagName)) {
                e.preventDefault();
            }
        });

        // Mobile Navigation Functionality
        document.addEventListener('DOMContentLoaded', function() {
            const mobileNav = document.getElementById('mobileNav');
            const mobileNavClose = document.getElementById('mobileNavClose');
            
            // Flipkart Mobile Menu Toggle
            const flipkartMenuToggle = document.getElementById('flipkartMobileMenuToggle');
            
            // Flipkart mobile menu functionality
            if (flipkartMenuToggle) {
                flipkartMenuToggle.addEventListener('click', function() {
                    mobileNav.classList.add('active');
                    document.body.style.overflow = 'hidden';
                });
            }

            // Close mobile menu
            if (mobileNavClose) {
                mobileNavClose.addEventListener('click', function() {
                    mobileNav.classList.remove('active');
                    document.body.style.overflow = 'auto';
                });
            }

            // Close mobile menu when clicking outside
            if (mobileNav) {
                mobileNav.addEventListener('click', function(e) {
                    if (e.target === mobileNav) {
                        mobileNav.classList.remove('active');
                        document.body.style.overflow = 'auto';
                    }
                });
            }

            // Close mobile menu when clicking on nav links
            const mobileNavLinks = document.querySelectorAll('.mobile-nav-link, .mobile-auth-btn, .mobile-category-item, .mobile-nav-item');
            mobileNavLinks.forEach(link => {
                link.addEventListener('click', function() {
                    mobileNav.classList.remove('active');
                    document.body.style.overflow = 'auto';
                });
            });

            // Handle window resize
            window.addEventListener('resize', function() {
                if (window.innerWidth > 768) {
                    mobileNav.classList.remove('active');
                    document.body.style.overflow = 'auto';
                }
            });
        });

        function viewProduct(productId) {
            window.location.href = 'product.php?id=' + productId;
        }

        // Navigate to category function
        function navigateToCategory(category) {
            // Add click animation
            const clickedCard = document.querySelector(`[data-category="${category}"]`);
            clickedCard.style.transform = 'scale(0.95)';
            clickedCard.style.transition = 'transform 0.1s ease';
            
            setTimeout(() => {
                clickedCard.style.transform = '';
                clickedCard.style.transition = 'all 0.3s ease';
                
                // Navigate to shop page with category filter
                window.location.href = `shop.php?category=${category}`;
            }, 100);
        }

        // Add to Cart function
        function addToCart(productId) {
            // Add loading animation
            const button = event.target.closest('.btn-add-cart');
            const originalText = button.innerHTML;
            button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Adding...';
            button.disabled = true;
            
            // Simulate API call
            setTimeout(() => {
                button.innerHTML = '<i class="fas fa-check"></i> Added!';
                button.style.background = 'linear-gradient(135deg, #28a745, #20c997)';
                
                // Show success message
                showNotification('Product added to cart successfully!', 'success');
                
                // Reset button after 2 seconds
                setTimeout(() => {
                    button.innerHTML = originalText;
                    button.disabled = false;
                    button.style.background = '';
                }, 2000);
            }, 1000);
        }

        // Buy Now function
        function buyNow(productId) {
            // Add loading animation
            const button = event.target.closest('.btn-buy-now');
            const originalText = button.innerHTML;
            button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
            button.disabled = true;
            
            // Simulate API call
            setTimeout(() => {
                button.innerHTML = '<i class="fas fa-check"></i> Redirecting...';
                button.style.background = 'linear-gradient(135deg, #007bff, #0056b3)';
                
                // Show success message
                showNotification('Redirecting to checkout...', 'info');
                
                // Redirect to checkout page (you can customize this)
                setTimeout(() => {
                    window.location.href = 'checkout.php?product_id=' + productId;
                }, 1500);
            }, 1000);
        }

        // Show notification function
        function showNotification(message, type = 'info') {
            const notification = document.createElement('div');
            notification.className = `notification notification-${type}`;
            notification.innerHTML = `
                <div class="notification-content">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : 'info-circle'}"></i>
                    <span>${message}</span>
                </div>
            `;
            
            // Add notification styles
            notification.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                background: ${type === 'success' ? '#28a745' : '#007bff'};
                color: white;
                padding: 15px 20px;
                border-radius: 8px;
                box-shadow: 0 4px 15px rgba(0,0,0,0.2);
                z-index: 10000;
                animation: slideInRight 0.3s ease;
                max-width: 300px;
            `;
            
            document.body.appendChild(notification);
            
            // Remove notification after 3 seconds
            setTimeout(() => {
                notification.style.animation = 'slideOutRight 0.3s ease';
                setTimeout(() => {
                    document.body.removeChild(notification);
                }, 300);
            }, 3000);
        }

        // Category click functionality with advanced animations
        document.addEventListener('DOMContentLoaded', function() {
            const categoryItems = document.querySelectorAll('.category-item');
            
            categoryItems.forEach(function(item, index) {
                // Add staggered animation delay
                item.style.animationDelay = (index * 0.1) + 's';
                
                // Add click functionality
                item.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    // Add click animation
                    this.style.transform = 'scale(0.95)';
                    this.style.transition = 'transform 0.1s ease';
                    
                    setTimeout(() => {
                        this.style.transform = '';
                        this.style.transition = 'all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275)';
                        
                        // Navigate to shop page with category filter
                        const category = this.getAttribute('data-category');
                        if (category) {
                            window.location.href = 'shop.php?category=' + category;
            } else {
                            window.location.href = 'shop.php';
                        }
                    }, 100);
                });
                
                // Add hover sound effect simulation (visual feedback)
                item.addEventListener('mouseenter', function() {
                    this.style.transition = 'all 0.3s ease';
                });
                
                // Add pulse animation on page load
                setTimeout(() => {
                    item.style.animation = 'slideInUp 0.6s ease-out forwards, pulse 2s ease-in-out infinite 1s';
                }, index * 100);
            });
        });

        // Ensure Shop Now buttons work properly
        document.addEventListener('DOMContentLoaded', function() {
            const shopNowButtons = document.querySelectorAll('.slide-btn');
            shopNowButtons.forEach(function(button) {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    window.location.href = 'shop.php';
                });
            });
        });

        // Auto-hide alerts after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert-dismissible');
            alerts.forEach(function(alert) {
                setTimeout(function() {
                    if (alert.parentElement) {
                        alert.parentElement.remove();
                    }
                }, 5000);
            });
        });

        // Floating animation for hero cards
        function animateFloatingCards() {
            const cards = document.querySelectorAll('.floating-card');
            cards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.5}s`;
            });
        }

        // Slider functionality
        let currentSlideIndex = 0;
        const slides = document.querySelectorAll('.slide');
        const indicators = document.querySelectorAll('.indicator');

        function showSlide(index) {
            slides.forEach(slide => slide.classList.remove('active'));
            indicators.forEach(indicator => indicator.classList.remove('active'));
            
            if (index >= slides.length) currentSlideIndex = 0;
            if (index < 0) currentSlideIndex = slides.length - 1;
            
            slides[currentSlideIndex].classList.add('active');
            indicators[currentSlideIndex].classList.add('active');
        }

        function changeSlide(direction) {
            currentSlideIndex += direction;
            showSlide(currentSlideIndex);
        }

        function currentSlide(index) {
            currentSlideIndex = index - 1;
            showSlide(currentSlideIndex);
        }

        // Auto-slide functionality
        function autoSlide() {
            changeSlide(1);
        }

        // Start auto-slide (Flipkart style - faster)
        let slideInterval = setInterval(autoSlide, 3000);

        // Pause auto-slide on hover
        const sliderContainer = document.querySelector('.slider-container');
        sliderContainer.addEventListener('mouseenter', () => clearInterval(slideInterval));
        sliderContainer.addEventListener('mouseleave', () => {
            slideInterval = setInterval(autoSlide, 5000);
        });

        document.addEventListener('DOMContentLoaded', animateFloatingCards);
    </script>

    <style>
        /* Alert Styles */
        .alert-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            max-width: 400px;
        }

        .alert {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px 20px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            margin-bottom: 10px;
            animation: slideIn 0.3s ease-out;
            position: relative;
        }

        .alert-success {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
        }

        .alert-info {
            background: #d1ecf1;
            border: 1px solid #bee5eb;
            color: #0c5460;
        }

        .alert i {
            font-size: 18px;
            flex-shrink: 0;
        }

        .alert span {
            flex: 1;
            font-size: 14px;
            font-weight: 500;
        }

        .alert-close {
            background: none;
            border: none;
            color: inherit;
            cursor: pointer;
            padding: 4px;
            border-radius: 4px;
            opacity: 0.7;
            transition: opacity 0.3s;
        }

        .alert-close:hover {
            opacity: 1;
            background: rgba(0,0,0,0.1);
        }

        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        /* Hero Section */
        .hero {
            position: relative;
            min-height: 80vh;
            display: flex;
            align-items: center;
            overflow: hidden;
        }

        .hero-background {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #ff6600 0%, #ff8833 50%, #ffaa66 100%);
            z-index: -2;
        }

        .hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.1);
            z-index: -1;
        }

        .hero-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
            position: relative;
            z-index: 1;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 900;
            line-height: 1.2;
            color: #24145C;
            margin-bottom: 24px;
            text-shadow: 3px 3px 6px rgba(0,0,0,0.3);
            font-family: 'Arial', 'Helvetica', sans-serif;
            letter-spacing: -1px;
        }

        .hero-highlight {
            background: linear-gradient(45deg, #F7B154, #EF93F5, #7378D9);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
            font-weight: 900;
            display: inline-block;
        }

        .hero-subtitle {
            font-size: 1.4rem;
            color: #24145C;
            margin-bottom: 40px;
            line-height: 1.6;
            font-weight: 600;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
            background: rgba(255, 255, 255, 0.9);
            padding: 20px;
            border-radius: 12px;
            backdrop-filter: blur(10px);
            border: 2px solid rgba(115, 120, 217, 0.3);
        }

        .hero-stats {
            display: flex;
            gap: 40px;
            margin-bottom: 40px;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 900;
            color: #24145C;
            line-height: 1;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .stat-label {
            font-size: 0.9rem;
            color: #24145C;
            margin-top: 4px;
            font-weight: 600;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.2);
        }

        .hero-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            margin-top: 20px;
            padding: 20px;
            background: rgba(115, 120, 217, 0.1);
            border-radius: 15px;
            border: 2px solid rgba(115, 120, 217, 0.3);
            backdrop-filter: blur(10px);
        }

        .hero-right {
            position: relative;
            height: 500px;
        }

        .hero-image {
            position: relative;
            width: 100%;
            height: 100%;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            grid-template-rows: repeat(2, 1fr);
            gap: 12px;
            padding: 15px;
            box-sizing: border-box;
            align-items: start;
        }

        .floating-card {
            background: rgba(255, 255, 255, 0.95);
            padding: 10px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            animation: float 3s ease-in-out infinite;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            width: 100%;
            height: auto;
            min-height: 160px;
            max-height: 180px;
            box-sizing: border-box;
            overflow: hidden;
        }

        .floating-card:hover {
            transform: translateY(-10px) scale(1.05);
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
            background: rgba(255, 255, 255, 1);
        }

        .card-1 {
            animation-delay: 0s;
        }

        .card-2 {
            animation-delay: 0.3s;
        }

        .card-3 {
            animation-delay: 0.6s;
        }

        .card-4 {
            animation-delay: 0.9s;
        }

        .card-5 {
            animation-delay: 1.2s;
        }

        .card-6 {
            animation-delay: 1.5s;
        }

        .card-7 {
            animation-delay: 1.8s;
        }

        .card-8 {
            animation-delay: 2.1s;
        }

        .floating-card i {
            font-size: 20px;
            color: #ff6600;
            margin-bottom: 6px;
        }

        .floating-card span {
            font-size: 12px;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
            text-align: center;
            line-height: 1.2;
        }

        .card-categories {
            display: flex;
            flex-direction: column;
            gap: 3px;
            margin-top: 6px;
            width: 100%;
        }

        .mini-cat {
            font-size: 9px;
            color: #666;
            font-weight: 500;
            padding: 2px 4px;
            background: rgba(255, 102, 0, 0.1);
            border-radius: 6px;
            transition: all 0.3s ease;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            text-align: center;
            width: 100%;
            box-sizing: border-box;
        }

        .floating-card:hover .mini-cat {
            background: rgba(255, 102, 0, 0.2);
            color: #ff6600;
            transform: scale(1.05);
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }

        /* Responsive Design for Hero Cards */
        @media (max-width: 768px) {
            .hero-image {
                grid-template-columns: repeat(3, 1fr);
                grid-template-rows: repeat(3, 1fr);
                gap: 8px;
                padding: 12px;
            }

            .floating-card {
                min-height: 140px;
                max-height: 160px;
                padding: 8px;
            }

            .floating-card i {
                font-size: 18px;
                margin-bottom: 4px;
            }

            .floating-card span {
                font-size: 11px;
                margin-bottom: 6px;
            }

            .card-categories {
                gap: 2px;
                margin-top: 4px;
            }

            .mini-cat {
                font-size: 8px;
                padding: 1px 3px;
            }
        }

        @media (max-width: 480px) {
            .hero-image {
                grid-template-columns: repeat(2, 1fr);
                grid-template-rows: repeat(4, 1fr);
                gap: 6px;
                padding: 8px;
            }

            .floating-card {
                min-height: 120px;
                max-height: 140px;
                padding: 6px;
            }

            .floating-card i {
                font-size: 16px;
                margin-bottom: 3px;
            }

            .floating-card span {
                font-size: 10px;
                margin-bottom: 4px;
            }

            .mini-cat {
                font-size: 7px;
                padding: 1px 2px;
            }
        }

        /* Sections */
        .categories-section, .featured-section, .features-section {
            padding: 80px 0;
        }

        .categories-section {
            background: #f8f9fa;
        }

        .features-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .section-header {
            text-align: center;
            margin-bottom: 60px;
            position: relative;
        }

        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 16px;
            color: inherit;
        }

        .section-subtitle {
            font-size: 1.1rem;
            color: rgba(0,0,0,0.7);
            margin-bottom: 20px;
        }

        .features-section .section-subtitle {
            color: rgba(255,255,255,0.8);
        }

        .view-all {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #ff6600;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s;
        }

        .view-all:hover {
            color: #e55a00;
        }

        /* Categories Grid */
        .categories-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
        }

        .category-card {
            background: white;
            padding: 30px;
            border-radius: 16px;
            text-decoration: none;
            color: inherit;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }

        .category-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }

        .category-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #ff6600, #ff8833);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }

        .category-icon i {
            font-size: 24px;
            color: white;
        }

        .category-name {
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 8px;
            color: #333;
        }

        .category-description {
            color: #666;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .category-arrow {
            position: absolute;
            bottom: 20px;
            right: 20px;
            color: #ff6600;
            transition: transform 0.3s;
        }

        .category-card:hover .category-arrow {
            transform: translateX(4px);
        }

        /* Products Grid */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
        }

        .product-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.3s;
            cursor: pointer;
            position: relative;
        }

        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }

        .product-image {
            position: relative;
            height: 200px;
            overflow: hidden;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s;
        }

        .product-card:hover .product-image img {
            transform: scale(1.1);
        }

        /* Product badge removed - no longer needed */

        /* Product Action Buttons */
        .product-actions {
            display: flex;
            gap: 10px;
            margin-top: 15px;
            flex-wrap: wrap;
        }

        .btn-add-cart, .btn-buy-now {
            flex: 1;
            padding: 10px 15px;
            border: none;
            border-radius: 25px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            min-width: 120px;
        }

        .btn-add-cart {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
        }

        .btn-add-cart:hover {
            background: linear-gradient(135deg, #218838, #1ea085);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(40, 167, 69, 0.4);
        }

        .btn-buy-now {
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: white;
            box-shadow: 0 4px 15px rgba(0, 123, 255, 0.3);
        }

        .btn-buy-now:hover {
            background: linear-gradient(135deg, #0056b3, #004085);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 123, 255, 0.4);
        }

        .btn-add-cart i, .btn-buy-now i {
            font-size: 12px;
        }

        .product-overlay {
            position: absolute;
            top: 12px;
            right: 12px;
            display: flex;
            flex-direction: column;
            gap: 8px;
            opacity: 0;
            transition: opacity 0.3s;
        }

        .product-card:hover .product-overlay {
            opacity: 1;
        }

        .btn-icon {
            width: 36px;
            height: 36px;
            background: white;
            border: none;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }

        .btn-icon:hover {
            background: #ff6600;
            color: white;
        }

        .product-info {
            padding: 20px;
        }

        .product-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 8px;
            color: #333;
            line-height: 1.4;
        }

        .product-category {
            font-size: 0.9rem;
            color: #666;
            margin-bottom: 12px;
        }

        .product-price {
            font-size: 1.25rem;
            font-weight: 700;
            color: #ff6600;
            margin-bottom: 12px;
        }

        .product-rating {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .stars {
            display: flex;
            gap: 2px;
        }

        .stars i {
            color: #ffc107;
            font-size: 0.9rem;
        }

        .rating-text {
            font-size: 0.9rem;
            color: #666;
        }

        /* Features Grid */
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 40px;
        }

        .feature-card {
            text-align: center;
            padding: 40px 20px;
        }

        .feature-icon {
            width: 80px;
            height: 80px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
        }

        .feature-icon i {
            font-size: 32px;
            color: white;
        }

        .feature-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 16px;
            color: white;
        }

        .feature-description {
            font-size: 1rem;
            line-height: 1.6;
            color: rgba(255,255,255,0.8);
        }

        /* CTA Section */
        .cta-section {
            background: linear-gradient(135deg, #ff6600 0%, #ff8833 100%);
            padding: 80px 0;
            text-align: center;
            color: white;
        }

        .cta-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 16px;
        }

        .cta-subtitle {
            font-size: 1.1rem;
            margin-bottom: 40px;
            opacity: 0.9;
        }

        .cta-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .hero-content {
                grid-template-columns: 1fr;
                gap: 40px;
                text-align: center;
            }

            .hero-title {
                font-size: 2.5rem;
            }

            .hero-stats {
                justify-content: center;
                gap: 20px;
            }

            .hero-buttons {
                justify-content: center;
                flex-wrap: wrap;
            }

            .section-title {
                font-size: 2rem;
            }

            .categories-grid,
            .products-grid,
            .features-grid {
                grid-template-columns: 1fr;
            }

            .cta-buttons {
                flex-direction: column;
                align-items: center;
            }
        }

        /* Image Slider Styles */
        .image-slider {
            position: relative;
            height: 300px;
            overflow: hidden;
            margin-bottom: 0;
        }

        .slider-container {
            position: relative;
            width: 100%;
            height: 100%;
        }

        .slider-wrapper {
            position: relative;
            width: 100%;
            height: 100%;
        }

        .slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            transition: opacity 0.8s ease-in-out;
        }

        .slide.active {
            opacity: 1;
        }

        .slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .slide-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            color: white;
            background: rgba(0, 0, 0, 0.5);
            padding: 40px;
            border-radius: 16px;
            backdrop-filter: blur(10px);
            max-width: 600px;
            width: 90%;
            z-index: 5;
            pointer-events: auto;
        }

        .slide-content h2 {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 16px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }

        .slide-content p {
            font-size: 1.25rem;
            margin-bottom: 24px;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
        }

        .slide-btn {
            display: inline-block;
            background: linear-gradient(135deg, #ff6600, #ff8833);
            color: white;
            padding: 16px 32px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(255, 102, 0, 0.3);
            cursor: pointer;
            z-index: 15;
            position: relative;
            pointer-events: auto;
            border: none;
            outline: none;
            min-height: 50px;
            line-height: 1;
            vertical-align: middle;
        }

        .slide-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 102, 0, 0.4);
            background: linear-gradient(135deg, #e55a00, #ff6600);
        }

        .slider-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 100%;
            display: flex;
            justify-content: space-between;
            padding: 0 20px;
            pointer-events: none;
            z-index: 20;
        }

        .nav-btn {
            width: 50px;
            height: 50px;
            background: rgba(255, 255, 255, 0.9);
            border: none;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            pointer-events: auto;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .nav-btn:hover {
            background: white;
            transform: scale(1.1);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
        }

        .nav-btn i {
            font-size: 18px;
            color: #333;
        }

        .slider-indicators {
            position: absolute;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 12px;
            z-index: 20;
        }

        .indicator {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.5);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .indicator.active {
            background: white;
            transform: scale(1.2);
        }

        .indicator:hover {
            background: rgba(255, 255, 255, 0.8);
        }


        @keyframes shimmer {
            0%, 100% { transform: translateX(-100%); }
            50% { transform: translateX(100%); }
        }

















        /* Flipkart Style Text Content */
        .flipkart-text-content {
            background: #f8f9fa;
            padding: 40px 0;
        }

        .text-content-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }

        .text-block {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .text-block:hover {
            transform: translateY(-5px);
        }

        .text-block h3 {
            color: #7378D9;
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .text-block p {
            color: #666;
            line-height: 1.6;
            font-size: 0.95rem;
        }

        /* Responsive Slider */
        @media (max-width: 768px) {
            .image-slider {
                height: 250px;
            }

            .slide-content {
                padding: 20px;
            }

            .slide-content h2 {
                font-size: 2rem;
            }

            .slide-content p {
                font-size: 1rem;
            }

            .slide-btn {
                padding: 12px 24px;
                font-size: 1rem;
            }

            .nav-btn {
                width: 40px;
                height: 40px;
            }

            .nav-btn i {
                font-size: 14px;
            }
        }

        /* Full Width Header Main */
        .header-main {
            padding: 16px 20px !important;
            display: flex !important;
            justify-content: center !important;
            align-items: center !important;
            width: 100% !important;
            margin: 0 !important;
        }

        /* Sections without containers */
        .categories-section, .featured-section, .features-section {
            padding: 80px 20px !important;
        }

        .section-header {
            text-align: center !important;
            margin-bottom: 60px !important;
            position: relative !important;
            max-width: 1200px !important;
            margin-left: auto !important;
            margin-right: auto !important;
        }

        .categories-grid, .products-grid, .features-grid {
            max-width: 1200px !important;
            margin: 0 auto !important;
            padding: 0 20px !important;
        }

        .cta-section {
            padding: 80px 20px !important;
            max-width: 1200px !important;
            margin: 0 auto !important;
        }

        .hero-content {
            max-width: 1200px !important;
            margin: 0 auto !important;
            padding: 0 20px !important;
        }

        /* Responsive Full Width Header */
        @media (max-width: 768px) {
            .header-main {
                padding: 16px 15px !important;
                text-align: center !important;
            }

            .search-container {
                max-width: 100% !important;
                width: 100% !important;
            }
        }

        @media (max-width: 480px) {
            .header-main {
                padding: 12px 10px !important;
            }
        }

        /* Cuteesign.com Inspired Color Scheme */
        .header {
            background: linear-gradient(135deg, #F7B154 0%, #EF93F5 50%, #7378D9 100%) !important;
            box-shadow: 0 4px 20px rgba(231, 147, 245, 0.3) !important;
        }

        .header-top {
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(10px) !important;
            border-bottom: 1px solid rgba(115, 120, 217, 0.2) !important;
        }

        .header-main {
            background: rgba(255, 255, 255, 0.1) !important;
            backdrop-filter: blur(10px) !important;
        }

        .search-container {
            max-width: 600px !important;
            width: 100% !important;
        }

        .search-form {
            position: relative;
            width: 100%;
        }

        .search-icon {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
            font-size: 18px;
            z-index: 1;
        }

        .search-input {
            width: 100%;
            padding: 14px 20px 14px 55px;
            border: 2px solid #e0e0e0;
            border-radius: 5px;
            font-size: 15px;
            outline: none;
            transition: all 0.3s ease;
            background: white;
        }

        .search-input:focus {
            border-color: #7378D9;
            box-shadow: 0 0 0 3px rgba(115, 120, 217, 0.1);
        }

        .search-input::placeholder {
            color: #999;
        }

        .logo-icon {
            background: linear-gradient(135deg, #58CC7E, #DFED7B) !important;
            color: #24145C !important;
        }


        .btn-register {
            background: linear-gradient(135deg, #F7B154, #EF93F5) !important;
            border: none !important;
            box-shadow: 0 4px 15px rgba(247, 177, 84, 0.4) !important;
        }

        .btn-register:hover {
            background: linear-gradient(135deg, #EF93F5, #F7B154) !important;
            transform: translateY(-2px) !important;
        }

        .btn-signin:hover {
            border-color: #7378D9 !important;
            color: #7378D9 !important;
        }

        .header-icon:hover {
            color: #EF93F5 !important;
        }

        /* Hero Section Cute Colors */
        .hero-background {
            background: linear-gradient(135deg, #A8E6CF 0%, #FF77AA 50%, #74BBE4 100%) !important;
        }

        .hero-overlay {
            background: rgba(36, 20, 92, 0.1) !important;
        }

        .hero-highlight {
            background: linear-gradient(45deg, #F7B154, #EF93F5, #7378D9) !important;
            -webkit-background-clip: text !important;
            -webkit-text-fill-color: transparent !important;
            background-clip: text !important;
        }

        /* Categories Section Cute Colors */
        .categories-section {
            background: linear-gradient(135deg, #EDCED0 0%, #FFF6E9 100%) !important;
        }

        .category-icon {
            background: linear-gradient(135deg, #58CC7E, #DFED7B) !important;
        }

        .category-card:hover {
            box-shadow: 0 20px 40px rgba(239, 147, 245, 0.2) !important;
            transform: translateY(-8px) !important;
        }

        /* Featured Section Cute Colors */
        .featured-section {
            background: linear-gradient(135deg, #FFF6E9 0%, #A8E6CF 100%) !important;
        }

        .product-card:hover {
            box-shadow: 0 20px 40px rgba(247, 177, 84, 0.2) !important;
        }

        .product-price {
            color: #7378D9 !important;
        }

        /* Features Section Cute Colors */
        .features-section {
            background: linear-gradient(135deg, #7378D9 0%, #EF93F5 100%) !important;
        }

        .feature-icon {
            background: rgba(255, 255, 255, 0.3) !important;
            backdrop-filter: blur(10px) !important;
        }

        /* CTA Section Cute Colors */
        .cta-section {
            background: linear-gradient(135deg, #F7B154 0%, #58CC7E 50%, #EF93F5 100%) !important;
        }

        .btn-primary {
            background: linear-gradient(135deg, #F7B154, #EF93F5) !important;
            border: none !important;
            box-shadow: 0 4px 15px rgba(247, 177, 84, 0.4) !important;
            color: white !important;
            font-weight: 600 !important;
            font-size: 1rem !important;
            padding: 10px 24px !important;
            border-radius: 25px !important;
            text-decoration: none !important;
            display: inline-flex !important;
            align-items: center !important;
            gap: 6px !important;
            transition: all 0.3s ease !important;
            min-width: 160px !important;
            justify-content: center !important;
            height: 40px !important;
            line-height: 1 !important;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #EF93F5, #F7B154) !important;
            transform: translateY(-2px) !important;
            box-shadow: 0 6px 20px rgba(247, 177, 84, 0.5) !important;
            color: white !important;
        }

        .btn-outline {
            background: rgba(255, 255, 255, 0.9) !important;
            border: 2px solid #7378D9 !important;
            color: #7378D9 !important;
            font-weight: 600 !important;
            font-size: 1rem !important;
            padding: 10px 24px !important;
            border-radius: 25px !important;
            text-decoration: none !important;
            display: inline-flex !important;
            align-items: center !important;
            gap: 6px !important;
            transition: all 0.3s ease !important;
            min-width: 160px !important;
            justify-content: center !important;
            backdrop-filter: blur(10px) !important;
            height: 40px !important;
            line-height: 1 !important;
        }

        .btn-outline:hover {
            background: #7378D9 !important;
            color: white !important;
            transform: translateY(-2px) !important;
            box-shadow: 0 6px 20px rgba(115, 120, 217, 0.4) !important;
        }

        .btn-large {
            padding: 12px 28px !important;
            font-size: 1.1rem !important;
            min-width: 180px !important;
            height: 44px !important;
        }

        /* Slider Cute Colors */
        .slide-btn {
            background: linear-gradient(135deg, #F7B154, #EF93F5) !important;
            box-shadow: 0 4px 15px rgba(247, 177, 84, 0.4) !important;
        }

        .slide-btn:hover {
            background: linear-gradient(135deg, #EF93F5, #F7B154) !important;
            transform: translateY(-2px) !important;
        }

        .nav-btn:hover {
            background: #EF93F5 !important;
        }

        /* Footer Cute Colors */
        .footer {
            background: linear-gradient(135deg, #24145C 0%, #7378D9 100%) !important;
        }

        .footer a:hover {
            color: #EF93F5 !important;
        }

        /* View All Links */
        .view-all {
            color: #7378D9 !important;
        }

        .view-all:hover {
            color: #EF93F5 !important;
        }

        /* Fix Shop Now Button Clickability */
        .slide-content {
            pointer-events: auto !important;
        }

        .slide-btn {
            pointer-events: auto !important;
            display: inline-block !important;
            width: auto !important;
            height: auto !important;
            min-width: 140px !important;
            min-height: 50px !important;
            text-align: center !important;
            line-height: 18px !important;
            padding: 16px 32px !important;
        }

        /* Ensure no overlay is blocking the button */
        .slide::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            pointer-events: none;
            z-index: 1;
        }

        .slide-content {
            z-index: 10 !important;
            pointer-events: auto !important;
        }

        .slide-btn:hover {
            background: linear-gradient(135deg, #e55a00, #ff6600) !important;
        }

        /* Enhanced Hero Text Visibility */
        .hero-left {
            background: rgba(255, 255, 255, 0.95);
            padding: 40px;
            border-radius: 20px;
            backdrop-filter: blur(15px);
            border: 3px solid rgba(115, 120, 217, 0.2);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .hero-title {
            text-align: center;
            margin-bottom: 30px;
        }

        .hero-subtitle {
            text-align: center;
            margin-bottom: 30px;
        }

        .hero-stats {
            justify-content: center;
            margin-bottom: 30px;
            background: rgba(247, 177, 84, 0.1);
            padding: 20px;
            border-radius: 15px;
            border: 2px solid rgba(247, 177, 84, 0.3);
        }

        .hero-buttons {
            justify-content: center;
        }

        /* Mobile Responsive Hero Text */
        @media (max-width: 768px) {
            .hero-left {
                padding: 30px 20px;
                margin: 20px;
            }

            .hero-title {
                font-size: 2.5rem;
            }

            .hero-subtitle {
                font-size: 1.2rem;
                padding: 15px;
            }

            .hero-stats {
                flex-direction: column;
                gap: 20px;
            }

            .stat-number {
                font-size: 2rem;
            }

            .hero-buttons {
                flex-direction: column;
                gap: 15px;
                padding: 15px;
            }

            .btn-primary, .btn-outline {
                min-width: 100% !important;
                padding: 8px 20px !important;
                font-size: 0.9rem !important;
                height: 36px !important;
            }

            .btn-large {
                padding: 10px 24px !important;
                font-size: 1rem !important;
                height: 40px !important;
            }


            .category-item {
                min-width: 70px;
            }

            .category-item img {
                width: 50px;
                height: 50px;
            }

            .category-item span {
                font-size: 0.8rem;
            }

            /* Mobile Text Content */
            .text-content-container {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .text-block {
                padding: 20px;
            }

            .text-block h3 {
                font-size: 1.2rem;
            }
        }

        /* Flipkart-style Footer Content Section */
        .flipkart-footer-content {
            background: #f8f9fa !important;
            padding: 40px 0 !important;
            border-top: 1px solid #e9ecef !important;
        }

        .footer-content-container {
            max-width: 1200px !important;
            margin: 0 auto !important;
            padding: 0 20px !important;
            display: grid !important;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)) !important;
            gap: 30px !important;
        }

        .footer-section {
            display: flex !important;
            flex-direction: column !important;
            gap: 15px !important;
        }

        .footer-header {
            display: flex !important;
            align-items: center !important;
            gap: 10px !important;
            margin-bottom: 10px !important;
        }

        .footer-header h3 {
            color: #333 !important;
            font-size: 1.1rem !important;
            font-weight: 600 !important;
            margin: 0 !important;
        }

        .footer-category-title {
            color: #333 !important;
            font-size: 1.1rem !important;
            font-weight: 600 !important;
            text-decoration: none !important;
            margin-bottom: 10px !important;
            display: block !important;
        }

        .footer-category-title:hover {
            color: #7378D9 !important;
        }

        .footer-label {
            color: #666 !important;
            font-size: 1rem !important;
            font-weight: 500 !important;
            margin-bottom: 10px !important;
            display: block !important;
        }

        .footer-links-grid {
            display: flex !important;
            flex-wrap: wrap !important;
            gap: 8px !important;
            align-items: center !important;
        }

        .footer-link {
            color: #666 !important;
            text-decoration: none !important;
            font-size: 0.9rem !important;
            padding: 4px 8px !important;
            border-radius: 4px !important;
            transition: all 0.2s ease !important;
            white-space: nowrap !important;
        }

        .footer-link:hover {
            color: #7378D9 !important;
            background: rgba(115, 120, 217, 0.1) !important;
            text-decoration: none !important;
        }

        @media (max-width: 768px) {
            .footer-content-container {
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)) !important;
                gap: 20px !important;
            }
            
            .footer-links-grid {
                gap: 6px !important;
            }
            
            .footer-link {
                font-size: 0.85rem !important;
                padding: 3px 6px !important;
            }
        }

        /* Mobile Navigation Styles */
        .mobile-menu-toggle {
            display: none;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #EF93F5, #7378D9);
            border: none;
            border-radius: 8px;
            cursor: pointer;
            padding: 8px;
            transition: all 0.3s ease;
            z-index: 1001;
        }

        .mobile-menu-toggle:hover {
            background: linear-gradient(135deg, #7378D9, #EF93F5);
            transform: scale(1.05);
        }

        .hamburger-line {
            width: 20px;
            height: 2px;
            background: white;
            margin: 2px 0;
            transition: all 0.3s ease;
            border-radius: 1px;
        }

        .mobile-menu-toggle.active .hamburger-line:nth-child(1) {
            transform: rotate(45deg) translate(5px, 5px);
        }

        .mobile-menu-toggle.active .hamburger-line:nth-child(2) {
            opacity: 0;
        }

        .mobile-menu-toggle.active .hamburger-line:nth-child(3) {
            transform: rotate(-45deg) translate(7px, -6px);
        }

        .mobile-nav {
            position: fixed;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100vh;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.95), rgba(247, 177, 84, 0.1));
            backdrop-filter: blur(20px);
            z-index: 1000;
            transition: left 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            overflow-y: auto;
        }

        .mobile-nav.active {
            left: 0;
        }

        .mobile-nav-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            background: linear-gradient(135deg, #7378D9, #EF93F5);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        .mobile-nav-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            color: white;
            font-size: 18px;
            font-weight: 700;
        }

        .mobile-nav-close {
            background: none;
            border: none;
            color: white;
            font-size: 24px;
            cursor: pointer;
            padding: 8px;
            border-radius: 50%;
            transition: all 0.3s ease;
        }

        .mobile-nav-close:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: rotate(90deg);
        }

        .mobile-nav-content {
            padding: 20px;
        }

        .mobile-search {
            margin-bottom: 30px;
        }

        .mobile-search-form {
            display: flex;
            gap: 10px;
            background: white;
            border-radius: 25px;
            padding: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .mobile-search-input {
            flex: 1;
            border: none;
            outline: none;
            padding: 12px 15px;
            border-radius: 20px;
            font-size: 14px;
            background: transparent;
        }

        .mobile-search-button {
            background: linear-gradient(135deg, #EF93F5, #7378D9);
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .mobile-search-button:hover {
            transform: scale(1.1);
            box-shadow: 0 4px 15px rgba(239, 147, 245, 0.4);
        }

        .mobile-nav-links {
            margin-bottom: 30px;
        }

        .mobile-nav-link {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px 20px;
            margin-bottom: 10px;
            background: white;
            border-radius: 12px;
            text-decoration: none;
            color: #333;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .mobile-nav-link:hover {
            background: linear-gradient(135deg, #F7B154, #EF93F5);
            color: white;
            transform: translateX(10px);
            box-shadow: 0 4px 20px rgba(247, 177, 84, 0.3);
        }

        .mobile-nav-link i {
            font-size: 18px;
            width: 20px;
            text-align: center;
        }

        .mobile-alibaba-nav {
            margin-bottom: 30px;
            padding: 20px;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .mobile-nav-section-title {
            font-size: 18px;
            font-weight: 700;
            color: #24145C;
            margin-bottom: 20px;
            text-align: center;
            border-bottom: 2px solid #F7B154;
            padding-bottom: 10px;
        }

        .mobile-nav-section {
            margin-bottom: 20px;
        }

        .mobile-nav-section:last-child {
            margin-bottom: 0;
        }

        .mobile-nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 15px;
            margin-bottom: 8px;
            background: white;
            border-radius: 8px;
            text-decoration: none;
            color: #333;
            font-weight: 500;
            transition: all 0.3s ease;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .mobile-nav-item:hover {
            background: linear-gradient(135deg, #F7B154, #EF93F5);
            color: white;
            transform: translateX(5px);
            box-shadow: 0 4px 12px rgba(247, 177, 84, 0.3);
        }

        .mobile-nav-item i {
            font-size: 16px;
            width: 20px;
            text-align: center;
        }

        .mobile-categories {
            margin-bottom: 30px;
            padding: 20px;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .mobile-categories-title {
            font-size: 18px;
            font-weight: 700;
            color: #24145C;
            margin-bottom: 20px;
            text-align: center;
        }

        .mobile-categories-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        .mobile-category-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 15px;
            background: white;
            border-radius: 12px;
            text-decoration: none;
            color: #333;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .mobile-category-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(247, 177, 84, 0.2);
            background: linear-gradient(135deg, #F7B154, #EF93F5);
            color: white;
        }

        .mobile-category-image {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .mobile-category-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .mobile-category-item span {
            font-size: 12px;
            font-weight: 600;
            text-align: center;
        }

        .mobile-nav-auth {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .mobile-auth-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 15px 20px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            text-align: center;
        }

        .mobile-login, .mobile-profile {
            background: linear-gradient(135deg, #58CC7E, #DFED7B);
            color: #24145C;
        }

        .mobile-register {
            background: linear-gradient(135deg, #EF93F5, #7378D9);
            color: white;
        }

        .mobile-logout {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            color: white;
        }

        .mobile-auth-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
        }

        .search-text {
            display: inline;
        }

        .btn-text {
            display: inline;
        }

        .desktop-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        /* Flipkart-Style Mobile Header */
        @media (max-width: 768px) {
            /* Hide desktop header completely */
            .header-top {
                display: none;
            }

            .header-main {
                display: none;
            }

            /* Mobile Header */
            .flipkart-mobile-header {
                display: flex;
                align-items: center;
                gap: 12px;
                padding: 12px 16px;
                background: linear-gradient(135deg, #F7B154, #EF93F5, #7378D9);
                box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                position: sticky;
                top: 0;
                z-index: 1000;
            }

            /* Hamburger Menu Button (Left) */
            .flipkart-menu-btn {
                background: none;
                border: none;
                color: white;
                font-size: 24px;
                cursor: pointer;
                padding: 8px;
                display: flex;
                align-items: center;
                justify-content: center;
                transition: all 0.3s ease;
                border-radius: 4px;
            }

            .flipkart-menu-btn:hover {
                background: rgba(255, 255, 255, 0.2);
            }

            .flipkart-menu-btn i {
                font-size: 20px;
            }

            .flipkart-logo {
                display: flex;
                align-items: center;
                gap: 8px;
                color: white;
                text-decoration: none;
                font-weight: 700;
                font-size: 18px;
            }

            .flipkart-logo-icon {
                width: 24px;
                height: 24px;
                background: linear-gradient(135deg, #58CC7E, #DFED7B);
                border-radius: 4px;
                display: flex;
                align-items: center;
                justify-content: center;
                color: #24145C;
                font-weight: 900;
                font-size: 14px;
            }

            /* Blank Space */
            .header-spacer {
                flex: 1;
            }

            /* Login Button */
            .mobile-login-btn {
                display: flex;
                align-items: center;
                gap: 6px;
                color: white;
                text-decoration: none;
                padding: 8px 12px;
                background: rgba(255, 255, 255, 0.15);
                border-radius: 6px;
                font-size: 14px;
                font-weight: 600;
                transition: all 0.3s ease;
            }

            .mobile-login-btn:hover {
                background: rgba(255, 255, 255, 0.25);
            }

            .mobile-login-btn i {
                font-size: 16px;
            }

            .mobile-login-btn span {
                font-size: 13px;
            }

            /* Cart Button */
            .flipkart-cart-btn {
                background: rgba(255, 255, 255, 0.15);
                border: none;
                color: white;
                font-size: 20px;
                cursor: pointer;
                padding: 10px 12px;
                border-radius: 6px;
                position: relative;
                display: flex;
                align-items: center;
                text-decoration: none;
                transition: all 0.3s ease;
            }

            .flipkart-cart-btn:hover {
                background: rgba(255, 255, 255, 0.25);
            }

            .flipkart-cart-count {
                position: absolute;
                top: -4px;
                right: -4px;
                background: #ff6161;
                color: white;
                border-radius: 50%;
                width: 20px;
                height: 20px;
                font-size: 11px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-weight: 700;
                border: 2px solid white;
            }

        }

        /* Desktop - Hide Flipkart Mobile Header */
        @media (min-width: 769px) {
            .flipkart-mobile-header {
                display: none;
            }
        }

        /* Enhanced Mobile Responsive Styles */
        @media (max-width: 768px) {
            /* Show mobile menu toggle */
            .mobile-menu-toggle {
                display: flex;
            }

            /* Hide desktop info on mobile */
            .desktop-info {
                display: none;
            }

            /* Header Mobile */
            .header-top {
                padding: 8px 15px;
                font-size: 12px;
                text-align: center;
            }
            
            .header-main {
                padding: 15px;
            }
            
            .search-container {
                width: 100%;
                margin: 0;
            }
            
            .search-input {
                font-size: 14px;
                padding: 12px 15px 12px 50px;
            }
            
            .search-icon {
                font-size: 16px;
                left: 15px;
            }
            
            .header-actions {
                justify-self: center;
                gap: 15px;
                flex-wrap: wrap;
            }
            
            .btn-primary, .btn-outline {
                padding: 10px 15px;
                font-size: 14px;
            }
            
            /* Quick Categories Mobile */
            .quick-categories {
                padding: 20px 15px;
            }
            
            
            .category-item {
                padding: 15px 8px;
            }
            
            .category-image {
                width: 60px;
                height: 60px;
                margin-bottom: 8px;
            }
            
            .category-overlay i {
                font-size: 20px;
            }
            
            .category-item span {
                font-size: 11px;
            }
            
            /* Image Slider Mobile */
            .image-slider {
                height: 200px;
                margin: 15px 0;
            }
            
            .slide-content {
                padding: 20px;
            }
            
            .slide-content h2 {
                font-size: 18px;
                margin-bottom: 8px;
            }
            
            .slide-content p {
                font-size: 14px;
                margin-bottom: 15px;
            }
            
            .slide-btn {
                padding: 8px 16px;
                font-size: 12px;
                min-width: 120px;
                height: 35px;
            }
            
            .slider-nav {
                bottom: 10px;
            }
            
            .slider-nav button {
                width: 30px;
                height: 30px;
                font-size: 12px;
            }
            
            /* Hero Section Mobile */
            .hero {
                padding: 20px 15px;
                text-align: center;
            }
            
            .hero-content {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .hero-left {
                padding: 20px;
                order: 2;
            }
            
            .hero-title {
                font-size: 28px;
                margin-bottom: 15px;
            }
            
            .hero-subtitle {
                font-size: 16px;
                padding: 15px;
                margin-bottom: 20px;
            }
            
            .hero-stats {
                padding: 15px;
                gap: 15px;
            }
            
            .hero-buttons {
                padding: 15px;
                gap: 10px;
            }
            
            .btn-primary, .btn-outline {
                min-width: 140px;
                height: 40px;
                font-size: 14px;
            }
            
            .hero-image {
                order: 1;
                padding: 15px;
                grid-template-columns: repeat(2, 1fr);
                grid-template-rows: repeat(4, 1fr);
            }
            
            .floating-card {
                padding: 8px;
                min-height: 120px;
                max-height: 140px;
            }
            
            .floating-card i {
                font-size: 16px;
                margin-bottom: 4px;
            }
            
            .floating-card span {
                font-size: 10px;
                margin-bottom: 6px;
            }
            
            .card-categories {
                gap: 2px;
                margin-top: 4px;
            }
            
            .mini-cat {
                font-size: 8px;
                padding: 1px 3px;
            }
            
            /* Flipkart Text Content Mobile */
            .flipkart-text-content {
                padding: 20px 15px;
            }
            
            .text-content-container {
                grid-template-columns: 1fr;
                gap: 15px;
            }
            
            .text-block {
                padding: 15px;
            }
            
            .text-block h3 {
                font-size: 16px;
                margin-bottom: 8px;
            }
            
            .text-block p {
                font-size: 13px;
                line-height: 1.4;
            }
            
            /* Flipkart Footer Content Mobile */
            .flipkart-footer-content {
                padding: 20px 15px;
            }
            
            .footer-content-container {
                grid-template-columns: repeat(2, 1fr);
                gap: 20px;
            }
            
            .footer-section h3 {
                font-size: 14px;
                margin-bottom: 10px;
            }
            
            .footer-link {
                font-size: 12px;
                padding: 2px 0;
            }

            /* Product Actions Mobile */
            .product-actions {
                gap: 8px;
                margin-top: 12px;
            }

            .btn-add-cart, .btn-buy-now {
                padding: 8px 12px;
                font-size: 12px;
                min-width: 100px;
            }

            .btn-add-cart i, .btn-buy-now i {
                font-size: 11px;
            }
        }

        @media (max-width: 480px) {
            /* Extra Small Mobile */
            .header-main {
                padding: 10px;
            }
            
            .search-input {
                font-size: 13px;
                padding: 10px 12px 10px 45px;
            }
            
            .search-icon {
                font-size: 14px;
                left: 12px;
            }
            
            .btn-primary, .btn-outline {
                padding: 8px 12px;
                font-size: 13px;
            }
            
            
            .category-item {
                padding: 12px 6px;
            }
            
            .category-image {
                width: 50px;
                height: 50px;
                margin-bottom: 6px;
            }
            
            .category-overlay i {
                font-size: 18px;
            }
            
            .category-item span {
                font-size: 10px;
            }
            
            /* Slider Extra Small */
            .image-slider {
                height: 180px;
            }
            
            .slide-content {
                padding: 15px;
            }
            
            .slide-content h2 {
                font-size: 16px;
            }
            
            .slide-content p {
                font-size: 12px;
            }
            
            .slide-btn {
                padding: 6px 12px;
                font-size: 11px;
                min-width: 100px;
                height: 30px;
            }
            
            /* Hero Extra Small */
            .hero {
                padding: 15px 10px;
            }
            
            .hero-title {
                font-size: 24px;
            }
            
            .hero-subtitle {
                font-size: 14px;
                padding: 12px;
            }
            
            .hero-stats {
                padding: 12px;
                gap: 10px;
            }
            
            .stat-number {
                font-size: 18px;
            }
            
            .stat-label {
                font-size: 11px;
            }
            
            .hero-buttons {
                padding: 12px;
                gap: 8px;
            }
            
            .btn-primary, .btn-outline {
                min-width: 120px;
                height: 35px;
                font-size: 13px;
            }
            
            /* Floating Cards Extra Small */
            .hero-image {
                padding: 10px;
                grid-template-columns: repeat(2, 1fr);
                grid-template-rows: repeat(4, 1fr);
            }
            
            .floating-card {
                padding: 6px;
                min-height: 100px;
                max-height: 120px;
            }
            
            .floating-card i {
                font-size: 14px;
                margin-bottom: 3px;
            }
            
            .floating-card span {
                font-size: 9px;
                margin-bottom: 4px;
            }
            
            .mini-cat {
                font-size: 7px;
                padding: 1px 2px;
            }
            
            /* Footer Extra Small */
            .footer-content-container {
                grid-template-columns: 1fr;
                gap: 15px;
            }
            
            .footer-section h3 {
                font-size: 13px;
            }
            
            .footer-link {
                font-size: 11px;
            }

            /* Product Actions Extra Small Mobile */
            .product-actions {
                flex-direction: column;
                gap: 6px;
                margin-top: 10px;
            }

            .btn-add-cart, .btn-buy-now {
                padding: 10px 15px;
                font-size: 13px;
                min-width: auto;
                width: 100%;
            }

            .btn-add-cart i, .btn-buy-now i {
                font-size: 12px;
            }
        }
    </style>
</body>
</html>

<?php
// Helper function to get category icons
function getCategoryIcon($categoryName) {
    $icons = [
        'Electronics' => 'laptop',
        'Mobile Phones' => 'mobile-alt',
        'Computers' => 'desktop',
        'Fashion' => 'tshirt',
        'Home & Garden' => 'home',
        'Automotive' => 'car',
        'Industrial' => 'cogs',
        'Health & Beauty' => 'heart',
        'Sports' => 'futbol',
        'Food & Beverage' => 'utensils'
    ];
    
    foreach ($icons as $category => $icon) {
        if (stripos($categoryName, $category) !== false) {
            return $icon;
        }
    }
    
    return 'shopping-bag'; // default icon
}
?>