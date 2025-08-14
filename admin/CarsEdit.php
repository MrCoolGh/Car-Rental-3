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

$car = null;
$car_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$success_msg = '';
$error_msg = '';

if ($car_id > 0) {
    // Fetch car details
    $stmt = $conn->prepare("SELECT * FROM cars WHERE id = ?");
    $stmt->bind_param("i", $car_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $result->num_rows > 0) {
        $car = $result->fetch_assoc();
    } else {
        $error_msg = "Car not found.";
    }
    $stmt->close();
} else {
    $error_msg = "Invalid car ID.";
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $car) {
    $carName = trim($_POST['carName'] ?? '');
    $carYear = intval($_POST['carYear'] ?? 0);
    $carSeats = intval($_POST['carSeats'] ?? 0);
    $carPrice = floatval($_POST['carPrice'] ?? 0);
    $carFuel = $_POST['carFuel'] ?? '';
    $carTransmission = $_POST['carTransmission'] ?? '';
    $carMileage = trim($_POST['carMileage'] ?? '');
    $carDescription = trim($_POST['carDescription'] ?? '');

    // Image upload (optional)
    $main_photo = $car['main_photo'];
    if (isset($_FILES['carImg']) && $_FILES['carImg']['error'] === UPLOAD_ERR_OK) {
        $imgTmp = $_FILES['carImg']['tmp_name'];
        $imgName = basename($_FILES['carImg']['name']);
        $imgExt = pathinfo($imgName, PATHINFO_EXTENSION);
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (in_array(strtolower($imgExt), $allowed)) {
            $newFileName = "uploads/cars/" . uniqid("car_") . "." . $imgExt;
            if (!is_dir("../uploads/cars")) {
                mkdir("../uploads/cars", 0755, true);
            }
            if (move_uploaded_file($imgTmp, "../" . $newFileName)) {
                $main_photo = $newFileName;
            } else {
                $error_msg = "Failed to upload new image.";
            }
        } else {
            $error_msg = "Invalid image format.";
        }
    }

    if (!$error_msg) {
        $stmt = $conn->prepare("UPDATE cars SET car_name=?, year=?, num_people=?, price_per_day=?, fuel_type=?, transmission=?, car_mileage=?, description=?, main_photo=? WHERE id=?");
        $stmt->bind_param(
            "siidsssssi",
            $carName, $carYear, $carSeats, $carPrice, $carFuel, $carTransmission, $carMileage, $carDescription, $main_photo, $car_id
        );
        if ($stmt->execute()) {
            $success_msg = "Car details updated successfully.";
            // Refresh car data
            $car['car_name'] = $carName;
            $car['year'] = $carYear;
            $car['num_people'] = $carSeats;
            $car['price_per_day'] = $carPrice;
            $car['fuel_type'] = $carFuel;
            $car['transmission'] = $carTransmission;
            $car['car_mileage'] = $carMileage;
            $car['description'] = $carDescription;
            $car['main_photo'] = $main_photo;
        } else {
            $error_msg = "Failed to update car.";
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
    <title>Edit Car - Admin</title>
    <link rel="shortcut icon" href="./assets/logo.svg" type="image/svg+xml">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="manage-cars-modern.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600&family=Open+Sans&display=swap"
          rel="stylesheet">
    <style>
        .ac-editcar-section {
            background: #f6fafc;
            min-height: 100vh;
            padding-top: 32px;
        }
        .ac-editcar-container {
            max-width: 800px;
            margin: 0 auto;
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 2px 18px 0 rgba(40,60,90,.08);
            padding: 35px 32px 32px 32px;
        }
        .ac-editcar-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 22px;
        }
        .ac-editcar-header h2 {
            font-size: 1.7em;
            font-weight: 800;
            color: #244055;
            margin: 0;
            letter-spacing: 0.01em;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .ac-back-btn {
            background: #eaf3fa;
            color: #1d77c3;
            border-radius: 7px;
            padding: 8px 20px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1em;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .ac-back-btn:hover {
            background: #1d77c3;
            color: #fff;
        }
        .ac-editcar-form-row {
            display: flex;
            gap: 32px;
            flex-wrap: wrap;
        }
        .ac-editcar-img-preview {
            flex: 0 0 180px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
        }
        .ac-editcar-img-preview img {
            width: 175px;
            height: 130px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #e8e8e8;
            background: #f4f7fa;
        }
        .ac-editcar-img-btn {
            background: #f4f7fa;
            color: #244055;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 5px 12px;
            font-size: 1em;
            font-weight: 500;
            cursor: pointer;
            margin-top: 7px;
            transition: background .15s, color .15s;
        }
        .ac-editcar-img-btn:hover {
            background: #23c483;
            color: #fff;
        }
        .ac-editcar-fields {
            flex: 1 1 auto;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        .ac-editcar-field label {
            font-weight: 600;
            color: #244055;
            font-size: 1.05em;
            margin-bottom: 4px;
            display: block;
        }
        .ac-editcar-field input,
        .ac-editcar-field select,
        .ac-editcar-field textarea {
            width: 100%;
            padding: 7px 10px;
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            font-size: 1em;
            font-family: 'Nunito', Arial, sans-serif;
        }
        .ac-editcar-field textarea {
            resize: vertical;
        }
        .ac-editcar-actions {
            margin-top: 10px;
            display: flex;
            gap: 10px;
        }
        .ac-editcar-save-btn {
            background: linear-gradient(90deg, #23c483 50%, #18a661 100%);
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 9px 27px;
            font-size: 1.07em;
            font-weight: 700;
            box-shadow: 0 2px 10px 0 rgba(35,196,131,0.09);
            transition: background .17s;
            display: flex;
            align-items: center;
            gap: 7px;
            cursor: pointer;
        }
        .ac-editcar-save-btn:hover {
            background: linear-gradient(90deg, #18a661 50%, #23c483 100%);
            color: #fff;
        }
        .ac-editcar-cancel-btn {
            background: #fbeaea;
            color: #e74c3c;
            border-radius: 7px;
            padding: 8px 19px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1em;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .ac-editcar-cancel-btn:hover {
            background: #e74c3c;
            color: #fff;
        }
        .ac-editcar-alert-success {
            background: #e6fbe9;
            color: #1a7942;
            border: 1.5px solid #58d68d;
            padding: 12px 18px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-weight: 600;
            text-align: center;
        }
        .ac-editcar-alert-error {
            background: #ffe7e7;
            color: #bb2222;
            border: 1.5px solid #ff7675;
            padding: 12px 18px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-weight: 600;
            text-align: center;
        }
        @media (max-width: 900px) {
            .ac-editcar-container { padding: 15px 2vw; }
            .ac-editcar-form-row { flex-direction: column; gap: 18px; }
            .ac-editcar-img-preview { align-items: flex-start; }
        }
    </style>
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
                <li><a href="AdminPage.php" class="navbar-link" data-nav-link>Home</a></li>
                <li><a href="AdminBookings.php" class="navbar-link" data-nav-link>Bookings</a></li>
                <li><a href="AdminAddCar.php" class="navbar-link" data-nav-link>Add Car</a></li>
                <li><a href="ManageUsers.php" class="navbar-link" data-nav-link>Users</a></li>
                <li><a href="ManageCars.php" class="navbar-link active-link" data-nav-link>Manage Cars</a></li>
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
    <section class="ac-editcar-section">
        <div class="ac-editcar-container">
            <div class="ac-editcar-header">
                <h2><i class="fas fa-edit"></i> Edit Car Details</h2>
                <a href="ManageCars.php" class="ac-back-btn"><i class="fas fa-arrow-left"></i> Back to Cars</a>
            </div>
            <?php if ($success_msg): ?>
                <div class="ac-editcar-alert-success"><?php echo $success_msg; ?></div>
            <?php elseif ($error_msg): ?>
                <div class="ac-editcar-alert-error"><?php echo $error_msg; ?></div>
            <?php endif; ?>
            <?php if ($car): ?>
                <form class="ac-editcar-form" id="acEditCarForm" method="POST" enctype="multipart/form-data">
                    <div class="ac-editcar-form-row">
                        <div class="ac-editcar-img-preview">
                            <img src="../<?php echo htmlspecialchars($car['main_photo']); ?>" alt="Car Image" id="acEditCarImgPreview">
                            <input type="file" id="acEditCarImgInput" name="carImg" accept="image/*" style="display:none;">
                            <button type="button" class="ac-editcar-img-btn" id="acEditCarChangeImgBtn"><i class="fas fa-camera"></i> Change Image</button>
                        </div>
                        <div class="ac-editcar-fields">
                            <div class="ac-editcar-field">
                                <label for="carName">Car Name</label>
                                <input type="text" id="carName" name="carName" value="<?php echo htmlspecialchars($car['car_name']); ?>" required>
                            </div>
                            <div class="ac-editcar-field">
                                <label for="carYear">Year</label>
                                <input type="number" id="carYear" name="carYear" value="<?php echo htmlspecialchars($car['year']); ?>" min="1990" max="2099" required>
                            </div>
                            <div class="ac-editcar-field">
                                <label for="carSeats">Seats</label>
                                <input type="number" id="carSeats" name="carSeats" value="<?php echo htmlspecialchars($car['num_people']); ?>" min="1" max="20" required>
                            </div>
                            <div class="ac-editcar-field">
                                <label for="carPrice">Price (per day)</label>
                                <input type="number" id="carPrice" name="carPrice" value="<?php echo htmlspecialchars($car['price_per_day']); ?>" min="0" required>
                            </div>
                            <div class="ac-editcar-field">
                                <label for="carFuel">Fuel Type</label>
                                <select id="carFuel" name="carFuel" required>
                                    <option value="Hybrid" <?php if ($car['fuel_type'] == 'Hybrid') echo 'selected'; ?>>Hybrid</option>
                                    <option value="Petrol" <?php if ($car['fuel_type'] == 'Petrol') echo 'selected'; ?>>Petrol</option>
                                    <option value="Diesel" <?php if ($car['fuel_type'] == 'Diesel') echo 'selected'; ?>>Diesel</option>
                                    <option value="Electric" <?php if ($car['fuel_type'] == 'Electric') echo 'selected'; ?>>Electric</option>
                                </select>
                            </div>
                            <div class="ac-editcar-field">
                                <label for="carTransmission">Transmission</label>
                                <select id="carTransmission" name="carTransmission" required>
                                    <option value="Automatic" <?php if ($car['transmission'] == 'Automatic') echo 'selected'; ?>>Automatic</option>
                                    <option value="Manual" <?php if ($car['transmission'] == 'Manual') echo 'selected'; ?>>Manual</option>
                                </select>
                            </div>
                            <div class="ac-editcar-field">
                                <label for="carMileage">Mileage (km/litre)</label>
                                <input type="text" id="carMileage" name="carMileage" value="<?php echo htmlspecialchars($car['car_mileage']); ?>" required>
                            </div>
                            <div class="ac-editcar-field">
                                <label for="carDescription">Description</label>
                                <textarea id="carDescription" name="carDescription" rows="4" required><?php echo htmlspecialchars($car['description']); ?></textarea>
                            </div>
                            <div class="ac-editcar-actions">
                                <button type="submit" class="ac-editcar-save-btn"><i class="fas fa-save"></i> Save Changes</button>
                                <a href="ManageCars.php" class="ac-editcar-cancel-btn">Cancel</a>
                            </div>
                        </div>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </section>
</main>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Change car image preview
        const imgPreview = document.getElementById('acEditCarImgPreview');
        const imgInput = document.getElementById('acEditCarImgInput');
        const imgBtn = document.getElementById('acEditCarChangeImgBtn');
        if (imgBtn && imgInput && imgPreview) {
            imgBtn.addEventListener('click', function() {
                imgInput.click();
            });
            imgInput.addEventListener('change', function() {
                if (imgInput.files && imgInput.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        imgPreview.src = e.target.result;
                    };
                    reader.readAsDataURL(imgInput.files[0]);
                }
            });
        }
    });
</script>
<script src="../assets/js/app.js"></script>
<script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
</body>
</html>