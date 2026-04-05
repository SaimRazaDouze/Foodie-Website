<?php
session_start();
require '../includes/db.inc.php';
require '../includes/functions.php';

if (!isset($_GET['order_id'])) {
    header('Location: index.php');
    exit;
}

$order_id = intval($_GET['order_id']);
$user_id = $_SESSION['user_id'] ?? 0;

// Fetch order details
$stmt = $pdo->prepare("
    SELECT o.*, u.name AS customer_name, u.email, da.address, da.city, da.phone, da.instructions
    FROM orders o 
    LEFT JOIN users u ON o.user_id = u.id 
    LEFT JOIN delivery_address da ON o.user_id = da.user_id 
    WHERE o.id = ? AND o.user_id = ?
    ORDER BY da.id DESC 
    LIMIT 1
");
$stmt->execute([$order_id, $user_id]);
$order = $stmt->fetch();

if (!$order) {
    // If order not found, redirect to home
    header('Location: index.php');
    exit;
}

// Fetch order items
$stmt = $pdo->prepare("
    SELECT oi.*, p.name, p.image, p.description 
    FROM order_items oi 
    LEFT JOIN products p ON oi.product_id = p.id 
    WHERE oi.order_id = ?
");
$stmt->execute([$order_id]);
$order_items = $stmt->fetchAll();

// Calculate order totals from items
$order_subtotal = 0;
foreach ($order_items as $item) {
    $order_subtotal += $item['price'] * $item['quantity'];
}
$delivery_fee = 2.99;
$tax_amount = $order_subtotal * 0.08;
$order_total = $order_subtotal + $delivery_fee + $tax_amount;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Success - Foodie</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="success.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
</head>
<body>

<?php 
// Calculate cart count for navbar (should be 0 after successful order)
$cart_count = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cart_count += $item['quantity'];
    }
}
include 'navbar.php'; 
?>

