<?php
session_start();
// Only allow admins
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: Login.php");
    exit;
}
// Use admin's uploaded profile photo or fallback to default
$profile_photo = (isset($_SESSION['profile_photo']) && !empty($_SESSION['profile_photo']))
    ? "../" . $_SESSION['profile_photo']
    : "../assets/images/car-4.jpg";

// Fetch all cars from the database
require_once '../config/db.php';
$cars = [];
$sql = "SELECT * FROM cars ORDER BY created_at DESC";
$result = $conn->query($sql);
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $cars[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="shortcut icon" href="./assets/logo.svg" type="image/svg+xml">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600&family=Open+Sans&display=swap"
          rel="stylesheet">
</head>

<body>

<!--- #HEADER-->
<header class="header" data-header>
    <div class="container">

        <div class="overlay" data-overlay></div>

        <a href="#" class="logo">
            <img src="../assets/images/logo.svg" alt="Ridex logo">
        </a>

        <nav class="navbar" data-navbar>
            <ul class="navbar-list">

                <li>
                    <a href="AdminPage.php" class="navbar-link active-link" data-nav-link>Home</a>
                </li>

                <li>
                    <a href="AdminBookings.php" class="navbar-link" data-nav-link>Bookings</a>
                </li>

                <li>
                    <a href="AdminAddCar.php" class="navbar-link " data-nav-link>Add Car</a>
                </li>

                <li>
                    <a href="ManageUsers.php" class="navbar-link" data-nav-link>Users</a>
                </li>

                <li>
                    <a href="ManageUsers.php" class="navbar-link" data-nav-link>Manage Cars</a>
                </li>
            </ul>
        </nav>

        <div class="header-actions">

            <div class="header-contact">
                <a href="tel:88002345678" class="contact-link">+233 (0) 543877778</a>
                <span class="contact-time">Mon - Sat: 9:00 am - 6:00 pm</span>
            </div>

            <!-- Profile Dropdown Start -->
            <div class="header-profile-dropdown" id="headerProfileDropdown">
                <img src="<?php echo htmlspecialchars($profile_photo); ?>" alt="Profile" class="header-profile-avatar" id="profileAvatarNav">
                <span class="header-profile-arrow"><i class="fas fa-caret-down"></i></span>
                <div class="header-dropdown-menu" id="headerDropdownMenu">
                    <a href="AdminProfile.php"><i class="fas fa-user"></i> Profile</a>
                    <a href="../public/Login.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </div>
            </div>
            <!-- Profile Dropdown End -->

            <button class="nav-toggle-btn" data-nav-toggle-btn aria-label="Toggle Menu">
                <span class="one"></span>
                <span class="two"></span>
                <span class="three"></span>
            </button>
        </div>
    </div>
</header>
<!-- The rest of your HTML is unchanged -->
<main>
    <article>

        <!---PAGE-->
        <section class="section hero" id="home">
            <div class="container">

                <div class="hero-content">
                    <h2 class="h1 hero-title">The easy way to takeover a lease</h2>
                    <p class="hero-text">
                        Live in Accra, Kasoa and Tema!
                    </p>
                </div>

                <div class="hero-banner">
                </div>

                <form action="" class="hero-form">
                    <div class="input-wrapper">
                        <label for="input-1" class="input-label">Car, model, or brand</label>
                        <input type="text" name="car-model" id="input-1" class="input-field"
                               placeholder="What car are you looking?">
                    </div>

                    <div class="input-wrapper">
                        <label for="input-2" class="input-label">Max. monthly payment</label>
                        <input type="text" name="monthly-pay" id="input-2" class="input-field" placeholder="Add an amount in $">
                    </div>

                    <div class="input-wrapper">
                        <label for="input-3" class="input-label">Make Year</label>
                        <input type="text" name="year" id="input-3" class="input-field" placeholder="Add a minimal make year">
                    </div>

                    <button type="submit" class="btn">Search</button>
                </form>
            </div>
        </section>

        <!--- #FEATURED CAR-->
        <section class="section featured-car" id="featured-car">
            <div class="container">

                <div class="title-wrapper">
                    <h2 class="h2 section-title">Available cars</h2>
                </div>

                <ul class="featured-car-list">

                    <!-- START: Dynamic Cars From Database -->
                    <?php foreach ($cars as $car): ?>
                        <li>
                            <div class="featured-car-card">
                                <figure class="card-banner">
                                    <img src="<?php echo '../' . htmlspecialchars($car['main_photo']); ?>"
                                         alt="<?php echo htmlspecialchars($car['car_name'] . ' ' . $car['year']); ?>"
                                         loading="lazy" width="440" height="300" class="w-100"
                                         style="object-fit: cover; aspect-ratio: 440/300;">
                                </figure>
                                <div class="card-content">
                                    <div class="card-title-wrapper">
                                        <h3 class="h3 card-title">
                                            <a href="#"><?php echo htmlspecialchars($car['car_name']); ?></a>
                                        </h3>
                                        <data class="year" value="<?php echo htmlspecialchars($car['year']); ?>">
                                            <?php echo htmlspecialchars($car['year']); ?>
                                        </data>
                                    </div>
                                    <ul class="card-list">
                                        <li class="card-list-item">
                                            <ion-icon name="people-outline"></ion-icon>
                                            <span class="card-item-text"><?php echo htmlspecialchars($car['num_people']); ?> People</span>
                                        </li>
                                        <li class="card-list-item">
                                            <ion-icon name="flash-outline"></ion-icon>
                                            <span class="card-item-text"><?php echo htmlspecialchars($car['fuel_type']); ?></span>
                                        </li>
                                        <li class="card-list-item">
                                            <ion-icon name="speedometer-outline"></ion-icon>
                                            <span class="card-item-text"><?php echo htmlspecialchars($car['car_mileage']); ?></span>
                                        </li>
                                        <li class="card-list-item">
                                            <ion-icon name="hardware-chip-outline"></ion-icon>
                                            <span class="card-item-text"><?php echo htmlspecialchars($car['transmission']); ?></span>
                                        </li>
                                    </ul>
                                    <div class="card-price-wrapper">
                                        <p class="card-price">
                                            <strong>GH₵ <?php echo htmlspecialchars($car['price_per_day']); ?></strong> / day
                                        </p>
                                        <button class="btn fav-btn" aria-label="Add to favourite list">
                                            <ion-icon name="heart-outline"></ion-icon>
                                        </button>
                                        <button class="btn" onclick="window.location.href='ManageCars.php?id=<?php echo $car['id']; ?>'">Edit / Delete</button>
                                    </div>
                                </div>
                            </div>
                        </li>
                    <?php endforeach; ?>
                    <!-- END: Dynamic Cars From Database -->

                </ul>

            </div>
        </section>


        <!--
          - #GET START
        -->

        <section class="section get-start">
            <div class="container">

                <h2 class="h2 section-title">Get started with 4 simple steps</h2>

                <ul class="get-start-list">

                    <li>
                        <div class="get-start-card">

                            <div class="card-icon icon-1">
                                <ion-icon name="person-add-outline"></ion-icon>
                            </div>

                            <h3 class="card-title">Create a profile</h3>

                            <p class="card-text">
                                If you are going to use a passage of Lorem Ipsum, you need to be sure.
                            </p>

                            <a href="#" class="card-link">Get started</a>

                        </div>
                    </li>

                    <li>
                        <div class="get-start-card">

                            <div class="card-icon icon-2">
                                <ion-icon name="car-outline"></ion-icon>
                            </div>

                            <h3 class="card-title">Tell us what car you want</h3>

                            <p class="card-text">
                                Various versions have evolved over the years, sometimes by accident, sometimes on purpose
                            </p>

                        </div>
                    </li>

                    <li>
                        <div class="get-start-card">

                            <div class="card-icon icon-3">
                                <ion-icon name="person-outline"></ion-icon>
                            </div>

                            <h3 class="card-title">Match with seller</h3>

                            <p class="card-text">
                                It to make a type specimen book. It has survived not only five centuries, but also the leap into
                                electronic
                            </p>

                        </div>
                    </li>

                    <li>
                        <div class="get-start-card">

                            <div class="card-icon icon-4">
                                <ion-icon name="card-outline"></ion-icon>
                            </div>

                            <h3 class="card-title">Make a deal</h3>

                            <p class="card-text">
                                There are many variations of passages of Lorem available, but the majority have suffered alteration
                            </p>

                        </div>
                    </li>

                </ul>

            </div>
        </section>

        <!--=============== BLOG ===============-->
        <section class="section blog" id="blog">
            <div class="container">

                <h2 class="h2 section-title">Our Blog</h2>

                <ul class="blog-list has-scrollbar">

                    <li>
                        <div class="blog-card">

                            <figure class="card-banner">

                                <a href="#">
                                    <img src="../assets/images/blog-1.jpg" alt="Opening of new offices of the company" loading="lazy"
                                         class="w-100">
                                </a>

                                <a href="#" class="btn card-badge">Company</a>

                            </figure>

                            <div class="card-content">

                                <h3 class="h3 card-title">
                                    <a href="#">Opening of new offices of the company</a>
                                </h3>

                                <div class="card-meta">

                                    <div class="publish-date">
                                        <ion-icon name="time-outline"></ion-icon>

                                        <time datetime="2022-01-14">January 14, 2022</time>
                                    </div>

                                    <div class="comments">
                                        <ion-icon name="chatbubble-ellipses-outline"></ion-icon>

                                        <data value="114">114</data>
                                    </div>

                                </div>

                            </div>

                        </div>
                    </li>

                    <li>
                        <div class="blog-card">

                            <figure class="card-banner">

                                <a href="#">
                                    <img src="../assets/images/blog-2.jpg" alt="What cars are most vulnerable" loading="lazy"
                                         class="w-100">
                                </a>

                                <a href="#" class="btn card-badge">Repair</a>

                            </figure>

                            <div class="card-content">

                                <h3 class="h3 card-title">
                                    <a href="#">What cars are most vulnerable</a>
                                </h3>

                                <div class="card-meta">

                                    <div class="publish-date">
                                        <ion-icon name="time-outline"></ion-icon>

                                        <time datetime="2022-01-14">January 14, 2022</time>
                                    </div>

                                    <div class="comments">
                                        <ion-icon name="chatbubble-ellipses-outline"></ion-icon>

                                        <data value="114">114</data>
                                    </div>

                                </div>

                            </div>

                        </div>
                    </li>

                    <li>
                        <div class="blog-card">

                            <figure class="card-banner">

                                <a href="#">
                                    <img src="../assets/images/blog-3.jpg" alt="Statistics showed which average age" loading="lazy"
                                         class="w-100">
                                </a>

                                <a href="#" class="btn card-badge">Cars</a>

                            </figure>

                            <div class="card-content">

                                <h3 class="h3 card-title">
                                    <a href="#">Statistics showed which average age</a>
                                </h3>

                                <div class="card-meta">

                                    <div class="publish-date">
                                        <ion-icon name="time-outline"></ion-icon>

                                        <time datetime="2022-01-14">January 14, 2022</time>
                                    </div>

                                    <div class="comments">
                                        <ion-icon name="chatbubble-ellipses-outline"></ion-icon>

                                        <data value="114">114</data>
                                    </div>

                                </div>

                            </div>

                        </div>
                    </li>

                    <li>
                        <div class="blog-card">

                            <figure class="card-banner">

                                <a href="#">
                                    <img src="../assets/images/blog-4.jpg" alt="What´s required when renting a car?" loading="lazy"
                                         class="w-100">
                                </a>

                                <a href="#" class="btn card-badge">Cars</a>

                            </figure>

                            <div class="card-content">

                                <h3 class="h3 card-title">
                                    <a href="#">What´s required when renting a car?</a>
                                </h3>

                                <div class="card-meta">

                                    <div class="publish-date">
                                        <ion-icon name="time-outline"></ion-icon>

                                        <time datetime="2022-01-14">January 14, 2022</time>
                                    </div>

                                    <div class="comments">
                                        <ion-icon name="chatbubble-ellipses-outline"></ion-icon>

                                        <data value="114">114</data>
                                    </div>

                                </div>

                            </div>

                        </div>
                    </li>

                    <li>
                        <div class="blog-card">

                            <figure class="card-banner">

                                <a href="#">
                                    <img src="../assets/images/blog-5.jpg" alt="New rules for handling our cars" loading="lazy"
                                         class="w-100">
                                </a>

                                <a href="#" class="btn card-badge">Company</a>

                            </figure>

                            <div class="card-content">

                                <h3 class="h3 card-title">
                                    <a href="#">New rules for handling our cars</a>
                                </h3>

                                <div class="card-meta">

                                    <div class="publish-date">
                                        <ion-icon name="time-outline"></ion-icon>

                                        <time datetime="2022-01-14">January 14, 2022</time>
                                    </div>

                                    <div class="comments">
                                        <ion-icon name="chatbubble-ellipses-outline"></ion-icon>

                                        <data value="114">114</data>
                                    </div>

                                </div>

                            </div>

                        </div>
                    </li>

                </ul>

            </div>
        </section>


        <!--=============== ABOUT US SECTION ===============-->
        <section class="section about-us" id="about-us">
            <div class="container">
                <h2 class="h2 section-title">About Us</h2>
                <p class="about-description">
                    Welcome to Ridex – your trusted platform for car leasing and rentals in Accra, Kasoa, and Tema.
                    We are dedicated to making mobility accessible for all by offering reliable, affordable, and flexible car solutions for individuals and businesses alike.
                    With a customer-centric approach and a passion for innovation, our team works tirelessly to ensure you get the best experience every time you choose Ridex.
                </p>
                <div class="about-content">
                    <div class="about-card">
                        <h3 class="about-title"><i class="fas fa-bullseye"></i> Our Mission</h3>
                        <p class="about-text">
                            To simplify car leasing and rentals, making mobility accessible, affordable, and stress-free for everyone in Accra, Kasoa, Tema, and beyond. We strive to connect people to the perfect vehicle for their needs in just a few easy steps, while providing the best customer experience and support in the industry.
                        </p>
                        <ul class="about-list">
                            <li>Deliver an easy and transparent booking process for all customers.</li>
                            <li>Offer a wide range of quality vehicles to suit every lifestyle and budget.</li>
                            <li>Support our users with responsive customer service and guidance at every step.</li>
                        </ul>
                    </div>
                    <div class="about-card">
                        <h3 class="about-title"><i class="fas fa-eye"></i> Our Vision</h3>
                        <p class="about-text">
                            To be the leading car leasing and rental platform in West Africa, recognized for innovation, transparency, and trust. We envision a future where anyone, anywhere, can drive the car they want, when they want it—quickly, flexibly, and confidently.
                        </p>
                        <ul class="about-list">
                            <li>Expand our platform to serve new cities and regions across Africa.</li>
                            <li>Continuously integrate new technologies for a seamless user experience.</li>
                            <li>Build long-lasting relationships based on integrity, reliability, and mutual respect.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>


        <!--=============== TERMS & CONDITIONS SECTION ===============-->

        <section class="section terms-section" id="terms">
            <div class="container">
                <h2 class="section-title terms-title">
                    <i class="fas fa-file-contract"></i> Terms & Conditions
                </h2>
                <div class="terms-cards-grid">
                    <div class="terms-card">
                        <div class="terms-card-icon tc-icon-1">
                            <i class="fas fa-id-card"></i>
                        </div>
                        <h3 class="terms-card-title">Eligibility</h3>
                        <p class="terms-card-text">
                            You must possess a valid driver’s license and meet our age requirements to rent or lease a vehicle.
                        </p>
                    </div>
                    <div class="terms-card">
                        <div class="terms-card-icon tc-icon-2">
                            <i class="fas fa-credit-card"></i>
                        </div>
                        <h3 class="terms-card-title">Booking & Payment</h3>
                        <p class="terms-card-text">
                            All bookings are subject to availability. Full payment or a deposit may be required to secure your reservation.
                        </p>
                    </div>
                    <div class="terms-card">
                        <div class="terms-card-icon tc-icon-3">
                            <i class="fas fa-car"></i>
                        </div>
                        <h3 class="terms-card-title">Vehicle Use</h3>
                        <p class="terms-card-text">
                            Our vehicles must be used responsibly and returned in the condition they were provided. Any damages may incur additional charges.
                        </p>
                    </div>
                    <div class="terms-card">
                        <div class="terms-card-icon tc-icon-4">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h3 class="terms-card-title">Insurance</h3>
                        <p class="terms-card-text">
                            Basic insurance is included, but clients are responsible for excess and any violations of traffic laws.
                        </p>
                    </div>
                    <div class="terms-card">
                        <div class="terms-card-icon tc-icon-5">
                            <i class="fas fa-calendar-times"></i>
                        </div>
                        <h3 class="terms-card-title">Cancellation & Refunds</h3>
                        <p class="terms-card-text">
                            Cancellations must be made at least 24 hours in advance for a full refund. Late cancellations may incur charges.
                        </p>
                    </div>
                    <div class="terms-card">
                        <div class="terms-card-icon tc-icon-6">
                            <i class="fas fa-user-secret"></i>
                        </div>
                        <h3 class="terms-card-title">Privacy</h3>
                        <p class="terms-card-text">
                            We respect your privacy and handle your personal information according to our privacy policy.
                        </p>
                    </div>
                    <div class="terms-card">
                        <div class="terms-card-icon tc-icon-7">
                            <i class="fas fa-sync-alt"></i>
                        </div>
                        <h3 class="terms-card-title">Changes to Terms</h3>
                        <p class="terms-card-text">
                            Ridex reserves the right to modify these terms at any time. Please review this section for updates.
                        </p>
                    </div>
                </div>
                <p class="terms-contact-text">
                    For any questions or clarifications, please <a href="#contact-us">contact us</a>.
                </p>
            </div>
        </section>


        <!--=============== CONTACT US SECTION ===============-->
        <section class="section contact-us" id="contact-us">
            <div class="container">
                <h2 class="section-title contact-section-title">
                    <i class="fas fa-headset"></i> Contact Us
                </h2>
                <div class="contact-info-and-form">
                    <!-- Contact Info Cards -->
                    <div class="contact-info-card-list">
                        <div class="contact-info-card">
                            <div class="contact-info-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <h4 class="contact-info-title">Address</h4>
                            <p class="contact-info-text">123 Main Street, Accra, Ghana</p>
                        </div>
                        <div class="contact-info-card">
                            <div class="contact-info-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <h4 class="contact-info-title">Mail Us</h4>
                            <p class="contact-info-text"><a href="mailto:info@ridex.com">info@ridex.com</a></p>
                        </div>
                        <div class="contact-info-card">
                            <div class="contact-info-icon">
                                <i class="fas fa-phone"></i>
                            </div>
                            <h4 class="contact-info-title">Telephone</h4>
                            <p class="contact-info-text"><a href="tel:+233543877778">+233 (0) 543 877 778</a></p>
                        </div>
                        <div class="contact-info-card">
                            <div class="contact-info-icon">
                                <i class="fab fa-whatsapp"></i>
                            </div>
                            <h4 class="contact-info-title">WhatsApp</h4>
                            <p class="contact-info-text"><a href="https://wa.me/233543877778" target="_blank">+233 543 877 778</a></p>
                        </div>
                    </div>
                    <!-- Contact Form -->
                    <div class="contact-form-panel">
                        <form class="contact-form" id="contactForm">
                            <h3 class="contact-form-title">
                                <i class="fas fa-paper-plane"></i> Send Your Message
                            </h3>
                            <div class="contact-form-row">
                                <div class="contact-form-group">
                                    <label for="contact-name"><i class="fas fa-user"></i></label>
                                    <input type="text" id="contact-name" name="name" required placeholder="Your Name">
                                </div>
                                <div class="contact-form-group">
                                    <label for="contact-email"><i class="fas fa-envelope"></i></label>
                                    <input type="email" id="contact-email" name="email" required placeholder="Your Email">
                                </div>
                            </div>
                            <div class="contact-form-row">
                                <div class="contact-form-group">
                                    <label for="contact-phone"><i class="fas fa-phone"></i></label>
                                    <input type="text" id="contact-phone" name="phone" required placeholder="Your Phone">
                                </div>
                                <div class="contact-form-group">
                                    <label for="contact-subject"><i class="fas fa-edit"></i></label>
                                    <input type="text" id="contact-subject" name="subject" required placeholder="Subject">
                                </div>
                            </div>
                            <div class="contact-form-group contact-form-group-full">
                                <label for="contact-message"><i class="fas fa-comment-dots"></i></label>
                                <textarea id="contact-message" name="message" rows="4" required placeholder="Type your message here"></textarea>
                            </div>
                            <button type="submit" class="btn contact-form-btn">
                                <i class="fas fa-paper-plane"></i> Send Message
                            </button>
                        </form>
                        <div id="contactFormSuccess" class="contact-form-success" style="display:none;">
                            <i class="fas fa-check-circle"></i> Thank you! Your message has been sent.
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var form = document.getElementById('contactForm');
                var success = document.getElementById('contactFormSuccess');
                if(form && success) {
                    form.addEventListener('submit', function(e) {
                        e.preventDefault();
                        form.style.display = "none";
                        success.style.display = "block";
                    });
                }
            });
        </script>

    </article>
