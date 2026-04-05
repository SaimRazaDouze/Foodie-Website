<?php
session_start();
// session_abort();
session_destroy();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Foodie - Logged Out</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* Matching gold theme colors */
        :root {
            --gold: #F2BD12;
            --light-gold: #FCF1CC;
            --dark: #2D2D2D;
            --soft-bg: #fafafa;
        }

        body {
            background-color: #f8f9fa;
            font-family: "Poppins", sans-serif;
        }

        .logout-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .logout-card {
            background: white;
            border-radius: 15px;
            padding: 40px;
            width: 100%;
            max-width: 480px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            border: 1px solid #eee;
            text-align: center;
            animation: fadeIn 0.5s ease;
        }

        .logout-icon {
            width: 85px;
            height: 85px;
            border-radius: 50%;
            background: var(--light-gold);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px auto;
            box-shadow: inset 0 0 10px rgba(0,0,0,0.05);
        }

        .logout-icon i {
            color: var(--gold);
            font-size: 40px;
        }

        h2 {
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 10px;
        }

        p {
            color: #777;
            font-size: 15px;
        }

        .btn-gold {
            background: var(--gold);
            color: black;
            font-weight: 600;
            padding: 12px 18px;
            border-radius: 10px;
            border: none;
            width: 100%;
            transition: 0.3s ease;
        }

        .btn-gold:hover {
            background: #e0ab0f;
        }

        .footer-text {
            margin-top: 25px;
            color: #999;
            font-size: 14px;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

    <div class="logout-wrapper">
        <div class="logout-card">

            <div class="logout-icon">
                <i class="fas fa-door-open"></i>
            </div>

            <h2>You Have Logged Out</h2>
            <p>Thank you for visiting Foodie. We hope to see you again soon!</p>

            <a href="./signIn.php" class="btn btn-gold mt-4">
                <i class="fas fa-sign-in-alt me-2"></i>Login Again
            </a>

            <p class="footer-text">
                <a href="../frontend/index.php" class="text-decoration-none" style="color: var(--gold); font-weight: 600;">
                    <i class="fas fa-arrow-left me-1"></i>Return to Home
                </a>
            </p>
        </div>
    </div>

</body>
</html>
