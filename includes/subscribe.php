<?php
require 'db.inc.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
    
    if ($email) {
        try {
            // Check if email already exists
            $stmt = $pdo->prepare("SELECT id FROM subscribers WHERE email = ?");
            $stmt->execute([$email]);
            
            if ($stmt->rowCount() === 0) {
                // Insert new subscriber
                $stmt = $pdo->prepare("INSERT INTO subscribers (email) VALUES (?)");
                $stmt->execute([$email]);
                
                $_SESSION['success_message'] = "Thank you for subscribing to our newsletter!";
            } else {
                $_SESSION['info'] = "You're already subscribed to our newsletter!";
            }
        } catch (PDOException $e) {
            $_SESSION['error_message'] = "Something went wrong. Please try again.";
        }
    } else {
        $_SESSION['error_message'] = "Please enter a valid email address.";
    }
}

header("Location: ../frontend/index.php");
exit();
?>