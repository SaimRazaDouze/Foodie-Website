<?php
session_start();
require "../includes/db.inc.php";
require "../includes/functions.php";

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $password = sanitize($_POST['password']);

    // Check for empty fields
    if (empty($name) || empty($email) || empty($password)) {
        $_SESSION['signup_error'] = "All fields are required";
        redirect("../frontend/signIn.php");
    }

    // Check if email already exists
    $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $check->execute([$email]);

    if ($check->rowCount() > 0) {
        $_SESSION["signup_error"] = "Email already exists";
        redirect("../frontend/signIn.php");
    }

    // Hash the password
    $hashed = password_hash($password, PASSWORD_BCRYPT);

    // Insert user with hashed password
    $query = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?,?,?)");
    $query->execute([$name, $email, $hashed]);

    $_SESSION['signup_success'] = "Signed up successfully! Please login.";
    redirect("../frontend/signIn.php");
}
