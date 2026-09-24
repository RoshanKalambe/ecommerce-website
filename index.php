<?php
// ============================================================
// index.php  —  Enhanced Home Page
// Modern e-commerce layout with featured products and categories
// ============================================================

require_once 'db_connect.php';

// Fetch featured products
$featured_sql = "SELECT p.*, c.name as category_name 
                 FROM products p 
                 LEFT JOIN categories c ON p.category_id = c.id 
                 WHERE p.featured = 1 
                 ORDER BY p.created_at DESC 
                 LIMIT 8";
$featured_result = mysqli_query($conn, $featured_sql);
$featured_products = [];

if ($featured_result && mysqli_num_rows($featured_result) > 0) {
    while ($row = mysqli_fetch_assoc($featured_result)) {
        $featured_products[] = $row;
    }
}

// Fetch categories for showcase
$categories_sql = "SELECT * FROM categories ORDER BY name ASC LIMIT 6";
$categories_result = mysqli_query($conn, $categories_sql);
$categories = [];

if ($categories_result && mysqli_num_rows($categories_result) > 0) {
    while ($row = mysqli_fetch_assoc($categories_result)) {
        $categories[] = $row;
    }
}

// Fetch latest products
$latest_sql = "SELECT p.*, c.name as category_name 
               FROM products p 
               LEFT JOIN categories c ON p.category_id = c.id 
               ORDER BY p.created_at DESC 
               LIMIT 4";
$latest_result = mysqli_query($conn, $latest_sql);
$latest_products = [];

