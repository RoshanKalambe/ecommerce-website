<?php
// ============================================================
// products.php  —  Enhanced Products Listing Page
// Advanced filtering, sorting, pagination, and category browsing
// ============================================================

require_once 'db_connect.php';

// Get filter parameters
$search = trim($_GET['search'] ?? '');
$category_id = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$sort = $_GET['sort'] ?? 'default';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = 12;

// Build base query
$query = "SELECT p.*, c.name as category_name, c.icon as category_icon 
          FROM products p 
          LEFT JOIN categories c ON p.category_id = c.id 
          WHERE 1=1";

// Apply search filter
if (!empty($search)) {
    $search_value = mysqli_real_escape_string($conn, $search);
    $query .= " AND (p.name LIKE '%$search_value%' OR p.description LIKE '%$search_value%')";
}

// Apply category filter
if ($category_id > 0) {
    $query .= " AND p.category_id = $category_id";
}

// Apply sorting
switch ($sort) {
    case 'price_low':
        $query .= " ORDER BY p.price ASC";
        break;
    case 'price_high':
        $query .= " ORDER BY p.price DESC";
        break;
    case 'name_asc':
        $query .= " ORDER BY p.name ASC";
        break;
    case 'name_desc':
        $query .= " ORDER BY p.name DESC";
        break;
    case 'newest':
        $query .= " ORDER BY p.created_at DESC";
        break;
    default:
        $query .= " ORDER BY p.featured DESC, p.id ASC";
}

// Get total products for pagination
$count_query = str_replace('SELECT p.*, c.name as category_name, c.icon as category_icon', 'SELECT COUNT(*) as total', $query);
$count_result = mysqli_query($conn, $count_query);
$total_products = mysqli_fetch_assoc($count_result)['total'];
$total_pages = ceil($total_products / $per_page);

// Apply pagination
$offset = ($page - 1) * $per_page;
$query .= " LIMIT $per_page OFFSET $offset";

$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}

// Fetch all categories for filter
$categories_query = "SELECT * FROM categories ORDER BY name ASC";
$categories_result = mysqli_query($conn, $categories_query);
$categories = [];
if ($categories_result && mysqli_num_rows($categories_result) > 0) {
    while ($row = mysqli_fetch_assoc($categories_result)) {
        $categories[] = $row;
    }
}

