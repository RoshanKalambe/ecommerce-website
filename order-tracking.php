<?php
// ============================================================
// order-tracking.php  —  Order Tracking Page
// Displays order status and tracking information
// ============================================================

require_once 'db_connect.php';

// Redirect if not logged in
if (!is_logged_in()) {
    header("Location: login.php?redirect=order-tracking.php");
    exit();
}

$user_id = get_current_user_id();
$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;

// If no specific order, show user's orders
if ($order_id === 0) {
    // Fetch all user orders
    $orders_query = "SELECT id, order_number, total_amount, status, created_at 
                     FROM orders 
                     WHERE user_id = $user_id 
                     ORDER BY created_at DESC";
    $orders_result = mysqli_query($conn, $orders_query);

    $orders = [];
    if ($orders_result && mysqli_num_rows($orders_result) > 0) {
        while ($row = mysqli_fetch_assoc($orders_result)) {
            $orders[] = $row;
        }
    }
} else {
    // Fetch specific order details
    $order_query = "SELECT o.*, oi.product_id, oi.quantity, oi.price, p.name as product_name, p.image 
                   FROM orders o 
                   LEFT JOIN order_items oi ON o.id = oi.order_id 
                   LEFT JOIN products p ON oi.product_id = p.id 
                   WHERE o.id = $order_id AND o.user_id = $user_id";
    $order_result = mysqli_query($conn, $order_query);

    if ($order_result && mysqli_num_rows($order_result) > 0) {
        $order = [];
        while ($row = mysqli_fetch_assoc($order_result)) {
            if (!isset($order['details'])) {
                $order['details'] = [
                    'id' => $row['id'],
                    'order_number' => $row['order_number'],
                    'total_amount' => $row['total_amount'],
                    'status' => $row['status'],
                    'customer_name' => $row['customer_name'],
                    'email' => $row['email'],
                    'phone' => $row['phone'],
                    'shipping_address' => $row['shipping_address'],
                    'payment_method' => $row['payment_method'],
                    'payment_status' => $row['payment_status'],
                    'created_at' => $row['created_at']
                ];
            }
            $order['items'][] = [
                'product_name' => $row['product_name'],
                'quantity' => $row['quantity'],
                'price' => $row['price'],
                'image' => $row['image']
            ];
        }

        // Fetch status history
        $history_query = "SELECT status, notes, created_at FROM order_status_history WHERE order_id = $order_id ORDER BY created_at ASC";
        $history_result = mysqli_query($conn, $history_query);

        $status_history = [];
        if ($history_result && mysqli_num_rows($history_result) > 0) {
            while ($row = mysqli_fetch_assoc($history_result)) {
                $status_history[] = $row;
            }
        }
    } else {
        // Order not found or doesn't belong to user
        header("Location: order-tracking.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Tracking | ShopZone</title>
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
                <li><a href="cart.php">Cart</a></li>
                <li><a href="order-tracking.php" class="active">Orders</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
            <button class="mobile-menu-btn">☰</button>
        </div>
    </nav>

    <!-- ===== Page Banner ===== -->
    <div class="page-banner" style="background-image: url('https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=1400&q=80');">
        <h1><?php echo $order_id > 0 ? 'Order Details' : 'My Orders'; ?></h1>
        <p><?php echo $order_id > 0 ? 'Track your order status and details' : 'View and track all your orders'; ?></p>
    </div>

    <!-- ===== Order Tracking Section ===== -->
    <div class="section">
        <?php if ($order_id > 0 && isset($order)): ?>
            <!-- Single Order View -->
            <div class="order-tracking-container">
                <!-- Order Status -->
                <div class="order-status-timeline">
                    <h2 style="text-align: center; margin-bottom: 24px; font-size: 24px; font-weight: 800;">Order Status: <?php echo ucfirst($order['details']['status']); ?></h2>

                    <?php
                    $status_icons = [
                        'pending' => '⏳',
                        'processing' => '⚙️',
                        'shipped' => '🚚',
                        'delivered' => '✅',
                        'cancelled' => '❌'
                    ];

                    foreach ($status_history as $history): ?>
                        <div class="timeline-item">
                            <div class="timeline-icon">
                                <?php echo $status_icons[$history['status']] ?? '📋'; ?>
                            </div>
                            <div class="timeline-content">
                                <h4><?php echo ucfirst($history['status']); ?></h4>
                                <p><?php echo htmlspecialchars($history['notes'] ?? 'No notes'); ?></p>
                                <div class="timeline-date"><?php echo date('M d, Y - g:i A', strtotime($history['created_at'])); ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Order Details -->
                <div class="order-details-card">
                    <h3>Order Information</h3>
                    <div class="order-detail-row">
                        <span class="order-detail-label">Order Number:</span>
                        <span class="order-detail-value"><?php echo htmlspecialchars($order['details']['order_number']); ?></span>
                    </div>
                    <div class="order-detail-row">
                        <span class="order-detail-label">Order Date:</span>
                        <span class="order-detail-value"><?php echo date('M d, Y - g:i A', strtotime($order['details']['created_at'])); ?></span>
                    </div>
                    <div class="order-detail-row">
                        <span class="order-detail-label">Total Amount:</span>
                        <span class="order-detail-value">₹<?php echo number_format($order['details']['total_amount'], 2); ?></span>
                    </div>
                    <div class="order-detail-row">
                        <span class="order-detail-label">Payment Method:</span>
                        <span class="order-detail-value"><?php echo ucfirst($order['details']['payment_method']); ?></span>
                    </div>
                    <div class="order-detail-row">
                        <span class="order-detail-label">Payment Status:</span>
                        <span class="order-detail-value"><?php echo ucfirst($order['details']['payment_status']); ?></span>
                    </div>
                </div>

                <!-- Shipping Details -->
                <div class="order-details-card">
                    <h3>Shipping Information</h3>
                    <div class="order-detail-row">
                        <span class="order-detail-label">Customer Name:</span>
                        <span class="order-detail-value"><?php echo htmlspecialchars($order['details']['customer_name']); ?></span>
                    </div>
                    <div class="order-detail-row">
                        <span class="order-detail-label">Email:</span>
                        <span class="order-detail-value"><?php echo htmlspecialchars($order['details']['email']); ?></span>
                    </div>
                    <div class="order-detail-row">
                        <span class="order-detail-label">Phone:</span>
                        <span class="order-detail-value"><?php echo htmlspecialchars($order['details']['phone']); ?></span>
                    </div>
                    <div class="order-detail-row">
                        <span class="order-detail-label">Shipping Address:</span>
                        <span class="order-detail-value"><?php echo htmlspecialchars($order['details']['shipping_address']); ?></span>
                    </div>
                </div>

                <!-- Order Items -->
                <div class="order-details-card">
                    <h3>Order Items</h3>
                    <?php foreach ($order['items'] as $item): ?>
                        <div style="display: flex; gap: 16px; padding: 16px 0; border-bottom: 1px solid var(--border-color);">
                            <?php if (!empty($item['image'])): ?>
                                <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['product_name']); ?>" style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;">
                            <?php else: ?>
                                <div style="width: 60px; height: 60px; background: var(--bg-lighter); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 24px;">📦</div>
                            <?php endif; ?>
                            <div style="flex: 1;">
                                <h4 style="font-size: 16px; font-weight: 700; color: var(--text-dark); margin-bottom: 4px;"><?php echo htmlspecialchars($item['product_name']); ?></h4>
                                <p style="font-size: 14px; color: var(--text-light);">Quantity: <?php echo $item['quantity']; ?></p>
                            </div>
                            <div style="text-align: right;">
                                <div style="font-size: 18px; font-weight: 800; background: var(--gradient-primary); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">₹<?php echo number_format($item['price'], 2); ?></div>
                                <p style="font-size: 13px; color: var(--text-muted);">each</p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div style="text-align: center; margin-top: 24px;">
                    <a href="order-tracking.php" class="btn-secondary">← Back to All Orders</a>
                </div>
            </div>

        <?php else: ?>
            <!-- All Orders View -->
            <div class="order-tracking-container">
                <?php if (empty($orders)): ?>
                    <div style="text-align: center; padding: 60px 20px;">
                        <div style="font-size: 64px; margin-bottom: 20px;">📦</div>
                        <h2 style="color: var(--text-dark); margin-bottom: 12px;">No orders yet</h2>
                        <p style="color: var(--text-light); margin-bottom: 24px;">You haven't placed any orders yet.</p>
                        <a href="products.php" class="btn-primary">Start Shopping</a>
                    </div>
                <?php else: ?>
                    <h2 style="text-align: center; margin-bottom: 32px; font-size: 28px; font-weight: 800;">Your Orders</h2>

                    <?php foreach ($orders as $order): ?>
                        <div class="order-details-card">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                                <div>
                                    <h3 style="font-size: 18px; font-weight: 700; color: var(--text-dark); margin-bottom: 4px;">
                                        Order #<?php echo htmlspecialchars($order['order_number']); ?>
                                    </h3>
                                    <p style="font-size: 13px; color: var(--text-muted);">
                                        <?php echo date('M d, Y - g:i A', strtotime($order['created_at'])); ?>
                                    </p>
                                </div>
                                <div style="text-align: right;">
                                    <div style="font-size: 20px; font-weight: 800; background: var(--gradient-primary); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                                        ₹<?php echo number_format($order['total_amount'], 2); ?>
                                    </div>
                                    <span style="display: inline-block; padding: 4px 12px; border-radius: 12px; font-size: 12px; font-weight: 600; background: var(--gradient-primary); color: #ffffff; margin-top: 4px;">
                                        <?php echo ucfirst($order['status']); ?>
                                    </span>
                                </div>
                            </div>
                            <a href="order-tracking.php?order_id=<?php echo $order['id']; ?>" class="btn-primary" style="display: inline-block; text-decoration: none; padding: 10px 24px;">View Details</a>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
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