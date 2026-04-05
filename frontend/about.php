<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | Foodie</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css" />

    <link rel="stylesheet" href="style.css">
    <script defer src="main.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        :root {
            --lead: #212121;
            --gold-finger: #F2BD12;
            --eye-ball: #FFFDF7;
            --hint-yellow: #FCF1CC;
            --pure-white: #FFF;
            --gradient-gold: linear-gradient(135deg, #F2BD12, #FFC85C);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            color: var(--lead);
            background-color: var(--pure-white);
            line-height: 1.6;
        }

        /* Container */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }

        /* Hero Section */
        .hero {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 90vh;
            background: url('https://images.unsplash.com/photo-1600891964599-f61ba0e24092?crop=entropy&cs=tinysrgb&fit=max&w=1600&q=80') center/cover no-repeat;
            overflow: hidden;
        }

        .hero-overlay {
            position: absolute;
            inset: 0;
            background: rgba(33, 33, 33, 0.5);
            /* dark overlay */
            z-index: 1;
        }

        .hero-content {
            position: relative;
            text-align: center;
            color: #FFF;
            max-width: 900px;
            z-index: 2;
            padding: 0 1rem;
            animation: fadeIn 1.5s ease-out forwards;
        }

        .hero-content h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
            font-weight: 700;
            background: linear-gradient(135deg, #F2BD12, #FFC85C);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-content h1 span {
            display: block;
            font-size: 3.5rem;
            margin-top: 0.5rem;
        }

        .subtitle {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            animation: slideUp 2s ease forwards;
        }

        .hero-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        .primary-btn {
            background-color: #F2BD12;
            color: #FFF;
            border: none;
            padding: 1rem 2rem;
            border-radius: 50px;
            font-size: 1rem;
            cursor: pointer;
            transition: 0.3s ease;
        }

        .primary-btn:hover {
            background-color: #FFC85C;
            color: #212121;
        }

        .secondary-btn {
            background-color: rgba(255, 255, 255, 0.2);
            color: #FFF;
            border: 2px solid #FFF;
            padding: 1rem 2rem;
            border-radius: 50px;
            font-size: 1rem;
            cursor: pointer;
            transition: 0.3s ease;
        }

        .secondary-btn:hover {
            background-color: #FFF;
            color: #212121;
        }

        @keyframes fadeIn {
            0% {
                opacity: 0;
                transform: translateY(20px);
            }

            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideUp {
            0% {
                opacity: 0;
                transform: translateY(30px);
            }

            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Features Section */
        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 4rem;
        }

        .feature-card {
            background-color: var(--eye-ball);
            padding: 2rem;
            border-radius: 1rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
        }

        .feature-card i {
            font-size: 2rem;
            color: var(--gold-finger);
            margin-bottom: 1rem;
        }

        .feature-card h3 {
            margin-bottom: 0.8rem;
            font-size: 1.3rem;
        }

        .feature-card p {
            font-size: 1rem;
        }

        /* Our Story Timeline */
        .timeline {
            position: relative;
            padding: 2rem 0;
            margin-bottom: 4rem;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 50%;
            top: 0;
            bottom: 0;
            width: 4px;
            background-color: var(--gold-finger);
            transform: translateX(-50%);
        }

        .timeline-item {
            position: relative;
            width: 50%;
            padding: 2rem 2rem;
        }

        .timeline-item.left {
            left: 0;
            text-align: right;
        }

        .timeline-item.right {
            left: 50%;
            text-align: left;
        }

        .timeline-item::before {
            content: '';
            position: absolute;
            top: 2rem;
            width: 20px;
            height: 20px;
            background-color: var(--gold-finger);
            border-radius: 50%;
            z-index: 1;
        }

        .timeline-item.left::before {
            right: -10px;
        }

        .timeline-item.right::before {
            left: -10px;
        }

        .timeline-item h3 {
            margin-bottom: 0.5rem;
            font-size: 1.3rem;
        }

        .timeline-item p {
            font-size: 1rem;
            background-color: var(--eye-ball);
            display: inline-block;
            padding: 1rem;
            border-radius: 0.8rem;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        }

        /* Team Section */
        .team {
            margin-bottom: 4rem;
        }

        .team h2 {
            text-align: center;
            color: var(--lead);
            font-size: 2rem;
            margin-bottom: 3rem;
        }

        .team-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 2rem;
        }

        .team-card {
            background-color: var(--eye-ball);
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
        }

        .team-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
        }

        .team-card img {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }

        .team-card h3 {
            margin: 1rem 0 0.5rem;
        }

        .team-card p {
            margin-bottom: 0.5rem;
            font-weight: 500;
        }

        .team-card .socials {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .team-card .socials a {
            color: var(--gold-finger);
            font-size: 1.2rem;
            transition: color 0.3s ease;
        }

        .team-card .socials a:hover {
            color: var(--lead);
        }

        /* CTA Section */
        .cta {
            background-color: var(--gold-finger);
            color: var(--pure-white);
            text-align: center;
            padding: 3rem 1rem;
            border-radius: 1rem;
            margin-bottom: 4rem;
        }

        .cta h2 {
            font-size: 2rem;
            margin-bottom: 1rem;
        }

        .cta p {
            font-size: 1.1rem;
            margin-bottom: 2rem;
        }

        .cta button {
            background-color: var(--pure-white);
            color: var(--gold-finger);
            padding: 0.8rem 2rem;
            border: none;
            border-radius: 50px;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .subtitle {
            color: var(--pure-white) !important;
        }

        .cta p {
            color: black !important;
        }

        .cta button:hover {
            background-color: var(--hint-yellow);
        }

        /* Responsive */
        @media (max-width: 991px) {
            .timeline-item {
                width: 100%;
                padding: 2rem 1rem;
                text-align: left;
                left: 0 !important;
            }

            .timeline-item.left,
            .timeline-item.right {
                left: 0 !important;
            }

            .timeline-item::before {
                left: -10px !important;
            }
        }

        @media (max-width: 768px) {
            .hero-content h1 {
                font-size: 2.2rem;
            }

            .hero-content h1 span {
                font-size: 2.5rem;
            }

            .subtitle {
                font-size: 1rem;
            }

            .hero-buttons {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>


<?php include 'navbar.php';?>


    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <h1>Delicious Meals <span>Delivered Fast</span></h1>
            <p class="subtitle">Experience fresh, hot meals from your favorite restaurants, straight to your doorstep.
            </p>
            <div class="hero-buttons">
                <button class="primary-btn">Order Now</button>
                <button class="secondary-btn">View Menu</button>
            </div>
        </div>
    </section>


    <!-- Features Section -->
    <section class="features container">
        <div class="feature-card">
            <i class="fas fa-seedling"></i>
            <h3>Fresh Ingredients</h3>
            <p>We use only the freshest ingredients for every meal.</p>
        </div>
        <div class="feature-card">
            <i class="fas fa-biking"></i>
            <h3>Fast Delivery</h3>
            <p>Get your food delivered hot and fresh in record time.</p>
        </div>
        <div class="feature-card">
            <i class="fas fa-utensils"></i>
            <h3>Variety of Dishes</h3>
            <p>Choose from a wide selection of cuisines and meals.</p>
        </div>
        <div class="feature-card">
            <i class="fas fa-headset"></i>
            <h3>24/7 Support</h3>
            <p>We are here to assist you anytime you need help.</p>
        </div>
    </section>

    <!-- Our Story Timeline -->
    <section class="timeline container">
        <div class="timeline-item left">
            <h3>2015 - Founded</h3>
            <p>Foodie was founded with the vision to bring fresh meals to every doorstep in the city.</p>
        </div>
        <div class="timeline-item right">
            <h3>2017 - Expanded</h3>
            <p>We expanded to multiple cities, serving thousands of happy customers every day.</p>
        </div>
        <div class="timeline-item left">
            <h3>2020 - App Launch</h3>
            <p>Our user-friendly app made ordering food faster and more convenient than ever.</p>
        </div>
        <div class="timeline-item right">
            <h3>2024 - Today</h3>
            <p>We continue to innovate, bringing the best meals to our growing community.</p>
        </div>
    </section>

    <!-- Team Section -->
    <section class="team container">
        <h2>Meet Our Team</h2>
        <div class="team-cards">
            <div class="team-card">
                <img src="https://images.unsplash.com/photo-1529626455594-4ff0802cfb7e?crop=entropy&cs=tinysrgb&fit=max&w=400&q=80"
                    alt="John Doe">
                <h3>John Doe</h3>
                <p>Founder & CEO</p>
                <div class="socials">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
            <div class="team-card">
                <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?crop=entropy&cs=tinysrgb&fit=max&w=400&q=80"
                    alt="Jane Smith">
                <h3>Jane Smith</h3>
                <p>Head Chef</p>
                <div class="socials">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
            <div class="team-card">
                <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?crop=entropy&cs=tinysrgb&fit=max&w=400&q=80"
                    alt="Emily Johnson">
                <h3>Emily Johnson</h3>
                <p>Delivery Manager</p>
                <div class="socials">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta container">
        <h2>Ready to Taste the Best?</h2>
        <p>Order now and enjoy a delicious meal delivered straight to your door!</p>
        <button>Order Now</button>
    </section>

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