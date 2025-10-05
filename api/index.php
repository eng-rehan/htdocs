<?php
require_once 'config/config.php';

// Get search parameters
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$category = isset($_GET['category']) ? sanitize($_GET['category']) : '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = ITEMS_PER_PAGE;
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

$whereClause = implode(' AND ', $whereConditions);

// Get total count
$countSql = "SELECT COUNT(*) as total 
             FROM products p 
             LEFT JOIN categories c ON p.category_id = c.id 
             WHERE {$whereClause}";
$totalResult = $db->fetch($countSql, $params);
$totalProducts = $totalResult['total'];
$totalPages = ceil($totalProducts / $limit);

// Get products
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
    <title><?php echo !empty($search) ? $search . ' - ' . SITE_NAME : SITE_NAME; ?></title>
    <meta name="description" content="<?php echo SITE_DESCRIPTION; ?>">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- Security Scripts -->
    <script>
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
                    Sign in >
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
                                <button class="view-btn active">
                                    <i class="fas fa-th"></i>
                                </button>
                                <button class="view-btn">
                                    <i class="fas fa-list"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Product Grid -->
                    <div class="product-grid">
                        <?php if (empty($products)): ?>
                            <div class="alert alert-info">
                                <h3>No products found</h3>
                                <p>Try adjusting your search criteria or browse our categories.</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($products as $product): ?>
                                <div class="product-card" onclick="viewProduct(<?php echo $product['id']; ?>)">
                                    <div class="product-image">
                                        <?php if ($product['primary_image']): ?>
                                            <img src="uploads/<?php echo htmlspecialchars($product['primary_image']); ?>" 
                                                 alt="<?php echo htmlspecialchars($product['title']); ?>">
                                        <?php else: ?>
                                            <img src="assets/images/placeholder.jpg" 
                                                 alt="<?php echo htmlspecialchars($product['title']); ?>">
                                        <?php endif; ?>
                                        <div class="image-search-icon" title="Find similar items">
                                            <i class="fas fa-search"></i>
                                        </div>
                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-title"><?php echo htmlspecialchars($product['title']); ?></h3>
                                        <div class="product-price">
                                            <?php echo formatPrice($product['price']); ?>
                                            <?php if ($product['max_order_quantity']): ?>
                                                - <?php echo formatPrice($product['max_order_quantity']); ?>
                                            <?php endif; ?>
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
                                            <span><?php echo htmlspecialchars($product['seller_name']); ?></span>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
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
        <div class="floating-rfq">
            <i class="fas fa-quote-left"></i>
            <span>RFQ</span>
        </div>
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
    </script>

    <style>
        .floating-elements {
            position: fixed;
            right: 20px;
            bottom: 20px;
            z-index: 1000;
        }

        .floating-rfq, .floating-top {
            width: 50px;
            height: 50px;
            background: #ff6600;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            margin-bottom: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
            transition: all 0.3s;
        }

        .floating-rfq:hover, .floating-top:hover {
            background: #e55a00;
            transform: scale(1.1);
        }

        .floating-top {
            display: none;
        }

        .pagination {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin: 30px 0;
        }
    </style>
</body>
</html>
