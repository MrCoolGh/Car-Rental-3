<?php
session_start();
// If not logged in or not customer, redirect to login
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'customer') {
    header("Location: Login.php");
    exit;
}

// Use the session's stored profile photo, or fallback to default
$profile_photo = (isset($_SESSION['profile_photo']) && !empty($_SESSION['profile_photo']))
    ? "../" . $_SESSION['profile_photo']
    : "../assets/images/car-4.jpg";

// Fetch car details based on id in URL
require_once '../config/db.php';
$car = null;
$reservation_success = false;
$reservation_error = '';
$user_id = $_SESSION['user_id'];

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $car_id = intval($_GET['id']);
    // Fetch car details
    $stmt = $conn->prepare("SELECT * FROM cars WHERE id = ?");
    $stmt->bind_param("i", $car_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $result->num_rows > 0) {
        $car = $result->fetch_assoc();
    }
    $stmt->close();
}

// Check if car is already booked (pending or approved reservation exists)
$is_booked = false;
if ($car) {
    $check_stmt = $conn->prepare(
        "SELECT id FROM car_reservations WHERE car_id = ? AND (status IS NULL OR status = 'pending' OR status = 'approved')"
    );
    $check_stmt->bind_param("i", $car_id);
    $check_stmt->execute();
    $check_stmt->store_result();
    if ($check_stmt->num_rows > 0) {
        $is_booked = true;
    }
    $check_stmt->close();
}