<div class="success-container wrapper">
    <div class="success-header text-center">
        <div class="success-icon">
            <i class="fas fa-check-circle"></i>
        </div>
        
        <h1>Order Placed Successfully!</h1>
        <p class="success-message">Thank you for your order, <strong><?= htmlspecialchars($order['customer_name']) ?></strong>! We're preparing your food and will deliver it soon.</p>
        
        <div class="order-number">
            <span class="order-badge">Order #<?= $order['id'] ?></span>
        </div>
    </div>
    
    <div class="order-details-grid">
        <div class="detail-card">
            <div class="card-header">
                <i class="fas fa-receipt"></i>
                <h3>Order Information</h3>
            </div>
            <div class="detail-item">
                <span class="label">Order ID:</span>
                <span class="value">#<?= $order['id'] ?></span>
            </div>
            <div class="detail-item">
                <span class="label">Order Date:</span>
                <span class="value"><?= date('F j, Y g:i A', strtotime($order['created_at'])) ?></span>
            </div>
            <div class="detail-item">
                <span class="label">Customer:</span>
                <span class="value"><?= htmlspecialchars($order['customer_name']) ?></span>
            </div>
            <div class="detail-item">
                <span class="label">Email:</span>
                <span class="value"><?= htmlspecialchars($order['email']) ?></span>
            </div>
            <div class="detail-item">
                <span class="label">Payment Method:</span>
                <span class="value payment-method">
                    <i class="fas fa-<?= $order['payment_method'] === 'cash_on_delivery' ? 'money-bill-wave' : ($order['payment_method'] === 'card' ? 'credit-card' : 'wallet') ?>"></i>
                    <?= ucwords(str_replace('_', ' ', $order['payment_method'])) ?>
                </span>
            </div>
            <div class="detail-item">
                <span class="label">Status:</span>
                <span class="value status-<?= $order['status'] ?>">
                    <i class="fas fa-<?= getStatusIcon($order['status']) ?>"></i>
                    <?= ucwords(str_replace('-', ' ', $order['status'])) ?>
                </span>
            </div>
        </div>

        <div class="detail-card">
            <div class="card-header">
                <i class="fas fa-truck"></i>
                <h3>Delivery Information</h3>
            </div>
            <div class="detail-item">
                <span class="label">Address:</span>
                <span class="value"><?= htmlspecialchars($order['address']) ?></span>
            </div>
            <div class="detail-item">
                <span class="label">City:</span>
                <span class="value"><?= htmlspecialchars($order['city']) ?></span>
            </div>
            <div class="detail-item">
                <span class="label">Phone:</span>
                <span class="value"><?= htmlspecialchars($order['phone']) ?></span>
            </div>
            <?php if (!empty($order['instructions'])): ?>
            <div class="detail-item">
                <span class="label">Instructions:</span>
                <span class="value"><?= htmlspecialchars($order['instructions']) ?></span>
            </div>
            <?php endif; ?>
            <div class="delivery-time">
                <i class="fas fa-clock"></i>
                <span>Estimated delivery: 30-45 minutes</span>
            </div>
        </div>

        <div class="detail-card order-items-card">
            <div class="card-header">
                <i class="fas fa-utensils"></i>
                <h3>Order Items</h3>
            </div>
            <div class="order-items-list">
                <?php foreach ($order_items as $item): ?>
                    <div class="order-item flex between">
                        <div class="item-info">
                            <div class="item-image">
                                <img src="../images/<?= !empty($item['image']) ? $item['image'] : 'burger.png' ?>" alt="<?= htmlspecialchars($item['name']) ?>">
                            </div>
                            <div class="item-details">
                                <h4><?= htmlspecialchars($item['name']) ?></h4>
                                <?php if (!empty($item['description'])): ?>
                                    <p class="item-description"><?= htmlspecialchars($item['description']) ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="item-meta">
                            <span class="quantity">Qty: <?= $item['quantity'] ?></span>
                            <span class="item-price">$<?= number_format($item['price'] * $item['quantity'], 2) ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div class="order-summary">
                <div class="summary-line flex between">
                    <span>Subtotal:</span>
                    <span>$<?= number_format($order_subtotal, 2) ?></span>
                </div>
                <div class="summary-line flex between">
                    <span>Delivery Fee:</span>
                    <span>$<?= number_format($delivery_fee, 2) ?></span>
                </div>
                <div class="summary-line flex between">
                    <span>Tax (8%):</span>
                    <span>$<?= number_format($tax_amount, 2) ?></span>
                </div>
                <div class="summary-line grand-total flex between">
                    <strong>Total:</strong>
                    <strong>$<?= number_format($order_total, 2) ?></strong>
                </div>
            </div>
        </div>
    </div>

    <div class="next-steps">
        <h3>What's Next?</h3>
        <div class="steps-grid">
            <div class="step">
                <div class="step-icon preparing">
                    <i class="fas fa-utensils"></i>
                </div>
                <h4>Preparing Your Order</h4>
                <p>Our chefs are preparing your delicious food with care.</p>
            </div>
            <div class="step">
                <div class="step-icon delivery">
                    <i class="fas fa-motorcycle"></i>
                </div>
                <h4>On The Way</h4>
                <p>Your order will be dispatched for delivery soon.</p>
            </div>
            <div class="step">
                <div class="step-icon enjoy">
                    <i class="fas fa-smile"></i>
                </div>
                <h4>Enjoy Your Meal</h4>
                <p>Receive your order and enjoy your delicious food!</p>
            </div>
        </div>
    </div>

    <div class="action-buttons flex gap-2 center">
        <a href="index.php" class="btn btn-primary">
            <i class="fas fa-home"></i>
            Continue Shopping
        </a>
        <a href="orders.php" class="btn btn-secondary">
            <i class="fas fa-list"></i>
            View All Orders
        </a>
        <button onclick="window.print()" class="btn btn-outline">
            <i class="fas fa-print"></i>
            Print Receipt
        </button>
    </div>
</div>

<?php
// Helper function to get status icons
function getStatusIcon($status) {
    switch ($status) {
        case 'pending': return 'clock';
        case 'preparing': return 'utensils';
        case 'on-the-way': return 'motorcycle';
        case 'delivered': return 'check-circle';
        case 'cancelled': return 'times-circle';
        default: return 'question-circle';
    }
}
?>


</body>
</html>