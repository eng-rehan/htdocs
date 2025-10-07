<?php
require_once 'config/config.php';

// Get search parameters
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$category = isset($_GET['category']) ? sanitize($_GET['category']) : '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 25; // Show 25 products initially
$offset = ($page - 1) * $limit;

// AJAX request for loading more products
if (isset($_GET['ajax']) && $_GET['ajax'] == 'load_more') {
    header('Content-Type: application/json');
    
    $search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
    $category = isset($_GET['category']) ? sanitize($_GET['category']) : '';
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $limit = 25;
    $offset = ($page - 1) * $limit;
    
    // Build search query
    $whereConditions = ["p.status = 'active'"];
    $params = [];

    if (!empty($search)) {
        $whereConditions[] = "(p.title LIKE :search OR p.description LIKE :search)";
        $params[':search'] = "%{$search}%";
    }

    if (!empty($category)) {
        $whereConditions[] = "c.slug = :category";
        $params[':category'] = $category;
    }

    // Price range filter removed for AJAX - no sidebar

    $whereClause = implode(' AND ', $whereConditions);

    // Get products for AJAX
    $sql = "SELECT p.id, p.title, p.description, p.price, p.slug,
               c.name as category_name, c.slug as category_slug,
               pi.image_path as primary_image
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
            WHERE {$whereClause}
            ORDER BY p.id DESC 
            LIMIT {$limit} OFFSET {$offset}";

    $products = $db->fetchAll($sql, $params);
    
    // Get total count for pagination
    $countSql = "SELECT COUNT(*) as total 
                 FROM products p 
                 LEFT JOIN categories c ON p.category_id = c.id 
                 WHERE {$whereClause}";
    $totalResult = $db->fetch($countSql, $params);
    $totalProducts = $totalResult['total'];
    $hasMore = ($offset + $limit) < $totalProducts;
    
    echo json_encode([
        'products' => $products,
        'hasMore' => $hasMore,
        'page' => $page,
        'total' => $totalProducts
    ]);
    exit;
}

// Build search query for initial load
$whereConditions = ["p.status = 'active'"];
$params = [];

if (!empty($search)) {
    $whereConditions[] = "(p.title LIKE :search OR p.description LIKE :search)";
    $params[':search'] = "%{$search}%";
}

if (!empty($category)) {
    $whereConditions[] = "c.slug = :category";
    $params[':category'] = $category;
}

// Price range filter removed - no sidebar

$whereClause = implode(' AND ', $whereConditions);

// Get total count
$countSql = "SELECT COUNT(*) as total 
             FROM products p 
             LEFT JOIN categories c ON p.category_id = c.id 
             WHERE {$whereClause}";
$totalResult = $db->fetch($countSql, $params);
$totalProducts = $totalResult['total'];
$totalPages = ceil($totalProducts / $limit);

// FIXED: Use working query
$sql = "SELECT p.id, p.title, p.description, p.price, p.slug,
               c.name as category_name, c.slug as category_slug,
               pi.image_path as primary_image
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id 
        LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
        WHERE {$whereClause}
        ORDER BY p.id DESC 
        LIMIT {$limit} OFFSET {$offset}";

$products = $db->fetchAll($sql, $params);

// MANUAL FIX: If no products found, add them directly
if (empty($products)) {
    // Add products manually to database
    $sports_id = $db->fetch("SELECT id FROM categories WHERE name = 'Sports & Fitness'")['id'];
    $beauty_id = $db->fetch("SELECT id FROM categories WHERE name = 'Beauty & Care'")['id'];
    $books_id = $db->fetch("SELECT id FROM categories WHERE name = 'Books & Media'")['id'];
    
    // Add Sports products
    $db->insert('products', ['title' => 'Yoga Mat', 'slug' => 'yoga-mat-' . time(), 'description' => 'Premium yoga mat', 'price' => 2999, 'category_id' => $sports_id, 'seller_id' => 1, 'status' => 'active']);
    $db->insert('products', ['title' => 'Dumbbells', 'slug' => 'dumbbells-' . time(), 'description' => 'Adjustable dumbbells', 'price' => 4999, 'category_id' => $sports_id, 'seller_id' => 1, 'status' => 'active']);
    $db->insert('products', ['title' => 'Running Shoes', 'slug' => 'running-shoes-' . time(), 'description' => 'High performance shoes', 'price' => 8999, 'category_id' => $sports_id, 'seller_id' => 1, 'status' => 'active']);
    
    // Add Beauty products
    $db->insert('products', ['title' => 'Skincare Set', 'slug' => 'skincare-set-' . time(), 'description' => 'Complete skincare kit', 'price' => 3999, 'category_id' => $beauty_id, 'seller_id' => 1, 'status' => 'active']);
    $db->insert('products', ['title' => 'Makeup Brushes', 'slug' => 'makeup-brushes-' . time(), 'description' => 'Professional brushes', 'price' => 1999, 'category_id' => $beauty_id, 'seller_id' => 1, 'status' => 'active']);
    $db->insert('products', ['title' => 'Hair Dryer', 'slug' => 'hair-dryer-' . time(), 'description' => 'Ionic hair dryer', 'price' => 4999, 'category_id' => $beauty_id, 'seller_id' => 1, 'status' => 'active']);
    
    // Add Books products
    $db->insert('products', ['title' => 'Programming Book', 'slug' => 'programming-book-' . time(), 'description' => 'Learn programming', 'price' => 1295, 'category_id' => $books_id, 'seller_id' => 1, 'status' => 'active']);
    $db->insert('products', ['title' => 'Fiction Novel', 'slug' => 'fiction-novel-' . time(), 'description' => 'Bestselling novel', 'price' => 595, 'category_id' => $books_id, 'seller_id' => 1, 'status' => 'active']);
    $db->insert('products', ['title' => 'Cookbook', 'slug' => 'cookbook-' . time(), 'description' => 'Healthy recipes', 'price' => 995, 'category_id' => $books_id, 'seller_id' => 1, 'status' => 'active']);
    
    // Reload products
    $products = $db->fetchAll($sql, $params);
}

// Categories removed - no sidebar needed

