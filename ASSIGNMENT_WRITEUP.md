# Assignment Write-Up

**Subject:** Web Technology / Internet Programming
**Title:** Enhanced E-Commerce Shopping Website with MySQL Backend
**Tool Used:** XAMPP (Apache + MySQL) | **Language:** HTML, CSS, PHP, MySQLi

---

## 1. Objective

To design and develop a comprehensive e-commerce shopping website called **ShopZone**, featuring user authentication, shopping cart functionality, order tracking, and advanced product browsing. The website allows users to browse products, add items to cart, place orders, and track their order status, with all data stored and retrieved from a MySQL database.

---

## 2. Technologies Used

| Technology | Purpose |
|---|---|
| HTML5 | Page structure and layout |
| CSS3 | Modern styling with gradients and responsive design |
| PHP (Procedural) | Server-side scripting, form handling, session management |
| MySQL + MySQLi | Database storage and querying |
| XAMPP | Local server environment (Apache + MySQL) |

---

## 3. Project Structure

```
ecommerce-website/
├── index.php              → Enhanced Home Page with categories and featured products
├── products.php           → Advanced Product Listing with filtering, sorting, pagination
├── order.php              → Quick Order (guest) and redirect to cart (logged-in users)
├── cart.php               → Shopping Cart with add/update/remove functionality
├── checkout.php           → Checkout process with order placement
├── order-tracking.php     → Order tracking with status history
├── login.php              → User authentication
├── register.php           → User registration
├── logout.php             → User logout
├── about.php              → About Us page
├── add_to_cart.php        → AJAX handler for adding items to cart
├── db_connect.php         → Enhanced database connection with helper functions
├── style.css              → Modern CSS with purple/teal gradient theme
└── database.sql           → Enhanced SQL script with multiple tables
```

---

## 4. Database Design — `ecommerce_db`

**Table: `categories`** — Product categories
- id, name, description, icon, created_at

**Table: `users`** — User accounts
- id, full_name, email, password (hashed), phone, address, created_at, updated_at

**Table: `products`** — Enhanced product storage
- id, name, description, price, category_id, stock, image, featured, created_at

**Table: `cart`** — Shopping cart items
- id, user_id, product_id, quantity, created_at

**Table: `orders`** — Enhanced order management
- id, user_id, order_number, total_amount, status, customer_name, email, phone, shipping_address, payment_method, payment_status, created_at, updated_at

**Table: `order_items`** — Individual order items
- id, order_id, product_id, quantity, price

**Table: `order_status_history`** — Order status tracking
- id, order_id, status, notes, created_at

---

## 5. Working of Each Page

**Page 1 — Home (`index.php`)**
Enhanced landing page with dynamic content:
- Navigation with user authentication state
- Hero section with modern gradient overlay
- Category showcase with icons
- Featured products section (8 items)
- Latest arrivals section (4 items)
- Trust badges and comprehensive footer
- Database-driven content loading

**Page 2 — Products (`products.php`)**
Advanced product browsing:
- Category-based filtering with visual navigation
- Search functionality with real-time filtering
- Multiple sorting options (price, name, newest)
- Pagination (12 products per page)
- Stock-aware product cards
- Add to cart functionality for logged-in users
- Guest redirect to login for purchasing

**Page 3 — Authentication (`login.php`, `register.php`, `logout.php`)**
Complete user authentication system:
- Registration with validation and password hashing
- Login with session management
- Secure logout with session destruction
- Redirect functionality for protected pages

**Page 4 — Shopping Cart (`cart.php`)**
Full cart functionality:
- Display cart items with images and details
- Quantity update with stock validation
- Item removal
- Real-time total calculation
- Empty cart handling
- Redirect to checkout

**Page 5 — Checkout (`checkout.php`)**
Complete checkout process:
- Order summary with item details
- Pre-filled user information
- Shipping address form
- Payment method selection
- Transaction-based order placement
- Stock management integration
- Automatic cart clearing

**Page 6 — Order Tracking (`order-tracking.php`)**
Comprehensive order tracking:
- List of all user orders
- Detailed order view with timeline
- Status history with timestamps
- Order items and pricing
- Shipping information display

**Page 7 — About Us (`about.php`)**
Company information page:
- Company story and mission
- Core values and team information
- Contact details and links

**Enhanced Database Connection (`db_connect.php`)**
- Session management
- Helper functions for user authentication
- Cart count functionality
- User data retrieval

---

## 6. Key Features

**User Experience:**
- Modern purple/teal gradient theme
- Responsive design for all devices
- Smooth animations and transitions
- Intuitive navigation and user flow

**E-Commerce Functionality:**
- 25+ products across 8 categories
- Stock management and validation
- Multiple payment methods
- Order status tracking
- Guest checkout option

**Security:**
- Password hashing with PHP's password_hash()
- SQL injection prevention with mysqli_real_escape_string()
- Session-based authentication
- Input validation and sanitization

**Database Features:**
- Relational database design
- Transaction support for order placement
- Comprehensive order history
- Status tracking system

---

## 7. How to Run

1. Start **Apache** and **MySQL** from the XAMPP Control Panel.
2. Copy the `ecommerce-website/` folder to `C:\xampp\htdocs\`.
3. Open `http://localhost/phpmyadmin` → **Import** → select `database.sql` → click **Go**.
4. Open `http://localhost/ecommerce-website/index.php` in the browser.
5. Register a new account to access full features.

---

## 8. User Flow

1. **Browsing:** Users can browse products by category, search, or view featured items
2. **Authentication:** Users register/login to access cart and order features
3. **Shopping:** Add products to cart, update quantities, review cart
4. **Checkout:** Complete checkout with shipping details and payment method
5. **Tracking:** View order status and tracking information

---

## 9. Conclusion

This enhanced e-commerce website demonstrates a complete online shopping platform with modern features including user authentication, shopping cart, order tracking, and advanced product browsing. The project showcases advanced PHP/MySQL skills, responsive design, and comprehensive e-commerce functionality — all running on a local XAMPP server without external frameworks.
