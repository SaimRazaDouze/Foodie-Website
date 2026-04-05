<?php
session_start();
require '../includes/db.inc.php';
require '../includes/functions.php';

// Cart Initialize
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle add to cart requests
if (isset($_POST['add_to_cart'])) {
    $product_id = intval($_POST['product_id']);
    $quantity = intval($_POST['quantity']);
    
    // Fetch product details
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ? AND status = 1");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch();
    
    if ($product) {
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id]['quantity'] += $quantity;
        } else {
            $_SESSION['cart'][$product_id] = [
                'id' => $product['id'],
                'name' => $product['name'],
                'price' => $product['price'],
                'image' => $product['image'],
                'quantity' => $quantity
            ];
        }
        
        $_SESSION['success_message'] = $product['name'] . ' added to cart!';
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }
}

// Handle remove from cart requests
if (isset($_GET['remove_from_cart'])) {
    $product_id = intval($_GET['remove_from_cart']);
    if (isset($_SESSION['cart'][$product_id])) {
        unset($_SESSION['cart'][$product_id]);
        $_SESSION['success_message'] = 'Item removed from cart!';
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }
}

// Handle update quantity requests
if (isset($_POST['update_quantity'])) {
    $product_id = intval($_POST['product_id']);
    $quantity = intval($_POST['quantity']);
    
    if (isset($_SESSION['cart'][$product_id])) {
        if ($quantity <= 0) {
            unset($_SESSION['cart'][$product_id]);
        } else {
            $_SESSION['cart'][$product_id]['quantity'] = $quantity;
        }
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }
}

// AJAX endpoint for updating cart quantity
if (isset($_POST['ajax_update_quantity'])) {
    $product_id = intval($_POST['product_id']);
    $quantity = intval($_POST['quantity']);
    
    if (isset($_SESSION['cart'][$product_id])) {
        if ($quantity <= 0) {
            unset($_SESSION['cart'][$product_id]);
            $response = ['status' => 'removed'];
        } else {
            $_SESSION['cart'][$product_id]['quantity'] = $quantity;
            $response = [
                'status' => 'updated',
                'new_quantity' => $quantity,
                'item_total' => number_format($_SESSION['cart'][$product_id]['price'] * $quantity, 2)
            ];
        }
        
        // Calculate cart totals
        $cart_total = 0;
        $cart_count = 0;
        foreach ($_SESSION['cart'] as $item) {
            $cart_total += $item['price'] * $item['quantity'];
            $cart_count += $item['quantity'];
        }
        
        $response['cart_total'] = number_format($cart_total, 2);
        $response['cart_count'] = $cart_count;
        $response['grand_total'] = number_format($cart_total + 2.99, 2);
        
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }
}

// Calculate cart totals
$cart_total = 0;
$cart_count = 0;
foreach ($_SESSION['cart'] as $item) {
    $cart_total += $item['price'] * $item['quantity'];
    $cart_count += $item['quantity'];
}

// Fetch categories for navigation
$categories = $pdo->query("SELECT * FROM categories WHERE id IS NOT NULL ORDER BY name")->fetchAll();

