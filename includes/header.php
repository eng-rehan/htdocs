    <!-- Mobile Header -->
    <div class="flipkart-mobile-header">
        <!-- Hamburger Menu (Left) -->
        <button class="flipkart-menu-btn" id="flipkartMobileMenuToggle">
            <i class="fas fa-bars"></i>
        </button>
        
        <!-- Logo -->
        <a href="index.php" class="flipkart-logo">
            <div class="flipkart-logo-icon">A</div>
            <span class="logo-text">Alibabakk</span>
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
            <span class="flipkart-cart-count" id="mobile-cart-count"><?php echo getCartCount(); ?></span>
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
                    <span>|</span>
                    <?php if (isLoggedIn()): ?>
                        <a href="profile.php" class="desktop-auth-link">
                            <i class="fas fa-user"></i>
                            My Account
                        </a>
                        <span>|</span>
                        <a href="logout.php" class="desktop-auth-link">
                            <i class="fas fa-sign-out-alt"></i>
                            Logout
                        </a>
                    <?php else: ?>
                        <a href="login.php" class="desktop-auth-link">
                            <i class="fas fa-sign-in-alt"></i>
                            Sign In
                        </a>
                        <span>|</span>
                        <a href="register.php" class="desktop-auth-link">
                            <i class="fas fa-user-plus"></i>
                            Register
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Main Header -->
        <div class="header-main">
            <div class="container">
                <!-- Logo - Desktop Only -->
                <a href="index.php" class="logo desktop-only">
                    <div class="logo-icon">A</div>
                    <span><?php echo SITE_NAME; ?></span>
                </a>
                
                <!-- Search Bar - Always Visible -->
                <div class="search-container">
                    <form class="search-form" action="shop.php" method="GET">
                        <i class="fas fa-search search-icon"></i>
                        <input type="text" name="search" class="search-input" 
                               placeholder="Search for products, suppliers, manufacturers...">
                    </form>
                </div>
                
                <!-- Header Actions - Desktop Only -->
                <div class="header-actions desktop-only">
                    <!-- Cart Icon -->
                    <a href="cart.php" class="header-cart">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="cart-count" id="desktop-cart-count"><?php echo getCartCount(); ?></span>
                        <span class="cart-text">Cart</span>
                    </a>
                    
                    <!-- User Account -->
                    <?php if (isLoggedIn()): ?>
                        <a href="profile.php" class="header-account">
                            <i class="fas fa-user"></i>
                            <span>Account</span>
                        </a>
                    <?php else: ?>
                        <a href="login.php" class="header-account">
                            <i class="fas fa-sign-in-alt"></i>
                            <span>Sign In</span>
                        </a>
                    <?php endif; ?>
                </div>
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

    <!-- Categories Section -->
    <section class="categories-showcase">
        <div class="categories-showcase-container">
            <div class="categories-showcase-grid">
                <a href="shop.php?category=electronics" class="category-showcase-item">
                    <div class="category-showcase-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <span class="category-showcase-name">Electronics</span>
                </a>
                
                <a href="shop.php?category=fashion" class="category-showcase-item">
                    <div class="category-showcase-icon">
                        <i class="fas fa-tshirt"></i>
                    </div>
                    <span class="category-showcase-name">Fashion</span>
                </a>
                
                <a href="shop.php?category=home-garden" class="category-showcase-item">
                    <div class="category-showcase-icon">
                        <i class="fas fa-home"></i>
                    </div>
                    <span class="category-showcase-name">Home & Garden</span>
                </a>
                
                <a href="shop.php?category=automotive" class="category-showcase-item">
                    <div class="category-showcase-icon">
                        <i class="fas fa-car"></i>
                    </div>
                    <span class="category-showcase-name">Automotive</span>
                </a>
                
                <a href="shop.php?category=sports-fitness" class="category-showcase-item">
                    <div class="category-showcase-icon">
                        <i class="fas fa-futbol"></i>
                    </div>
                    <span class="category-showcase-name">Sports & Fitness</span>
                </a>
                
                <a href="shop.php?category=books-media" class="category-showcase-item">
                    <div class="category-showcase-icon">
                        <i class="fas fa-book"></i>
                    </div>
                    <span class="category-showcase-name">Books & Media</span>
                </a>
                
                <a href="shop.php?category=beauty-care" class="category-showcase-item">
                    <div class="category-showcase-icon">
                        <i class="fas fa-palette"></i>
                    </div>
                    <span class="category-showcase-name">Beauty & Care</span>
                </a>
                
                <a href="shop.php?category=toys" class="category-showcase-item">
                    <div class="category-showcase-icon">
                        <i class="fas fa-gamepad"></i>
                    </div>
                    <span class="category-showcase-name">Toys & Games</span>
                </a>
                
                <a href="shop.php?category=grocery" class="category-showcase-item">
                    <div class="category-showcase-icon">
                        <i class="fas fa-shopping-basket"></i>
                    </div>
                    <span class="category-showcase-name">Grocery</span>
                </a>
                
                <a href="shop.php?category=health" class="category-showcase-item">
                    <div class="category-showcase-icon">
                        <i class="fas fa-heartbeat"></i>
                    </div>
                    <span class="category-showcase-name">Health & Wellness</span>
                </a>
                
                <a href="shop.php?category=office" class="category-showcase-item">
                    <div class="category-showcase-icon">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <span class="category-showcase-name">Office Supplies</span>
                </a>
                
                <a href="shop.php?category=jewelry" class="category-showcase-item">
                    <div class="category-showcase-icon">
                        <i class="fas fa-gem"></i>
                    </div>
                    <span class="category-showcase-name">Jewelry</span>
                </a>
                
                <a href="shop.php?category=pet" class="category-showcase-item">
                    <div class="category-showcase-icon">
                        <i class="fas fa-paw"></i>
                    </div>
                    <span class="category-showcase-name">Pet Supplies</span>
                </a>
                
                <a href="shop.php?category=baby" class="category-showcase-item">
                    <div class="category-showcase-icon">
                        <i class="fas fa-baby"></i>
                    </div>
                    <span class="category-showcase-name">Baby & Kids</span>
                </a>
                
                <a href="shop.php?category=industrial" class="category-showcase-item">
                    <div class="category-showcase-icon">
                        <i class="fas fa-industry"></i>
                    </div>
                    <span class="category-showcase-name">Industrial</span>
                </a>
            </div>
        </div>
    </section>