// Display cart/success messages
if (isset($_SESSION['cart_success'])) {
    $success_message = $_SESSION['cart_success'];
    unset($_SESSION['cart_success']);
}
if (isset($_SESSION['cart_error'])) {
    $error_message = $_SESSION['cart_error'];
    unset($_SESSION['cart_error']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products | ShopZone</title>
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
                    value="<?php echo htmlspecialchars($search); ?>"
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
    <div class="page-banner" style="background-image: url('https://images.unsplash.com/photo-1483985988355-763728e1935b?w=1400&q=80');">
        <h1>Our Products</h1>
        <p>Discover amazing products across all categories</p>
    </div>

    <!-- ===== Products Section ===== -->
    <div class="section">
        <?php
        if (isset($success_message)) {
            echo '<div class="alert-success">' . $success_message . '</div>';
        }
        if (isset($error_message)) {
            echo '<div class="alert-error">' . $error_message . '</div>';
        }
        ?>

        <!-- Category Navigation -->
        <div class="category-nav">
            <a href="products.php" class="category-btn <?php echo $category_id === 0 ? 'active' : ''; ?>">All Products</a>
            <?php foreach ($categories as $cat): ?>
                <a href="products.php?category=<?php echo $cat['id']; ?>" class="category-btn <?php echo $category_id === $cat['id'] ? 'active' : ''; ?>">
                    <?php echo $cat['icon']; ?> <?php echo htmlspecialchars($cat['name']); ?>
                </a>
            <?php endforeach; ?>
        </div>

        <!-- Filter Bar -->
        <div class="filter-bar">
            <div class="filter-group">
                <form action="products.php" method="GET" style="display: flex; gap: 12px; align-items: center;">
                    <?php if ($category_id > 0): ?>
                        <input type="hidden" name="category" value="<?php echo $category_id; ?>">
                    <?php endif; ?>
                    <input 
                        type="text" 
                        name="search" 
                        placeholder="Search products..." 
                        value="<?php echo htmlspecialchars($search); ?>"
                        style="padding: 10px 16px; border: 2px solid var(--border-color); border-radius: 8px; font-size: 14px; width: 250px;"
                    >
                    <button type="submit" class="btn-primary" style="padding: 10px 20px;">Search</button>
                    <?php if (!empty($search) || $category_id > 0): ?>
                        <a href="products.php" class="btn-secondary" style="padding: 10px 20px; text-decoration: none;">Clear</a>
                    <?php endif; ?>
                </form>
            </div>

            <div class="filter-group">
                <label for="sort" style="font-size: 14px; font-weight: 600; color: var(--text-dark);">Sort by:</label>
                <select id="sort" onchange="location.href='?search=<?php echo urlencode($search); ?>&category=<?php echo $category_id; ?>&sort='+this.value">
                    <option value="default" <?php echo $sort === 'default' ? 'selected' : ''; ?>>Featured</option>
                    <option value="price_low" <?php echo $sort === 'price_low' ? 'selected' : ''; ?>>Price: Low to High</option>
                    <option value="price_high" <?php echo $sort === 'price_high' ? 'selected' : ''; ?>>Price: High to Low</option>
                    <option value="name_asc" <?php echo $sort === 'name_asc' ? 'selected' : ''; ?>>Name: A to Z</option>
                    <option value="name_desc" <?php echo $sort === 'name_desc' ? 'selected' : ''; ?>>Name: Z to A</option>
                    <option value="newest" <?php echo $sort === 'newest' ? 'selected' : ''; ?>>Newest First</option>
                </select>
            </div>

            <div class="results-count">
                Showing <?php echo $total_products; ?> products
            </div>
        </div>

        <div class="products-grid">
            <?php
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $img_url = !empty($row['image']) ? $row['image'] : 'https://images.unsplash.com/photo-1491553895911-0055eca6402d?w=500&q=80';
                    ?>
                    <div class="product-card">
                        <img
                            class="product-card-img"
                            src="<?php echo htmlspecialchars($img_url); ?>"
                            alt="<?php echo htmlspecialchars($row['name']); ?>"
                            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                        >
                        <div class="product-card-img-placeholder" style="display:none;">📦</div>

                        <div class="product-card-body">
                            <?php if (!empty($row['category_name'])): ?>
                                <span style="font-size: 11px; color: var(--primary-color); font-weight: 600; text-transform: uppercase; margin-bottom: 4px;">
                                    <?php echo htmlspecialchars($row['category_name']); ?>
                                </span>
                            <?php endif; ?>
                            <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                            <p><?php echo htmlspecialchars(substr($row['description'], 0, 80)); ?>...</p>
                            <div class="product-price">
                                <small>₹</small><?php echo number_format($row['price'], 2); ?>
                                <small style="color: var(--text-muted); font-weight: 400; margin-left: 8px;">Stock: <?php echo $row['stock']; ?></small>
                            </div>

                            <?php if (is_logged_in()): ?>
                                <?php if ($row['stock'] > 0): ?>
                                    <form action="add_to_cart.php" method="post" style="display: flex; gap: 8px;">
                                        <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                                        <input type="number" name="quantity" value="1" min="1" max="<?php echo $row['stock']; ?>" style="width: 60px; padding: 8px; border: 2px solid var(--border-color); border-radius: 6px; text-align: center;">
                                        <button type="submit" class="btn-primary" style="flex: 1;">Add to Cart</button>
                                    </form>
                                <?php else: ?>
                                    <button class="btn-secondary" style="width: 100%; opacity: 0.6; cursor: not-allowed;" disabled>Out of Stock</button>
                                <?php endif; ?>
                            <?php else: ?>
                                <a href="login.php?redirect=products.php" class="btn-primary" style="display: block; text-align: center; text-decoration: none;">Login to Buy</a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo '<div style="text-align: center; grid-column: 1 / -1; padding: 60px 20px;">
                    <div style="font-size: 64px; margin-bottom: 20px;">🔍</div>
                    <h3 style="color: var(--text-dark); margin-bottom: 12px;">No products found</h3>
                    <p style="color: var(--text-light); margin-bottom: 24px;">Try adjusting your search or filters</p>
                    <a href="products.php" class="btn-primary">View All Products</a>
                </div>';
            }
            ?>
        </div>

        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
            <div class="pagination">
                <?php if ($page > 1): ?>
                    <a href="?search=<?php echo urlencode($search); ?>&category=<?php echo $category_id; ?>&sort=<?php echo $sort; ?>&page=<?php echo $page - 1; ?>">« Previous</a>
                <?php else: ?>
                    <span class="disabled">« Previous</span>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <?php if ($i == $page): ?>
                        <span class="active"><?php echo $i; ?></span>
                    <?php else: ?>
                        <a href="?search=<?php echo urlencode($search); ?>&category=<?php echo $category_id; ?>&sort=<?php echo $sort; ?>&page=<?php echo $i; ?>"><?php echo $i; ?></a>
                    <?php endif; ?>
                <?php endfor; ?>

                <?php if ($page < $total_pages): ?>
                    <a href="?search=<?php echo urlencode($search); ?>&category=<?php echo $category_id; ?>&sort=<?php echo $sort; ?>&page=<?php echo $page + 1; ?>">Next »</a>
                <?php else: ?>
                    <span class="disabled">Next »</span>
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

<?php
mysqli_close($conn);
?>