// Fetch featured products
$products = $pdo->query("
    SELECT p.*, c.name AS category_name 
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    WHERE p.status = 1 
    ORDER BY p.created_at DESC 
")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Foodie Website</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css" />
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        /* Cart Sidebar Styles */
        .cart-sidebar {
            position: fixed;
            top: 0;
            right: -400px;
            width: 380px;
            height: 100vh;
            background: white;
            box-shadow: -2px 0 10px rgba(0,0,0,0.3);
            padding: 20px;
            overflow-y: auto;
            transition: right 0.3s ease;
            z-index: 10000;
        }
        
        .cart-sidebar.active {
            right: 0;
        }
        
        .cart-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 9999;
            display: none;
        }
        
        .cart-overlay.active {
            display: block;
        }
        
        .cart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 15px;
            border-bottom: 2px solid #eee;
            margin-bottom: 15px;
        }
        
        .cart-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .item-image {
            width: 60px;
            height: 60px;
            border-radius: 8px;
            overflow: hidden;
            flex-shrink: 0;
        }
        
        .item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .item-details {
            flex: 1;
        }
        
        .item-details h4 {
            margin: 0 0 5px 0;
            font-size: 14px;
        }
        
        .item-price {
            margin: 0;
            font-size: 12px;
            color: #666;
        }
        
        .quantity-controls {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 5px;
        }
        
        .qty-btn {
            width: 25px;
            height: 25px;
            border: 1px solid #ddd;
            background: white;
            border-radius: 4px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .qty-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        
        .quantity {
            font-weight: bold;
            min-width: 20px;
            text-align: center;
        }
        
        .remove-btn {
            color: #ff4444;
            padding: 5px;
            background: none;
            border: none;
            cursor: pointer;
        }
        
        .empty-cart {
            text-align: center;
            padding: 40px 20px;
            color: #666;
        }
        
        .cart-footer {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 2px solid #eee;
        }
        
        .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }
        
        .grand-total {
            font-weight: bold;
            font-size: 18px;
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px solid #eee;
        }
        
        .cart-actions {
            margin-top: 20px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        
        .close-cart {
            background: #6c757d;
            color: white;
            padding: 10px;
            text-align: center;
            text-decoration: none;
            border-radius: 5px;
        }
        
        .close-cart:hover {
            background: #5a6268;
        }

        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 12px 20px;
            border-radius: 5px;
            margin: 15px auto;
            max-width: 1200px;
            border: 1px solid #c3e6cb;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .loading {
            opacity: 0.6;
            pointer-events: none;
        }
    </style>
<style>
    /* Mobile Menu Styles */
    .mobile-menu {
        position: fixed;
        top: 0;
        left: -100%;
        width: 300px;
        height: 100vh;
        background: white;
        box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        padding: 60px 20px 20px 20px;
        transition: left 0.3s ease;
        z-index: 9998;
        overflow-y: auto;
    }
    
    .mobile-menu.active {
        left: 0;
    }
    
    .mobile-menu ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    .mobile-menu li {
        margin-bottom: 0;
        border-bottom: 1px solid #f0f0f0;
    }
    
    .mobile-menu li:last-child {
        border-bottom: none;
        margin-top: 20px;
        padding-top: 20px;
        border-top: 1px solid #f0f0f0;
    }
    
    .mobile-menu a {
        display: block;
        padding: 15px 10px;
        color: #333;
        text-decoration: none;
        transition: background-color 0.3s;
    }
    
    .mobile-menu a:hover {
        background: #f5f5f5;
    }
    
    .mobile-menu .cart-link {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .mobile-menu .mobile-btn {
        display: block;
        text-align: center;
        margin: 10px 0;
    }
    
    .hamburger {
        display: none;
        background: none;
        border: none;
        font-size: 1.5rem;
        cursor: pointer;
        color: #333;
        padding: 5px;
    }
    
    .mobile-menu-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        z-index: 9997;
        display: none;
    }
    
    .mobile-menu-overlay.active {
        display: block;
    }
    
    /* Show hamburger on mobile */
    @media (max-width: 768px) {
        .hamburger {
            display: block;
        }
        
        .navlist {
            display: none;
        }
        
        .desktop-action .btn {
            display: none;
        }
    }
    
    /* Cart Badge */
    .cart-badge {
        background: #ff4444;
        color: white;
        border-radius: 50%;
        padding: 2px 6px;
        font-size: 12px;
        margin-left: 5px;
    }
</style>
</head>

<body>

<?php include 'navbar.php';?>

<?php if (isset($_SESSION['success_message'])): ?>
    <div class="success-message">
        <i class="fas fa-check-circle"></i>
        <?= $_SESSION['success_message'] ?>
    </div>
    <?php unset($_SESSION['success_message']); ?>
