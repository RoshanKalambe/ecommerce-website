<?php
// ============================================================
// checkout.php  —  Checkout Process
// Handles order placement with payment and shipping details
// ============================================================

require_once 'db_connect.php';

// Redirect if not logged in
if (!is_logged_in()) {
    header("Location: login.php?redirect=checkout.php");
    exit();
}

$user_id = get_current_user_id();
$user = get_logged_in_user();
$success_message = "";
$error_message = "";

// Fetch cart items
$cart_query = "SELECT c.id as cart_id, c.quantity, p.id, p.name, p.price, p.image, p.stock 
               FROM cart c 
               JOIN products p ON c.product_id = p.id 
               WHERE c.user_id = $user_id";
$cart_result = mysqli_query($conn, $cart_query);

$cart_items = [];
$total_amount = 0;

if ($cart_result && mysqli_num_rows($cart_result) > 0) {
    while ($row = mysqli_fetch_assoc($cart_result)) {
        $row['subtotal'] = $row['price'] * $row['quantity'];
        $total_amount += $row['subtotal'];
        $cart_items[] = $row;
    }
}

// Redirect if cart is empty
if (empty($cart_items)) {
    header("Location: cart.php");
    exit();
}

// Process order placement
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $shipping_address = trim($_POST['shipping_address']);
    $phone = trim($_POST['phone']);
    $payment_method = $_POST['payment_method'];

    // Validation
    if (empty($shipping_address) || empty($phone)) {
        $error_message = "Shipping address and phone number are required.";
    } else {
        // Generate unique order number
        $order_number = 'SZ' . strtoupper(uniqid());

        // Start transaction
        mysqli_begin_transaction($conn);

        try {
            // Insert order
            $order_query = "INSERT INTO orders (user_id, order_number, total_amount, status, customer_name, email, phone, shipping_address, payment_method, payment_status) 
                           VALUES ($user_id, '$order_number', $total_amount, 'pending', '{$user['full_name']}', '{$user['email']}', '$phone', '$shipping_address', '$payment_method', 'pending')";

            if (!mysqli_query($conn, $order_query)) {
                throw new Exception("Failed to create order");
            }

            $order_id = mysqli_insert_id($conn);

            // Insert order items and update stock
            foreach ($cart_items as $item) {
                $order_item_query = "INSERT INTO order_items (order_id, product_id, quantity, price) 
                                    VALUES ($order_id, {$item['id']}, {$item['quantity']}, {$item['price']})";

                if (!mysqli_query($conn, $order_item_query)) {
                    throw new Exception("Failed to add order item");
                }

                // Update product stock
                $update_stock = "UPDATE products SET stock = stock - {$item['quantity']} WHERE id = {$item['id']}";
                if (!mysqli_query($conn, $update_stock)) {
                    throw new Exception("Failed to update stock");
                }
            }

            // Add initial status history
            $status_history = "INSERT INTO order_status_history (order_id, status, notes) 
                              VALUES ($order_id, 'pending', 'Order placed successfully')";
            if (!mysqli_query($conn, $status_history)) {
                throw new Exception("Failed to add status history");
            }

            // Clear cart
            $clear_cart = "DELETE FROM cart WHERE user_id = $user_id";
            if (!mysqli_query($conn, $clear_cart)) {
                throw new Exception("Failed to clear cart");
            }

            // Commit transaction
            mysqli_commit($conn);

            // Redirect to order tracking
            header("Location: order-tracking.php?order_id=$order_id");
            exit();

        } catch (Exception $e) {
            // Rollback on error
            mysqli_rollback($conn);
            $error_message = "Order placement failed. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | ShopZone</title>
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
                <li><a href="cart.php">Cart (<?php echo count($cart_items); ?>)</a></li>
                <li><a href="order-tracking.php">Orders</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
            <button class="mobile-menu-btn">☰</button>
        </div>
    </nav>

    <!-- ===== Page Banner ===== -->
    <div class="page-banner" style="background-image: url('https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=1400&q=80');">
        <h1>Checkout</h1>
        <p>Complete your order</p>
    </div>

    <!-- ===== Checkout Section ===== -->
    <div class="section">
        <?php
        if (!empty($success_message)) {
            echo '<div class="alert-success">' . $success_message . '</div>';
        }
        if (!empty($error_message)) {
            echo '<div class="alert-error">' . htmlspecialchars($error_message) . '</div>';
        }
        ?>

        <div class="order-wrapper">
            <!-- Left: Order Summary -->
            <div class="order-product-box">
                <h3>Order Summary</h3>
                <div style="margin: 20px 0;">
                    <?php foreach ($cart_items as $item): ?>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 12px; font-size: 14px;">
                            <span><?php echo htmlspecialchars($item['name']); ?> x<?php echo $item['quantity']; ?></span>
                            <span>₹<?php echo number_format($item['subtotal'], 2); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div style="border-top: 2px solid var(--border-color); padding-top: 16px;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 14px;">
                        <span>Subtotal:</span>
                        <span>₹<?php echo number_format($total_amount, 2); ?></span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 14px;">
                        <span>Shipping:</span>
                        <span>FREE</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; font-size: 18px; font-weight: 800; margin-top: 12px;">
                        <span>Total:</span>
                        <span style="background: var(--gradient-primary); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">₹<?php echo number_format($total_amount, 2); ?></span>
                    </div>
                </div>
            </div>

            <!-- Right: Checkout Form -->
            <div class="order-form-box">
                <h2>📦 Shipping & Payment Details</h2>

                <form action="checkout.php" method="post">
                    <div class="form-group">
                        <label for="full_name">Full Name</label>
                        <input 
                            type="text" 
                            id="full_name" 
                            name="full_name" 
                            value="<?php echo htmlspecialchars($user['full_name']); ?>"
                            readonly
                            style="background-color: var(--bg-lighter);"
                        >
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            value="<?php echo htmlspecialchars($user['email']); ?>"
                            readonly
                            style="background-color: var(--bg-lighter);"
                        >
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone Number *</label>
                        <input 
                            type="tel" 
                            id="phone" 
                            name="phone" 
                            placeholder="Enter your phone number"
                            value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="shipping_address">Shipping Address *</label>
                        <textarea 
                            id="shipping_address" 
                            name="shipping_address" 
                            placeholder="Enter your complete shipping address"
                            required
                        ><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="payment_method">Payment Method *</label>
                        <select id="payment_method" name="payment_method" required>
                            <option value="cod">Cash on Delivery</option>
                            <option value="upi">UPI Payment</option>
                            <option value="card">Credit/Debit Card</option>
                            <option value="netbanking">Net Banking</option>
                        </select>
                    </div>

                    <button type="submit" class="btn-order">Place Order - ₹<?php echo number_format($total_amount, 2); ?></button>
                </form>

                <p style="text-align: center; margin-top: 16px; font-size: 13px;">
                    <a href="cart.php" style="color: var(--primary-color);">← Back to Cart</a>
                </p>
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