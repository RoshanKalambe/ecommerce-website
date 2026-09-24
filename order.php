<?php
// ============================================================
// order.php  —  Quick Order Page (Legacy Support)
// Redirects to new cart-based system for logged-in users
// Shows guest order form for non-logged-in users
// ============================================================

require_once 'db_connect.php';

// Get product_id from URL
$product_id = isset($_GET['product_id']) ? (int) $_GET['product_id'] : 0;

if ($product_id <= 0) {
    header("Location: products.php");
    exit();
}

// If user is logged in, redirect to add to cart
if (is_logged_in()) {
    // Add to cart and redirect to cart page
    header("Location: add_to_cart.php?product_id=$product_id&quantity=1");
    exit();
}

// For guest users, show simple order form (legacy support)
$product_query = "SELECT id, name, price, description FROM products WHERE id = $product_id";
$product_result = mysqli_query($conn, $product_query);

if (mysqli_num_rows($product_result) === 0) {
    header("Location: products.php");
    exit();
}

$product = mysqli_fetch_assoc($product_result);

$success_message = "";
$error_message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_name = trim($_POST['customer_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    if (empty($customer_name) || empty($email) || empty($address)) {
        $error_message = "Name, email, and address are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Please enter a valid email address.";
    } else {
        // Generate order number
        $order_number = 'SZ' . strtoupper(uniqid());

        // Insert order for guest user
        $insert_sql = "INSERT INTO orders (order_number, total_amount, status, customer_name, email, phone, shipping_address, payment_method, payment_status)
                       VALUES ('$order_number', {$product['price']}, 'pending', '$customer_name', '$email', '$phone', '$address', 'cod', 'pending')";

        if (mysqli_query($conn, $insert_sql)) {
            $order_id = mysqli_insert_id($conn);

            // Add order item
            $item_sql = "INSERT INTO order_items (order_id, product_id, quantity, price)
                        VALUES ($order_id, $product_id, 1, {$product['price']})";
            mysqli_query($conn, $item_sql);

            // Add status history
            $history_sql = "INSERT INTO order_status_history (order_id, status, notes)
                           VALUES ($order_id, 'pending', 'Guest order placed')";
            mysqli_query($conn, $history_sql);

            $success_message = "✅ Order placed successfully! Your order number is: $order_number";
        } else {
            $error_message = "Something went wrong. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quick Order | ShopZone</title>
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
                <li><a href="about.php">About</a></li>
                <li><a href="login.php">Login</a></li>
                <li><a href="register.php" class="btn-primary" style="padding: 8px 16px; color: #ffffff;">Register</a></li>
            </ul>
            <button class="mobile-menu-btn">☰</button>
        </div>
    </nav>

    <!-- ===== Page Banner ===== -->
    <div class="page-banner" style="background-image: url('https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=1400&q=80');">
        <h1>Quick Order</h1>
        <p>Place your order as a guest or login for better experience</p>
    </div>

    <!-- ===== Order Section ===== -->
    <div class="section">
        <?php if (!empty($success_message)): ?>
            <div class="alert-success"><?php echo $success_message; ?></div>
            <div style="text-align: center; margin-top: 24px;">
                <a href="products.php" class="btn-primary">Continue Shopping</a>
            </div>
        <?php else: ?>
            <?php if (!empty($error_message)): ?>
                <div class="alert-error"><?php echo htmlspecialchars($error_message); ?></div>
            <?php endif; ?>

            <div style="text-align: center; margin-bottom: 32px; padding: 20px; background: var(--bg-lighter); border-radius: 8px;">
                <p style="font-size: 16px; color: var(--text-dark); margin-bottom: 12px;">
                    👤 <strong>Want a better shopping experience?</strong>
                </p>
                <p style="font-size: 14px; color: var(--text-light); margin-bottom: 16px;">
                    Login to track orders, save addresses, and get exclusive deals!
                </p>
                <a href="login.php?redirect=products.php" class="btn-primary" style="display: inline-block; text-decoration: none;">Login Now</a>
            </div>

            <div class="order-wrapper">
                <!-- Left: Product Summary -->
                <div class="order-product-box">
                    <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                    <p style="font-size: 14px; color: var(--text-light); margin: 12px 0;">
                        <?php echo htmlspecialchars(substr($product['description'], 0, 100)); ?>...
                    </p>
                    <div class="order-price">
                        ₹<?php echo number_format($product['price'], 2); ?>
                    </div>
                </div>

                <!-- Right: Guest Order Form -->
                <div class="order-form-box">
                    <h2>📝 Guest Order Details</h2>

                    <form action="order.php?product_id=<?php echo $product['id']; ?>" method="post">
                        <div class="form-group">
                            <label for="customer_name">Full Name *</label>
                            <input type="text" id="customer_name" name="customer_name" placeholder="Enter your full name" required>
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <input type="email" id="email" name="email" placeholder="Enter your email" required>
                        </div>

                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" placeholder="Enter your phone number">
                        </div>

                        <div class="form-group">
                            <label for="address">Delivery Address *</label>
                            <textarea id="address" name="address" placeholder="Enter your complete address" required></textarea>
                        </div>

                        <button type="submit" class="btn-order">Place Order - ₹<?php echo number_format($product['price'], 2); ?></button>
                    </form>

                    <p style="text-align: center; margin-top: 16px; font-size: 13px;">
                        <a href="products.php" style="color: var(--primary-color);">← Back to Products</a>
                    </p>
                </div>
            </div>
        <?php endif; ?>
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

<?php
mysqli_close($conn);
?>
