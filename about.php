<?php
// ============================================================
// about.php  —  About Us Page
// Company information, mission, and team details
// ============================================================

require_once 'db_connect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | ShopZone</title>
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
                <li><a href="index.php">Home</a></li>
                <li><a href="products.php">Products</a></li>
                <li><a href="about.php" class="active">About</a></li>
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

    <!-- ===== Page Banner ===== -->
    <div class="page-banner" style="background-image: url('https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=1400&q=80');">
        <h1>About ShopZone</h1>
        <p>Your trusted destination for quality products and exceptional service</p>
    </div>

    <!-- ===== About Section ===== -->
    <div class="section">
        <div class="about-container">
            <!-- Our Story -->
            <div class="about-section">
                <h2>📖 Our Story</h2>
                <p>
                    ShopZone was founded in 2024 with a simple mission: to make quality products accessible to everyone. 
                    What started as a small online store has grown into a comprehensive e-commerce platform serving thousands 
                    of satisfied customers across the country.
                </p>
                <p>
                    We believe that shopping should be convenient, affordable, and enjoyable. Our team works tirelessly 
                    to curate the best products from trusted brands and manufacturers, ensuring that every item you purchase 
                    meets our high standards of quality and value.
                </p>
                <p>
                    Over the years, we've expanded our product range to include electronics, fashion, home essentials, 
                    sports equipment, beauty products, and much more. Our commitment to customer satisfaction remains 
                    unwavering, and we continue to innovate and improve our services to meet your evolving needs.
                </p>
            </div>

            <!-- Our Mission -->
            <div class="about-section">
                <h2>🎯 Our Mission</h2>
                <p>
                    At ShopZone, our mission is to provide a seamless shopping experience that combines convenience, 
                    quality, and exceptional customer service. We strive to:
                </p>
                <ul style="margin-left: 20px; margin-top: 16px; color: var(--text-light); line-height: 1.8;">
                    <li>Offer a wide selection of high-quality products at competitive prices</li>
                    <li>Provide fast and reliable shipping to ensure timely delivery</li>
                    <li>Maintain excellent customer support to address your concerns promptly</li>
                    <li>Continuously improve our platform based on customer feedback</li>
                    <li>Foster trust and transparency in all our business dealings</li>
                </ul>
            </div>

            <!-- Our Values -->
            <div class="about-section">
                <h2>💎 Our Values</h2>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 24px; margin-top: 24px;">
                    <div style="padding: 20px; background: var(--bg-lighter); border-radius: 8px; text-align: center;">
                        <div style="font-size: 40px; margin-bottom: 12px;">🤝</div>
                        <h4 style="font-size: 18px; font-weight: 700; color: var(--text-dark); margin-bottom: 8px;">Customer First</h4>
                        <p style="font-size: 14px; color: var(--text-light);">Your satisfaction is our top priority. We go above and beyond to meet your needs.</p>
                    </div>
                    <div style="padding: 20px; background: var(--bg-lighter); border-radius: 8px; text-align: center;">
                        <div style="font-size: 40px; margin-bottom: 12px;">✨</div>
                        <h4 style="font-size: 18px; font-weight: 700; color: var(--text-dark); margin-bottom: 8px;">Quality First</h4>
                        <p style="font-size: 14px; color: var(--text-light);">We only offer products that meet our strict quality standards.</p>
                    </div>
                    <div style="padding: 20px; background: var(--bg-lighter); border-radius: 8px; text-align: center;">
                        <div style="font-size: 40px; margin-bottom: 12px;">🔒</div>
                        <h4 style="font-size: 18px; font-weight: 700; color: var(--text-dark); margin-bottom: 8px;">Trust & Transparency</h4>
                        <p style="font-size: 14px; color: var(--text-light);">We believe in honest business practices and building long-term relationships.</p>
                    </div>
                    <div style="padding: 20px; background: var(--bg-lighter); border-radius: 8px; text-align: center;">
                        <div style="font-size: 40px; margin-bottom: 12px;">🚀</div>
                        <h4 style="font-size: 18px; font-weight: 700; color: var(--text-dark); margin-bottom: 8px;">Innovation</h4>
                        <p style="font-size: 14px; color: var(--text-light);">We constantly evolve and improve to serve you better.</p>
                    </div>
                </div>
            </div>

            <!-- Our Team -->
            <div class="about-section">
                <h2>👥 Meet Our Team</h2>
                <p>Our dedicated team of professionals works behind the scenes to ensure you have the best shopping experience.</p>

                <div class="team-grid">
                    <div class="team-member">
                        <div class="team-member-avatar">👨‍💼</div>
                        <h4>Roshan Kalambe</h4>
                        <p>Founder </p>
                    </div>
                     <div class="team-member">
                        <div class="team-member-avatar">👨‍💼</div>
                        <h4>Raj Palkar</h4>
                        <p>CEO</p>
                    </div>
                    <div class="team-member">
                        <div class="team-member-avatar">👨‍💼</div>
                        <h4>Kartik Shinde</h4>
                        <p>Operations Manager</p>
                    </div>
                    <div class="team-member">
                        <div class="team-member-avatar">👨‍💻</div>
                        <h4>Viraj Gavade</h4>
                        <p>Lead Developer</p>
                    </div>
                    <div class="team-member">
                        <div class="team-member-avatar">👩‍🎨</div>
                        <h4>Shravan Dighe</h4>
                        <p>Marketing Head</p>
                    </div>
                </div>
            </div>

            <!-- Contact Information -->
            <div class="about-section">
                <h2>📞 Get in Touch</h2>
                <p>Have questions or feedback? We'd love to hear from you!</p>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 24px; margin-top: 24px;">
                    <div style="padding: 20px; background: var(--bg-lighter); border-radius: 8px;">
                        <h4 style="font-size: 16px; font-weight: 700; color: var(--text-dark); margin-bottom: 8px;">📧 Email</h4>
                        <p style="font-size: 14px; color: var(--text-light);">shopzone@gmail.com</p>
                    </div>
                    <div style="padding: 20px; background: var(--bg-lighter); border-radius: 8px;">
                        <h4 style="font-size: 16px; font-weight: 700; color: var(--text-dark); margin-bottom: 8px;">📞 Phone</h4>
                        <p style="font-size: 14px; color: var(--text-light);">22-999-888-ShopZone</p>
                    </div>
                    <div style="padding: 20px; background: var(--bg-lighter); border-radius: 8px;">
                        <h4 style="font-size: 16px; font-weight: 700; color: var(--text-dark); margin-bottom: 8px;">🏢 Address</h4>
                        <p style="font-size: 14px; color: var(--text-light);">123 Tech Street, Innovation Hub, Thane-400603</p>
                    </div>
                </div>

                <div style="text-align: center; margin-top: 32px;">
                    <a href="products.php" class="btn-primary">Start Shopping Now</a>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== Footer ===== -->
    <footer>
        <p>&copy; 2026 <span>ShopZone</span>. All rights reserved.</p>
    </footer>

    <!-- ===== Mobile Menu Script ===== -->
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
    </script>

</body>
</html>