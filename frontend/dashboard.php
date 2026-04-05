<?php
session_start();
require '../includes/db.inc.php';
require '../includes/functions.php';

if (!isset($_SESSION['user_id'])) {
    redirect('../frontend/signIn.php');
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['name'];
$user_email = $_SESSION['email'];

// Fetch User Statistics for current month
$stmt = $pdo->prepare("
    SELECT COUNT(*) AS total_orders_month 
    FROM orders 
    WHERE user_id = ? 
    AND MONTH(created_at) = MONTH(CURRENT_DATE()) 
    AND YEAR(created_at) = YEAR(CURRENT_DATE())
");
$stmt->execute([$user_id]);
$totalOrdersMonth = $stmt->fetch()['total_orders_month'];

$stmt = $pdo->prepare("
    SELECT SUM(total_amount) AS total_spent_month 
    FROM orders 
    WHERE user_id = ? 
    AND MONTH(created_at) = MONTH(CURRENT_DATE()) 
    AND YEAR(created_at) = YEAR(CURRENT_DATE())
    AND status = 'delivered'
");
$stmt->execute([$user_id]);
$totalSpentMonth = $stmt->fetch()['total_spent_month'] ?? 0;

// Fetch Recent Orders
$orders = $pdo->prepare("
    SELECT o.*, 
           (SELECT COUNT(*) FROM order_items WHERE order_id = o.id) as item_count
    FROM orders o 
    WHERE o.user_id = ?
    ORDER BY o.created_at DESC
    LIMIT 10
");
$orders->execute([$user_id]);
$userOrders = $orders->fetchAll();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Foodie - User Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        <?php include '../admin/admin.css'; ?>
    </style>
</head>
<body class="bg-light">
    <div class="container-fluid py-4">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <div class="d-flex align-items-center">
                                    <div class="bg-gold rounded p-3 me-3">
                                        <i class="fas fa-user fa-2x text-dark"></i>
                                    </div>
                                    <div>
                                        <h1 class="h3 mb-0 text-dark">Welcome, <?= sanitize($user_name) ?>!</h1>
                                        <p class="text-muted mb-0">Your Foodie Dashboard</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex justify-content-end align-items-center">
                                    <a href="../frontend/index.php" class="btn btn-warning me-3">
                                        <i class="fas fa-utensils me-2"></i>Order Food
                                    </a>
                                    <div class="dropdown">
                                        <button class="btn btn-light dropdown-toggle d-flex align-items-center" type="button" data-bs-toggle="dropdown">
                                            <div class="bg-gold rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px;">
                                                <span class="fw-bold text-dark"><?= substr($user_name, 0, 1) ?></span>
                                            </div>
                                            <div class="text-start">
                                                <div class="fw-bold"><?= sanitize($user_name) ?></div>
                                                <small class="text-muted">Foodie Member</small>
                                            </div>
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item text-danger" href="../includes/logout.php">
                                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                                            </a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-xl-6 col-md-6 mb-4">
                <div class="card stat-card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-8">
                                <h3 class="card-title text-dark mb-1"><?= $totalOrdersMonth ?></h3>
                                <p class="card-text text-muted mb-0">Orders This Month</p>
                            </div>
                            <div class="col-4 text-end">
                                <div class="bg-light-yellow rounded p-3">
                                    <i class="fas fa-shopping-bag fa-2x text-warning"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-6 col-md-6 mb-4">
                <div class="card stat-card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-8">
                                <h3 class="card-title text-dark mb-1">$<?= number_format($totalSpentMonth, 2) ?></h3>
                                <p class="card-text text-muted mb-0">Spent This Month</p>
                            </div>
                            <div class="col-4 text-end">
                                <div class="bg-light-yellow rounded p-3">
                                    <i class="fas fa-dollar-sign fa-2x text-success"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Orders -->
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 py-3">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-history me-2 text-warning"></i>Recent Orders
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($userOrders)): ?>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="15%">Order ID</th>
                                            <th width="25%">Date</th>
                                            <th width="15%" class="text-center">Items</th>
                                            <th width="20%" class="text-center">Amount</th>
                                            <th width="20%" class="text-center">Status</th>
                                            <th width="5%" class="text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($userOrders as $order): ?>
                                        <tr>
                                            <td class="fw-bold">#<?= $order['id'] ?></td>
                                            <td><?= date('M j, Y g:i A', strtotime($order['created_at'])) ?></td>
                                            <td class="text-center"><?= $order['item_count'] ?></td>
                                            <td class="fw-semibold text-center">$<?= number_format($order['total_amount'], 2) ?></td>
                                            <td class="text-center">
                                                <span class="badge status-badge 
                                                    <?= $order['status'] == 'pending' ? 'bg-warning' : '' ?>
                                                    <?= $order['status'] == 'preparing' ? 'bg-info' : '' ?>
                                                    <?= $order['status'] == 'on-the-way' ? 'bg-primary' : '' ?>
                                                    <?= $order['status'] == 'delivered' ? 'bg-success' : '' ?>
                                                    <?= $order['status'] == 'cancelled' ? 'bg-danger' : '' ?>">
                                                    <?= ucfirst($order['status']) ?>
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-outline-primary btn-sm" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#orderModal<?= $order['id'] ?>">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-5">
                                <i class="fas fa-shopping-bag fa-4x text-muted mb-3"></i>
                                <h5 class="text-muted">No orders yet</h5>
                                <p class="text-muted mb-3">Start your food journey with us!</p>
                                <a href="../frontend/index.php" class="btn btn-warning btn-lg">
                                    <i class="fas fa-utensils me-2"></i>Order Your First Meal
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Order Detail Modals -->
    <?php foreach($userOrders as $order): ?>
    <div class="modal fade" id="orderModal<?= $order['id'] ?>" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-light-yellow">
                    <h5 class="modal-title fw-bold">
                        <i class="fas fa-receipt me-2"></i>
                        Order #<?= $order['id'] ?> Details
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <?php
                    $order_items_stmt = $pdo->prepare("
                        SELECT oi.*, p.name, p.image 
                        FROM order_items oi 
                        LEFT JOIN products p ON oi.product_id = p.id 
                        WHERE oi.order_id = ?
                    ");
                    $order_items_stmt->execute([$order['id']]);
                    $order_items = $order_items_stmt->fetchAll();
                    ?>
                    
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6 class="fw-bold text-warning mb-3">Order Information</h6>
                            <div class="mb-2">
                                <small class="text-muted">Order ID:</small>
                                <div class="fw-bold">#<?= $order['id'] ?></div>
                            </div>
                            <div class="mb-2">
                                <small class="text-muted">Order Date:</small>
                                <div class="fw-bold"><?= date('F j, Y g:i A', strtotime($order['created_at'])) ?></div>
                            </div>
                            <div class="mb-2">
                                <small class="text-muted">Total Amount:</small>
                                <div class="fw-bold text-success">$<?= number_format($order['total_amount'], 2) ?></div>
                            </div>
                            <div class="mb-2">
                                <small class="text-muted">Status:</small>
                                <div>
                                    <span class="badge status-badge 
                                        <?= $order['status'] == 'pending' ? 'bg-warning' : '' ?>
                                        <?= $order['status'] == 'preparing' ? 'bg-info' : '' ?>
                                        <?= $order['status'] == 'on-the-way' ? 'bg-primary' : '' ?>
                                        <?= $order['status'] == 'delivered' ? 'bg-success' : '' ?>
                                        <?= $order['status'] == 'cancelled' ? 'bg-danger' : '' ?>">
                                        <?= ucfirst($order['status']) ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <h6 class="fw-bold text-warning mb-3">Order Items</h6>
                    <?php if(!empty($order_items)): ?>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Price</th>
                                        <th>Quantity</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($order_items as $item): ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <?php if(!empty($item['image']) && file_exists('../images/' . $item['image'])): ?>
                                                        <img src="../images/<?= $item['image'] ?>" 
                                                             alt="<?= sanitize($item['name']) ?>" 
                                                             class="rounded me-2" 
                                                             style="width: 40px; height: 40px; object-fit: cover;">
                                                    <?php else: ?>
                                                        <div class="bg-light-yellow rounded d-flex align-items-center justify-content-center me-2" 
                                                             style="width: 40px; height: 40px;">
                                                            <i class="fas fa-utensils text-warning"></i>
                                                        </div>
                                                    <?php endif; ?>
                                                    <div class="fw-bold"><?= sanitize($item['name']) ?></div>
                                                </div>
                                            </td>
                                            <td>$<?= number_format($item['price'], 2) ?></td>
                                            <td><?= $item['quantity'] ?></td>
                                            <td class="fw-bold text-success">$<?= number_format($item['price'] * $item['quantity'], 2) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Initialize Bootstrap toasts
        document.addEventListener('DOMContentLoaded', function() {
            var toastElList = [].slice.call(document.querySelectorAll('.toast'))
            var toastList = toastElList.map(function(toastEl) {
                return new bootstrap.Toast(toastEl, {autohide: true, delay: 5000})
            })
            toastList.forEach(toast => toast.show())
        });

        // Auto-hide success/error messages after 5 seconds
        setTimeout(function() {
            var alerts = document.querySelectorAll('.toast');
            alerts.forEach(function(alert) {
                var bsAlert = new bootstrap.Toast(alert);
                bsAlert.hide();
            });
        }, 5000);
    </script>
</body>
</html>