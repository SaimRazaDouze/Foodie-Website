<?php
session_start();

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Our Services | Foodie</title>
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
    --section-padding: 80px;
    --border-radius: 12px;
    --transition-speed: 0.3s;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

body {
    color: var(--lead);
    background-color: var(--eye-ball);
    scroll-behavior: smooth;
}

.mobile-menu {
        display: flex;
        flex-direction: column;
        justify-content: center;
        /* align-items: center; */
        gap: 2rem;
        position: absolute;
        top: 20%;
        left: -100%;
        transform: translateX(0%) !important;
        width: 20rem;
        padding: 2rem;
        background: var(--pure-white);
        border: .1rem solid var(--gold-finger);
        border-radius: 2rem;
        box-shadow: rgba(0, 0, 0, 0.05) 8px 8px 8px, rgba(0, 0, 0, 0.05) 8px 8px 8px inset;
        transition: all .5s 
ease-in-out;
    }

/* Hero Section */
.hero {
    background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('https://images.unsplash.com/photo-1600891964599-f61ba0e24092?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=MnwxMTI3OTl8MHwxfHNlYXJjaHwxfHxmb29kfGVufDB8fHx8MTY5OTQ5MzQxOQ&ixlib=rb-4.0.3&q=80&w=1080') center/cover no-repeat;
    padding: 120px 40px 100px;
    text-align: center;
    color: var(--pure-white);
    position: relative;
    border-radius: var(--border-radius);
}

.hero h1 {
    font-size: 3rem;
    margin-bottom: 20px;
}

.hero p {
    font-size: 1.2rem;
    margin-bottom: 30px;
}

.hero a {
    text-decoration: none;
    background-color: var(--gold-finger);
    color: var(--lead);
    padding: 15px 35px;
    border-radius: 50px;
    font-weight: bold;
    margin: 0 10px;
    transition: background-color var(--transition-speed);
}

.hero a:hover {
    background-color: #f9c637;
}

/* Scroll down indicator */
.scroll-down {
    position: absolute;
    bottom: 20px;
    left: 50%;
    transform: translateX(-50%);
    font-size: 1.5rem;
    animation: bounce 2s infinite;
}

@keyframes bounce {
    0%, 20%, 50%, 80%, 100% { transform: translate(-50%,0); }
    40% { transform: translate(-50%,10px); }
    60% { transform: translate(-50%,5px); }
}

/* Services Section */
.services {
    padding: var(--section-padding) 40px;
    text-align: center;
    background-color: var(--eye-ball);
    border-radius: var(--border-radius);
    margin: 40px 20px;
}

.services h2 {
    font-size: 2.5rem;
    margin-bottom: 40px;
    color: var(--lead);
}

.services-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 30px;
}

.service-card {
    background: linear-gradient(145deg, var(--pure-white), #f9f9f9);
    border-radius: var(--border-radius);
    padding: 30px 20px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    transition: transform var(--transition-speed), box-shadow var(--transition-speed);
}

.service-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

.service-card img {
    width: 80px;
    margin-bottom: 20px;
}

.service-card h3 {
    font-size: 1.5rem;
    margin-bottom: 10px;
    color: var(--lead);
}

.service-card p {
    font-size: 1rem;
    color: #555;
}

/* Process Section */
.process {
    padding: var(--section-padding) 40px;
    text-align: center;
    border-radius: var(--border-radius);
    margin: 40px 20px;
}

.process h2 {
    font-size: 2.5rem;
    margin-bottom: 40px;
}

.process-steps {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px,1fr));
    gap: 30px;
}

.step-card {
    background-color: var(--pure-white);
    border-radius: var(--border-radius);
    padding: 30px 20px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    transition: transform var(--transition-speed);
}

.step-card:hover {
    transform: translateY(-5px);
}

.step-card h3 {
    font-size: 1.3rem;
    margin-bottom: 15px;
    color: var(--lead);
}

.step-card p {
    font-size: 1rem;
    color: #555;
}
.cta p {
    color: black !important;
}
/* Testimonials Section */
.testimonials {
    padding: var(--section-padding) 40px;
    background-color: var(--hint-yellow);
    text-align: center;
    border-radius: var(--border-radius);
    margin: 40px 20px;
}

.testimonials h2 {
    font-size: 2.5rem;
    margin-bottom: 40px;
}

