<?php
session_start();
// Only allow admins
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: Login.php");
    exit;
}
$profile_photo = (isset($_SESSION['profile_photo']) && !empty($_SESSION['profile_photo']))
    ? "../" . $_SESSION['profile_photo']
    : "../assets/images/car-4.jpg";

require_once '../config/db.php';

// Handle delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_car_id'])) {
    $car_id = intval($_POST['delete_car_id']);
    $stmt = $conn->prepare("DELETE FROM cars WHERE id = ?");
    $stmt->bind_param("i", $car_id);
    $stmt->execute();
    $stmt->close();
    header("Location: ManageCars.php?msg=Car+deleted+successfully");
    exit;
}

// Fetch cars (all cars, no hide/show logic)
$cars = [];
$result = $conn->query("SELECT * FROM cars ORDER BY id DESC");
while ($row = $result->fetch_assoc()) {
    $cars[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Cars</title>
    <link rel="shortcut icon" href="./assets/logo.svg" type="image/svg+xml">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="manage-cars-modern.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600&family=Open+Sans&display=swap"
          rel="stylesheet">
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
    <section class="mc-cars-section">
        <div class="mc-cars-container">
            <div class="mc-cars-header">
                <h2><i class="fas fa-car"></i> Manage Cars</h2>
                <a href="AdminAddCar.php" class="mc-add-car-btn"><i class="fas fa-plus"></i> Add New Car</a>
            </div>
            <?php if (isset($_GET['msg'])): ?>
                <div class="mc-cars-msg"><?php echo htmlspecialchars($_GET['msg']); ?></div>
            <?php endif; ?>
            <div class="mc-cars-list" id="mcCarsList">
                <?php if (empty($cars)): ?>
                    <div class="mc-no-cars" id="mcNoCarsMessage">
                        <p>No cars posted.</p>
                    </div>
                <?php else: foreach ($cars as $car): ?>
                    <div class="mc-car-card" data-car-id="<?php echo $car['id']; ?>">
                        <div class="mc-car-img-wrap">
                            <img src="../<?php echo htmlspecialchars($car['main_photo']); ?>" alt="<?php echo htmlspecialchars($car['car_name']); ?>" class="mc-car-img">
                        </div>
                        <div class="mc-car-info">
                            <div class="mc-car-title-row">
                                <h3 class="mc-car-title"><?php echo htmlspecialchars($car['car_name']); ?> <span class="mc-car-year"><?php echo htmlspecialchars($car['year']); ?></span></h3>
                            </div>
                            <ul class="mc-car-features">
                                <li><i class="fas fa-user-friends"></i> <?php echo htmlspecialchars($car['num_people']); ?> People</li>
                                <li><i class="fas fa-bolt"></i> <?php echo htmlspecialchars($car['fuel_type']); ?></li>
                                <li><i class="fas fa-tachometer-alt"></i> <?php echo htmlspecialchars($car['car_mileage']); ?></li>
                                <li><i class="fas fa-cogs"></i> <?php echo htmlspecialchars($car['transmission']); ?></li>
                            </ul>
                            <div class="mc-car-price-row">
                                <div class="mc-car-price">
                                    <strong>GH₵ <?php echo htmlspecialchars($car['price_per_day']); ?></strong> <span>/ Day</span>
                                </div>
                            </div>
                            <div class="mc-car-description">
                                <p><?php echo htmlspecialchars($car['description']); ?></p>
                            </div>
                            <div class="mc-car-actions">
                                <a href="CarsEdit.php?id=<?php echo $car['id']; ?>" class="mc-car-edit-btn"><i class="fas fa-edit"></i> Edit</a>
                                <form method="post" style="display:inline;">
                                    <input type="hidden" name="delete_car_id" value="<?php echo $car['id']; ?>">
                                    <button type="submit" class="mc-car-delete-btn" onclick="return confirm('Delete this car? This cannot be undone.')"><i class="fas fa-trash"></i> Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; endif; ?>
            </div>
        </div>
    </section>
</main>


<script>
    // Profile dropdown logic
    document.addEventListener('DOMContentLoaded', function() {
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
    });
</script>
<script src="../assets/js/app.js"></script>
<script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
</body>
</html>