<?php endif; ?>

    <main>

        <section>
            <div class="hero-section flex wrapper gap-4">
                <div class="content">
                    <h1>
                        Enjoy Your Delicious
                        <span>Food</span>
                    </h1>
                    <p class="para">
                        We will fill your tummy with delicious <br>
                        food with fast delivery.
                    </p>
                    <div class="flex gap-2">
                        <a href="#menu" class="btn">Order Now</a>
                        <a href="#" class="social-icon">
                            <i class="fa-brands fa-x-twitter"></i>
                        </a>
                        <a href="#" class="social-icon">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                        <a href="#" class="social-icon">
                            <i class="fa-brands fa-facebook-f"></i>
                        </a>
                        <a href="#" class="social-icon">
                            <i class="fa-brands fa-google-plus-g"></i>
                        </a>
                    </div>
                </div>

                <div class="image-container">
                    <img src="images/delivery-boy.png">
                </div>
            </div>
        </section>

        <section>
            <div class="wrapper p-top">
                <div class="text-center">
                    <h5>Our Services</h5>
                    <h2>How does it work?</h2>
                </div>

                <div class="flex text-center mt-4 gap-4">
                    <div class="service-card">
                        <div class="image-container">
                            <img src="images/easy-to-order.png">
                        </div>
                        <h3>Easy to order</h3>
                        <p>You only need a few steps in ordering food.</p>
                    </div>
                    <div class="service-card">
                        <div class="image-container">
                            <img src="images/fast-delivery.png">
                        </div>
                        <h3>Fast delivery</h3>
                        <p>Delivery that is always ontime even faster.</p>
                    </div>
                    <div class="service-card">
                        <div class="image-container">
                            <img src="images/best-quality.png">
                        </div>
                        <h3>Best quality</h3>
                        <p>Not only fast for us in quality is also number one.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="menu">
            <div class="wrapper p-top">
                <div class="text-center">
                    <h5>Our Menu</h5>
                    <h2>The Most Popular</h2>
                </div>

                <div class="card-list text-center flex mt-4 gap-2">
                    <?php if (!empty($products)): ?>
                        <?php foreach($products as $product): ?>
                        <div class="order-card" data-product-id="<?= $product['id'] ?>">
                            <div class="card-image">
                                <?php if(!empty($product['image']) && file_exists('../images/' . $product['image'])): ?>
                                    <img src="../images/<?= $product['image'] ?>" alt="<?= sanitize($product['name']) ?>">
                                <?php else: ?>
                                    <img src="../images/" alt="<?= sanitize($product['name']) ?>">
                                <?php endif; ?>
                            </div>
                            <h4><?= sanitize($product['name']) ?></h4>
                            <p class="product-category"><?= sanitize($product['category_name']) ?></p>
                            <h4 class="price">$<?= number_format($product['price'], 2) ?></h4>
                            <form method="POST" action="" class="add-to-cart-form">
                                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" name="add_to_cart" class="btn">
                                    Add to Cart
                                </button>
                            </form>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-center" style="width: 100%;">
                            <p>No products available at the moment.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <section>
            <div class="wrapper p-top flex gap-3">
                <div class="image-container">
                    <img src="images/delivery-boy-with-phone.png">
                </div>

                <div class="review-container">
                    <h5>Our reviews</h5>
                    <h2>What they say?</h2>
                    <div class="swiper mySwiper">
                        <div class="swiper-wrapper mt-4">
                            <!-- Review 1 -->
                            <div class="swiper-slide">
                                <div class="flex gap-2">
                                    <div class="profile">
                                        <img src="images/profile1.jpeg">
                                    </div>
                                    <div>
                                        <h4>Guy Hawkins</h4>
                                        <div class="mt-half">
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                        </div>
                                    </div>
                                </div>
                                <p class="para">
                                    Foodie is the best. Besides the many delicious meals,
                                    the service is also very good, especially very fast
                                    delivery. I highly recommend Foodie to you.
                                </p>
                            </div>

                            <!-- Review 2 -->
                            <div class="swiper-slide">
                                <div class="flex gap-2">
                                    <div class="profile">
                                        <img src="images/profile2.jpeg">
                                    </div>
                                    <div>
                                        <h4>Sophia Anderson</h4>
                                        <div class="mt-half">
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                        </div>
                                    </div>
                                </div>
                                <p class="para">
                                    Fresh ingredients, creative menu, and warm service
                                    make this spot a hidden gem. Perfect for casual dinners
                                    or special night out. Truly a foodie's paradise!
                                </p>
                            </div>

                            <!-- Review 3 -->
                            <div class="swiper-slide">
                                <div class="flex gap-2">
                                    <div class="profile">
                                        <img src="images/profile3.jpeg">
                                    </div>
                                    <div>
                                        <h4>Olivia Smith</h4>
                                        <div class="mt-half">
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                        </div>
                                    </div>
                                </div>
                                <p class="para">
                                    Delicious dishes, cozy ambiance and exceptional service.
                                    A must-visit for food lovers seeking bold flavours and
                                    unforgettable dining experiences. Highly recommend,
                                    every bite delights!
                                </p>
                            </div>
                        </div>
                        <div class="flex between">
                            <a href="#" class="arrow" id="prev">
                                <i class="fa-solid fa-arrow-left"></i>
                            </a>
                            <a href="#" class="arrow" id="next">
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section>
            <div class="wrapper p-top">
                <div class="app-container flex between">
                    <div class="image-container">
                        <img src="images/mobile-app.png">
                    </div>

                    <div class="content">
                        <h5>Our Application</h5>
                        <h2>Simple Way To <br> Order Your Food</h2>
                        <p class="para">
                            Discover food whereever and whenever <br>
                            and get your food delivery quickly.
                        </p>
                        <a href="#" class="btn">Get the App</a>
                    </div>
                </div>
            </div>
        </section>

        <section>
            <div class="wrapper p-top">
                <div class="text-center">
                    <h5>Our Subscribe</h5>
                    <h2>Subscribe To Our Newsletter</h2>
                    <p class="para m-auto ">
                        We recommend you to subscribe our newspaper, drop your email below to get daily update about us.
                    </p>

                    <form method="POST" action="../includes/subscribe.php" class="input-container flex">
                        <input type="email" name="email" id="email" placeholder="Enter your email address" autocomplete="off" required>
                        <button type="submit" class="btn">Subscribe</button>
                    </form>
                </div>
            </div>
        </section>

    </main>

    <!-- Cart Overlay -->
    <div class="cart-overlay" id="cartOverlay"></div>

    <!-- Cart Sidebar -->
    <div class="cart-sidebar" id="cartSidebar">
        <div class="cart-header">
            <h3>Your Cart (<span id="cart-count"><?= $cart_count ?></span> items)</h3>
            <button class="close-cart" onclick="closeCart()">Close</button>
        </div>
        
        <div class="cart-list" id="cartList">
            <?php if (!empty($_SESSION['cart'])): ?>
                <?php foreach($_SESSION['cart'] as $item): ?>
                <div class="cart-item" id="cart-item-<?= $item['id'] ?>">
                    <div class="item-image">
                        <?php if(!empty($item['image']) && file_exists('../images/' . $item['image'])): ?>
                            <img src="../images/<?= $item['image'] ?>" alt="<?= sanitize($item['name']) ?>">
                        <?php else: ?>
                            <img src="../images/" alt="<?= sanitize($item['name']) ?>">
                        <?php endif; ?>
                    </div>
                    <div class="item-details">
                        <h4><?= sanitize($item['name']) ?></h4>
                        <p class="item-price">$<?= number_format($item['price'], 2) ?> each</p>
                        <div class="quantity-controls">
                            <button type="button" class="qty-btn minus" data-product-id="<?= $item['id'] ?>" <?= $item['quantity'] <= 1 ? 'disabled' : '' ?>>
                                <i class="fas fa-minus"></i>
                            </button>
                            <span class="quantity" id="quantity-<?= $item['id'] ?>"><?= $item['quantity'] ?></span>
                            <button type="button" class="qty-btn plus" data-product-id="<?= $item['id'] ?>">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>
                    <a href="?remove_from_cart=<?= $item['id'] ?>" class="remove-btn" onclick="return confirm('Remove <?= sanitize($item['name']) ?> from cart?')">
                        <i class="fas fa-trash"></i>
                    </a>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-cart">
                    <i class="fas fa-shopping-cart fa-3x"></i>
                    <p>Your cart is empty</p>
                    <a href="#menu" class="btn">Browse Menu</a>
                </div>
            <?php endif; ?>
        </div>

        <?php if (!empty($_SESSION['cart'])): ?>
        <div class="cart-footer">
            <div class="total-section">
                <div class="total-row">
                    <span>Subtotal:</span>
                    <span id="cart-subtotal">$<?= number_format($cart_total, 2) ?></span>
                </div>
                <div class="total-row">
                    <span>Delivery Fee:</span>
                    <span>$2.99</span>
                </div>
                <div class="total-row grand-total">
                    <span>Total:</span>
                    <span id="cart-grand-total">$<?= number_format($cart_total + 2.99, 2) ?></span>
                </div>
            </div>

            <div class="cart-actions">
                <a href="#" class="close-cart" onclick="closeCart()">Continue Shopping</a>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="checkout.php" class="btn">Proceed to Checkout</a>
                <?php else: ?>
                    <a href="signIn.php" class="btn">Login to Checkout</a>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <footer>
        <div class="footer-container">
            <div class="flex wrapper gap-4">
                <div class="footer-wrapper">
                    <a href="#" class="logo">Foodie.</a>
                    <p class="mt-one-half">
                        We will fill your tummy with delicious <br>
                        food with fast delivery.
                    </p>
                    <div class="flex gap-2 mt-one-half">
                        <a href="#" class="social-icon">
                            <i class="fa-brands fa-x-twitter"></i>
                        </a>
                        <a href="#" class="social-icon">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                        <a href="#" class="social-icon">
                            <i class="fa-brands fa-facebook-f"></i>
                        </a>
                        <a href="#" class="social-icon">
                            <i class="fa-brands fa-google-plus-g"></i>
                        </a>
                    </div>
                </div>

                <ul class="footer-wrapper">
                    <li>
                        <h4>Our Menu</h4>
                    </li>
                    <?php foreach($categories as $category): ?>
                    <li class="mt-one-half">
                        <a href="category.php?id=<?= $category['id'] ?>" class="footer-link"><?= sanitize($category['name']) ?></a>
                    </li>
                    <?php endforeach; ?>
                </ul>

                <ul class="footer-wrapper">
                    <li>
                        <h4>Company</h4>
                    </li>
                    <li class="mt-one-half">
                        <a href="about.php" class="footer-link">Why Foodie</a>
                    </li>
                    <li class="mt-one-half">
                        <a href="partner.php" class="footer-link">Partner with us</a>
                    </li>
                    <li class="mt-one-half">
                        <a href="about.php" class="footer-link">About us</a>
                    </li>
                    <li class="mt-one-half">
                        <a href="faq.php" class="footer-link">FAQ's</a>
                    </li>
                </ul>

                <ul class="footer-wrapper">
                    <li>
                        <h4>Support</h4>
                    </li>
                    <li class="mt-one-half">
                        <a href="account.php" class="footer-link">Account</a>
                    </li>
                    <li class="mt-one-half">
                        <a href="support.php" class="footer-link">Support Center</a>
                    </li>
                    <li class="mt-one-half">
                        <a href="feedback.php" class="footer-link">Feedback</a>
                    </li>
                    <li class="mt-one-half">
                        <a href="contact.php" class="footer-link">Contacts</a>
                    </li>
                </ul>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js"></script>
    
 <script>
    // Cart Functions
    function openCart() {
        console.log('Opening cart...');
        document.getElementById('cartSidebar').classList.add('active');
        document.getElementById('cartOverlay').classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeCart() {
        console.log('Closing cart...');
        document.getElementById('cartSidebar').classList.remove('active');
        document.getElementById('cartOverlay').classList.remove('active');
        document.body.style.overflow = '';
    }

    // Mobile Menu Functions
    function toggleMobileMenu() {
        const mobileMenu = document.querySelector('.mobile-menu');
        if (mobileMenu) {
            mobileMenu.classList.toggle('active');
            console.log('Mobile menu toggled:', mobileMenu.classList.contains('active'));
        }
    }

    function closeMobileMenu() {
        const mobileMenu = document.querySelector('.mobile-menu');
        if (mobileMenu) {
            mobileMenu.classList.remove('active');
        }
    }

    // AJAX function to update cart quantity
    function updateCartQuantity(productId, newQuantity) {
        // Show loading state
        const cartItem = document.getElementById(`cart-item-${productId}`);
        if (cartItem) {
            cartItem.classList.add('loading');
        }
        
        // Send AJAX request
        fetch('<?= $_SERVER['PHP_SELF'] ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `ajax_update_quantity=1&product_id=${productId}&quantity=${newQuantity}`
        })
        .then(response => response.json())
        .then(data => {
            console.log('AJAX response:', data);
            
            if (data.status === 'removed') {
                // Remove item from cart UI
                const cartItem = document.getElementById(`cart-item-${productId}`);
                if (cartItem) {
                    cartItem.remove();
                }
                
                // Check if cart is now empty
                const cartList = document.getElementById('cartList');
                if (cartList && cartList.querySelectorAll('.cart-item').length === 0) {
                    cartList.innerHTML = `
                        <div class="empty-cart">
                            <i class="fas fa-shopping-cart fa-3x"></i>
                            <p>Your cart is empty</p>
                            <a href="#menu" class="btn">Browse Menu</a>
                        </div>
                    `;
                    document.querySelector('.cart-footer').style.display = 'none';
                }
            } else if (data.status === 'updated') {
                // Update quantity display
                const quantityElement = document.getElementById(`quantity-${productId}`);
                if (quantityElement) {
                    quantityElement.textContent = data.new_quantity;
                }
                
                // Update minus button disabled state
                const minusButton = document.querySelector(`.minus[data-product-id="${productId}"]`);
                if (minusButton) {
                    minusButton.disabled = data.new_quantity <= 1;
                }
            }
            
            // Update cart totals
            if (data.cart_count !== undefined) {
                const cartCountElement = document.getElementById('cart-count');
                if (cartCountElement) {
                    cartCountElement.textContent = data.cart_count;
                }
                
                // Update cart badge in navbar
                const cartBadges = document.querySelectorAll('.cart-badge');
                cartBadges.forEach(badge => {
                    badge.textContent = data.cart_count;
                });
            }
            
            if (data.cart_total !== undefined) {
                const cartSubtotalElement = document.getElementById('cart-subtotal');
                if (cartSubtotalElement) {
                    cartSubtotalElement.textContent = `$${data.cart_total}`;
                }
            }
            
            if (data.grand_total !== undefined) {
                const cartGrandTotalElement = document.getElementById('cart-grand-total');
                if (cartGrandTotalElement) {
                    cartGrandTotalElement.textContent = `$${data.grand_total}`;
                }
            }
        })
        .catch(error => {
            console.error('Error updating cart:', error);
            alert('Error updating cart. Please try again.');
        })
        .finally(() => {
            // Remove loading state
            if (cartItem) {
                cartItem.classList.remove('loading');
            }
        });
    }

    // Event Listeners
    document.addEventListener('DOMContentLoaded', function() {
        console.log('DOM loaded - initializing...');
        
        // ===== CART FUNCTIONALITY =====
        // Cart triggers - OPEN cart
        const cartTriggers = document.querySelectorAll('#cart-sidebar-trigger, #mobile-cart-trigger');
        console.log('Found cart triggers:', cartTriggers.length);
        
        cartTriggers.forEach(trigger => {
            trigger.addEventListener('click', function(e) {
                e.preventDefault();
                console.log('Cart icon clicked');
                openCart();
            });
        });
        
        // Close cart when clicking overlay
        const cartOverlay = document.getElementById('cartOverlay');
        if (cartOverlay) {
            cartOverlay.addEventListener('click', function(e) {
                console.log('Overlay clicked - closing cart');
                closeCart();
            });
        }
        
        // Close cart with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                console.log('Escape key pressed - closing cart');
                closeCart();
            }
        });
        
        // Close cart when clicking close buttons
        const closeButtons = document.querySelectorAll('.close-cart');
        closeButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                console.log('Close button clicked');
                closeCart();
            });
        });

        // Quantity controls event delegation
        document.addEventListener('click', function(e) {
            // Plus button
            if (e.target.closest('.qty-btn.plus')) {
                const button = e.target.closest('.qty-btn.plus');
                const productId = button.getAttribute('data-product-id');
                const quantityElement = document.getElementById(`quantity-${productId}`);
                if (quantityElement) {
                    const currentQuantity = parseInt(quantityElement.textContent);
                    updateCartQuantity(productId, currentQuantity + 1);
                }
            }
            
            // Minus button
            if (e.target.closest('.qty-btn.minus')) {
                const button = e.target.closest('.qty-btn.minus');
                if (!button.disabled) {
                    const productId = button.getAttribute('data-product-id');
                    const quantityElement = document.getElementById(`quantity-${productId}`);
                    if (quantityElement) {
                        const currentQuantity = parseInt(quantityElement.textContent);
                        updateCartQuantity(productId, currentQuantity - 1);
                    }
                }
            }
        });

        // ===== MOBILE MENU FUNCTIONALITY =====
        const hamburger = document.querySelector('.hamburger');
        console.log('Hamburger found:', !!hamburger);
        
        if (hamburger) {
            hamburger.addEventListener('click', function(e) {
                e.preventDefault();
                console.log('Hamburger clicked');
                toggleMobileMenu();
            });
        }
        
        // Close mobile menu when clicking on links
        const mobileMenuLinks = document.querySelectorAll('.mobile-menu a');
        mobileMenuLinks.forEach(link => {
            link.addEventListener('click', function() {
                console.log('Mobile menu link clicked - closing menu');
                closeMobileMenu();
            });
        });
        
        // Close mobile menu when clicking outside
        document.addEventListener('click', function(e) {
            const mobileMenu = document.querySelector('.mobile-menu');
            const hamburger = document.querySelector('.hamburger');
            
            if (mobileMenu && mobileMenu.classList.contains('active') &&
                !mobileMenu.contains(e.target) &&
                !hamburger.contains(e.target)) {
                console.log('Clicked outside - closing mobile menu');
                closeMobileMenu();
            }
        });

        // ===== SWIPER =====
        const swiper = new Swiper('.mySwiper', {
            navigation: {
                nextEl: '#next',
                prevEl: '#prev',
            },
            loop: true,
            autoplay: {
                delay: 5000,
            },
        });

        // ===== AUTO-HIDE MESSAGES =====
        const successMessage = document.querySelector('.success-message');
        if (successMessage) {
            setTimeout(() => {
                successMessage.style.opacity = '0';
                setTimeout(() => {
                    if (successMessage.parentNode) {
                        successMessage.parentNode.removeChild(successMessage);
                    }
                }, 300);
            }, 5000);
        }
        
        console.log('All functionality initialized successfully');
    });
</script>
</body>
</html>