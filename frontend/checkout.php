<?php
session_start();
require '../includes/db.inc.php';
require '../includes/functions.php';

// Redirect if user is not logged in
if (!isset($_SESSION['user_id'])) {
    $_SESSION['redirect_url'] = 'checkout.php';
    header('Location: frontend/signIn.php');
    exit;
}

// Redirect if cart is empty
if (empty($_SESSION['cart'])) {
    header('Location: index.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch user details
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Fetch user's delivery address if exists
$stmt = $pdo->prepare("SELECT * FROM delivery_address WHERE user_id = ? ORDER BY id DESC LIMIT 1");
$stmt->execute([$user_id]);
$delivery_address = $stmt->fetch();

// Calculate cart totals
$cart_total = 0;
$cart_count = 0;
foreach ($_SESSION['cart'] as $item) {
    $cart_total += $item['price'] * $item['quantity'];
    $cart_count += $item['quantity'];
}

// Handle checkout form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate required fields
    $required_fields = ['address', 'city', 'phone', 'payment_method'];
    foreach ($required_fields as $field) {
        if (empty($_POST[$field])) {
            $_SESSION['error_message'] = "Please fill in all required fields.";
            header('Location: checkout.php');
            exit;
        }
    }

    try {
        $pdo->beginTransaction();

        // Save/Update delivery address
        if ($delivery_address) {
            // Update existing address
            $stmt = $pdo->prepare("UPDATE delivery_address SET address = ?, city = ?, phone = ?, instructions = ? WHERE id = ?");
            $stmt->execute([
                trim($_POST['address']),
                trim($_POST['city']),
                trim($_POST['phone']),
                trim($_POST['instructions'] ?? ''),
                $delivery_address['id']
            ]);
        } else {
            // Insert new address
            $stmt = $pdo->prepare("INSERT INTO delivery_address (user_id, address, city, phone, instructions) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([
                $user_id,
                trim($_POST['address']),
                trim($_POST['city']),
                trim($_POST['phone']),
                trim($_POST['instructions'] ?? '')
            ]);
        }

        // Calculate total amount (cart total + delivery fee + tax)
        $delivery_fee = 2.99;
        $tax_rate = 0.08;
        $tax_amount = $cart_total * $tax_rate;
        $total_amount = $cart_total + $delivery_fee + $tax_amount;

        // Create order
        $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, status, payment_method) VALUES (?, ?, 'pending', ?)");
        $stmt->execute([$user_id, $total_amount, $_POST['payment_method']]);
        $order_id = $pdo->lastInsertId();

        // Create order items
        foreach ($_SESSION['cart'] as $item) {
            $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            $stmt->execute([$order_id, $item['id'], $item['quantity'], $item['price']]);
        }

        // Clear cart
        $_SESSION['cart'] = [];

        $pdo->commit();

        $_SESSION['success_message'] = "Order placed successfully!";
        header('Location: order_success.php?order_id=' . $order_id);
        exit;

    } catch (Exception $e) {
        $pdo->rollBack();
        $_SESSION['error_message'] = "Error placing order. Please try again.";
        error_log("Checkout error: " . $e->getMessage());
        header('Location: checkout.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Foodie</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
</head>
<body>

<?php 
// Calculate cart count for navbar
$cart_count = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cart_count += $item['quantity'];
    }
}
include 'navbar.php'; 
?>

