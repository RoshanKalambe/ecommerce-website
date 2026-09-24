<?php
// ============================================================
// cart.php  —  Shopping Cart Page
// Displays cart items, allows quantity updates and removal
// ============================================================

require_once 'db_connect.php';

// Redirect if not logged in
if (!is_logged_in()) {
    header("Location: login.php?redirect=cart.php");
    exit();
}

$user_id = get_current_user_id();
$success_message = "";
$error_message = "";

// Handle cart actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];

        if ($action === 'update' && isset($_POST['cart_id']) && isset($_POST['quantity'])) {
            $cart_id = (int)$_POST['cart_id'];
            $quantity = (int)$_POST['quantity'];

            if ($quantity > 0) {
                $update_query = "UPDATE cart SET quantity = $quantity WHERE id = $cart_id AND user_id = $user_id";
                mysqli_query($conn, $update_query);
                $success_message = "Cart updated successfully.";
            } else {
                $error_message = "Quantity must be at least 1.";
            }
        } elseif ($action === 'remove' && isset($_POST['cart_id'])) {
            $cart_id = (int)$_POST['cart_id'];
            $delete_query = "DELETE FROM cart WHERE id = $cart_id AND user_id = $user_id";
            mysqli_query($conn, $delete_query);
            $success_message = "Item removed from cart.";
        }
    }
}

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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart | ShopZone</title>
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
                <li><a href="cart.php" class="active">Cart (<?php echo count($cart_items); ?>)</a></li>
                <li><a href="order-tracking.php">Orders</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
            <button class="mobile-menu-btn">☰</button>
        </div>
    </nav>

    <!-- ===== Page Banner ===== -->
    <div class="page-banner" style="background-image: url('https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=1400&q=80');">
        <h1>Your Shopping Cart</h1>
        <p>Review your items before checkout</p>
    </div>

    <!-- ===== Cart Section ===== -->
    <div class="section">
        <?php
        if (!empty($success_message)) {
            echo '<div class="alert-success">' . $success_message . '</div>';
        }
        if (!empty($error_message)) {
            echo '<div class="alert-error">' . htmlspecialchars($error_message) . '</div>';
        }
        ?>

        <div class="cart-container">
            <?php if (empty($cart_items)): ?>
                <div style="text-align: center; padding: 60px 20px;">
                    <div style="font-size: 64px; margin-bottom: 20px;">🛒</div>
                    <h2 style="color: var(--text-dark); margin-bottom: 12px;">Your cart is empty</h2>
                    <p style="color: var(--text-light); margin-bottom: 24px;">Looks like you haven't added any items yet.</p>
                    <a href="products.php" class="btn-primary">Start Shopping</a>
                </div>
            <?php else: ?>
                <div class="cart-header">
                    <h2>Cart Items (<?php echo count($cart_items); ?>)</h2>
                </div>

                <div class="cart-items">
                    <?php foreach ($cart_items as $item): ?>
                        <div class="cart-item">
                            <?php if (!empty($item['image'])): ?>
                                <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                            <?php else: ?>
                                <img src="https://images.unsplash.com/photo-1491553895911-0055eca6402d?w=500&q=80" alt="Product">
                            <?php endif; ?>

                            <div class="cart-item-info">
                                <h4><?php echo htmlspecialchars($item['name']); ?></h4>
                                <p>Stock: <?php echo $item['stock']; ?> available</p>
                            </div>

                            <div class="cart-item-price">
                                ₹<?php echo number_format($item['price'], 2); ?>
                            </div>

                            <div class="cart-item-quantity">
                                <form action="cart.php" method="post">
                                    <input type="hidden" name="action" value="update">
                                    <input type="hidden" name="cart_id" value="<?php echo $item['cart_id']; ?>">
                                    <input 
                                        type="number" 
                                        name="quantity" 
                                        value="<?php echo $item['quantity']; ?>" 
                                        min="1" 
                                        max="<?php echo $item['stock']; ?>"
                                        onchange="this.form.submit()"
                                    >
                                </form>
                            </div>

                            <form action="cart.php" method="post" style="display: inline;">
                                <input type="hidden" name="action" value="remove">
                                <input type="hidden" name="cart_id" value="<?php echo $item['cart_id']; ?>">
                                <button type="submit" class="cart-item-remove">Remove</button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="cart-summary">
                    <div class="cart-summary-row">
                        <span>Subtotal:</span>
                        <span>₹<?php echo number_format($total_amount, 2); ?></span>
                    </div>
                    <div class="cart-summary-row">
                        <span>Shipping:</span>
                        <span>FREE</span>
                    </div>
                    <div class="cart-summary-row cart-summary-total">
                        <span>Total:</span>
                        <span>₹<?php echo number_format($total_amount, 2); ?></span>
                    </div>

                    <div style="text-align: center; margin-top: 24px;">
                        <a href="checkout.php" class="btn-order" style="display: inline-block; text-decoration: none; width: auto; padding: 14px 48px;">
                            Proceed to Checkout →
                        </a>
                    </div>
                </div>
            <?php endif; ?>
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