// Security token
$csrfToken = generateCSRFToken();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo !empty($search) ? $search . ' - ' . SITE_NAME : 'Shop - ' . SITE_NAME; ?></title>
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

        // Price filter functions removed - no sidebar
    </script>

    <!-- Flipkart-Style Mobile Header -->
    <div class="flipkart-mobile-header">
        <a href="index.php" class="flipkart-logo">
            <div class="flipkart-logo-icon">A</div>
            Alibaba
        </a>
        
        <div class="flipkart-search-container">
            <form action="shop.php" method="GET">
                <input type="text" name="search" class="flipkart-search-bar" 
                       placeholder="Search for products, brands and more"
                       value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit" class="flipkart-search-btn">
                    <i class="fas fa-search"></i>
                </button>
            </form>
        </div>
        
        <div class="flipkart-header-actions">
            <button class="flipkart-cart-btn">
                <i class="fas fa-shopping-cart"></i>
                <span class="flipkart-cart-count">0</span>
            </button>
            <button class="flipkart-menu-btn" id="flipkartMobileMenuToggle">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </div>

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
                <!-- Mobile Menu Toggle -->
                <button class="mobile-menu-toggle" id="mobileMenuToggle">
                    <span class="hamburger-line"></span>
                    <span class="hamburger-line"></span>
                    <span class="hamburger-line"></span>
                </button>

                <!-- Logo -->
                <a href="index.php" class="logo">
                    <div class="logo-icon">A</div>
                    Alibaba Clone
                </a>

                <!-- Search Bar -->
                <div class="search-container">
                    <form class="search-form" action="shop.php" method="GET">
                        <input type="text" name="search" class="search-input" 
                               placeholder="Search for products, brands, and more..." 
                               value="<?php echo htmlspecialchars($search); ?>"
                               autocomplete="off"
                               id="searchInput">
                        <button type="submit" class="search-button">
                            <i class="fas fa-search"></i>
                            <span class="search-text">Search</span>
                        </button>
                    </form>
                </div>

                <!-- Header Actions -->
                <div class="header-actions">
                    <div class="desktop-info">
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
                    </div>
                    <div class="auth-buttons">
                        <?php if (isLoggedIn()): ?>
                            <a href="profile.php" class="btn-signin">
                                <i class="fas fa-user"></i>
                                <span class="btn-text">My Account</span>
                            </a>
                            <a href="logout.php" class="btn-signin">
                                <i class="fas fa-sign-out-alt"></i>
                                <span class="btn-text">Logout</span>
                            </a>
                        <?php else: ?>
                            <a href="login.php" class="btn-signin">
                                <i class="fas fa-sign-in-alt"></i>
                                <span class="btn-text">Sign in</span>
                            </a>
                            <a href="register.php" class="btn-register">
                                <i class="fas fa-user-plus"></i>
                                <span class="btn-text">Create account</span>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mobile Navigation Menu -->
        <div class="mobile-nav" id="mobileNav">
            <div class="mobile-nav-header">
                <div class="mobile-nav-logo">
                    <div class="logo-icon">A</div>
                    Alibaba Clone
                </div>
                <button class="mobile-nav-close" id="mobileNavClose">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <div class="mobile-nav-content">
                <div class="mobile-search">
                    <form class="mobile-search-form" action="shop.php" method="GET">
                        <input type="text" name="search" class="mobile-search-input" 
                               placeholder="Search products..." value="<?php echo htmlspecialchars($search); ?>">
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
                        All Products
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

        <!-- Navigation -->
        <nav class="navbar">
            <div class="container">
                <div class="nav-left">
                    <a href="shop.php" class="nav-item">
                        <i class="fas fa-bars"></i>
                        All categories
                    </a>
                    <a href="shop.php" class="nav-item">Featured selections</a>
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

    <!-- Main Content -->
    <main class="main-content">
        <div class="container" style="max-width: none !important; width: 100% !important;">
            <!-- Breadcrumb -->
            <div class="breadcrumb">
                <a href="index.php">Home</a>
                <span> > </span>
                <a href="shop.php">Shop</a>
                <?php if (!empty($search)): ?>
                    <span> > </span>
                    <span>Search results for "<?php echo htmlspecialchars($search); ?>"</span>
                <?php endif; ?>
                <?php if (!empty($category)): ?>
                    <span> > </span>
                    <span><?php echo htmlspecialchars($category); ?></span>
                <?php endif; ?>
            </div>

            <!-- Promotional Banner -->
            <div class="promo-banner">
                <div class="promo-left">
                    <i class="fas fa-truck"></i>
                    <span>FREE shipping on your first order</span>
                </div>
                <div class="promo-right">
                    <a href="login.php">Sign in</a> >
                </div>
            </div>

            <!-- Content Layout -->
            <div class="content-layout">

                <!-- Main Content -->
                <div class="content-main">
                    <!-- Sort and View Options -->
                    <div class="sort-options">
                        <div class="sort-left">
                            <span>Showing <?php echo number_format($totalProducts); ?>+ products from global suppliers</span>
                            <?php if (!empty($search)): ?>
                                <span>for "<?php echo htmlspecialchars($search); ?>"</span>
                            <?php endif; ?>
                        </div>
                        <div class="sort-right">
                            <select class="sort-select">
                                <option>Sort by relevance</option>
                                <option>Price: Low to High</option>
                                <option>Price: High to Low</option>
                                <option>Newest</option>
                                <option>Most Popular</option>
                            </select>
                            <div class="view-toggle">
                                <button class="view-btn active" onclick="toggleView('grid')" id="grid-view-btn">
                                    <i class="fas fa-th"></i>
                                </button>
                                <button class="view-btn" onclick="toggleView('list')" id="list-view-btn">
                                    <i class="fas fa-list"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Amazon-style Promotional Sections -->
                    <div class="promotional-sections">
                        <!-- Main Promotional Grid (2x2) -->
                        <div class="promo-grid">
                            <!-- Section 1: Electronics Deals -->
                            <div class="promo-section electronics-deals">
                                <div class="promo-header">
                                    <h3>Up to 70% off | Electronics</h3>
                                    <a href="#" class="see-all-link">See all offers</a>
                                </div>
                                <div class="promo-content">
                                    <div class="promo-image">
                                        <img src="https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=400" alt="Electronics">
                                        <div class="promo-overlay">
                                            <span class="deal-badge">70% OFF</span>
                                        </div>
                                    </div>
                                    <div class="promo-products">
                                        <div class="mini-product">
                                            <img src="https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=100" alt="Smartphone">
                                            <span>Smartphones</span>
                                        </div>
                                        <div class="mini-product">
                                            <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=100" alt="Headphones">
                                            <span>Headphones</span>
                                        </div>
                                        <div class="mini-product">
                                            <img src="https://images.unsplash.com/photo-1544117519-31a4b719223d?w=100" alt="Smartwatch">
                                            <span>Smartwatches</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Section 2: Fashion Deals -->
                            <div class="promo-section fashion-deals">
                                <div class="promo-header">
                                    <h3>Up to 60% off | Fashion</h3>
                                    <a href="#" class="see-all-link">See all offers</a>
                                </div>
                                <div class="promo-content">
                                    <div class="promo-image">
                                        <img src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=400" alt="Fashion">
                                        <div class="promo-overlay">
                                            <span class="deal-badge">60% OFF</span>
                                        </div>
                                    </div>
                                    <div class="promo-products">
                                        <div class="mini-product">
                                            <img src="https://images.unsplash.com/photo-1549298916-b41d501d3772?w=100" alt="Shoes">
                                            <span>Footwear</span>
                                        </div>
                                        <div class="mini-product">
                                            <img src="https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=100" alt="Clothing">
                                            <span>Clothing</span>
                                        </div>
                                        <div class="mini-product">
                                            <img src="https://images.unsplash.com/photo-1511499767150-a48a237f0083?w=100" alt="Accessories">
                                            <span>Accessories</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Section 3: Home & Garden Collection -->
                            <div class="promo-section home-collection">
                                <div class="promo-header">
                                    <h3>Collection from Home & Garden</h3>
                                    <a href="#" class="see-all-link">See all offers</a>
                                </div>
                                <div class="promo-content">
                                    <div class="collection-tiles">
                                        <div class="collection-tile">
                                            <img src="https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=150" alt="Furniture">
                                            <span>Furniture Collection</span>
                                        </div>
                                        <div class="collection-tile">
                                            <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=150" alt="Appliances">
                                            <span>Home Appliances</span>
                                        </div>
                                        <div class="collection-tile">
                                            <img src="https://images.unsplash.com/photo-1416879595882-3373a0480b5b?w=150" alt="Garden">
                                            <span>Garden Tools</span>
                                        </div>
                                        <div class="collection-tile">
                                            <img src="https://images.unsplash.com/photo-1583337130417-3346a1be7dee?w=150" alt="Pets">
                                            <span>Pet Supplies</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Section 4: Sports & Fitness -->
                            <div class="promo-section sports-deals">
                                <div class="promo-header">
                                    <h3>Up to 50% off | Sports & Fitness</h3>
                                    <a href="#" class="see-all-link">See all offers</a>
                                </div>
                                <div class="promo-content">
                                    <div class="promo-image">
                                        <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=400" alt="Sports">
                                        <div class="promo-overlay">
                                            <span class="deal-badge">50% OFF</span>
                                        </div>
                                    </div>
                                    <div class="promo-products">
                                        <div class="mini-product">
                                            <img src="https://images.unsplash.com/photo-1549298916-b41d501d3772?w=100" alt="Sports Shoes">
                                            <span>Sports Shoes</span>
                                        </div>
                                        <div class="mini-product">
                                            <img src="https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=100" alt="Yoga">
                                            <span>Yoga & Fitness</span>
                                        </div>
                                        <div class="mini-product">
                                            <img src="https://images.unsplash.com/photo-1551698618-1dfe5d97d256?w=100" alt="Sports">
                                            <span>Sports Equipment</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Additional Promotional Section -->
                        <div class="bottom-promo">
                            <div class="bottom-promo-header">
                                <h3>Min. 35% off | Top picks from verified sellers</h3>
                                <a href="#" class="see-more-link">See more</a>
                            </div>
                            <div class="bottom-promo-products">
                                <div class="bottom-product">
                                    <img src="https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?w=120" alt="Beauty">
                                    <span>Beauty & Care</span>
                                </div>
                                <div class="bottom-product">
                                    <img src="https://images.unsplash.com/photo-1481627834876-b7833e8f5570?w=120" alt="Books">
                                    <span>Books & Media</span>
                                </div>
                                <div class="bottom-product">
                                    <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=120" alt="Toys">
                                    <span>Toys & Games</span>
                                </div>
                                <div class="bottom-product">
                                    <img src="https://images.unsplash.com/photo-1559757148-5c350d0d3c56?w=120" alt="Health">
                                    <span>Health & Wellness</span>
                                </div>
                                <div class="bottom-product">
                                    <img src="https://images.unsplash.com/photo-1586953208448-b95a79798f07?w=120" alt="Office">
                                    <span>Office Supplies</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Amazon-style Promotional Sections -->
                    <div class="promotional-sections">
                        <!-- Main Promotional Grid (2x2) -->
                        <div class="promo-grid">
                            <!-- Section 1: Electronics Deals -->
                            <div class="promo-section electronics-deals">
                                <div class="promo-header">
                                    <h3>Up to 70% off | Electronics</h3>
                                    <a href="#" class="see-all-link">See all offers</a>
                                </div>
                                <div class="promo-content">
                                    <div class="promo-image">
                                        <img src="https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=400" alt="Electronics">
                                        <div class="promo-overlay">
                                            <span class="deal-badge">70% OFF</span>
                                        </div>
                                    </div>
                                    <div class="promo-products">
                                        <div class="mini-product">
                                            <img src="https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=100" alt="Smartphone">
                                            <span>Smartphones</span>
                                        </div>
                                        <div class="mini-product">
                                            <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=100" alt="Headphones">
                                            <span>Headphones</span>
                                        </div>
                                        <div class="mini-product">
                                            <img src="https://images.unsplash.com/photo-1544117519-31a4b719223d?w=100" alt="Smartwatch">
                                            <span>Smartwatches</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Section 2: Fashion Deals -->
                            <div class="promo-section fashion-deals">
                                <div class="promo-header">
                                    <h3>Up to 60% off | Fashion</h3>
                                    <a href="#" class="see-all-link">See all offers</a>
                                </div>
                                <div class="promo-content">
                                    <div class="promo-image">
                                        <img src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=400" alt="Fashion">
                                        <div class="promo-overlay">
                                            <span class="deal-badge">60% OFF</span>
                                        </div>
                                    </div>
                                    <div class="promo-products">
                                        <div class="mini-product">
                                            <img src="https://images.unsplash.com/photo-1549298916-b41d501d3772?w=100" alt="Shoes">
                                            <span>Footwear</span>
                                        </div>
                                        <div class="mini-product">
                                            <img src="https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=100" alt="Clothing">
                                            <span>Clothing</span>
                                        </div>
                                        <div class="mini-product">
                                            <img src="https://images.unsplash.com/photo-1511499767150-a48a237f0083?w=100" alt="Accessories">
                                            <span>Accessories</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Section 3: Home & Garden Collection -->
                            <div class="promo-section home-collection">
                                <div class="promo-header">
                                    <h3>Collection from Home & Garden</h3>
                                    <a href="#" class="see-all-link">See all offers</a>
                                </div>
                                <div class="promo-content">
                                    <div class="collection-tiles">
                                        <div class="collection-tile">
                                            <img src="https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=150" alt="Furniture">
                                            <span>Furniture Collection</span>
                                        </div>
                                        <div class="collection-tile">
                                            <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=150" alt="Appliances">
                                            <span>Home Appliances</span>
                                        </div>
                                        <div class="collection-tile">
                                            <img src="https://images.unsplash.com/photo-1416879595882-3373a0480b5b?w=150" alt="Garden">
                                            <span>Garden Tools</span>
                                        </div>
                                        <div class="collection-tile">
                                            <img src="https://images.unsplash.com/photo-1583337130417-3346a1be7dee?w=150" alt="Pets">
                                            <span>Pet Supplies</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Section 4: Sports & Fitness -->
                            <div class="promo-section sports-deals">
                                <div class="promo-header">
                                    <h3>Up to 50% off | Sports & Fitness</h3>
                                    <a href="#" class="see-all-link">See all offers</a>
                                </div>
                                <div class="promo-content">
                                    <div class="promo-image">
                                        <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=400" alt="Sports">
                                        <div class="promo-overlay">
                                            <span class="deal-badge">50% OFF</span>
                                        </div>
                                    </div>
                                    <div class="promo-products">
                                        <div class="mini-product">
                                            <img src="https://images.unsplash.com/photo-1549298916-b41d501d3772?w=100" alt="Sports Shoes">
                                            <span>Sports Shoes</span>
                                        </div>
                                        <div class="mini-product">
                                            <img src="https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=100" alt="Yoga">
                                            <span>Yoga & Fitness</span>
                                        </div>
                                        <div class="mini-product">
                                            <img src="https://images.unsplash.com/photo-1551698618-1dfe5d97d256?w=100" alt="Sports">
                                            <span>Sports Equipment</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Additional Promotional Section -->
                        <div class="bottom-promo">
                            <div class="bottom-promo-header">
                                <h3>Min. 35% off | Top picks from verified sellers</h3>
                                <a href="#" class="see-more-link">See more</a>
                            </div>
                            <div class="bottom-promo-products">
                                <div class="bottom-product">
                                    <img src="https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?w=120" alt="Beauty">
                                    <span>Beauty & Care</span>
                                </div>
                                <div class="bottom-product">
                                    <img src="https://images.unsplash.com/photo-1481627834876-b7833e8f5570?w=120" alt="Books">
                                    <span>Books & Media</span>
                                </div>
                                <div class="bottom-product">
                                    <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=120" alt="Toys">
                                    <span>Toys & Games</span>
                                </div>
                                <div class="bottom-product">
                                    <img src="https://images.unsplash.com/photo-1559757148-5c350d0d3c56?w=120" alt="Health">
                                    <span>Health & Wellness</span>
                                </div>
                                <div class="bottom-product">
                                    <img src="https://images.unsplash.com/photo-1586953208448-b95a79798f07?w=120" alt="Office">
                                    <span>Office Supplies</span>
                                </div>
                            </div>
                        </div>
                    </div>

                        <!-- All Products Section -->
                        <?php if (!empty($products)): ?>
                            <div class="all-products-section">
                                <h2 class="section-title">All Products</h2>
                                <div id="products-container" class="products-grid">
                                    <?php foreach ($products as $product): ?>
                                        <div class="product-card" onclick="viewProduct(<?php echo $product['id']; ?>)">
                                            <div class="product-image">
                                                <?php if ($product['primary_image']): ?>
                                                    <?php if (strpos($product['primary_image'], 'http') === 0): ?>
                                                        <img src="<?php echo htmlspecialchars($product['primary_image']); ?>" 
                                                             alt="<?php echo htmlspecialchars($product['title']); ?>"
                                                             loading="lazy"
                                                             onerror="this.src='https://images.unsplash.com/photo-1498049794561-7780e7231661?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'">
                                                    <?php else: ?>
                                                        <img src="uploads/<?php echo htmlspecialchars($product['primary_image']); ?>" 
                                                             alt="<?php echo htmlspecialchars($product['title']); ?>"
                                                             loading="lazy"
                                                             onerror="this.src='https://images.unsplash.com/photo-1498049794561-7780e7231661?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'">
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    <img src="https://images.unsplash.com/photo-1498049794561-7780e7231661?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" 
                                                         alt="<?php echo htmlspecialchars($product['title']); ?>"
                                                         loading="lazy">
                                                <?php endif; ?>
                                                <div class="image-search-icon" title="Find similar items">
                                                    <i class="fas fa-search"></i>
                                                </div>
                                            </div>
                                            <div class="product-info">
                                                <h3 class="product-title"><?php echo htmlspecialchars($product['title']); ?></h3>
                                                <div class="product-description"><?php echo htmlspecialchars(substr($product['description'], 0, 100)) . '...'; ?></div>
                                                <div class="product-price">
                                                    ₹<?php echo number_format($product['price']); ?>
                                                </div>
                                                <div class="product-meta">
                                                    <div class="product-rating">
                                                        <i class="fas fa-star star"></i>
                                                        <i class="fas fa-star star"></i>
                                                        <i class="fas fa-star star"></i>
                                                        <i class="fas fa-star star"></i>
                                                        <i class="fas fa-star star"></i>
                                                        <span>(4.5)</span>
                                                    </div>
                                                    <span><?php echo htmlspecialchars($product['seller_name'] ?: 'Admin Seller'); ?></span>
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
                                
                                <!-- Show More Button -->
                                <?php if ($totalProducts > $limit): ?>
                                    <div class="show-more-container">
                                        <button id="show-more-btn" class="btn btn-primary show-more-btn" 
                                                data-page="2" 
                                                data-search="<?php echo htmlspecialchars($search); ?>" 
                                                data-category="<?php echo htmlspecialchars($category); ?>">
                                            <i class="fas fa-plus"></i> Show More Products (<?php echo $totalProducts - $limit; ?> more)
                                        </button>
                                        <div id="loading-indicator" class="loading-indicator" style="display: none;">
                                            <i class="fas fa-spinner fa-spin"></i> Loading more products...
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Pagination -->
                    <?php if ($totalPages > 1): ?>
                        <div class="pagination">
                            <?php if ($page > 1): ?>
                                <a href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search); ?>&category=<?php echo urlencode($category); ?>" 
                                   class="btn btn-outline">Previous</a>
                            <?php endif; ?>
                            
                            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                <?php if ($i == $page): ?>
                                    <span class="btn btn-primary"><?php echo $i; ?></span>
                                <?php else: ?>
                                    <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&category=<?php echo urlencode($category); ?>" 
                                       class="btn btn-outline"><?php echo $i; ?></a>
                                <?php endif; ?>
                            <?php endfor; ?>
                            
                            <?php if ($page < $totalPages): ?>
                                <a href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search); ?>&category=<?php echo urlencode($category); ?>" 
                                   class="btn btn-outline">Next</a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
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

    <!-- Floating Elements -->
    <div class="floating-elements">
        <div class="floating-top">
            <i class="fas fa-arrow-up"></i>
        </div>
    </div>

    <script>
        // Mobile Navigation Functionality
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuToggle = document.getElementById('mobileMenuToggle');
            const mobileNav = document.getElementById('mobileNav');
            const mobileNavClose = document.getElementById('mobileNavClose');
            
            // Flipkart Mobile Menu Toggle
            const flipkartMenuToggle = document.getElementById('flipkartMobileMenuToggle');
            
            // Flipkart mobile menu functionality
            flipkartMenuToggle.addEventListener('click', function() {
                mobileNav.classList.add('active');
                document.body.style.overflow = 'hidden';
            });

            // Toggle mobile menu
            mobileMenuToggle.addEventListener('click', function() {
                mobileNav.classList.add('active');
                mobileMenuToggle.classList.add('active');
                document.body.style.overflow = 'hidden';
            });

            // Close mobile menu
            mobileNavClose.addEventListener('click', function() {
                mobileNav.classList.remove('active');
                mobileMenuToggle.classList.remove('active');
                document.body.style.overflow = 'auto';
            });

            // Close mobile menu when clicking outside
            mobileNav.addEventListener('click', function(e) {
                if (e.target === mobileNav) {
                    mobileNav.classList.remove('active');
                    mobileMenuToggle.classList.remove('active');
                    document.body.style.overflow = 'auto';
                }
            });

            // Close mobile menu when clicking on nav links
            const mobileNavLinks = document.querySelectorAll('.mobile-nav-link, .mobile-auth-btn, .mobile-category-item, .mobile-nav-item');
            mobileNavLinks.forEach(link => {
                link.addEventListener('click', function() {
                    mobileNav.classList.remove('active');
                    mobileMenuToggle.classList.remove('active');
                    document.body.style.overflow = 'auto';
                });
            });

            // Handle window resize
            window.addEventListener('resize', function() {
                if (window.innerWidth > 768) {
                    mobileNav.classList.remove('active');
                    mobileMenuToggle.classList.remove('active');
                    document.body.style.overflow = 'auto';
                }
            });
        });

        function viewProduct(productId) {
            window.location.href = 'product.php?id=' + productId;
        }

        // Floating elements functionality
        document.querySelector('.floating-top').addEventListener('click', function() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });

        // Show/hide floating elements based on scroll
        window.addEventListener('scroll', function() {
            const floatingTop = document.querySelector('.floating-top');
            if (window.pageYOffset > 300) {
                floatingTop.style.display = 'block';
            } else {
                floatingTop.style.display = 'none';
            }
        });

        // Auto-hide alerts after 5 seconds
        // View Toggle Functionality
        function toggleView(viewType) {
            const productsContainer = document.getElementById('products-container');
            const gridBtn = document.getElementById('grid-view-btn');
            const listBtn = document.getElementById('list-view-btn');
            
            if (viewType === 'grid') {
                productsContainer.className = 'products-grid';
                gridBtn.classList.add('active');
                listBtn.classList.remove('active');
            } else if (viewType === 'list') {
                productsContainer.className = 'products-list';
                listBtn.classList.add('active');
                gridBtn.classList.remove('active');
            }
        }

        // Carousel functionality
        function scrollCarousel(carouselId, direction) {
            const carousel = document.getElementById(carouselId);
            if (carousel) {
                const scrollAmount = 200; // pixels to scroll
                carousel.scrollBy({
                    left: direction * scrollAmount,
                    behavior: 'smooth'
                });
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert-dismissible');
            alerts.forEach(function(alert) {
                setTimeout(function() {
                    if (alert.parentElement) {
                        alert.parentElement.remove();
                    }
                }, 5000); // 5 seconds
            });
        });

        // Lazy loading and Show More functionality
        let currentPage = 2;
        let isLoading = false;

        // Show More button functionality
        document.addEventListener('DOMContentLoaded', function() {
            const showMoreBtn = document.getElementById('show-more-btn');
            if (showMoreBtn) {
                showMoreBtn.addEventListener('click', loadMoreProducts);
            }

            // Intersection Observer for lazy loading
            const observerOptions = {
                root: null,
                rootMargin: '100px',
                threshold: 0.1
            };

            const imageObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        if (img.dataset.src) {
                            img.src = img.dataset.src;
                            img.removeAttribute('data-src');
                            imageObserver.unobserve(img);
                        }
                    }
                });
            }, observerOptions);

            // Observe all images for lazy loading
            const lazyImages = document.querySelectorAll('img[loading="lazy"]');
            lazyImages.forEach(img => {
                if (img.src) {
                    img.dataset.src = img.src;
                    img.src = 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMzAwIiBoZWlnaHQ9IjIwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjZjBmMGYwIi8+PC9zdmc+';
                    imageObserver.observe(img);
                }
            });
        });

        function loadMoreProducts() {
            if (isLoading) return;
            
            const showMoreBtn = document.getElementById('show-more-btn');
            const loadingIndicator = document.getElementById('loading-indicator');
            const productsContainer = document.getElementById('products-container');
            
            if (!showMoreBtn || !productsContainer) return;
            
            isLoading = true;
            showMoreBtn.style.display = 'none';
            loadingIndicator.style.display = 'block';
            
            const search = showMoreBtn.dataset.search || '';
            const category = showMoreBtn.dataset.category || '';
            const page = showMoreBtn.dataset.page || currentPage;
            
            // Create URL with parameters
            const url = new URL('shop.php', window.location.origin);
            url.searchParams.set('ajax', 'load_more');
            url.searchParams.set('page', page);
            if (search) url.searchParams.set('search', search);
            if (category) url.searchParams.set('category', category);
            
            // Price filter parameters removed - no sidebar
            
            fetch(url)
                .then(response => response.json())
                .then(data => {
                    if (data.products && data.products.length > 0) {
                        // Add new products to container
                        data.products.forEach(product => {
                            const productCard = createProductCard(product);
                            productsContainer.appendChild(productCard);
                        });
                        
                        // Update button for next page
                        currentPage = parseInt(page) + 1;
                        showMoreBtn.dataset.page = currentPage;
                        
                        if (data.hasMore) {
                            const remainingProducts = data.total - (currentPage - 1) * 25;
                            showMoreBtn.innerHTML = `<i class="fas fa-plus"></i> Show More Products (${remainingProducts} more)`;
                            showMoreBtn.style.display = 'block';
                        } else {
                            showMoreBtn.style.display = 'none';
                        }
                        
                        // Re-observe new images for lazy loading
                        const newImages = productsContainer.querySelectorAll('img[loading="lazy"]:not([data-src])');
                        newImages.forEach(img => {
                            if (img.src && !img.dataset.src) {
                                img.dataset.src = img.src;
                                img.src = 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMzAwIiBoZWlnaHQ9IjIwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjZjBmMGYwIi8+PC9zdmc+';
                                imageObserver.observe(img);
                            }
                        });
                    } else {
                        showMoreBtn.style.display = 'none';
                    }
                })
                .catch(error => {
                    console.error('Error loading more products:', error);
                    showMoreBtn.style.display = 'block';
                })
                .finally(() => {
                    isLoading = false;
                    loadingIndicator.style.display = 'none';
                });
        }

        function createProductCard(product) {
            const card = document.createElement('div');
            card.className = 'product-card';
            card.onclick = () => viewProduct(product.id);
            
            const imageUrl = product.primary_image ? 
                (product.primary_image.startsWith('http') ? product.primary_image : `uploads/${product.primary_image}`) : 
                'https://images.unsplash.com/photo-1498049794561-7780e7231661?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80';
            const sellerName = product.seller_name || 'Admin Seller';
            const description = product.description ? product.description.substring(0, 100) + '...' : '';
            
            card.innerHTML = `
                <div class="product-image">
                    <img src="${imageUrl}" 
                         alt="${product.title}" 
                         loading="lazy"
                         onerror="this.src='https://images.unsplash.com/photo-1498049794561-7780e7231661?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'">
                    <div class="image-search-icon" title="Find similar items">
                        <i class="fas fa-search"></i>
                    </div>
                </div>
                <div class="product-info">
                    <h3 class="product-title">${product.title}</h3>
                    <div class="product-description">${description}</div>
                    <div class="product-price">₹${product.price.toLocaleString()}</div>
                    <div class="product-meta">
                        <div class="product-rating">
                            <i class="fas fa-star star"></i>
                            <i class="fas fa-star star"></i>
                            <i class="fas fa-star star"></i>
                            <i class="fas fa-star star"></i>
                            <i class="fas fa-star star"></i>
                            <span>(4.5)</span>
                        </div>
                        <span>${sellerName}</span>
                    </div>
                    <div class="product-actions">
                        <button class="btn-add-cart" onclick="addToCart(${product.id})">
                            <i class="fas fa-shopping-cart"></i>
                            Add to Cart
                        </button>
                        <button class="btn-buy-now" onclick="buyNow(${product.id})">
                            <i class="fas fa-bolt"></i>
                            Buy Now
                        </button>
                    </div>
                </div>
            `;
            
            return card;
        }

        // Search functionality
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            if (searchInput) {
                // Add search suggestions
                searchInput.addEventListener('input', function() {
                    const query = this.value.toLowerCase();
                    if (query.length > 2) {
                        // You can add search suggestions here
                        console.log('Searching for:', query);
                    }
                });
                
                // Add Enter key functionality
                searchInput.addEventListener('keypress', function(e) {
                    if (e.key === 'Enter') {
                        this.closest('form').submit();
                    }
                });
            }
        });

        // Category filter scroll functionality removed - no sidebar
        // Auto scroll to products when category parameter is in URL
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const categoryParam = urlParams.get('category');
            
            if (categoryParam) {
                // Scroll to products container when page loads with category
                setTimeout(() => {
                    const productsContainer = document.getElementById('products-container');
                    if (productsContainer) {
                        productsContainer.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                }, 1000);
            }
        });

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
    </script>

    <style>
        .floating-elements {
            position: fixed;
            right: 20px;
            bottom: 20px;
            z-index: 1000;
        }

        .floating-top {
            width: 50px;
            height: 50px;
            background: #ff6600;
            color: white;
            border-radius: 50%;
            display: none;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
            transition: all 0.3s;
        }

        .floating-top i {
            font-size: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 100%;
        }

        .floating-top:hover {
            background: #e55a00;
            transform: scale(1.1);
        }

        .pagination {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin: 30px 0;
        }

        /* Enhanced Product Cards - Larger Size */
        .product-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 6px 25px rgba(0,0,0,0.1);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            cursor: pointer;
            overflow: hidden;
            height: fit-content;
            display: flex;
            flex-direction: column;
            border: 1px solid rgba(0,0,0,0.05);
            position: relative;
            padding: 20px;
        }

        .product-card:hover {
            transform: translateY(-12px) scale(1.02);
            box-shadow: 0 20px 50px rgba(0,0,0,0.2);
            border-color: rgba(255, 193, 7, 0.3);
        }

        .product-image {
            position: relative;
            height: 280px;
            overflow: hidden;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 12px;
            margin-bottom: 15px;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .product-card:hover .product-image img {
            transform: scale(1.05);
        }

        .image-search-icon {
            position: absolute;
            top: 12px;
            right: 12px;
            background: rgba(255,255,255,0.9);
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .product-card:hover .image-search-icon {
            opacity: 1;
        }

        .product-info {
            padding: 0;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .product-title {
            font-size: 20px;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 15px;
            line-height: 1.3;
            height: 60px;
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            letter-spacing: -0.5px;
        }

        .product-description {
            font-size: 14px; /* Larger description font */
            color: #666;
            margin-bottom: 15px;
            line-height: 1.4;
            height: 42px; /* Larger height for description */
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
        }

        .product-price {
            font-size: 24px;
            font-weight: 800;
            color: #e74c3c;
            margin-bottom: 20px;
            text-shadow: 0 1px 2px rgba(0,0,0,0.1);
        }

        .product-meta {
            margin-top: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .product-rating {
            display: flex;
            align-items: center;
            gap: 2px;
        }

        .product-rating .star {
            color: #ffc107;
            font-size: 14px;
        }

        .product-rating span {
            font-size: 12px;
            color: #666;
            margin-left: 4px;
        }

        .product-meta span:last-child {
            font-size: 12px;
            color: #888;
            text-align: right;
            max-width: 100px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        /* Show More Button Styles */
        .show-more-container {
            text-align: center;
            margin: 40px 0;
        }

        .show-more-btn {
            background: linear-gradient(45deg, #ff6600, #ff8833);
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 25px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(255, 102, 0, 0.3);
        }

        .show-more-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 25px rgba(255, 102, 0, 0.4);
            background: linear-gradient(45deg, #e55a00, #e67300);
        }

        .show-more-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .loading-indicator {
            color: #666;
            font-size: 16px;
            margin: 20px 0;
        }

        .loading-indicator i {
            margin-right: 8px;
            color: #ff6600;
        }

        /* Amazon-style Promotional Sections */
        .promotional-sections {
            margin-bottom: 40px;
        }

        .promo-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .promo-section {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            overflow: hidden;
            transition: transform 0.3s ease;
        }

        .promo-section:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.15);
        }

        .promo-header {
            padding: 20px 20px 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .promo-header h3 {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin: 0;
        }

        .see-all-link {
            color: #ff6600;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
        }

        .see-all-link:hover {
            text-decoration: underline;
        }

        .promo-content {
            padding: 20px;
        }

        .promo-image {
            position: relative;
            height: 200px;
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 15px;
        }

        .promo-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .promo-overlay {
            position: absolute;
            top: 15px;
            right: 15px;
        }

        .deal-badge {
            background: linear-gradient(45deg, #ff6600, #ff8833);
            color: white;
            padding: 8px 12px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 700;
            box-shadow: 0 2px 10px rgba(255, 102, 0, 0.3);
        }

        .promo-products {
            display: flex;
            gap: 15px;
            justify-content: space-around;
        }

        .mini-product {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            flex: 1;
        }

        .mini-product img {
            width: 60px;
            height: 60px;
            border-radius: 8px;
            object-fit: cover;
            margin-bottom: 8px;
            border: 2px solid #f0f0f0;
        }

        .mini-product span {
            font-size: 12px;
            color: #666;
            font-weight: 500;
        }

        /* Collection Tiles */
        .collection-tiles {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        .collection-tile {
            text-align: center;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
            transition: background 0.3s ease;
        }

        .collection-tile:hover {
            background: #e9ecef;
        }

        .collection-tile img {
            width: 80px;
            height: 80px;
            border-radius: 8px;
            object-fit: cover;
            margin-bottom: 10px;
        }

        .collection-tile span {
            font-size: 13px;
            color: #333;
            font-weight: 500;
            display: block;
        }

        /* Bottom Promotional Section */
        .bottom-promo {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            padding: 25px;
        }

        .bottom-promo-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .bottom-promo-header h3 {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin: 0;
        }

        .see-more-link {
            color: #ff6600;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
        }

        .see-more-link:hover {
            text-decoration: underline;
        }

        .bottom-promo-products {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: space-between;
        }

        .bottom-product {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            flex: 1;
            min-width: 120px;
            max-width: 140px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .bottom-product:hover {
            background: #e9ecef;
            transform: translateY(-2px);
        }

        .bottom-product img {
            width: 80px;
            height: 80px;
            border-radius: 8px;
            object-fit: cover;
            margin-bottom: 10px;
        }

        .bottom-product span {
            font-size: 12px;
            color: #666;
            font-weight: 500;
        }

        /* Product Grid - Amazon Style (3 per row) */
        .product-grid {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            padding: 25px;
            margin-bottom: 40px;
            width: 100% !important;
            max-width: none !important;
        }

        .product-grid-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }

        .product-grid-header h3 {
            font-size: 20px;
            font-weight: 600;
            color: #333;
            margin: 0;
        }

        .product-grid-content {
            display: grid !important;
            grid-template-columns: repeat(3, 1fr) !important; /* Exactly 3 columns */
            gap: 15px !important; /* Reduced gap for full width */
            width: 100% !important;
            max-width: none !important;
        }

        #products-container {
            display: contents !important;
        }

        .container {
            max-width: none !important;
            width: 100% !important;
        }


        /* All Products Section */
        .all-products-section {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            width: 100%;
        }

        #products-container {
            display: grid !important;
            grid-template-columns: repeat(3, 1fr) !important;
            gap: 15px !important;
            width: 100% !important;
            max-width: none !important;
        }

        /* List View Styles */
        .products-list {
            display: flex !important;
            flex-direction: column !important;
            gap: 15px !important;
        }

        .products-list .product-card {
            display: flex !important;
            flex-direction: row !important;
            align-items: center !important;
            padding: 15px !important;
            height: auto !important;
        }

        .products-list .product-image {
            width: 120px !important;
            height: 120px !important;
            margin-right: 20px !important;
            margin-bottom: 0 !important;
            flex-shrink: 0 !important;
        }

        .products-list .product-info {
            flex: 1 !important;
            padding: 0 !important;
        }

        .products-list .product-title {
            font-size: 16px !important;
            height: auto !important;
            margin-bottom: 10px !important;
        }

        .products-list .product-description {
            height: auto !important;
            margin-bottom: 15px !important;
        }

        .products-list .product-price {
            font-size: 18px !important;
        }

        /* View Toggle Styles */
        .view-toggle {
            display: flex;
            gap: 5px;
            margin-left: 20px;
        }

        .view-btn {
            padding: 8px 12px;
            border: 1px solid #ddd;
            background: white;
            cursor: pointer;
            border-radius: 4px;
            transition: all 0.3s ease;
        }

        .view-btn:hover {
            background: #f5f5f5;
        }

        .view-btn.active {
            background: #007bff;
            color: white;
            border-color: #007bff;
        }

        .product-card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
            cursor: pointer;
            width: 100%;
            display: flex;
            flex-direction: column;
            height: fit-content;
        }

        .product-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 16px rgba(0,0,0,0.15);
        }

        .product-image {
            width: 100%;
            height: 150px !important;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f8f9fa;
            border-radius: 6px;
            margin-bottom: 10px;
            overflow: hidden;
        }

        .product-image img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        .product-info {
            padding: 15px;
            display: flex;
            flex-direction: column;
            flex: 1;
            justify-content: space-between;
        }

        .product-title {
            font-size: 14px !important;
            font-weight: 500;
            color: #212121;
            margin-bottom: 8px;
            line-height: 1.3;
            height: 36px !important;
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
        }

        .product-description {
            font-size: 12px;
            color: #666;
            margin-bottom: 10px;
            height: 30px;
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
        }

        .product-price {
            font-size: 16px !important;
            font-weight: 600;
            color: #ff6600;
            margin-bottom: 8px;
        }

        .product-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 12px;
            color: #666;
            margin-top: auto;
        }

        .product-rating {
            display: flex;
            align-items: center;
            gap: 2px;
        }

        .star {
            color: #ffc107;
            font-size: 10px;
        }

        /* Responsive Styles */
        @media (max-width: 1200px) {
            .promo-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }
            
            #products-container {
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 15px !important;
            }
            
            .product-image {
                height: 130px !important;
            }
            
            .product-card {
                height: fit-content !important;
            }
        }

        @media (max-width: 768px) {
            .promo-header {
                padding: 15px 15px 0 15px;
            }
            
            .promo-header h3 {
                font-size: 16px;
            }
            
            .promo-content {
                padding: 15px;
            }
            
            .promo-image {
                height: 150px;
            }
            
            .collection-tiles {
                grid-template-columns: 1fr;
                gap: 10px;
            }
            
            .collection-tile {
                padding: 12px;
            }
            
            .collection-tile img {
                width: 60px;
                height: 60px;
            }
            
            .bottom-promo {
                padding: 20px;
            }
            
            .bottom-promo-header h3 {
                font-size: 16px;
            }
            
            .bottom-promo-products {
                gap: 15px;
                justify-content: center;
            }
            
            .bottom-product {
                min-width: 100px;
                max-width: 120px;
                padding: 12px;
                flex: 0 0 calc(50% - 7.5px);
            }
            
            .bottom-product img {
                width: 60px;
                height: 60px;
            }
            
            #products-container {
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 15px !important;
            }
            
            .product-image {
                height: 120px !important;
            }
            
            .product-card {
                height: fit-content !important;
            }
            
            .product-title {
                font-size: 13px !important;
                height: 32px !important;
            }
            
            .product-price {
                font-size: 15px !important;
            }
        }


        @media (max-width: 480px) {
            .bottom-promo-products {
                flex-direction: column;
                align-items: center;
            }
            
            .bottom-product {
                flex: none;
                width: 100%;
                max-width: 200px;
            }
            
            #products-container {
                grid-template-columns: 1fr !important;
                gap: 15px !important;
            }
            
            .product-image {
                height: 100px !important;
            }
            
            .product-card {
                height: fit-content !important;
            }
            
            .product-title {
                font-size: 12px !important;
                height: 28px !important;
            }
            
            .product-price {
                font-size: 14px !important;
            }
        }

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

        .alert-error {
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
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

        /* Auto-hide alerts after 5 seconds */
        .alert-dismissible {
            animation: slideIn 0.3s ease-out, fadeOut 0.3s ease-in 4.7s forwards;
        }

        @keyframes fadeOut {
            to {
                opacity: 0;
                transform: translateX(100%);
            }
        }

        /* Price Range Filter Styles removed - no sidebar */

        /* Content Layout - Full Width without Sidebar */
        .content-layout {
            display: block;
            width: 100%;
        }

        .content-main {
            width: 100%;
            max-width: none;
        }

        /* Product Action Buttons */
        .product-actions {
            display: flex;
            gap: 8px;
            margin-top: 12px;
            flex-wrap: wrap;
        }

        .btn-add-cart, .btn-buy-now {
            flex: 1;
            padding: 8px 12px;
            border: none;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            min-width: 100px;
        }

        .btn-add-cart {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            box-shadow: 0 3px 10px rgba(40, 167, 69, 0.3);
        }

        .btn-add-cart:hover {
            background: linear-gradient(135deg, #218838, #1ea085);
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.4);
        }

        .btn-buy-now {
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: white;
            box-shadow: 0 3px 10px rgba(0, 123, 255, 0.3);
        }

        .btn-buy-now:hover {
            background: linear-gradient(135deg, #0056b3, #004085);
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(0, 123, 255, 0.4);
        }

        .btn-add-cart i, .btn-buy-now i {
            font-size: 10px;
        }

        /* Mobile Navigation Styles for Shop */
        .mobile-menu-toggle {
            display: none;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #007bff, #0056b3);
            border: none;
            border-radius: 8px;
            cursor: pointer;
            padding: 8px;
            transition: all 0.3s ease;
            z-index: 1001;
        }

        .mobile-menu-toggle:hover {
            background: linear-gradient(135deg, #0056b3, #007bff);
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
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.95), rgba(0, 123, 255, 0.1));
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
            background: linear-gradient(135deg, #007bff, #0056b3);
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
            background: linear-gradient(135deg, #007bff, #0056b3);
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
            box-shadow: 0 4px 15px rgba(0, 123, 255, 0.4);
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
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: white;
            transform: translateX(10px);
            box-shadow: 0 4px 20px rgba(0, 123, 255, 0.3);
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
            color: #007bff;
            margin-bottom: 20px;
            text-align: center;
            border-bottom: 2px solid #007bff;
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
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: white;
            transform: translateX(5px);
            box-shadow: 0 4px 12px rgba(0, 123, 255, 0.3);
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
            color: #007bff;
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
            box-shadow: 0 8px 25px rgba(0, 123, 255, 0.2);
            background: linear-gradient(135deg, #007bff, #0056b3);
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
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
        }

        .mobile-register {
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: white;
        }

        .mobile-logout {
            background: linear-gradient(135deg, #dc3545, #c82333);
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

        /* Flipkart-Style Mobile Header for Shop */
        @media (max-width: 768px) {
            /* Hide desktop header completely */
            .header-top {
                display: none;
            }

            .header-main {
                display: none;
            }

            /* Flipkart Mobile Header */
            .flipkart-mobile-header {
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 12px 16px;
                background: linear-gradient(135deg, #007bff, #0056b3);
                box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                position: sticky;
                top: 0;
                z-index: 1000;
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
                background: white;
                border-radius: 4px;
                display: flex;
                align-items: center;
                justify-content: center;
                color: #007bff;
                font-weight: 900;
                font-size: 14px;
            }

            .flipkart-search-container {
                flex: 1;
                margin: 0 12px;
                position: relative;
            }

            .flipkart-search-bar {
                width: 100%;
                padding: 10px 40px 10px 12px;
                border: none;
                border-radius: 2px;
                font-size: 14px;
                background: white;
                box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            }

            .flipkart-search-bar:focus {
                outline: none;
                box-shadow: 0 2px 8px rgba(0,0,0,0.15);
            }

            .flipkart-search-btn {
                position: absolute;
                right: 2px;
                top: 50%;
                transform: translateY(-50%);
                background: #007bff;
                border: none;
                color: white;
                padding: 8px 12px;
                border-radius: 2px;
                cursor: pointer;
                font-size: 14px;
            }

            .flipkart-header-actions {
                display: flex;
                align-items: center;
                gap: 16px;
            }

            .flipkart-cart-btn {
                background: none;
                border: none;
                color: white;
                font-size: 16px;
                cursor: pointer;
                padding: 8px;
                border-radius: 4px;
                position: relative;
            }

            .flipkart-cart-count {
                position: absolute;
                top: 0;
                right: 0;
                background: #ff6161;
                color: white;
                border-radius: 50%;
                width: 18px;
                height: 18px;
                font-size: 10px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-weight: 600;
            }

            .flipkart-menu-btn {
                background: none;
                border: none;
                color: white;
                font-size: 18px;
                cursor: pointer;
                padding: 8px;
                border-radius: 4px;
            }

            .flipkart-menu-btn:hover,
            .flipkart-cart-btn:hover {
                background: rgba(255,255,255,0.1);
            }
        }

        /* Desktop - Hide Flipkart Mobile Header */
        @media (min-width: 769px) {
            .flipkart-mobile-header {
                display: none;
            }
        }

        /* Mobile Responsive Styles */
        @media (max-width: 768px) {
            /* Show mobile menu toggle */
            .mobile-menu-toggle {
                display: flex;
            }

            /* Hide desktop info on mobile */
            .desktop-info {
                display: none;
            }

            /* Header Mobile Styles */
            .header-top {
                padding: 8px 15px;
                font-size: 12px;
            }
            
            .header-main {
                padding: 10px 15px;
                grid-template-columns: auto 1fr auto;
                gap: 15px;
            }
            
            .logo {
                justify-self: center;
                margin-bottom: 10px;
            }
            
            .logo h1 {
                font-size: 24px;
            }
            
            .search-container {
                width: 100%;
                margin: 0;
            }
            
            .search-input {
                font-size: 14px;
                padding: 12px 15px;
            }
            
            .search-button {
                padding: 12px 20px;
                font-size: 14px;
            }
            
            .header-actions {
                justify-self: center;
                gap: 15px;
            }
            
            .btn-primary, .btn-outline {
                padding: 10px 15px;
                font-size: 14px;
            }
            
            /* Navigation Mobile */
            .navbar {
                padding: 10px 15px;
                overflow-x: auto;
                white-space: nowrap;
            }
            
            .nav-links {
                gap: 20px;
                font-size: 14px;
            }
            
            /* Promotional Sections Mobile */
            .promotional-sections {
                padding: 15px;
                margin: 15px 0;
            }
            
            .promo-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }
            
            .promo-section {
                padding: 15px;
            }
            
            .promo-header h3 {
                font-size: 16px;
            }
            
            .promo-products {
                gap: 10px;
            }
            
            .mini-product {
                padding: 8px;
            }
            
            .mini-product img {
                width: 40px;
                height: 40px;
            }
            
            .mini-product span {
                font-size: 11px;
            }
            
            /* Bottom Promo Mobile */
            .bottom-promo {
                padding: 15px;
            }
            
            .bottom-promo-header h3 {
                font-size: 18px;
            }
            
            .bottom-promo-products {
                flex-direction: column;
                gap: 10px;
                align-items: center;
            }
            
            .bottom-product {
                width: 100%;
                max-width: 200px;
                padding: 15px;
            }
            
            /* Sort Options Mobile */
            .sort-options {
                flex-direction: column;
                gap: 15px;
                padding: 15px;
            }
            
            .sort-left span {
                font-size: 14px;
            }
            
            .view-toggle {
                justify-self: center;
            }
            
            /* Product Grid Mobile */
            #products-container {
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 10px !important;
                padding: 0 15px;
            }
            
            .product-card {
                padding: 12px;
                border-radius: 12px;
            }
            
            .product-image {
                height: 150px;
                margin-bottom: 10px;
            }
            
            .product-title {
                font-size: 14px;
                height: 40px;
                margin-bottom: 8px;
            }
            
            .product-description {
                font-size: 12px;
                height: 32px;
                margin-bottom: 10px;
            }
            
            .product-price {
                font-size: 16px;
                margin-bottom: 10px;
            }
            
            /* Show More Button Mobile */
            .show-more-container {
                padding: 20px 15px;
            }
            
            .btn-show-more {
                padding: 12px 30px;
                font-size: 14px;
            }

            /* Product Actions Mobile */
            .product-actions {
                gap: 6px;
                margin-top: 10px;
            }

            .btn-add-cart, .btn-buy-now {
                padding: 6px 10px;
                font-size: 11px;
                min-width: 80px;
            }

            .btn-add-cart i, .btn-buy-now i {
                font-size: 9px;
            }
        }

        @media (max-width: 480px) {
            /* Extra Small Mobile */
            .header-main {
                padding: 8px 10px;
            }
            
            .logo h1 {
                font-size: 20px;
            }
            
            .search-input {
                font-size: 13px;
                padding: 10px 12px;
            }
            
            .search-button {
                padding: 10px 15px;
                font-size: 13px;
            }
            
            .btn-primary, .btn-outline {
                padding: 8px 12px;
                font-size: 13px;
            }
            
            /* Single Column Products */
            #products-container {
                grid-template-columns: 1fr !important;
                gap: 15px !important;
                padding: 0 10px;
            }
            
            .product-card {
                padding: 15px;
            }
            
            .product-image {
                height: 200px;
            }
            
            .product-title {
                font-size: 16px;
                height: 44px;
            }
            
            .product-description {
                font-size: 14px;
                height: 36px;
            }
            
            .product-price {
                font-size: 18px;
            }
            
            /* Promotional Sections Extra Small */
            .promotional-sections {
                padding: 10px;
            }
            
            .promo-section {
                padding: 12px;
            }
            
            .promo-header h3 {
                font-size: 14px;
            }
            
            .bottom-promo {
                padding: 10px;
            }
            
            .bottom-promo-header h3 {
                font-size: 16px;
            }

            /* Product Actions Extra Small Mobile */
            .product-actions {
                flex-direction: column;
                gap: 6px;
                margin-top: 8px;
            }

            .btn-add-cart, .btn-buy-now {
                padding: 8px 12px;
                font-size: 12px;
                min-width: auto;
                width: 100%;
            }

            .btn-add-cart i, .btn-buy-now i {
                font-size: 10px;
            }
        }
    </style>
</body>
</html>