<div class="checkout-container wrapper">
    <h1 class="text-center">Checkout</h1>

    <?php if (isset($_SESSION['error_message'])): ?>
        <div class="error-message">
            <i class="fas fa-exclamation-circle"></i>
            <?= $_SESSION['error_message'] ?>
        </div>
        <?php unset($_SESSION['error_message']); ?>
    <?php endif; ?>

    <div class="checkout-content flex gap-4">
        <!-- Delivery Information -->
        <div class="checkout-form">
            <h2>Delivery Information</h2>
            
            <form method="POST" action="" id="checkout-form">
                <div class="form-group">
                    <label for="name">Full Name *</label>
                    <input type="text" id="name" name="name" value="<?= htmlspecialchars($user['name']) ?>" required readonly>
                </div>

                <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required readonly>
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number *</label>
                    <input type="tel" id="phone" name="phone" 
                           value="<?= $delivery_address ? htmlspecialchars($delivery_address['phone']) : '' ?>" 
                           placeholder="Enter your phone number" 
                           pattern="[0-9+\-\s()]{10,}" 
                           required>
                    <small class="form-help">Format: 123-456-7890 or (123) 456-7890</small>
                </div>

                <div class="form-group">
                    <label for="address">Delivery Address *</label>
                    <textarea id="address" name="address" placeholder="Enter your complete delivery address (street, building, apartment)" required rows="3"><?= $delivery_address ? htmlspecialchars($delivery_address['address']) : '' ?></textarea>
                </div>

                <div class="form-group">
                    <label for="city">City *</label>
                    <input type="text" id="city" name="city" 
                           value="<?= $delivery_address ? htmlspecialchars($delivery_address['city']) : '' ?>" 
                           placeholder="Enter your city" required>
                </div>

                <div class="form-group">
                    <label for="instructions">Delivery Instructions (Optional)</label>
                    <textarea id="instructions" name="instructions" placeholder="Any special delivery instructions? (e.g., ring doorbell, leave at door)" rows="2"><?= $delivery_address ? htmlspecialchars($delivery_address['instructions']) : '' ?></textarea>
                </div>

                <div class="form-group">
                    <label>Payment Method *</label>
                    <div class="payment-methods">
                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="cash_on_delivery" checked>
                            <div class="payment-content">
                                <i class="fas fa-money-bill-wave"></i>
                                <div class="payment-text">
                                    <span class="payment-title">Cash on Delivery</span>
                                    <span class="payment-desc">Pay when you receive your order</span>
                                </div>
                            </div>
                        </label>
                        
                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="card">
                            <div class="payment-content">
                                <i class="fas fa-credit-card"></i>
                                <div class="payment-text">
                                    <span class="payment-title">Credit/Debit Card</span>
                                    <span class="payment-desc">Pay securely with your card</span>
                                </div>
                            </div>
                        </label>
                        
                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="wallet">
                            <div class="payment-content">
                                <i class="fas fa-wallet"></i>
                                <div class="payment-text">
                                    <span class="payment-title">Digital Wallet</span>
                                    <span class="payment-desc">Pay with your digital wallet</span>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-large" id="place-order-btn">
                    <i class="fas fa-shopping-bag"></i>
                    Place Order - $<?= number_format($cart_total + 2.99 + ($cart_total * 0.08), 2) ?>
                </button>
            </form>
        </div>

        <!-- Order Summary -->
        <div class="order-summary">
            <h2>Order Summary</h2>
            <div class="summary-content">
                <div class="order-items">
                    <?php foreach ($_SESSION['cart'] as $item): ?>
                        <div class="order-item flex between">
                            <div class="item-info">
                                <h4><?= htmlspecialchars($item['name']) ?></h4>
                                <div class="item-details">
                                    <span class="quantity">Qty: <?= $item['quantity'] ?></span>
                                    <span class="price">$<?= number_format($item['price'], 2) ?> each</span>
                                </div>
                            </div>
                            <div class="item-price">
                                $<?= number_format($item['price'] * $item['quantity'], 2) ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="summary-total">
                    <div class="total-line flex between">
                        <span>Subtotal (<?= $cart_count ?> items):</span>
                        <span>$<?= number_format($cart_total, 2) ?></span>
                    </div>
                    <div class="total-line flex between">
                        <span>Delivery Fee:</span>
                        <span>$2.99</span>
                    </div>
                    <div class="total-line flex between">
                        <span>Tax (8%):</span>
                        <span>$<?= number_format($cart_total * 0.08, 2) ?></span>
                    </div>
                    <div class="total-line grand-total flex between">
                        <strong>Total:</strong>
                        <strong>$<?= number_format($cart_total + 2.99 + ($cart_total * 0.08), 2) ?></strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.checkout-container {
    max-width: 1200px;
    margin: 40px auto;
    padding: 20px;
}

.checkout-content {
    margin-top: 30px;
    align-items: flex-start;
}

.checkout-form {
    flex: 2;
    background: var(--pure-white);
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    border: 2px solid var(--hint-yellow);
}

.order-summary {
    flex: 1;
    background: var(--pure-white);
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    border: 2px solid var(--hint-yellow);
    height: fit-content;
    position: sticky;
    top: 20px;
}

.checkout-form h2,
.order-summary h2 {
    color: var(--lead);
    margin-bottom: 25px;
    padding-bottom: 15px;
    border-bottom: 3px solid var(--gold-finger);
    font-size: 1.8rem;
}

.form-group {
    margin-bottom: 25px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: var(--lead);
    font-size: 1.1rem;
}

.form-group input,
.form-group textarea {
    width: 100%;
    padding: 15px;
    border: 2px solid var(--hint-yellow);
    border-radius: 10px;
    font-size: 1rem;
    transition: all 0.3s ease;
    background: var(--pure-white);
}

.form-group input:focus,
.form-group textarea:focus {
    border-color: var(--gold-finger);
    outline: none;
    box-shadow: 0 0 0 3px rgba(242, 189, 18, 0.1);
}

.form-group input[readonly] {
    background-color: var(--hint-yellow);
    cursor: not-allowed;
    opacity: 0.8;
}

.form-help {
    display: block;
    margin-top: 5px;
    color: #666;
    font-size: 0.9rem;
}

