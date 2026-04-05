<?php
include 'adminbackend.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Foodie - Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="admin.css">
    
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
                                        <i class="fas fa-utensils fa-2x text-dark"></i>
                                    </div>
                                    <div>
                                        <h1 class="h3 mb-0 text-dark">Foodie Admin</h1>
                                        <p class="text-muted mb-0">Dashboard Overview</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex justify-content-end align-items-center">
                                    <div class="input-group me-3" style="max-width: 300px;">
                                        <span class="input-group-text bg-white border-end-0">
                                            <i class="fas fa-search text-muted"></i>
                                        </span>
                                        <input type="text" class="form-control border-start-0" placeholder="Search...">
                                    </div>
                                    <div class="dropdown">
                                        <button class="btn btn-light dropdown-toggle d-flex align-items-center" type="button" data-bs-toggle="dropdown">
                                            <div class="bg-gold rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px;">
                                                <span class="fw-bold text-dark"><?= substr($user_name, 0, 1) ?></span>
                                            </div>
                                            <div class="text-start">
                                                <div class="fw-bold"><?= $user_name ?></div>
                                                <small class="text-muted text-capitalize"><?= $user_role ?></small>
                                            </div>
                                        </button>
                                        <ul class="dropdown-menu">
                                            <!-- <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i>Profile</a></li>
                                            <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i>Settings</a></li> -->
                                            <li><hr class="dropdown-divider"></li>
                                            <li><a class="dropdown-item text-danger" href="../includes/logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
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
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-8">
                                <h3 class="card-title text-dark mb-1"><?= $todayOrders ?></h3>
                                <p class="card-text text-muted mb-0">Today's Orders</p>
                            </div>
                            <div class="col-4 text-end">
                                <div class="bg-light-yellow rounded p-3">
                                    <i class="fas fa-shopping-cart fa-2x text-warning"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-8">
                                <h3 class="card-title text-dark mb-1">$<?= number_format($todayRevenue, 2) ?></h3>
                                <p class="card-text text-muted mb-0">Today's Revenue</p>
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
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-8">
                                <h3 class="card-title text-dark mb-1"><?= $pendingOrders ?></h3>
                                <p class="card-text text-muted mb-0">Pending Orders</p>
                            </div>
                            <div class="col-4 text-end">
                                <div class="bg-light-yellow rounded p-3">
                                    <i class="fas fa-clock fa-2x text-warning"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-8">
                                <h3 class="card-title text-dark mb-1"><?= $newCustomers ?></h3>
                                <p class="card-text text-muted mb-0">New Customers</p>
                            </div>
                            <div class="col-4 text-end">
                                <div class="bg-light-yellow rounded p-3">
                                    <i class="fas fa-users fa-2x text-info"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="row">
