<?php
session_start();
// Only allow admins
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: Login.php");
    exit;
}
require_once '../config/db.php';

$profile_photo = (isset($_SESSION['profile_photo']) && !empty($_SESSION['profile_photo']))
    ? "../" . $_SESSION['profile_photo']
    : "../assets/images/car-4.jpg";

$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate required fields
    $car_name = trim($_POST['car_name'] ?? '');
    $car_year = intval($_POST['car_year'] ?? 0);
    $car_people = intval($_POST['car_people'] ?? 0);
    $car_fuel = $_POST['car_fuel'] ?? '';
    $car_mileage = trim($_POST['car_mileage'] ?? '');
    $car_transmission = $_POST['car_transmission'] ?? '';
    $car_price = floatval($_POST['car_price'] ?? 0);
    $car_description = trim($_POST['car_description'] ?? '');

    // Validate select/enum values
    $allowed_fuel = ['Hybrid', 'Petrol', 'Diesel', 'Electric'];
    $allowed_trans = ['Automatic', 'Manual'];
    if (!in_array($car_fuel, $allowed_fuel) || !in_array($car_transmission, $allowed_trans)) {
        $error = "Invalid fuel type or transmission.";
    } elseif ($car_name === '' || $car_year < 1980 || $car_price <= 0 || $car_people < 1 || $car_mileage === '' || $car_description === '') {
        $error = "Please fill in all required fields correctly.";
    } elseif (!isset($_FILES['car_main_photo']) || $_FILES['car_main_photo']['error'] !== UPLOAD_ERR_OK) {
        $error = "Main photo is required.";
    } else {
        // Handle file uploads
        $upload_dir = '../uploads/cars/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

        // Save main photo
        $main_photo_name = uniqid('main_') . '_' . basename($_FILES['car_main_photo']['name']);
        $main_photo_path = $upload_dir . $main_photo_name;
        $main_photo_db = 'uploads/cars/' . $main_photo_name;
        if (!move_uploaded_file($_FILES['car_main_photo']['tmp_name'], $main_photo_path)) {
            $error = "Failed to upload main photo.";
        } else {
            // Save gallery photos (max 6)
            $gallery_paths = [];
            if (!empty($_FILES['car_gallery']['name'][0])) {
                $total_gallery = count($_FILES['car_gallery']['name']);
                if ($total_gallery > 6) $total_gallery = 6;
                for ($i = 0; $i < $total_gallery; $i++) {
                    if ($_FILES['car_gallery']['error'][$i] === UPLOAD_ERR_OK) {
                        $gallery_name = uniqid("gallery{$i}_") . '_' . basename($_FILES['car_gallery']['name'][$i]);
                        $gallery_path = $upload_dir . $gallery_name;
                        if (move_uploaded_file($_FILES['car_gallery']['tmp_name'][$i], $gallery_path)) {
                            $gallery_paths[] = 'uploads/cars/' . $gallery_name;
                        } else {
                            $gallery_paths[] = null;
                        }
                    } else {
                        $gallery_paths[] = null;
                    }
                }
            }
            // Fill up to 6 gallery fields
            while (count($gallery_paths) < 6) $gallery_paths[] = null;

            // Insert into database
            $stmt = $conn->prepare("INSERT INTO cars
                (car_name, year, transmission, num_people, description, main_photo, gallery_photo_1, gallery_photo_2, gallery_photo_3, gallery_photo_4, gallery_photo_5, gallery_photo_6, price_per_day, car_mileage, fuel_type)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param(
                "sisissssssssdss",
                $car_name,
                $car_year,
                $car_transmission,
                $car_people,
                $car_description,
                $main_photo_db,
                $gallery_paths[0], $gallery_paths[1], $gallery_paths[2],
                $gallery_paths[3], $gallery_paths[4], $gallery_paths[5],
                $car_price,
                $car_mileage,
                $car_fuel
            );
            if ($stmt->execute()) {
                $success = true;
            } else {
                $error = "Database error: " . $stmt->error;
            }
            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Car</title>
    <link rel="shortcut icon" href="./assets/logo.svg" type="image/svg+xml">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600&family=Open+Sans&display=swap" rel="stylesheet">
    <!-- Custom Success Message Styling -->
    <link rel="stylesheet" href="../assets/css/add-car-success.css">
</head>
<body>
<header class="header" data-header>
    <div class="container">
        <div class="overlay" data-overlay></div>
        <a href="#" class="logo">
            <img src="../assets/images/logo.svg" alt="Ridex logo">
        </a>
        <nav class="navbar" data-navbar>
            <ul class="navbar-list">
                <li><a href="AdminPage.php" class="navbar-link " data-nav-link>Home</a></li>
                <li><a href="AdminBookings.php" class="navbar-link" data-nav-link>Bookings</a></li>
                <li><a href="AdminAddCar.php" class="navbar-link active-link" data-nav-link>Add Car</a></li>
                <li><a href="ManageUsers.php" class="navbar-link" data-nav-link>Users</a></li>
                <li><a href="ManageCars.php" class="navbar-link" data-nav-link>Manage Cars</a></li>
            </ul>
        </nav>
        <div class="header-actions">
            <div class="header-contact">
                <a href="tel:88002345678" class="contact-link">+233 (0) 543877778</a>
                <span class="contact-time">Mon - Sat: 9:00 am - 6:00 pm</span>
            </div>
            <div class="header-profile-dropdown" id="headerProfileDropdown">
                <img src="<?php echo htmlspecialchars($profile_photo); ?>" alt="Profile" class="header-profile-avatar" id="profileAvatarNav">
                <span class="header-profile-arrow"><i class="fas fa-caret-down"></i></span>
                <div class="header-dropdown-menu" id="headerDropdownMenu">
                    <a href="AdminProfile.php"><i class="fas fa-user"></i> Profile</a>
                    <a href="../public/Login.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </div>
            </div>
            <button class="nav-toggle-btn" data-nav-toggle-btn aria-label="Toggle Menu">
                <span class="one"></span>
                <span class="two"></span>
                <span class="three"></span>
            </button>
        </div>
    </div>
</header>

<main>
    <section class="add-car-section">
        <div class="add-car-card">
            <h2 class="add-car-title">Add New Car</h2>
            <?php if ($success): ?>
                <div class="add-car-success"><i class="fas fa-check-circle"></i> Car added successfully!</div>
            <?php elseif ($error): ?>
                <div class="add-car-error"><i class="fas fa-times-circle"></i> <?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <form id="addCarForm" enctype="multipart/form-data" method="POST">
                <!-- Car Name -->
                <div class="add-car-form-group">
                    <label for="car-name">Car Name</label>
                    <input id="car-name" name="car_name" type="text" class="add-car-form-input" placeholder="e.g. Toyota RAV4" required>
                </div>

                <!-- Car Year -->
                <div class="add-car-form-group">
                    <label for="car-year">Year</label>
                    <input id="car-year" name="car_year" type="number" min="1980" max="2099" class="add-car-form-input" placeholder="e.g. 2021" required>
                </div>

                <!-- Car Features (Icons) -->
                <div class="add-car-form-group">
                    <label>Features</label>
                    <div class="add-car-icon-list">
                        <label><ion-icon name="people-outline"></ion-icon>
                            <input type="number" min="1" max="9" name="car_people" class="add-car-form-input" style="width:55px;" placeholder="4" required> People
                        </label>
                        <label><ion-icon name="flash-outline"></ion-icon>
                            <select name="car_fuel" class="add-car-form-select" style="width:90px;">
                                <option value="Hybrid">Hybrid</option>
                                <option value="Petrol">Petrol</option>
                                <option value="Diesel">Diesel</option>
                                <option value="Electric">Electric</option>
                            </select>
                        </label>
                        <label><ion-icon name="speedometer-outline"></ion-icon>
                            <input type="text" name="car_mileage" class="add-car-form-input" style="width:95px;" placeholder="e.g. 6.1km / 1-litre" required>
                        </label>
                        <label><ion-icon name="hardware-chip-outline"></ion-icon>
                            <select name="car_transmission" class="add-car-form-select" style="width:110px;">
                                <option value="Automatic">Automatic</option>
                                <option value="Manual">Manual</option>
                            </select>
                        </label>
                    </div>
                </div>

                <!-- Price Per Day -->
                <div class="add-car-form-group">
                    <label for="car-price">Price Per Day (GH₵)</label>
                    <input id="car-price" name="car_price" type="number" min="1" class="add-car-form-input" placeholder="e.g. 440" required>
                </div>

                <!-- Main Photo -->
                <div class="add-car-form-group">
                    <label for="car-main-photo">Main Photo <span class="add-car-note">(This will show as main image for customers)</span></label>
                    <input id="car-main-photo" name="car_main_photo" type="file" class="add-car-form-input" accept="image/*" required>
                    <div id="mainPhotoPreview"></div>
                </div>

                <!-- Gallery Photos -->
                <div class="add-car-form-group">
                    <label for="car-gallery">Gallery Photos <span class="add-car-note">(You can add up to 6 more images)</span></label>
                    <input id="car-gallery" name="car_gallery[]" type="file" class="add-car-form-input" accept="image/*" multiple>
                    <div class="add-car-gallery-grid" id="galleryPreview"></div>
                </div>

                <!-- Description -->
                <div class="add-car-form-group">
                    <label for="car-description">Description</label>
                    <textarea id="car-description" name="car_description" class="add-car-form-textarea" rows="4" required placeholder="Describe the car, features, comfort, etc."></textarea>
                </div>

                <button class="add-car-form-btn" type="submit">Add Car</button>
            </form>
        </div>
    </section>
</main>

<script>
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

    // Main photo preview
    document.getElementById('car-main-photo').addEventListener('change', function(e){
        const preview = document.getElementById('mainPhotoPreview');
        preview.innerHTML = '';
        if(this.files && this.files[0]){
            const img = document.createElement('img');
            img.src = URL.createObjectURL(this.files[0]);
            img.style.maxWidth = '120px';
            img.style.marginTop = '10px';
            preview.appendChild(img);
        }
    });

    // Gallery preview
    document.getElementById('car-gallery').addEventListener('change', function(e){
        const preview = document.getElementById('galleryPreview');
        preview.innerHTML = '';
        if(this.files){
            Array.from(this.files).slice(0,6).forEach(file => {
                const img = document.createElement('img');
                img.src = URL.createObjectURL(file);
                img.style.maxWidth = '80px';
                img.style.margin = '5px';
                preview.appendChild(img);
            });
        }
    });
</script>
<script src="../assets/js/app.js"></script>
<script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
</body>
</html>