.payment-methods {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.payment-option {
    display: block;
    cursor: pointer;
}

.payment-option input {
    display: none;
}

.payment-content {
    padding: 20px;
    border: 2px solid var(--hint-yellow);
    border-radius: 12px;
    display: flex;
    align-items: center;
    gap: 15px;
    transition: all 0.3s ease;
    background: var(--pure-white);
}

.payment-option input:checked + .payment-content {
    border-color: var(--gold-finger);
    background-color: var(--hint-yellow);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(242, 189, 18, 0.2);
}

.payment-content i {
    font-size: 24px;
    color: var(--gold-finger);
    width: 30px;
    text-align: center;
}

.payment-text {
    display: flex;
    flex-direction: column;
}

.payment-title {
    font-weight: 600;
    color: var(--lead);
    font-size: 1.1rem;
}

.payment-desc {
    color: #666;
    font-size: 0.9rem;
    margin-top: 2px;
}

.btn-primary {
    background: var(--gold-finger);
    color: var(--pure-white);
    border: none;
    width: 100%;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-primary:hover {
    background: var(--lead);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(242, 189, 18, 0.3);
}

.btn-large {
    padding: 18px;
    font-size: 1.2rem;
    border-radius: 12px;
}

.order-items {
    margin-bottom: 20px;
}

.order-item {
    padding: 15px 0;
    border-bottom: 1px solid var(--hint-yellow);
}

.order-item:last-child {
    border-bottom: none;
}

.item-info h4 {
    margin: 0 0 8px 0;
    font-size: 1.1rem;
    color: var(--lead);
}

.item-details {
    display: flex;
    gap: 15px;
    font-size: 0.9rem;
    color: #666;
}

.item-price {
    font-weight: 600;
    color: var(--gold-finger);
    font-size: 1.1rem;
}

.summary-total {
    margin-top: 20px;
    padding-top: 20px;
    border-top: 2px solid var(--hint-yellow);
}

.total-line {
    margin-bottom: 12px;
    padding: 8px 0;
}

.grand-total {
    font-size: 1.2rem;
    color: var(--lead);
    margin-top: 15px;
    padding-top: 15px;
    border-top: 2px solid var(--gold-finger);
}

.grand-total strong {
    color: var(--gold-finger);
}

.error-message {
    background: #fee;
    color: #c33;
    padding: 15px 20px;
    border-radius: 10px;
    border: 2px solid #fcc;
    margin-bottom: 25px;
    display: flex;
    align-items: center;
    gap: 12px;
    font-weight: 500;
}

.error-message i {
    font-size: 1.2rem;
}

.btn-loading {
    opacity: 0.8;
    pointer-events: none;
}

.btn-loading i {
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

@media (max-width: 968px) {
    .checkout-content {
        flex-direction: column;
        gap: 30px;
    }
    
    .checkout-form,
    .order-summary {
        width: 100%;
    }
    
    .order-summary {
        position: static;
    }
}

@media (max-width: 768px) {
    .checkout-container {
        padding: 15px;
        margin: 20px auto;
    }
    
    .checkout-form,
    .order-summary {
        padding: 20px;
    }
    
    .payment-content {
        padding: 15px;
    }
    
    .btn-large {
        padding: 15px;
        font-size: 1.1rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('checkout-form');
    const placeOrderBtn = document.getElementById('place-order-btn');
    
    form.addEventListener('submit', function(e) {
        const requiredFields = form.querySelectorAll('[required]');
        let valid = true;

        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                valid = false;
                field.style.borderColor = '#e74c3c';
                // Add error animation
                field.classList.add('error-shake');
                setTimeout(() => field.classList.remove('error-shake'), 500);
            } else {
                field.style.borderColor = 'var(--hint-yellow)';
            }
        });

        if (!valid) {
            e.preventDefault();
            // Show error message
            const errorMsg = document.createElement('div');
            errorMsg.className = 'error-message';
            errorMsg.innerHTML = '<i class="fas fa-exclamation-circle"></i> Please fill in all required fields.';
            
            const existingError = document.querySelector('.error-message');
            if (existingError) {
                existingError.remove();
            }
            
            form.parentNode.insertBefore(errorMsg, form);
            
            // Scroll to first error
            const firstError = form.querySelector('[required]:invalid');
            if (firstError) {
                firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                firstError.focus();
            }
        } else {
            // Show loading state
            placeOrderBtn.classList.add('btn-loading');
            placeOrderBtn.innerHTML = '<i class="fas fa-spinner"></i> Processing Order...';
        }
    });

    // Phone number formatting
    const phoneInput = document.getElementById('phone');
    if (phoneInput) {
        phoneInput.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 0) {
                if (value.length <= 3) {
                    value = value;
                } else if (value.length <= 6) {
                    value = value.slice(0, 3) + '-' + value.slice(3);
                } else {
                    value = value.slice(0, 3) + '-' + value.slice(3, 6) + '-' + value.slice(6, 10);
                }
            }
            e.target.value = value;
        });
    }

    // Add shake animation for errors
    const style = document.createElement('style');
    style.textContent = `
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
        .error-shake {
            animation: shake 0.3s ease-in-out;
            border-color: #e74c3c !important;
        }
    `;
    document.head.appendChild(style);
});
</script>

</body>
</html>