</main>

<!--
  - #FOOTER
-->

<footer class="site-footer-section">
    <div class="site-footer-container">
        <div class="site-footer-row">
            <!-- About & Subscribe -->
            <div class="site-footer-col">
                <h4 class="site-footer-title">About Us</h4>
                <p class="site-footer-text">
                    Dolor amet sit justo amet elitr clita ipsum elitr est. Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                </p>
                <form class="site-footer-subscribe">
                    <input type="email" class="site-footer-input" placeholder="Enter your email" required>
                    <button type="submit" class="site-footer-btn">Subscribe</button>
                </form>
            </div>
            <!-- Quick Links -->
            <div class="site-footer-col">
                <h4 class="site-footer-title">Quick Links</h4>
                <ul class="site-footer-links">
                    <li><a href="#"><i class="fas fa-angle-right"></i> About</a></li>
                    <li><a href="#"><i class="fas fa-angle-right"></i> Cars</a></li>
                    <li><a href="#"><i class="fas fa-angle-right"></i> Car Types</a></li>
                    <li><a href="#"><i class="fas fa-angle-right"></i> Team</a></li>
                    <li><a href="#"><i class="fas fa-angle-right"></i> Contact us</a></li>
                    <li><a href="#"><i class="fas fa-angle-right"></i> Terms & Conditions</a></li>
                </ul>
            </div>
            <!-- Business Hours -->
            <div class="site-footer-col">
                <h4 class="site-footer-title">Business Hours</h4>
                <div class="site-footer-hours">
                    <div>
                        <span class="site-footer-hours-label">Mon - Friday:</span>
                        <span class="site-footer-hours-value">09.00 am to 07.00 pm</span>
                    </div>
                    <div>
                        <span class="site-footer-hours-label">Saturday:</span>
                        <span class="site-footer-hours-value">10.00 am to 05.00 pm</span>
                    </div>
                    <div>
                        <span class="site-footer-hours-label">Vacation:</span>
                        <span class="site-footer-hours-value">All Sunday is our vacation</span>
                    </div>
                </div>
            </div>
            <!-- Contact Info -->
            <div class="site-footer-col">
                <h4 class="site-footer-title">Contact Info</h4>
                <ul class="site-footer-contact">
                    <li><a href="#"><i class="fa fa-map-marker-alt"></i> 123 Street, New York, USA</a></li>
                    <li><a href="mailto:info@example.com"><i class="fas fa-envelope"></i> info@example.com</a></li>
                    <li><a href="tel:+01234567890"><i class="fas fa-phone"></i> +012 345 67890</a></li>
                    <li><a href="tel:+01234567890"><i class="fas fa-print"></i> +012 345 67890</a></li>
                </ul>
                <div class="site-footer-socials">
                    <a href="#" class="site-footer-social"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="site-footer-social"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="site-footer-social"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="site-footer-social"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
        </div>
        <div class="site-footer-bottom">
            <p>&copy; 2025 Your Company Name. All rights reserved.</p>
        </div>
    </div>
</footer>
<!--
  - custom js link
-->
<script>// NAVBAR PROFILE DROPDOWN LOGIC
    document.addEventListener('DOMContentLoaded', function() {
        const profileDropdown = document.getElementById('headerProfileDropdown');
        if (!profileDropdown) return;

        profileDropdown.addEventListener('click', function(e) {
            e.stopPropagation();
            profileDropdown.classList.toggle('open');
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function() {
            profileDropdown.classList.remove('open');
        });

        // Optional: prevent dropdown from closing when clicking inside the dropdown menu
        const dropdownMenu = document.getElementById('headerDropdownMenu');
        if (dropdownMenu) {
            dropdownMenu.addEventListener('click', function(e) {
                e.stopPropagation();
            });
        }
    });</script>
<script src="../assets/js/app.js"></script>
<script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>

</body>

</html>