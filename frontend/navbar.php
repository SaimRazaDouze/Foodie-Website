<?php
// Calculate cart count for navbar
// session_start();
$cart_count = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cart_count += $item['quantity'];
    }
}
?>

<header>
    <nav class="navbar flex between wrapper">
        <a href="index.php" class="logo">Foodie.</a>

        <!-- Desktop Menu -->
        <ul class="navlist flex gap-3">
            <li><a href="index.php">Home</a></li>
            <li><a href="service.php">Services</a></li>
            <li><a href="about.php">About Us</a></li>
            <li><a href="contact.php">Contact</a></li>
        </ul>

        <div class="desktop-action flex gap-2">
            <!-- Cart Icon -->
            <a href="#" class="cart-icon" id="cart-sidebar-trigger">
                <i class="fas fa-shopping-cart"></i>
                <?php if ($cart_count > 0): ?>
                    <span class="cart-value"><?= $cart_count ?></span>
                <?php endif; ?>
            </a>

            <?php if (isset($_SESSION['user_id'])): ?>
                <?php if ($_SESSION['role'] === 'admin'): ?>
                    <a href="../admin/dashboard.php" class="btn">
                        Dashboard <i class="fa-solid fa-arrow-right-to-bracket"></i>
                    </a>
                <?php else: ?>
                    <a href="dashboard.php" class="btn">
                        Dashboard <i class="fa-solid fa-arrow-right-to-bracket"></i>
                    </a>
                <?php endif; ?>
            <?php else: ?>
                <a href="signIn.php" class="btn">
                    Sign in <i class="fa-solid fa-arrow-right-from-bracket"></i>
                </a>
            <?php endif; ?>

            <a href="#" class="hamburger">
                <i class="fa-solid fa-bars"></i>
            </a>
        </div>

        <!-- Mobile Menu -->
              <!-- Mobile Menu -->
        <div class="mobile-menu" id="mobileMenu">
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="service.php">Services</a></li>
                <li><a href="about.php">About Us</a></li>
                <li><a href="contact.php">Contact</a></li>
                
                <!-- Cart in mobile menu -->
                <li>
                    <a href="#" class="cart-link" id="mobile-cart-trigger">
                        <i class="fas fa-shopping-cart"></i>
                        Cart 
                        <?php if ($cart_count > 0): ?>
                            <span class="cart-badge"><?= $cart_count ?></span>
                        <?php endif; ?>
                    </a>
                </li>

                <li>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <?php if ($_SESSION['role'] === 'admin'): ?>
                            <a href="../admin/dashboard.php" class="btn mobile-btn">
                                Dashboard <i class="fa-solid fa-arrow-right-to-bracket"></i>
                            </a>
                        <?php else: ?>
                            <a href="dashboard.php" class="btn mobile-btn">
                                Dashboard <i class="fa-solid fa-arrow-right-to-bracket"></i>
                            </a>
                        <?php endif; ?>
                    <?php else: ?>
                        <a href="signIn.php" class="btn mobile-btn">
                            Sign in <i class="fa-solid fa-arrow-right-from-bracket"></i>
                        </a>
                    <?php endif; ?>
                </li>
            </ul>
        </div>
    </nav>
</header>