if ($latest_result && mysqli_num_rows($latest_result) > 0) {
    while ($row = mysqli_fetch_assoc($latest_result)) {
        $latest_products[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShopZone | Online Shopping - Quality Products at Best Prices</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- ===== Navigation Bar ===== -->
    <nav>
        <div class="logo">Shop<span>Zone</span></div>

        <!-- Search Bar -->
        <div class="navbar-search">
            <form action="products.php" method="GET" class="navbar-search-form">
                <input
                    type="text"
                    name="search"
                    placeholder="Search products..."
                    class="navbar-search-input"
                    aria-label="Search products"
                >
                <button type="submit" class="navbar-search-btn">🔍</button>
            </form>
        </div>

        <!-- Navigation Links -->
        <div class="navbar-right">
            <ul>
                <li><a href="index.php" class="active">Home</a></li>
                <li><a href="products.php">Products</a></li>
                <li><a href="about.php">About</a></li>
                <?php if (is_logged_in()): ?>
                    <li><a href="cart.php">Cart (<?php echo get_cart_count(); ?>)</a></li>
                    <li><a href="order-tracking.php">Orders</a></li>
                    <li><a href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="register.php" class="btn-primary" style="padding: 8px 16px; color: #ffffff;">Register</a></li>
                <?php endif; ?>
            </ul>
            <button class="mobile-menu-btn">☰</button>
        </div>
    </nav>

    <!-- ===== Hero Section ===== -->
    <section class="hero" style="background-image: url('https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=1400&q=80');">
        <div class="hero-content">
            <h1>Shop Smarter, Live Better</h1>
            <p>Discover the latest tech gadgets and accessories at unbeatable prices, delivered right to your door.</p>
            <a href="#featured-products" class="btn">Shop Now</a>
        </div>
    </section>

    <!-- ===== Trust Badges (Compact) ===== -->
    <div class="features-strip">
        <div class="feature-item">
            <span class="fi-icon">🚚</span>
            <span>Free Delivery on Orders over ₹999</span>
        </div>
        <div class="feature-item">
            <span class="fi-icon">↩️</span>
            <span>Easy 7-Day Returns</span>
        </div>
        <div class="feature-item">
            <span class="fi-icon">🔒</span>
            <span>100% Secure Payments</span>
        </div>
        <div class="feature-item">
            <span class="fi-icon">⭐</span>
            <span>Top Rated Products</span>
        </div>
    </div>

    <hr class="divider">

    <!-- ===== Categories Section ===== -->
    <section class="section">
        <h2 class="section-title">Shop by Category</h2>
        <p class="section-subtitle">Browse our wide range of product categories</p>

        <div class="products-grid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
            <?php foreach ($categories as $category): ?>
                <a href="products.php?category=<?php echo $category['id']; ?>" class="product-card" style="text-decoration: none; text-align: center; padding: 32px;">
                    <div style="font-size: 48px; margin-bottom: 16px;"><?php echo $category['icon']; ?></div>
                    <h3 style="font-size: 18px; margin-bottom: 8px;"><?php echo htmlspecialchars($category['name']); ?></h3>
                    <p style="font-size: 13px; color: var(--text-light);"><?php echo htmlspecialchars(substr($category['description'], 0, 60)); ?>...</p>
                </a>
            <?php endforeach; ?>
        </div>

        <div style="text-align: center; margin-top: 32px;">
            <a href="products.php" class="btn-primary">View All Categories →</a>
        </div>
    </section>

    <hr class="divider">

    <!-- ===== Featured Products Section ===== -->
    <section class="section" id="featured-products">
        <h2 class="section-title">Featured Products</h2>
        <p class="section-subtitle">Check out our handpicked selection of top products</p>

        <div class="products-grid">
            <?php if (!empty($featured_products)): ?>
                <?php foreach ($featured_products as $product): ?>
                    <div class="product-card">
                        <?php if (!empty($product['image'])): ?>
                            <img
                                src="<?php echo htmlspecialchars($product['image']); ?>"
                                alt="<?php echo htmlspecialchars($product['name']); ?>"
                                class="product-card-img"
                                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                            >
                        <?php endif; ?>
                        <div class="product-card-img-placeholder" style="<?php echo !empty($product['image']) ? 'display:none;' : ''; ?>">
                            📦
                        </div>
                        <div class="product-card-body">
                            <?php if (!empty($product['category_name'])): ?>
                                <span style="font-size: 11px; color: var(--primary-color); font-weight: 600; text-transform: uppercase; margin-bottom: 4px;">
                                    <?php echo htmlspecialchars($product['category_name']); ?>
                                </span>
                            <?php endif; ?>
                            <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                            <p><?php echo htmlspecialchars(substr($product['description'], 0, 60)); ?>...</p>
                            <div class="product-price">
                                <small>₹</small><?php echo number_format($product['price'], 2); ?>
                            </div>
                            <a href="products.php" class="btn-primary" style="width: 100%; text-align: center; text-decoration: none;">View Details</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="text-align: center; grid-column: 1 / -1; color: #999; padding: 40px;">
                    No featured products available yet. Check back soon!
                </p>
            <?php endif; ?>
        </div>

        <div style="text-align: center; margin-top: 40px;">
            <a href="products.php" class="btn-primary">View All Products →</a>
        </div>
    </section>

    <hr class="divider">

    <!-- ===== Latest Arrivals Section ===== -->
    <section class="section">
        <h2 class="section-title">Latest Arrivals</h2>
        <p class="section-subtitle">Fresh products just added to our store</p>

        <div class="products-grid">
            <?php if (!empty($latest_products)): ?>
                <?php foreach ($latest_products as $product): ?>
                    <div class="product-card">
                        <?php if (!empty($product['image'])): ?>
                            <img
                                src="<?php echo htmlspecialchars($product['image']); ?>"
                                alt="<?php echo htmlspecialchars($product['name']); ?>"
                                class="product-card-img"
                                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                            >
                        <?php endif; ?>
                        <div class="product-card-img-placeholder" style="<?php echo !empty($product['image']) ? 'display:none;' : ''; ?>">
                            📦
                        </div>
                        <div class="product-card-body">
                            <?php if (!empty($product['category_name'])): ?>
                                <span style="font-size: 11px; color: var(--primary-color); font-weight: 600; text-transform: uppercase; margin-bottom: 4px;">
                                    <?php echo htmlspecialchars($product['category_name']); ?>
                                </span>
                            <?php endif; ?>
                            <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                            <p><?php echo htmlspecialchars(substr($product['description'], 0, 60)); ?>...</p>
                            <div class="product-price">
                                <small>₹</small><?php echo number_format($product['price'], 2); ?>
                            </div>
                            <a href="products.php" class="btn-secondary" style="width: 100%; text-align: center; text-decoration: none;">View Details</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="text-align: center; grid-column: 1 / -1; color: #999; padding: 40px;">
                    No new products available yet.
                </p>
            <?php endif; ?>
        </div>
    </section>

    <hr class="divider">

    <!-- ===== Why Choose Us Section ===== -->
    <section class="section why-choose-us">
        <h2 class="section-title">Why Shop at ShopZone?</h2>
        
        <div class="why-choose-grid">
            <div class="why-card">
                <div class="why-icon">🎯</div>
                <h3>Curated Selection</h3>
                <p>Handpicked products that meet our quality standards. No compromise on excellence.</p>
            </div>
            <div class="why-card">
                <div class="why-icon">⚡</div>
                <h3>Fast & Reliable</h3>
                <p>Quick processing and prompt delivery. Track your order every step of the way.</p>
            </div>
            <div class="why-card">
                <div class="why-icon">💰</div>
                <h3>Best Prices</h3>
                <p>Competitive pricing on all products. Price match guarantee on selected items.</p>
            </div>
            <div class="why-card">
                <div class="why-icon">❤️</div>
                <h3>Customer First</h3>
                <p>Dedicated support team ready to help. Hassle-free returns and refunds within 7 days.</p>
            </div>
        </div>
    </section>

    <hr class="divider">

    <!-- ===== Footer ===== -->
    <footer>
        <div class="footer-container">
            <div class="footer-column">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="products.php">Shop All Products</a></li>
                    <li><a href="about.php">About Us</a></li>
                    <?php if (is_logged_in()): ?>
                        <li><a href="cart.php">View Cart</a></li>
                        <li><a href="order-tracking.php">My Orders</a></li>
                    <?php else: ?>
                        <li><a href="login.php">Login</a></li>
                        <li><a href="register.php">Register</a></li>
                    <?php endif; ?>
                </ul>
            </div>

            <div class="footer-column">
                <h4>Customer Support</h4>
                <ul>
                    <li><a href="#">Track Order</a></li>
                    <li><a href="#">Returns & Refunds</a></li>
                    <li><a href="#">Shipping Info</a></li>
                    <li><a href="#">Contact Us</a></li>
                </ul>
            </div>

            <div class="footer-column">
                <h4>Company</h4>
                <ul>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Terms & Conditions</a></li>
                    <li><a href="#">Careers</a></li>
                    <li><a href="#">Blog</a></li>
                </ul>
            </div>

            <div class="footer-column">
                <h4>Connect With Us</h4>
                <div class="footer-social">
                    <a href="#" title="Facebook">f</a>
                    <a href="#" title="Twitter">𝕏</a>
                    <a href="#" title="Instagram">📷</a>
                    <a href="#" title="LinkedIn">in</a>
                </div>
                <p class="footer-contact" style="margin-top: 16px; font-size: 13px;">
                    📧 support@shopzone.com<br>
                    📞 1-800-SHOPZONE
                </p>
            </div>
        </div>

        <hr class="footer-divider">

        <div class="footer-bottom">
            <p>&copy; 2026 <span>ShopZone</span>. All rights reserved.</p>
            <div class="payment-methods">
                <span title="Credit Card">💳</span>
                <span title="Debit Card">🏦</span>
                <span title="UPI">📱</span>
                <span title="Wallet">👛</span>
            </div>
        </div>
    </footer>

    <!-- ===== Simple Script ===== -->
    <script>
        // Mobile menu toggle
        document.querySelector('.mobile-menu-btn').addEventListener('click', function() {
            document.querySelector('nav ul').classList.toggle('show');
        });

        // Close mobile menu when clicking a link
        document.querySelectorAll('nav ul li a').forEach(link => {
            link.addEventListener('click', function() {
                document.querySelector('nav ul').classList.remove('show');
            });
        });

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    </script>

</body>
</html>
