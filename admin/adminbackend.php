<?php
session_start();
require '../includes/db.inc.php';
require '../includes/functions.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    redirect('../frontend/signIn.php');
}
$imagesDir = '../images/';
if (!is_dir($imagesDir)) {
    mkdir($imagesDir, 0755, true);
}
// Handle Add Product Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $category_id = $_POST['category_id'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $status = $_POST['status'];
    
    $image = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../images/';
        
        // Generate safe filename
        $imageName = time() . '_' . preg_replace('/[^a-zA-Z0-9\._-]/', '', $_FILES['image']['name']);
        $targetPath = $uploadDir . $imageName;
        
        // Check if file is an actual image
        $check = getimagesize($_FILES['image']['tmp_name']);
        if ($check !== false) {
            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                $image = $imageName;
            } else {
                $_SESSION['error'] = "Failed to upload image!";
            }
        } else {
            $_SESSION['error'] = "File is not a valid image!";
        }
    }
    
    $stmt = $pdo->prepare("INSERT INTO products (category_id, name, description, price, image, status) VALUES (?, ?, ?, ?, ?, ?)");
    if ($stmt->execute([$category_id, $name, $description, $price, $image, $status])) {
        $_SESSION['success'] = "Product added successfully!";
        header("Location: ".$_SERVER['PHP_SELF']);
        exit();
    } else {
        $_SESSION['error'] = "Failed to add product!";
    }
}

// Handle Order Status Update
if (isset($_POST['update_order_status'])) {
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];
    
    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    if ($stmt->execute([$status, $order_id])) {
        $_SESSION['success'] = "Order status updated successfully!";
        header("Location: ".$_SERVER['PHP_SELF']);
        exit();
    } else {
        $_SESSION['error'] = "Failed to update order status!";
    }
}

// Handle Product Deletion
if (isset($_GET['delete_product'])) {
    $product_id = $_GET['product_id'];
    
    // Get product image to delete it from server
    $stmt = $pdo->prepare("SELECT image FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch();
    
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    if ($stmt->execute([$product_id])) {
        // Delete product image from server
        if ($product['image'] && file_exists('../images/' . $product['image'])) {
            unlink('../images/' . $product['image']);
        }
        $_SESSION['success'] = "Product deleted successfully!";
        header("Location: ".$_SERVER['PHP_SELF']);
        exit();
    } else {
        $_SESSION['error'] = "Failed to delete product!";
    }
}

// Fetch Dashboard Statistics
$stmt = $pdo->query("SELECT COUNT(*) AS today_orders FROM orders WHERE DATE(created_at) = CURDATE()");
$todayOrders = $stmt->fetch()['today_orders'];

$stmt = $pdo->query("SELECT SUM(total_amount) AS today_revenue FROM orders WHERE DATE(created_at) = CURDATE()");
$todayRevenue = $stmt->fetch()['today_revenue'] ?? 0;

$stmt = $pdo->query("SELECT COUNT(*) AS pending_orders FROM orders WHERE status = 'pending'");
$pendingOrders = $stmt->fetch()['pending_orders'];

$stmt = $pdo->query("SELECT COUNT(*) AS new_customers FROM users WHERE DATE(created_at) = CURDATE()");
$newCustomers = $stmt->fetch()['new_customers'];

$user_name = $_SESSION['name'];
$user_role = $_SESSION['role'];

// Fetch Categories for dropdown
$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();

// Fetch Products
$products = $pdo->query("
    SELECT p.*, c.name AS category_name 
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id
    ORDER BY p.created_at DESC
")->fetchAll();

// Fetch Orders
$orders = $pdo->query("
    SELECT o.*, u.name AS customer_name 
    FROM orders o 
    JOIN users u ON o.user_id = u.id
    ORDER BY o.created_at DESC
    LIMIT 10
")->fetchAll();

?>