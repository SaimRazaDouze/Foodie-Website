<?php
session_start();
require '../includes/db.inc.php';
require '../includes/functions.php';

$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);

    // Validation
    if (empty($name) || empty($email) || empty($message)) {
        $error_message = "All fields are required!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Please enter a valid email address!";
    } else {
        try {
            // Prepare SQL statement for 3 columns
            $sql = "INSERT INTO contact_messages (name, email, message, created_at) VALUES (?, ?, ?, NOW())";
            $stmt = $pdo->prepare($sql);

            // Execute the statement
            if ($stmt->execute([$name, $email, $message])) {
                $success_message = "Thank you for your message! We'll get back to you soon.";
            } else {
                $error_message = "Sorry, there was an error sending your message. Please try again.";
            }
        } catch (PDOException $e) {
            $error_message = "Database error: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <script defer src="main.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>Contact Us</title>
    <style>
        :root {
            --lead: #212121;
            /* Main text color */
            --gold-finger: #F2BD12;
            /* Accent color */
            --eye-ball: #FFFDF7;
            /* Background / light areas */
            --hint-yellow: #FCF1CC;
            /* Highlights / hover */
            --pure-white: #FFF;
            /* White color */
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: var(--eye-ball);
            color: var(--lead);
        }

        /* Header Section */
        .contact-header {
            background: linear-gradient(135deg, var(--gold-finger), var(--lead));
            color: var(--pure-white);
            text-align: center;
            padding: 80px 20px 50px;
            border-bottom-left-radius: 50% 10%;
            border-bottom-right-radius: 50% 10%;
        }

        .contact-header h1 {
            font-size: 3rem;
            margin-bottom: 15px;
        }

        .contact-header p {
            font-size: 1.2rem;
            max-width: 700px;
            margin: 0 auto;
            opacity: 0.9;
        }

        p {
            color: black !important;
        }

        h1 {
            color: black !important;
        }

        /* Main Container */
        .contact-container {
            max-width: 1200px;
            margin: -50px auto 50px;
            padding: 20px;
            display: flex;
            flex-wrap: wrap;
            gap: 40px;
        }

        /* Contact Form */
        .contact-form {
            flex: 1 1 500px;
            background: var(--pure-white);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .contact-form:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .contact-form h2 {
            margin-bottom: 25px;
            color: var(--lead);
            font-size: 2rem;
        }

        .contact-form form {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .contact-form input,
        .contact-form textarea {
            padding: 15px 20px;
            border: 1px solid #ddd;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .contact-form input:focus,
        .contact-form textarea:focus {
            border-color: var(--gold-finger);
            box-shadow: 0 4px 15px rgba(242, 189, 18, 0.3);
            outline: none;
        }

        .contact-form textarea {
            resize: vertical;
            min-height: 160px;
        }

        .contact-form button {
            background-color: var(--gold-finger);
            color: var(--pure-white);
            padding: 15px;
            font-size: 1.1rem;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            transition: 0.3s;
        }

        .contact-form button:hover {
            background-color: var(--lead);
            transform: scale(1.05);
        }

        /* Contact Info */
        .contact-info {
            flex: 1 1 400px;
            display: flex;
            flex-direction: column;
            gap: 25px;
        }

        .info-item {
            display: flex;
            align-items: center;
            background: var(--pure-white);
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease;
            cursor: pointer;
        }

        .info-item:hover {
            transform: translateY(-5px);
        }

        .info-item i {
            font-size: 1.8rem;
            color: var(--gold-finger);
            margin-right: 15px;
        }

        .info-item div {
            font-size: 1.1rem;
            color: var(--lead);
        }

        /* Map Styling */
        .map {
            margin-top: 30px;
            width: 100%;
            height: 250px;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
        }

        /* Floating Contact Button */
        .floating-contact {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background-color: var(--gold-finger);
            color: var(--pure-white);
            padding: 18px 25px;
            border-radius: 50px;
            font-weight: bold;
            font-size: 1rem;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            cursor: pointer;
            transition: all 0.3s ease;
            z-index: 999;
        }

        .floating-contact:hover {
            background-color: var(--lead);
            transform: scale(1.1);
        }

        /* Responsive */
        @media(max-width: 992px) {
            .contact-container {
                flex-direction: column;
                margin-top: -30px;
            }
        }
    </style>
</head>

<body>


    <?php include 'navbar.php'; ?>


    <!-- Header -->
    <div class="contact-header">
        <h1>Contact Us</h1>
        <p>We’d love to hear from you! Reach out for reservations, inquiries, or feedback, and our team will get back to
            you promptly.</p>
    </div>

    <!-- Main Contact Section -->
    <div class="contact-container">
        <!-- Form -->
        <div class="contact-form">
            <h2>Send a Message</h2>
        <form method="POST" action="">
    <?php if(!empty($success_message)): ?>
        <div class="alert alert-success"><?php echo $success_message; ?></div>
    <?php endif; ?>
    
    <?php if(!empty($error_message)): ?>
        <div class="alert alert-error"><?php echo $error_message; ?></div>
    <?php endif; ?>
    
    <input type="text" name="name" placeholder="Your Name" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>" required>
    <input type="email" name="email" placeholder="Your Email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
    <textarea placeholder="Your Message" name="message" required><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
    <button type="submit">Send Message</button>
</form>
        </div>

        <!-- Info -->
        <div class="contact-info">
            <div class="info-item">
                <i class="fas fa-phone"></i>
                <div>+92 300 1234567</div>
            </div>
            <div class="info-item">
                <i class="fas fa-envelope"></i>
                <div>info@restaurant.com</div>
            </div>
            <div class="info-item">
                <i class="fas fa-map-marker-alt"></i>
                <div>123 Main Street, Lahore, Pakistan</div>
            </div>

            <!-- Map -->
            <div class="map">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d7239.429427479327!2d67.0110523419169!3d24.87359146168245!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3eb33e3947c225ab%3A0xd91668d995e2db14!2sGarden%20West%20Karachi%2C%20Pakistan!5e0!3m2!1sen!2s!4v1762774626753!5m2!1sen!2s"
                    width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy">
                </iframe>
            </div>
        </div>
    </div>

    <!-- Floating Button -->
    <div class="floating-contact">Contact Us</div>

    <footer>
        <div class="footer-container">
            <div class="flex wrapper gap-4">

                <div class="footer-wrapper">
                    <a href="#" class="logo">Foodie.</a>
                    <p class="mt-one-half">
                        We will fill your tummy with delicious <br>
                        food with fast delivery.
                    </p>
                    <div class="flex gap-2 mt-one-half">
                        <a href="#" class="social-icon">
                            <i class="fa-brands fa-x-twitter"></i>
                        </a>
                        <a href="#" class="social-icon">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                        <a href="#" class="social-icon">
                            <i class="fa-brands fa-facebook-f"></i>
                        </a>
                        <a href="#" class="social-icon">
                            <i class="fa-brands fa-google-plus-g"></i>
                        </a>
                    </div>
                </div>

                <ul class="footer-wrapper">
                    <li>
                        <h4>Our Menu</h4>
                    </li>
                    <li class="mt-one-half">
                        <a href="#" class="footer-link">Special</a>
                    </li>
                    <li class="mt-one-half">
                        <a href="#" class="footer-link">Popular</a>
                    </li>
                    <li class="mt-one-half">
                        <a href="#" class="footer-link">Category</a>
                    </li>
                </ul>


                <ul class="footer-wrapper">
                    <li>
                        <h4>Company</h4>
                    </li>
                    <li class="mt-one-half">
                        <a href="#" class="footer-link">Why Foodie</a>
                    </li>
                    <li class="mt-one-half">
                        <a href="#" class="footer-link">Partner with us</a>
                    </li>
                    <li class="mt-one-half">
                        <a href="#" class="footer-link">About us</a>
                    </li>
                    <li class="mt-one-half">
                        <a href="#" class="footer-link">FAQ's</a>
                    </li>
                </ul>


                <ul class="footer-wrapper">
                    <li>
                        <h4>Support</h4>
                    </li>
                    <li class="mt-one-half">
                        <a href="#" class="footer-link">Account</a>
                    </li>
                    <li class="mt-one-half">
                        <a href="#" class="footer-link">Support Center</a>
                    </li>
                    <li class="mt-one-half">
                        <a href="#" class="footer-link">Feedback</a>
                    </li>
                    <li class="mt-one-half">
                        <a href="#" class="footer-link">Contacts</a>
                    </li>
                </ul>

            </div>
        </div>
    </footer>


</body>

</html>