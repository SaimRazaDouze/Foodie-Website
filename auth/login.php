<?php
session_start();
require "../includes/db.inc.php";
require "../includes/functions.php";

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $email = sanitize($_POST['email']);
    $password = sanitize($_POST['password']); // ✅ Fixed

    // Check for empty fields
    if (empty($email) || empty($password)) {
        $_SESSION['login_error'] = "Kindly fill all the fields";
        redirect("../frontend/signIn.php");
    }

    // Fetch user
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);

    if ($stmt->rowCount() === 0) {
        $_SESSION['login_error'] = "Invalid email or password";
        redirect("../frontend/signIn.php");
    }

    $user = $stmt->fetch();

    if (!password_verify($password, $user["password"])) {
        $_SESSION['login_error'] = "Incorrect password";
        redirect("../frontend/signIn.php");
    }

    // Set session
    $_SESSION['user_id'] = $user["id"];
    $_SESSION['name'] = $user['name'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['role'] = $user['role'];

    // Redirect based on role
    if ($user['role'] === 'admin') {
        redirect("../admin/dashboard.php");
    } elseif ($user['role'] === 'user') {
        redirect("../frontend/dashboard.php");
    }
}
