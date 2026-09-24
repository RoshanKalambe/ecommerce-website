<?php
// ============================================================
// register.php  —  User Registration Page
// Handles new user registration with validation
// ============================================================

require_once 'db_connect.php';

$success_message = "";
$error_message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    // Validation
    if (empty($full_name) || empty($email) || empty($password)) {
        $error_message = "Name, email, and password are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Please enter a valid email address.";
    } elseif (strlen($password) < 6) {
        $error_message = "Password must be at least 6 characters long.";
    } elseif ($password !== $confirm_password) {
        $error_message = "Passwords do not match.";
    } else {
        // Check if email already exists
        $check_email = "SELECT id FROM users WHERE email = '$email'";
        $result = mysqli_query($conn, $check_email);

        if (mysqli_num_rows($result) > 0) {
            $error_message = "Email already registered. Please login instead.";
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert new user
            $insert_query = "INSERT INTO users (full_name, email, password, phone, address) 
                           VALUES ('$full_name', '$email', '$hashed_password', '$phone', '$address')";

            if (mysqli_query($conn, $insert_query)) {
                $success_message = "Registration successful! You can now login.";
                // Clear form
                $full_name = $email = $phone = $address = "";
            } else {
                $error_message = "Registration failed. Please try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | ShopZone</title>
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
                <li><a href="login.php" class="btn-primary" style="padding: 8px 16px; color: #ffffff;">Login</a></li>
            </ul>
            <button class="mobile-menu-btn">☰</button>
        </div>
    </nav>

    <!-- ===== Page Banner ===== -->
    <div class="page-banner" style="background-image: url('https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=1400&q=80');">
        <h1>Create Account</h1>
        <p>Join ShopZone for exclusive deals and faster checkout</p>
    </div>

    <!-- ===== Registration Section ===== -->
    <div class="section">
        <?php
        if (!empty($success_message)) {
            echo '<div class="alert-success">' . $success_message . '</div>';
        }
        if (!empty($error_message)) {
            echo '<div class="alert-error">' . htmlspecialchars($error_message) . '</div>';
        }
        ?>

        <div class="auth-container">
            <div class="auth-header">
                <h2>🎉 Welcome to ShopZone</h2>
                <p>Create your account to start shopping</p>
            </div>

            <form action="register.php" method="post">
                <div class="form-group">
                    <label for="full_name">Full Name *</label>
                    <input 
                        type="text" 
                        id="full_name" 
                        name="full_name" 
                        placeholder="Enter your full name"
                        value="<?php echo isset($full_name) ? htmlspecialchars($full_name) : ''; ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="email">Email Address *</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        placeholder="Enter your email"
                        value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password *</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        placeholder="Create a password (min 6 characters)"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="confirm_password">Confirm Password *</label>
                    <input 
                        type="password" 
                        id="confirm_password" 
                        name="confirm_password" 
                        placeholder="Confirm your password"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input 
                        type="tel" 
                        id="phone" 
                        name="phone" 
                        placeholder="Enter your phone number"
                        value="<?php echo isset($phone) ? htmlspecialchars($phone) : ''; ?>"
                    >
                </div>

                <div class="form-group">
                    <label for="address">Delivery Address</label>
                    <textarea 
                        id="address" 
                        name="address" 
                        placeholder="Enter your delivery address"
                    ><?php echo isset($address) ? htmlspecialchars($address) : ''; ?></textarea>
                </div>

                <button type="submit" class="btn-order">Create Account</button>
            </form>

            <div class="auth-links">
                <p>Already have an account? <a href="login.php">Login here</a></p>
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