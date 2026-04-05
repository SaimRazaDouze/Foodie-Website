<?php
session_start();

// Determine which form should be active
$loginActive = true;
if (isset($_SESSION['signup_error']) || isset($_SESSION['signup_success'])) {
    $loginActive = false;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Premium Login & Signup</title>
<link rel="stylesheet" href="signIn.css">
</head>
<body>

<div class="container">
    <div class="left-panel">
        <h1>Welcome to Foodie</h1>
        <p>Discover a premium experience — sign in or create an account to unlock exclusive benefits.</p>
    </div>

    <div class="right-panel">
        <!-- Login Form -->
        <form id="login-form" class="<?= $loginActive ? 'active' : '' ?>" action="../auth/login.php" method="POST">
            <h2>Sign In</h2>

            <?php
            if (isset($_SESSION["login_error"])) {
                echo "<p style='color:red;text-align:center;margin-bottom:10px;'>" . $_SESSION['login_error'] . "</p>";
                unset($_SESSION["login_error"]);
            }
            if (isset($_SESSION["login_success"])) {
                echo "<p style='color:lightgreen;text-align:center;margin-bottom:10px;'>" . $_SESSION['login_success'] . "</p>";
                unset($_SESSION["login_success"]);
            }
            ?>

            <div class="input-field">
                <input type="email" name="email" required>
                <label>Email</label>
            </div>
            <div class="input-field">
                <input type="password" name="password" required>
                <label>Password</label>
            </div>
            <button type="submit" class="btn">Login</button>
            <p class="switch-link" id="toSignup">Don’t have an account? Sign Up</p>
        </form>

        <!-- Signup Form -->
        <form id="signup-form" class="<?= !$loginActive ? 'active' : '' ?>" action="../auth/signup.php" method="POST">
            <h2>Create Account</h2>

            <?php
            if (isset($_SESSION["signup_error"])) {
                echo "<p style='color:red;text-align:center;margin-bottom:10px;'>" . $_SESSION['signup_error'] . "</p>";
                unset($_SESSION["signup_error"]);
            }
            if (isset($_SESSION["signup_success"])) {
                echo "<p style='color:lightgreen;text-align:center;margin-bottom:10px;'>" . $_SESSION['signup_success'] . "</p>";
                unset($_SESSION["signup_success"]);
            }
            ?>

            <div class="input-field">
                <input type="text" name="name" required>
                <label>Full Name</label>
            </div>
            <div class="input-field">
                <input type="email" name="email" required>
                <label>Email</label>
            </div>
            <div class="input-field">
                <input type="password" name="password" required>
                <label>Password</label>
            </div>
            <button type="submit" class="btn">Sign Up</button>
            <p class="switch-link" id="toLogin">Already have an account? Login</p>
        </form>
    </div>
</div>

<script>
const loginForm = document.getElementById('login-form');
const signupForm = document.getElementById('signup-form');
const toSignup = document.getElementById('toSignup');
const toLogin = document.getElementById('toLogin');

toSignup.addEventListener('click', () => {
    loginForm.classList.remove('active');
    signupForm.classList.add('active');
});

toLogin.addEventListener('click', () => {
    signupForm.classList.remove('active');
    loginForm.classList.add('active');
});
</script>

</body>
</html>