// Handle reservation form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $car && !$is_booked) {
    // Grab and sanitize input
    $pick_up_location = trim($_POST['pick_up_location'] ?? '');
    $custom_pickup = trim($_POST['custom_pickup'] ?? '');
    if ($pick_up_location === 'other' && $custom_pickup !== '') {
        $pick_up_location = $custom_pickup;
    }

    $pick_up_date = $_POST['pick_up_date'] ?? '';
    $pick_up_time = $_POST['pick_up_time'] ?? '';
    $drop_off_date = $_POST['drop_off_date'] ?? '';
    $drop_off_time = $_POST['drop_off_time'] ?? '';
    $note = trim($_POST['note'] ?? '');

    // Validation
    if ($pick_up_location === '' || $pick_up_date === '' || $pick_up_time === '' || $drop_off_date === '' || $drop_off_time === '') {
        $reservation_error = "Please fill in all required fields.";
    } elseif (strtotime($pick_up_date) > strtotime($drop_off_date)) {
        $reservation_error = "Drop off date must be after pick up date.";
    } else {
        // Insert reservation
        $stmt = $conn->prepare(
            "INSERT INTO car_reservations 
            (user_id, car_id, pick_up_location, pick_up_date, pick_up_time, drop_off_date, drop_off_time, note) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param(
            "iissssss",
            $user_id,
            $car_id,
            $pick_up_location,
            $pick_up_date,
            $pick_up_time,
            $drop_off_date,
            $drop_off_time,
            $note
        );
        if ($stmt->execute()) {
            $reservation_success = true;
            $is_booked = true; // prevent double booking
        } else {
            $reservation_error = "Could not reserve car. Please try again.";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rent Car<?php echo $car ? " - " . htmlspecialchars($car['car_name']) : ''; ?></title>
    <link rel="shortcut icon" href="./assets/logo.svg" type="image/svg+xml">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="booking-alert.css">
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
                    <a href="CustomerPage.php" class="navbar-link " data-nav-link>Home</a>
                </li>
                <li>
                    <a href="CustomerBookings.php" class="navbar-link " data-nav-link>My Bookings</a>
                </li>
                <li>
                    <a href="CustomerPage.php" class="navbar-link" data-nav-link>About Us</a>
                </li>
                <li>
                    <a href="CustomerPage.php" class="navbar-link" data-nav-link>Contact Us</a>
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
                    <a href="CustomerProfile.php"><i class="fas fa-user"></i> Profile</a>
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

<main>
    <section class="booking-section">
        <div class="container">
            <div class="booking-flex">
                <!-- Car Details Card -->
                <div class="booking-car-details">
                    <?php if ($car): ?>
                        <div class="booking-car-img-wrap">
                            <img src="<?php echo '../' . htmlspecialchars($car['main_photo']); ?>"
                                 alt="<?php echo htmlspecialchars($car['car_name']); ?>" class="booking-car-img">
                        </div>
                        <div class="booking-car-content">
                            <div class="booking-car-title-row">
                                <h2 class="booking-car-title"><?php echo htmlspecialchars($car['car_name']); ?></h2>
                                <span class="booking-car-year"><?php echo htmlspecialchars($car['year']); ?></span>
                            </div>
                            <ul class="booking-car-features">
                                <li><ion-icon name="people-outline"></ion-icon> <span><?php echo htmlspecialchars($car['num_people']); ?> People</span></li>
                                <li><ion-icon name="flash-outline"></ion-icon> <span><?php echo htmlspecialchars($car['fuel_type']); ?></span></li>
                                <li><ion-icon name="speedometer-outline"></ion-icon> <span><?php echo htmlspecialchars($car['car_mileage']); ?></span></li>
                                <li><ion-icon name="hardware-chip-outline"></ion-icon> <span><?php echo htmlspecialchars($car['transmission']); ?></span></li>
                            </ul>
                            <div class="booking-car-price-row">
                                <div class="booking-car-price">
                                    <strong>GH₵ <?php echo htmlspecialchars($car['price_per_day']); ?></strong> <span>/ Day</span>
                                </div>
                                <button class="booking-fav-btn" aria-label="Add to favourite list">
                                    <ion-icon name="heart-outline"></ion-icon>
                                </button>
                            </div>
                            <div class="booking-car-description">
                                <p>
                                    <?php echo htmlspecialchars($car['description']); ?>
                                </p>
                            </div>
                            <!-- Car Gallery Section -->
                            <div class="booking-gallery-section">
                                <h3 class="booking-gallery-title">Car Gallery</h3>
                                <div class="booking-gallery-grid">
                                    <div class="booking-gallery-row">
                                        <?php
                                        for ($i = 1; $i <= 3; $i++) {
                                            $field = "gallery_photo_$i";
                                            if (!empty($car[$field])) {
                                                echo '<img src="../' . htmlspecialchars($car[$field]) . '" alt="' . htmlspecialchars($car['car_name'] . ' - gallery ' . $i) . '" class="booking-gallery-img">';
                                            }
                                        }
                                        ?>
                                    </div>
                                    <div class="booking-gallery-row">
                                        <?php
                                        for ($i = 4; $i <= 6; $i++) {
                                            $field = "gallery_photo_$i";
                                            if (!empty($car[$field])) {
                                                echo '<img src="../' . htmlspecialchars($car[$field]) . '" alt="' . htmlspecialchars($car['car_name'] . ' - gallery ' . $i) . '" class="booking-gallery-img">';
                                            }
                                        }
                                        ?>
                                    </div>
                                </div>
                            </div>
                            <!-- End Car Gallery Section -->
                        </div>
                    <?php else: ?>
                        <div class="booking-car-content">
                            <h2>Car Not Found</h2>
                            <p>The car you are trying to rent does not exist.</p>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Booking Form Card -->
                <div class="booking-form-wrap">
                    <div class="booking-form-card">
                        <h3 class="booking-form-title">Reserve this Car</h3>
                        <?php if ($reservation_success): ?>
                            <div class="booking-alert booking-alert--success">
                                <span class="booking-alert__icon"><i class="fas fa-check-circle"></i></span>
                                Reservation successful! We will contact you soon.
                            </div>
                        <?php elseif ($reservation_error): ?>
                            <div class="booking-alert booking-alert--error">
                                <span class="booking-alert__icon"><i class="fas fa-times-circle"></i></span>
                                <?php echo htmlspecialchars($reservation_error); ?>
                            </div>
                        <?php elseif ($is_booked): ?>
                            <div class="booking-alert booking-alert--error">
                                <span class="booking-alert__icon"><i class="fas fa-exclamation-circle"></i></span>
                                This car is already booked and cannot be reserved again.
                            </div>
                        <?php endif; ?>
                        <?php if ($car && !$is_booked && !$reservation_success): ?>
                            <form method="POST">
                                <div class="booking-form-group">
                                    <label for="pickup-location">Pick Up Location</label>
                                    <select id="pickup-location" name="pick_up_location" class="booking-form-input booking-form-select" required>
                                        <option value="">Select</option>
                                        <option value="office">Our Office</option>
                                        <option value="other">Pick up of your choice</option>
                                    </select>
                                </div>
                                <div class="booking-form-group" id="custom-pickup-group" style="display:none;">
                                    <label for="custom-pickup">Enter Preferred Pick Up Location</label>
                                    <div class="booking-form-input-icon">
                                        <span class="fas fa-map-marker-alt"></span>
                                        <input id="custom-pickup" name="custom_pickup" type="text" class="booking-form-input" placeholder="Type your pick up location">
                                    </div>
                                </div>
                                <div class="booking-form-row">
                                    <div class="booking-form-group">
                                        <label for="pickup-date">Pick Up Date</label>
                                        <input id="pickup-date" name="pick_up_date" type="date" class="booking-form-input" required>
                                    </div>
                                    <div class="booking-form-group">
                                        <label for="pickup-time">Pick Up Time</label>
                                        <input id="pickup-time" name="pick_up_time" type="time" class="booking-form-input" required>
                                    </div>
                                </div>
                                <div class="booking-form-row">
                                    <div class="booking-form-group">
                                        <label for="dropoff-date">Drop Off Date</label>
                                        <input id="dropoff-date" name="drop_off_date" type="date" class="booking-form-input" required>
                                    </div>
                                    <div class="booking-form-group">
                                        <label for="dropoff-time">Drop Off Time</label>
                                        <input id="dropoff-time" name="drop_off_time" type="time" class="booking-form-input" required>
                                    </div>
                                </div>
                                <!-- Note Box -->
                                <div class="booking-form-group">
                                    <label for="booking-note">Note (optional)</label>
                                    <textarea id="booking-note" name="note" class="booking-form-input booking-form-note" placeholder="Leave a note for us (e.g., special requests, flight number...)"></textarea>
                                </div>
                                <button class="booking-form-btn" type="submit">Book Now</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
<script>
    // Show/hide custom pickup input
    document.addEventListener('DOMContentLoaded', function() {
        const pickupSelect = document.getElementById('pickup-location');
        const customGroup = document.getElementById('custom-pickup-group');
        if (pickupSelect && customGroup) {
            pickupSelect.addEventListener('change', function() {
                if (pickupSelect.value === 'other') {
                    customGroup.style.display = '';
                    customGroup.querySelector('input').required = true;
                } else {
                    customGroup.style.display = 'none';
                    customGroup.querySelector('input').required = false;
                }
            });
        }
    });
    // NAVBAR PROFILE DROPDOWN LOGIC
    document.addEventListener('DOMContentLoaded', function() {
        const profileDropdown = document.getElementById('headerProfileDropdown');
        if (!profileDropdown) return;
        profileDropdown.addEventListener('click', function(e) {
            e.stopPropagation();
            profileDropdown.classList.toggle('open');
        });
        document.addEventListener('click', function() {
            profileDropdown.classList.remove('open');
        });
        const dropdownMenu = document.getElementById('headerDropdownMenu');
        if (dropdownMenu) {
            dropdownMenu.addEventListener('click', function(e) {
                e.stopPropagation();
            });
        }
    });
</script>
<script src="../assets/js/app.js"></script>
<script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
</body>
</html>