<?php
// ============================================================
// add_to_cart.php  —  Add Product to Cart
// Handles adding products to shopping cart
// ============================================================

require_once 'db_connect.php';

// Redirect if not logged in
if (!is_logged_in()) {
    header("Location: login.php?redirect=" . urlencode($_SERVER['HTTP_REFERER']));
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    $user_id = get_current_user_id();
    $product_id = (int)$_POST['product_id'];
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

    // Check if product exists and has stock
    $product_query = "SELECT id, name, stock FROM products WHERE id = $product_id";
    $product_result = mysqli_query($conn, $product_query);

    if ($product_result && mysqli_num_rows($product_result) > 0) {
        $product = mysqli_fetch_assoc($product_result);

        if ($product['stock'] < $quantity) {
            $_SESSION['cart_error'] = "Not enough stock available. Only {$product['stock']} items left.";
        } else {
            // Check if item already in cart
            $cart_check = "SELECT id, quantity FROM cart WHERE user_id = $user_id AND product_id = $product_id";
            $cart_result = mysqli_query($conn, $cart_check);

            if ($cart_result && mysqli_num_rows($cart_result) > 0) {
                // Update existing cart item
                $cart_item = mysqli_fetch_assoc($cart_result);
                $new_quantity = $cart_item['quantity'] + $quantity;

                if ($new_quantity > $product['stock']) {
                    $_SESSION['cart_error'] = "Cannot add more items. Maximum stock is {$product['stock']}.";
                } else {
                    $update_query = "UPDATE cart SET quantity = $new_quantity WHERE id = {$cart_item['id']}";
                    mysqli_query($conn, $update_query);
                    $_SESSION['cart_success'] = "Cart updated successfully!";
                }
            } else {
                // Add new item to cart
                $insert_query = "INSERT INTO cart (user_id, product_id, quantity) VALUES ($user_id, $product_id, $quantity)";
                mysqli_query($conn, $insert_query);
                $_SESSION['cart_success'] = "Item added to cart!";
            }
        }
    } else {
        $_SESSION['cart_error'] = "Product not found.";
    }
}

// Redirect back to referring page
$redirect = $_SERVER['HTTP_REFERER'] ?? 'products.php';
header("Location: $redirect");
exit();
?>