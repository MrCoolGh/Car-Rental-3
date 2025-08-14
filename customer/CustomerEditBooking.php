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
                    <a href="CustomerPage.php" class="navbar-link " data-nav-link>Home</a>
                </li>

                <li>
                    <a href="CustomerBookings.php" class="navbar-link active-link" data-nav-link>My Bookings</a>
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
                <img src="../assets/images/car-4.jpg" alt="Profile" class="header-profile-avatar" id="profileAvatarNav">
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
    <section class="cb-editbooking-section">
        <div class="cb-editbooking-container">
            <div class="cb-editbooking-header">
                <h2><i class="fas fa-calendar-alt"></i> Edit Booking</h2>
                <a href="CustomerBookings.php" class="cb-back-btn"><i class="fas fa-arrow-left"></i> Back to My Bookings</a>
            </div>
            <form class="cb-editbooking-form" id="cbEditBookingForm">
                <div class="cb-editbooking-form-row">
                    <!-- Car summary info -->
                    <div class="cb-editbooking-car-summary">
                        <img src="../assets/images/car-1.jpg" alt="Toyota RAV4" class="cb-editbooking-car-img">
                        <h3 class="cb-editbooking-car-title">
                            <i class="fas fa-car-side"></i> Toyota RAV4
                            <span class="cb-editbooking-car-year">2021</span>
                        </h3>
                        <ul class="cb-editbooking-car-features">
                            <li><i class="fas fa-user-friends"></i> 4 People</li>
                            <li><i class="fas fa-bolt"></i> Hybrid</li>
                            <li><i class="fas fa-tachometer-alt"></i> 6.1km / 1-litre</li>
                            <li><i class="fas fa-cogs"></i> Automatic</li>
                        </ul>
                        <div class="cb-editbooking-price">
                            <i class="fas fa-money-bill-wave"></i> <strong>GH₵ 440</strong> <span>/ day</span>
                        </div>
                    </div>
                    <!-- Editable form fields -->
                    <div class="cb-editbooking-fields">
                        <div class="cb-editbooking-field">
                            <label for="pickup-location-type"><i class="fas fa-map-marker-alt"></i> Pick Up Location</label>
                            <select id="pickup-location-type" name="pickup-location-type" required>
                                <option value="office" selected>Our Office</option>
                                <option value="custom">Other (Type Location)</option>
                            </select>
                        </div>
                        <div class="cb-editbooking-field" id="custom-location-field" style="display:none;">
                            <label for="pickup-location-custom"><i class="fas fa-map-marked-alt"></i> Enter Pick Up Location</label>
                            <input type="text" id="pickup-location-custom" name="pickup-location-custom" placeholder="Enter your pick up location">
                        </div>
                        <div class="cb-editbooking-row">
                            <div class="cb-editbooking-field">
                                <label for="pickup-date"><i class="fas fa-calendar-day"></i> Pick Up Date</label>
                                <input type="date" id="pickup-date" name="pickup-date" value="2025-07-01" required>
                            </div>
                            <div class="cb-editbooking-field">
                                <label for="pickup-time"><i class="fas fa-clock"></i> Pick Up Time</label>
                                <input type="time" id="pickup-time" name="pickup-time" value="09:00" required>
                            </div>
                        </div>
                        <div class="cb-editbooking-row">
                            <div class="cb-editbooking-field">
                                <label for="dropoff-date"><i class="fas fa-calendar-day"></i> Drop Off Date</label>
                                <input type="date" id="dropoff-date" name="dropoff-date" value="2025-07-05" required>
                            </div>
                            <div class="cb-editbooking-field">
                                <label for="dropoff-time"><i class="fas fa-clock"></i> Drop Off Time</label>
                                <input type="time" id="dropoff-time" name="dropoff-time" value="12:00" required>
                            </div>
                        </div>
                        <div class="cb-editbooking-field">
                            <label for="booking-note"><i class="fas fa-sticky-note"></i> Note (optional)</label>
                            <textarea id="booking-note" name="booking-note" rows="2" placeholder="Leave a note for us">Please prepare baby seat.</textarea>
                        </div>
                        <div class="cb-editbooking-actions">
                            <button type="submit" class="cb-editbooking-save-btn"><i class="fas fa-save"></i> Save Changes</button>
                            <a href="CustomerBookings.php" class="cb-editbooking-cancel-btn"><i class="fas fa-times"></i> Cancel</a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>
</main>

<footer>
    <div class="footer-bottom">

        <ul class="social-list">

            <li>
                <a href="#" class="social-link">
                    <ion-icon name="logo-facebook"></ion-icon>
                </a>
            </li>

            <li>
                <a href="#" class="social-link">
                    <ion-icon name="logo-instagram"></ion-icon>
                </a>
            </li>

            <li>
                <a href="#" class="social-link">
                    <ion-icon name="logo-twitter"></ion-icon>
                </a>
            </li>

            <li>
                <a href="#" class="social-link">
                    <ion-icon name="logo-linkedin"></ion-icon>
                </a>
            </li>

            <li>
                <a href="#" class="social-link">
                    <ion-icon name="logo-skype"></ion-icon>
                </a>
            </li>

            <li>
                <a href="#" class="social-link">
                    <ion-icon name="mail-outline"></ion-icon>
                </a>
            </li>

        </ul>

        <p class="copyright">
            &copy; 2025 <a href="#">Patrick</a>. All Rights Reserved
        </p>

    </div>
</footer>

<script>
    // Profile dropdown logic and dynamic pick up location
    document.addEventListener('DOMContentLoaded', function() {
        // Profile Dropdown
        const profileDropdown = document.getElementById('headerProfileDropdown');
        if (profileDropdown) {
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
        }

        // Pick up location dynamic field
        const typeSelect = document.getElementById('pickup-location-type');
        const customField = document.getElementById('custom-location-field');
        const customInput = document.getElementById('pickup-location-custom');

        if (typeSelect && customField && customInput) {
            typeSelect.addEventListener('change', function() {
                if (typeSelect.value === 'custom') {
                    customField.style.display = '';
                    customInput.required = true;
                } else {
                    customField.style.display = 'none';
                    customInput.required = false;
                    customInput.value = '';
                }
            });
        }

        // Handle form submission
        const editBookingForm = document.getElementById('cbEditBookingForm');
        if (editBookingForm) {
            editBookingForm.addEventListener('submit', function(e) {
                e.preventDefault();
                alert('Booking changes saved! (Integrate with backend for real saving)');
                window.location.href = "CustomerBookings.html";
            });
        }
    });
</script>
<script src="../assets/js/app.js"></script>
<script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>

</body>

</html>