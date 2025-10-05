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
        $whereConditions[] = "(p.name LIKE :search OR p.description LIKE :search)";
        $params[':search'] = "%{$search}%";
    }

    if (!empty($category)) {
        $whereConditions[] = "c.slug = :category";
        $params[':category'] = $category;
    }

    $whereClause = implode(' AND ', $whereConditions);

    // Get products for AJAX
    $sql = "SELECT p.*, c.name as category_name, c.slug as category_slug,
                   u.company_name as seller_name,
                   pi.image_path as primary_image
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            LEFT JOIN users u ON p.seller_id = u.id
            LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
            WHERE {$whereClause}
            ORDER BY p.created_at DESC 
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
    $whereConditions[] = "(p.name LIKE :search OR p.description LIKE :search)";
    $params[':search'] = "%{$search}%";
}

if (!empty($category)) {
    $whereConditions[] = "c.slug = :category";
    $params[':category'] = $category;
}

$whereClause = implode(' AND ', $whereConditions);

// Get total count
$countSql = "SELECT COUNT(*) as total 
             FROM products p 
             LEFT JOIN categories c ON p.category_id = c.id 
             WHERE {$whereClause}";
$totalResult = $db->fetch($countSql, $params);
$totalProducts = $totalResult['total'];
$totalPages = ceil($totalProducts / $limit);

// Get initial products
$sql = "SELECT p.*, c.name as category_name, c.slug as category_slug,
               u.company_name as seller_name,
               pi.image_path as primary_image
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id 
        LEFT JOIN users u ON p.seller_id = u.id
        LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
        WHERE {$whereClause}
        ORDER BY p.created_at DESC 
        LIMIT {$limit} OFFSET {$offset}";

$products = $db->fetchAll($sql, $params);

// Get categories for sidebar
$categories = $db->fetchAll("SELECT * FROM categories WHERE is_active = 1 ORDER BY sort_order, name");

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
        // Enable right-click (commented out for user convenience)
        // document.addEventListener('contextmenu', function(e) {
        //     e.preventDefault();
        // });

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
                    <form class="search-form" action="shop.php" method="GET">
                        <input type="text" name="search" class="search-input" 
                               placeholder="Search for products, suppliers, manufacturers..." 
                               value="<?php echo htmlspecialchars($search); ?>">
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
                <!-- Sidebar -->
                <aside class="sidebar">
                    <div class="filter-section">
                        <h3 class="filter-title">Filters</h3>
                        
                        <!-- Trade Assurance -->
                        <div class="filter-group">
                            <label class="filter-label">
                                <input type="checkbox" class="filter-checkbox">
                                Trade Assurance
                            </label>
                            <div class="filter-description">Protects your orders on Alibaba.com</div>
                        </div>

                        <!-- Supplier Features -->
                        <div class="filter-group">
                            <label class="filter-label">
                                <input type="checkbox" class="filter-checkbox" checked>
                                Verified Supplier
                            </label>
                        </div>

                        <!-- Merge Results -->
                        <div class="filter-group">
                            <label class="filter-label">
                                <input type="checkbox" class="filter-checkbox">
                                Merge by supplier
                            </label>
                            <div class="filter-description">Only the most relevant item from each supplier will be shown</div>
                        </div>

                        <!-- Store Reviews -->
                        <div class="filter-group">
                            <h4 class="filter-title">Store reviews</h4>
                            <div class="filter-description">Based on a 5-star rating system</div>
                            <label class="filter-label">
                                <input type="radio" name="rating" class="filter-radio">
                                4.0 & up
                            </label>
                            <label class="filter-label">
                                <input type="radio" name="rating" class="filter-radio">
                                4.5 & up
                            </label>
                        </div>

                        <!-- Categories -->
                        <div class="filter-group">
                            <h4 class="filter-title">Categories</h4>
                            <?php foreach ($categories as $cat): ?>
                                <label class="filter-label">
                                    <input type="checkbox" class="filter-checkbox" 
                                           <?php echo $category === $cat['slug'] ? 'checked' : ''; ?>>
                                    <?php echo htmlspecialchars($cat['name']); ?>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </aside>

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
                                                    <img src="uploads/<?php echo htmlspecialchars($product['primary_image']); ?>" 
                                                         alt="<?php echo htmlspecialchars($product['name']); ?>"
                                                         loading="lazy">
                                                <?php else: ?>
                                                    <img src="assets/images/placeholder.jpg" 
                                                         alt="<?php echo htmlspecialchars($product['name']); ?>"
                                                         loading="lazy">
                                                <?php endif; ?>
                                                <div class="image-search-icon" title="Find similar items">
                                                    <i class="fas fa-search"></i>
                                                </div>
                                            </div>
                                            <div class="product-info">
                                                <h3 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h3>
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
            
            const imageUrl = product.primary_image ? `uploads/${product.primary_image}` : 'assets/images/placeholder.jpg';
            const sellerName = product.seller_name || 'Admin Seller';
            const description = product.description ? product.description.substring(0, 100) + '...' : '';
            
            card.innerHTML = `
                <div class="product-image">
                    <img src="${imageUrl}" 
                         alt="${product.name}" 
                         loading="lazy">
                    <div class="image-search-icon" title="Find similar items">
                        <i class="fas fa-search"></i>
                    </div>
                </div>
                <div class="product-info">
                    <h3 class="product-title">${product.name}</h3>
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
                </div>
            `;
            
            return card;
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
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            cursor: pointer;
            overflow: hidden;
            height: 480px; /* Even larger height */
            display: flex;
            flex-direction: column;
        }

        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 40px rgba(0,0,0,0.15);
        }

        .product-image {
            position: relative;
            height: 260px; /* Even larger image height */
            overflow: hidden;
            background: #f8f9fa;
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
            padding: 25px; /* Even more padding */
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .product-title {
            font-size: 18px; /* Even larger font size */
            font-weight: 600;
            color: #333;
            margin-bottom: 10px;
            line-height: 1.4;
            height: 50px; /* Larger height for title */
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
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
            font-size: 20px; /* Even larger price font size */
            font-weight: 700;
            color: #ff6600;
            margin-bottom: 15px;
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
    </style>
</body>
</html>