.testimonial-card {
    background-color: var(--pure-white);
    padding: 20px;
    margin: 10px;
    border-radius: var(--border-radius);
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.hero h1 {
    color: var(--pure-white) !important;
}
.hero p {
    color: var(--pure-white) !important;
}

.testimonial-card p {
    font-size: 1rem;
    font-style: italic;
    margin-bottom: 10px;
}

.testimonial-card h4 {
    font-size: 1.1rem;
    color: var(--lead);
}

/* CTA Section */
.cta {
    background-color: var(--gold-finger);
    color: var(--lead);
    text-align: center;
    padding: 60px 20px;
    border-radius: var(--border-radius);
    margin: 60px 20px;
}

.cta h2 {
    font-size: 2rem;
    margin-bottom: 20px;
}

.cta p {
    font-size: 1.1rem;
    margin-bottom: 30px;
}
.mobile-menu {
    display: none;
    flex-direction: column;
    gap: 1rem;
}

.mobile-menu.mobile-menu-active {
    display: flex;
}

.cta a {
    display: inline-block !important;
    background-color: var(--lead) !important;
    color: var(--pure-white) !important;
    padding: 15px 30px !important;
    border-radius: 50px !important;
    font-weight: bold !important;
    margin: 10px 5px !important;
    text-align: center !important;
    white-space: nowrap !important;
    transition: background-color var(--transition-speed) !important;
}

.cta a:hover {
    background-color: #000;
}

/* Responsive */
@media (max-width: 768px) {
    .hero h1 {
        font-size: 2.2rem;
    }
    .hero p {
        font-size: 1rem;
    }
    .cta {
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
    }
    
    .cta a {
        width: 80% !important;
        max-width: 300px !important;
        margin-bottom: 15px !important;
    }
}
</style>
</head>
<body>

 
<?php include 'navbar.php';?>


<section class="hero">
    <h1>Delicious Meals, Delivered Fast</h1>
    <p>Experience the best food delivery service with a variety of cuisines and lightning-fast delivery.</p>
    <div class="scroll-down">&#8595;</div>
</section>

<section class="services">
    <h2>Our Services</h2>
    <div class="services-grid">
        <div class="service-card">
            <img src="https://cdn-icons-png.flaticon.com/512/891/891462.png" alt="Fast Delivery">
            <h3>Fast Delivery</h3>
            <p>Get your favorite meals delivered quickly and fresh.</p>
        </div>
        <div class="service-card">
            <img src="https://cdn-icons-png.flaticon.com/512/2910/2910760.png" alt="Online Orders">
            <h3>Online Orders</h3>
            <p>Order your meals online easily with our user-friendly platform.</p>
        </div>
        <div class="service-card">
            <img src="https://cdn-icons-png.flaticon.com/512/3075/3075977.png" alt="Variety">
            <h3>Variety of Cuisines</h3>
            <p>Choose from a wide range of cuisines from around the world.</p>
        </div>
        <div class="service-card">
            <img src="https://cdn-icons-png.flaticon.com/512/3063/3063826.png" alt="Support">
            <h3>24/7 Support</h3>
            <p>Our support team is available anytime to help with your orders.</p>
        </div>
        <div class="service-card">
            <img src="https://cdn-icons-png.flaticon.com/512/2921/2921822.png" alt="Special Deals">
            <h3>Special Deals</h3>
            <p>Enjoy exciting offers and discounts on your favorite meals.</p>
        </div>
        <div class="service-card">
            <img src="https://cdn-icons-png.flaticon.com/512/892/892781.png" alt="Contactless Delivery">
            <h3>Contactless Delivery</h3>
            <p>Safe and hygienic delivery right at your doorstep.</p>
        </div>
    </div>
</section>

<section class="process">
    <h2>How It Works</h2>
    <div class="process-steps">
        <div class="step-card">
            <h3>Step 1: Browse Menu</h3>
            <p>Explore a wide range of dishes available for delivery.</p>
        </div>
        <div class="step-card">
            <h3>Step 2: Place Order</h3>
            <p>Add your favorite meals to the cart and checkout.</p>
        </div>
        <div class="step-card">
            <h3>Step 3: Fast Delivery</h3>
            <p>Our team delivers your meals fresh and on time.</p>
        </div>
    </div>
</section>

<section class="cta">
    <h2>Ready to Order?</h2>
    <p>Join thousands of happy customers and enjoy fresh meals at your doorstep.</p>
    <a href="#">Order Now</a>
    <a href="#">View Menu</a>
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