<!-- Orders Table -->
<div class="col-xl-8 mb-4">
    <div class="card border-0 shadow-sm h-100">
        <div class="card-header bg-white border-0 py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Recent Orders</h5>
                <!-- <a href="orders.php" class="btn btn-warning btn-sm">
                    <i class="fas fa-list me-1"></i> View All
                </a> -->
            </div>
        </div>
        <div class="card-body">
            <?php if (!empty($orders)): ?>
             <div class="table-responsive">
    <table class="table table-hover align-middle" >
        <thead class="table-light">
            <tr>
                <th >Order ID</th>
                <th >Customer</th>
                <th >Amount</th>
                <th >Status</th>
                <th >Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($orders as $order): ?>
            <tr>
                <td class="fw-bold">#<?= $order['id'] ?></td>
                <td class="customer-name" title="<?= sanitize($order['customer_name']) ?>">
                    <?= sanitize($order['customer_name']) ?>
                </td>
                <td class="fw-semibold">$<?= number_format($order['total_amount'], 2) ?></td>
                <td>
                    <span class="badge status-badge 
                        <?= $order['status'] == 'pending' ? 'bg-warning' : '' ?>
                        <?= $order['status'] == 'preparing' ? 'bg-info' : '' ?>
                        <?= $order['status'] == 'on-the-way' ? 'bg-primary' : '' ?>
                        <?= $order['status'] == 'delivered' ? 'bg-success' : '' ?>
                        <?= $order['status'] == 'cancelled' ? 'bg-danger' : '' ?>">
                        <?= ucfirst($order['status']) ?>
                    </span>
                </td>
                <td>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#orderModal<?= $order['id'] ?>">
                            <i class="fas fa-eye"></i>
                        </button>
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                <i class="fas fa-cog"></i>
                            </button>
                            <ul class="dropdown-menu">
                                <li>
                                    <form method="POST" class="d-inline">
                                        <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                        <input type="hidden" name="status" value="preparing">
                                        <button type="submit" name="update_order_status" class="dropdown-item">Mark as Preparing</button>
                                    </form>
                                </li>
                                <li>
                                    <form method="POST" class="d-inline">
                                        <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                        <input type="hidden" name="status" value="delivered">
                                        <button type="submit" name="update_order_status" class="dropdown-item">Mark as Delivered</button>
                                    </form>
                                </li>
                                <li>
                                    <form method="POST" class="d-inline">
                                        <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                        <input type="hidden" name="status" value="cancelled">
                                        <button type="submit" name="update_order_status" class="dropdown-item text-danger">Cancel Order</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

            <?php else: ?>
                <div class="text-center py-4">
                    <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                    <p class="text-muted">No orders found</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

            <!-- Add Product Form -->
            <div class="col-xl-4 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white border-0 py-3">
                        <h5 class="card-title mb-0">Add New Product</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="product-name" class="form-label">Product Name</label>
                                <input type="text" class="form-control" id="product-name" name="name" required>
                            </div>
                            <div class="mb-3">
                                <label for="product-category" class="form-label">Category</label>
                                <select class="form-select" id="product-category" name="category_id" required>
                                    <option value="">Select Category</option>
                                    <?php foreach($categories as $category): ?>
                                        <option value="<?= $category['id'] ?>"><?= sanitize($category['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="product-price" class="form-label">Price</label>
                                    <input type="number" class="form-control" id="product-price" name="price" step="0.01" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="product-status" class="form-label">Status</label>
                                    <select class="form-select" id="product-status" name="status">
                                        <option value="1">Active</option>
                                        <option value="0">Inactive</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="product-image" class="form-label">Product Image</label>
                                <input type="file" class="form-control" id="product-image" name="image" accept="image/*">
                                <div class="form-text">Supported formats: JPG, PNG, GIF. Max size: 2MB</div>
                            </div>
                            <div class="mb-3">
                                <label for="product-description" class="form-label">Description</label>
                                <textarea class="form-control" id="product-description" name="description" rows="3"></textarea>
                            </div>
                            <button type="submit" name="add_product" class="btn btn-warning w-100">
                                <i class="fas fa-plus me-2"></i> Add Product
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">Menu Items</h5>
                            <button class="btn btn-warning btn-sm" onclick="document.getElementById('add-product-form').scrollIntoView({behavior: 'smooth'})">
                                <i class="fas fa-plus me-1"></i> Add New
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($products)): ?>
                            <div class="row">
                                <?php foreach($products as $product): ?>
                                <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                                    <div class="card product-card border-0 shadow-sm h-100">
                                        <div class="position-relative">
                                            <?php if(!empty($product['image']) && file_exists('../images/' . $product['image'])): ?>
                                                <img src="../images/<?= $product['image'] ?>" 
                                                     class="card-img-top" 
                                                     alt="<?= sanitize($product['name']) ?>" 
                                                     style="height: 200px; object-fit: cover;"
                                                     onerror="this.onerror=null; this.style.display='none';">
                                                <?php if(!file_exists('../images/' . $product['image'])): ?>
                                                    <div class="bg-light-yellow d-flex align-items-center justify-content-center" style="height: 200px;">
                                                        <i class="fas fa-utensils fa-3x text-warning"></i>
                                                    </div>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <div class="bg-light-yellow d-flex align-items-center justify-content-center" style="height: 200px;">
                                                    <i class="fas fa-utensils fa-3x text-warning"></i>
                                                </div>
                                            <?php endif; ?>
                                            <span class="position-absolute top-0 end-0 m-2 badge <?= $product['status'] ? 'bg-success' : 'bg-secondary' ?>">
                                                <?= $product['status'] ? 'Active' : 'Inactive' ?>
                                            </span>
                                        </div>
                                        <div class="card-body">
                                            <h6 class="card-title"><?= sanitize($product['name']) ?></h6>
                                            <p class="card-text text-muted small mb-2"><?= sanitize($product['category_name'] ?? 'Uncategorized') ?></p>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="h5 text-warning mb-0">$<?= number_format($product['price'], 2) ?></span>
                                                <div class="btn-group">
                                                    <a href="edit_product.php?id=<?= $product['id'] ?>" class="btn btn-outline-primary btn-sm">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <a href="?delete_product=true&product_id=<?= $product['id'] ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Are you sure you want to delete this product?')">
                                                        <i class="fas fa-trash"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-4">
                                <i class="fas fa-utensils fa-3x text-muted mb-3"></i>
                                <p class="text-muted">No products found</p>
                                <a href="#add-product-form" class="btn btn-warning">Add Your First Product</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Order Detail Modals -->
    <?php foreach($orders as $order): ?>
    <div class="modal fade" id="orderModal<?= $order['id'] ?>" tabindex="-1" aria-labelledby="orderModalLabel<?= $order['id'] ?>" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-light-yellow">
                    <h5 class="modal-title fw-bold" id="orderModalLabel<?= $order['id'] ?>">
                        <i class="fas fa-receipt me-2"></i>
                        Order #<?= $order['id'] ?> Details
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <?php
                    // Fetch order items for this specific order
                    $order_items_stmt = $pdo->prepare("
                        SELECT oi.*, p.name, p.image, p.description 
                        FROM order_items oi 
                        LEFT JOIN products p ON oi.product_id = p.id 
                        WHERE oi.order_id = ?
                    ");
                    $order_items_stmt->execute([$order['id']]);
                    $order_items = $order_items_stmt->fetchAll();
                    
                    // Fetch delivery address
                    $address_stmt = $pdo->prepare("
                        SELECT * FROM delivery_address 
                        WHERE user_id = ? 
                        ORDER BY id DESC LIMIT 1
                    ");
                    $address_stmt->execute([$order['user_id']]);
                    $delivery_address = $address_stmt->fetch();
                    ?>
                    
                    <div class="row">
                        <!-- Order Information -->
                        <div class="col-md-6 mb-4">
                            <h6 class="fw-bold text-warning mb-3">
                                <i class="fas fa-info-circle me-2"></i>Order Information
                            </h6>
                            <div class="mb-2">
                                <small class="text-muted">Order ID:</small>
                                <div class="fw-bold">#<?= $order['id'] ?></div>
                            </div>
                            <div class="mb-2">
                                <small class="text-muted">Order Date:</small>
                                <div class="fw-bold"><?= date('F j, Y g:i A', strtotime($order['created_at'])) ?></div>
                            </div>
                            <div class="mb-2">
                                <small class="text-muted">Customer:</small>
                                <div class="fw-bold"><?= sanitize($order['customer_name']) ?></div>
                            </div>
                            <div class="mb-2">
                                <small class="text-muted">Total Amount:</small>
                                <div class="fw-bold text-success">$<?= number_format($order['total_amount'], 2) ?></div>
                            </div>
                            <div class="mb-2">
                                <small class="text-muted">Payment Method:</small>
                                <div class="fw-bold text-capitalize">
                                    <?= str_replace('_', ' ', $order['payment_method']) ?>
                                </div>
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
                        
                        <!-- Delivery Information -->
                        <div class="col-md-6 mb-4">
                            <h6 class="fw-bold text-warning mb-3">
                                <i class="fas fa-truck me-2"></i>Delivery Information
                            </h6>
                            <?php if($delivery_address): ?>
                                <div class="mb-2">
                                    <small class="text-muted">Address:</small>
                                    <div class="fw-bold"><?= sanitize($delivery_address['address']) ?></div>
                                </div>
                                <div class="mb-2">
                                    <small class="text-muted">City:</small>
                                    <div class="fw-bold"><?= sanitize($delivery_address['city']) ?></div>
                                </div>
                                <div class="mb-2">
                                    <small class="text-muted">Phone:</small>
                                    <div class="fw-bold"><?= sanitize($delivery_address['phone']) ?></div>
                                </div>
                                <?php if(!empty($delivery_address['instructions'])): ?>
                                    <div class="mb-2">
                                        <small class="text-muted">Instructions:</small>
                                        <div class="fw-bold"><?= sanitize($delivery_address['instructions']) ?></div>
                                    </div>
                                <?php endif; ?>
                            <?php else: ?>
                                <div class="text-muted">No delivery address found</div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Order Items -->
                    <div class="mt-4">
                        <h6 class="fw-bold text-warning mb-3">
                            <i class="fas fa-utensils me-2"></i>Order Items
                        </h6>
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
                                                        <div>
                                                            <div class="fw-bold"><?= sanitize($item['name']) ?></div>
                                                            <?php if(!empty($item['description'])): ?>
                                                                <small class="text-muted"><?= substr(sanitize($item['description']), 0, 50) ?>...</small>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>$<?= number_format($item['price'], 2) ?></td>
                                                <td><?= $item['quantity'] ?></td>
                                                <td class="fw-bold text-success">$<?= number_format($item['price'] * $item['quantity'], 2) ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                    <tfoot>
                                        <tr class="table-light">
                                            <td colspan="3" class="fw-bold text-end">Total:</td>
                                            <td class="fw-bold text-success">$<?= number_format($order['total_amount'], 2) ?></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="text-center text-muted py-3">
                                <i class="fas fa-shopping-basket fa-2x mb-2"></i>
                                <p>No items found for this order</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <div class="btn-group">
                        <form method="POST" class="d-inline">
                            <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                            <input type="hidden" name="status" value="preparing">
                            <button type="submit" name="update_order_status" class="btn btn-warning">
                                <i class="fas fa-utensils me-1"></i>Mark Preparing
                            </button>
                        </form>
                        <form method="POST" class="d-inline">
                            <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                            <input type="hidden" name="status" value="delivered">
                            <button type="submit" name="update_order_status" class="btn btn-success">
                                <i class="fas fa-check me-1"></i>Mark Delivered
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>

    <!-- Success/Error Messages -->
    <?php if (isset($_SESSION['success'])): ?>
        <div class="toast-container position-fixed top-0 end-0 p-3">
            <div class="toast align-items-center text-white bg-success border-0" role="alert">
                <div class="d-flex">
                    <div class="toast-body">
                        <i class="fas fa-check-circle me-2"></i>
                        <?= $_SESSION['success'] ?>
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="toast-container position-fixed top-0 end-0 p-3">
            <div class="toast align-items-center text-white bg-danger border-0" role="alert">
                <div class="d-flex">
                    <div class="toast-body">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <?= $_SESSION['error'] ?>
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Initialize Bootstrap toasts
        document.addEventListener('DOMContentLoaded', function() {
            var toastElList = [].slice.call(document.querySelectorAll('.toast'))
            var toastList = toastElList.map(function(toastEl) {
                return new bootstrap.Toast(toastEl, {autohide: true, delay: 5000})
            })
            toastList.forEach(toast => toast.show())

            // Initialize all modals
            var modalElList = [].slice.call(document.querySelectorAll('.modal'))
            var modalList = modalElList.map(function(modalEl) {
                return new bootstrap.Modal(modalEl)
            })
        });

        // Image preview for product form
        document.getElementById('product-image').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    // You can add image preview here if needed
                    console.log('Image selected:', file.name);
                }
                reader.readAsDataURL(file);
            }
        });

        // Auto-refresh page every 30 seconds to get updated orders
        setInterval(function() {
            // You can add a more sophisticated refresh logic here
            // For now, we'll just reload the page
            // window.location.reload();
        }, 30000);
    </script>
</body>
</html>