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

// Connect to DB
require_once '../config/db.php';

// Handle Approve/Cancel
$admin_message = '';
$admin_message_class = '';
$admin_message_icon = '';
if (
    isset($_POST['booking_action'], $_POST['booking_id']) &&
    in_array($_POST['booking_action'], ['approve', 'cancel']) &&
    is_numeric($_POST['booking_id'])
) {
    $booking_id = intval($_POST['booking_id']);
    $action = $_POST['booking_action'];
    $new_status = ($action === 'approve') ? 'approved' : 'canceled';
    $stmt = $conn->prepare("UPDATE car_reservations SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $new_status, $booking_id);
    if ($stmt->execute()) {
        if ($new_status === 'approved') {
            $admin_message = 'Booking Approved!';
            $admin_message_class = 'admin-booking-alert admin-booking-alert--success';
            $admin_message_icon = '<span class="admin-booking-alert__icon"><i class="fas fa-check-circle"></i></span>';
        } else {
            $admin_message = 'Booking Canceled!';
            $admin_message_class = 'admin-booking-alert admin-booking-alert--error';
            $admin_message_icon = '<span class="admin-booking-alert__icon"><i class="fas fa-times-circle"></i></span>';
        }
    } else {
        $admin_message = 'Failed to update booking status.';
        $admin_message_class = 'admin-booking-alert admin-booking-alert--error';
        $admin_message_icon = '<span class="admin-booking-alert__icon"><i class="fas fa-exclamation-circle"></i></span>';
    }
    $stmt->close();
}

// Fetch all reservations with car and user info
$sql = "SELECT r.*, 
               c.car_name, c.year, c.main_photo, c.price_per_day, 
               u.firstname, u.lastname, u.email 
        FROM car_reservations r
        JOIN cars c ON r.car_id = c.id
        JOIN users u ON r.user_id = u.id
        ORDER BY r.created_at DESC";
$reservations = [];
$result = $conn->query($sql);
if (!$result) {
    die("Query failed: " . $conn->error);
}
while ($row = $result->fetch_assoc()) {
    $row['status'] = $row['status'] ?? 'pending';
    $reservations[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Bookings</title>
    <link rel="shortcut icon" href="./assets/logo.svg" type="image/svg+xml">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="admin-booking-alert.css">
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
                    <a href="AdminPage.php" class="navbar-link " data-nav-link>Home</a>
                </li>
                <li>
                    <a href="AdminBookings.php" class="navbar-link active-link" data-nav-link>Bookings</a>
                </li>
                <li>
                    <a href="AdminAddCar.php" class="navbar-link" data-nav-link>Add Car</a>
                </li>
                <li>
                    <a href="ManageUsers.php" class="navbar-link" data-nav-link>Users</a>
                </li>
                <li>
                    <a href="ManageCars.php" class="navbar-link" data-nav-link>Manage Cars</a>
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

<main>
    <section class="admin-bookings-section">
        <div class="container">
            <h2 class="admin-bookings-title">All Customer Bookings</h2>
            <?php if ($admin_message): ?>
                <div class="<?php echo $admin_message_class; ?>">
                    <?php echo $admin_message_icon . $admin_message; ?>
                </div>
            <?php endif; ?>
            <div class="admin-bookings-list" id="adminBookingsList">
                <?php if (empty($reservations)): ?>
                    <div class="admin-no-bookings" id="adminNoBookingsMessage">
                        <p>No bookings available.</p>
                    </div>
                <?php else:
                    foreach ($reservations as $booking):
                        $status = strtolower($booking['status']);
                        $is_pending = $status === 'pending' || $status === '';
                        $is_approved = $status === 'approved';
                        $is_canceled = $status === 'canceled';
                        $pickup_location = htmlspecialchars($booking['pick_up_location']);
                        if ($pickup_location !== 'Our Office') {
                            $pickup_location = 'Pick up of your choice: "' . $pickup_location . '"';
                        }
                        $pick_up = htmlspecialchars($booking['pick_up_date']) . ' ' . date('g:iA', strtotime($booking['pick_up_time']));
                        $drop_off = htmlspecialchars($booking['drop_off_date']) . ' ' . date('g:iA', strtotime($booking['drop_off_time']));
                        $note = trim($booking['note']) !== '' ? htmlspecialchars($booking['note']) : 'No extra message.';
                        $status_class = $is_pending ? 'admin-booking-status-pending' : ($is_approved ? 'admin-booking-status-approved' : 'admin-booking-status-canceled');
                        $customer_name = htmlspecialchars($booking['firstname'] . ' ' . $booking['lastname']);
                        $customer_email = htmlspecialchars($booking['email']);
                        $car_img = !empty($booking['main_photo']) ? '../'.htmlspecialchars($booking['main_photo']) : '../assets/images/car-4.jpg';
                        ?>
                        <div class="admin-booking-item" data-booking-id="<?php echo $booking['id']; ?>">
                            <div class="admin-booking-car-img-wrap">
                                <img src="<?php echo $car_img; ?>" alt="<?php echo htmlspecialchars($booking['car_name']); ?>" class="admin-booking-car-img">
                            </div>
                            <div class="admin-booking-info">
                                <h3 class="admin-booking-car-title">
                                    <?php echo htmlspecialchars($booking['car_name']); ?>
                                    <span class="admin-booking-car-year"><?php echo htmlspecialchars($booking['year']); ?></span>
                                </h3>
                                <div class="admin-booking-details">
                                    <span><i class="fas fa-user"></i> <strong>Customer:</strong> <?php echo $customer_name; ?> (<?php echo $customer_email; ?>)</span>
                                    <span><i class="fas fa-calendar-alt"></i> <strong>Pick Up:</strong> <?php echo $pick_up; ?></span>
                                    <span><i class="fas fa-calendar-alt"></i> <strong>Drop Off:</strong> <?php echo $drop_off; ?></span>
                                    <span><i class="fas fa-map-marker-alt"></i> <strong>Pick Up Location:</strong> <?php echo $pickup_location; ?></span>
                                    <span><i class="fas fa-money-check-alt"></i> <strong>GH₵ <?php echo htmlspecialchars($booking['price_per_day']); ?>/day</strong></span>
                                </div>
                                <div class="admin-booking-message-area">
                                    <span class="admin-booking-message-label"><i class="fas fa-comment-dots"></i> Customer Note:</span>
                                    <div class="admin-booking-message-box">
                                        <?php echo $note; ?>
                                    </div>
                                </div>
                                <div class="admin-booking-status <?php echo $status_class; ?>">
                                    <?php echo ucfirst($status); ?>
                                </div>
                                <div class="admin-booking-actions">
                                    <form method="post" style="display:inline;">
                                        <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                                        <input type="hidden" name="booking_action" value="approve">
                                        <button type="submit" class="admin-approve-btn" <?php if ($is_approved) echo 'disabled'; ?>><i class="fas fa-check"></i> Approve</button>
                                    </form>
                                    <form method="post" style="display:inline;">
                                        <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                                        <input type="hidden" name="booking_action" value="cancel">
                                        <button type="submit" class="admin-cancel-btn" <?php if ($is_canceled) echo 'disabled'; ?>><i class="fas fa-times"></i> Cancel</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach;
                endif; ?>
            </div>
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
</script>
<script src="../assets/js/app.js"></script>
<script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
</body>
</html>