<?php
session_start();
// If not logged in or not customer, redirect to login
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'customer') {
    header("Location: Login.php");
    exit;
}
$profile_photo = (isset($_SESSION['profile_photo']) && !empty($_SESSION['profile_photo']))
    ? "../" . $_SESSION['profile_photo']
    : "../assets/images/car-4.jpg";

// Connect to DB
require_once '../config/db.php';
$user_id = $_SESSION['user_id'];
$reservations = [];
$message = "";

// Handle delete action
if (isset($_POST['delete_id']) && is_numeric($_POST['delete_id'])) {
    $delete_id = intval($_POST['delete_id']);
    $del_stmt = $conn->prepare("DELETE FROM car_reservations WHERE id = ? AND user_id = ?");
    $del_stmt->bind_param("ii", $delete_id, $user_id);
    if ($del_stmt->execute() && $del_stmt->affected_rows > 0) {
        $message = '<div class="mybooking-alert mybooking-alert--success">
            <span class="mybooking-alert__icon"><i class="fas fa-check-circle"></i></span>
            Booking deleted successfully.
        </div>';
    } else {
        $message = '<div class="mybooking-alert mybooking-alert--error">
            <span class="mybooking-alert__icon"><i class="fas fa-times-circle"></i></span>
            Could not delete booking. Only pending bookings can be deleted.
        </div>';
    }
    $del_stmt->close();
}

// Handle edit form submission
if (
    isset($_POST['edit_id'], $_POST['edit_pick_up_location'], $_POST['edit_pick_up_date'], $_POST['edit_pick_up_time'],
        $_POST['edit_drop_off_date'], $_POST['edit_drop_off_time'])
    && is_numeric($_POST['edit_id'])
) {
    $edit_id = intval($_POST['edit_id']);
    $pick_up_location = trim($_POST['edit_pick_up_location']);
    $custom_pickup = trim($_POST['edit_custom_pickup'] ?? '');
    if ($pick_up_location === 'other' && $custom_pickup !== '') $pick_up_location = $custom_pickup;

    $pick_up_date = $_POST['edit_pick_up_date'];
    $pick_up_time = $_POST['edit_pick_up_time'];
    $drop_off_date = $_POST['edit_drop_off_date'];
    $drop_off_time = $_POST['edit_drop_off_time'];
    $note = trim($_POST['edit_note'] ?? '');

    $update_stmt = $conn->prepare(
        "UPDATE car_reservations SET pick_up_location=?, pick_up_date=?, pick_up_time=?, drop_off_date=?, drop_off_time=?, note=? 
         WHERE id=? AND user_id=?"
    );
    $update_stmt->bind_param(
        "ssssssii",
        $pick_up_location, $pick_up_date, $pick_up_time, $drop_off_date, $drop_off_time, $note, $edit_id, $user_id
    );
    if ($update_stmt->execute() && $update_stmt->affected_rows > 0) {
        header("Location: CustomerBookings.php");
        exit;
    } else {
        $message = '<div class="mybooking-alert mybooking-alert--error">
            <span class="mybooking-alert__icon"><i class="fas fa-times-circle"></i></span>
            Could not update booking. Only pending bookings can be edited.
        </div>';
    }
    $update_stmt->close();
}

// Fetch reservations for this user (and car info)
$sql = "SELECT r.*, c.car_name, c.year, c.main_photo, c.price_per_day 
        FROM car_reservations r
        JOIN cars c ON r.car_id = c.id
        WHERE r.user_id = ?
        ORDER BY r.created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $row['status'] = $row['status'] ?? 'pending';
    $reservations[] = $row;
}
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings</title>
    <link rel="shortcut icon" href="./assets/logo.svg" type="image/svg+xml">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="mybooking-edit.css">
    <link rel="stylesheet" href="mybooking-alert.css">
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
    <section class="cbook-section">
        <div class="cbook-container">
            <h2 class="cbook-title"><i class="fas fa-car-side"></i> My Bookings</h2>
            <?php echo $message; ?>
            <div class="cbook-list" id="cbookList">
                <?php if (count($reservations) === 0): ?>
                    <div class="cbook-no-bookings" id="cbookNoBookingsMessage">
                        <p>You have no bookings yet.</p>
                    </div>
                <?php else: ?>
                    <?php
                    $editing_id = isset($_GET['edit']) ? intval($_GET['edit']) : null;
                    ?>
                    <?php foreach ($reservations as $reservation): ?>
                    <?php
                    $status = strtolower($reservation['status']);
                    $is_pending = $status == "pending" || empty($status);
                    $status_icon = $is_pending ? '<i class="fas fa-hourglass-half"></i> Pending'
                        : ($status == "approved" ? '<i class="fas fa-check-circle"></i> Approved'
                            : ($status == "canceled" ? '<i class="fas fa-times-circle"></i> Canceled' : htmlspecialchars(ucfirst($status))));
                    $status_class = "cbook-status-" . $status;
                    $pick_up = date('Y-m-d', strtotime($reservation['pick_up_date'])) . ' ' . date('H:i', strtotime($reservation['pick_up_time']));
                    $drop_off = date('Y-m-d', strtotime($reservation['drop_off_date'])) . ' ' . date('H:i', strtotime($reservation['drop_off_time']));
                    ?>

                    <?php if ($editing_id === intval($reservation['id']) && $is_pending): ?>
                    <!-- EDIT FORM, styled with new classes -->
                    <form class="mybooking-edit-panel" method="post" onsubmit="return confirm('Save changes to this booking?');">
                        <input type="hidden" name="edit_id" value="<?php echo $reservation['id']; ?>">
                        <label class="mybooking-edit-label" for="edit_pick_up_location_<?php echo $reservation['id']; ?>">Pick Up Location</label>
                        <select id="edit_pick_up_location_<?php echo $reservation['id']; ?>" name="edit_pick_up_location" class="mybooking-edit-select" required>
                            <option value="office" <?php if (strtolower($reservation['pick_up_location']) == 'our office') echo 'selected'; ?>>Our Office</option>
                            <option value="other" <?php if (strtolower($reservation['pick_up_location']) != 'our office') echo 'selected'; ?>>Pick up of your choice</option>
                        </select>
                        <div id="edit_custom_pickup_group_<?php echo $reservation['id']; ?>" style="display:<?php echo (strtolower($reservation['pick_up_location']) != 'our office') ? 'block' : 'none'; ?>">
                            <label class="mybooking-edit-label" for="edit_custom_pickup_<?php echo $reservation['id']; ?>">Enter Preferred Pick Up Location</label>
                            <input id="edit_custom_pickup_<?php echo $reservation['id']; ?>" name="edit_custom_pickup" type="text" class="mybooking-edit-input" value="<?php echo htmlspecialchars($reservation['pick_up_location'] != 'Our Office' ? $reservation['pick_up_location'] : ''); ?>">
                        </div>
                        <div class="mybooking-edit-row">
                            <div>
                                <label class="mybooking-edit-label" for="edit_pick_up_date_<?php echo $reservation['id']; ?>">Pick Up Date</label>
                                <input id="edit_pick_up_date_<?php echo $reservation['id']; ?>" name="edit_pick_up_date" type="date" class="mybooking-edit-input" value="<?php echo htmlspecialchars($reservation['pick_up_date']); ?>" required>
                            </div>
                            <div>
                                <label class="mybooking-edit-label" for="edit_pick_up_time_<?php echo $reservation['id']; ?>">Pick Up Time</label>
                                <input id="edit_pick_up_time_<?php echo $reservation['id']; ?>" name="edit_pick_up_time" type="time" class="mybooking-edit-input" value="<?php echo htmlspecialchars($reservation['pick_up_time']); ?>" required>
                            </div>
                        </div>
                        <div class="mybooking-edit-row">
                            <div>
                                <label class="mybooking-edit-label" for="edit_drop_off_date_<?php echo $reservation['id']; ?>">Drop Off Date</label>
                                <input id="edit_drop_off_date_<?php echo $reservation['id']; ?>" name="edit_drop_off_date" type="date" class="mybooking-edit-input" value="<?php echo htmlspecialchars($reservation['drop_off_date']); ?>" required>
                            </div>
                            <div>
                                <label class="mybooking-edit-label" for="edit_drop_off_time_<?php echo $reservation['id']; ?>">Drop Off Time</label>
                                <input id="edit_drop_off_time_<?php echo $reservation['id']; ?>" name="edit_drop_off_time" type="time" class="mybooking-edit-input" value="<?php echo htmlspecialchars($reservation['drop_off_time']); ?>" required>
                            </div>
                        </div>
                        <div>
                            <label class="mybooking-edit-label" for="edit_note_<?php echo $reservation['id']; ?>">Note (optional)</label>
                            <textarea id="edit_note_<?php echo $reservation['id']; ?>" name="edit_note" class="mybooking-edit-textarea"><?php echo htmlspecialchars($reservation['note']); ?></textarea>
                        </div>
                        <div class="mybooking-edit-actions">
                            <button type="submit" class="mybooking-edit-btn">Save</button>
                            <a href="CustomerBookings.php" class="mybooking-edit-cancel mybooking-edit-btn">Cancel</a>
                        </div>
                    </form>
                    <script>
                        document.addEventListener('DOMContentLoaded', function(){
                            var sel = document.getElementById('edit_pick_up_location_<?php echo $reservation['id']; ?>');
                            var group = document.getElementById('edit_custom_pickup_group_<?php echo $reservation['id']; ?>');
                            sel.addEventListener('change', function(){
                                if(sel.value === 'other'){ group.style.display='block'; group.querySelector('input').required=true;}
                                else{ group.style.display='none'; group.querySelector('input').required=false;}
                            });
                        });
                    </script>
                <?php else: ?>
                    <div class="cbook-item" data-status="<?php echo htmlspecialchars($status); ?>">
                        <div class="cbook-car-img-wrap">
                            <img src="<?php echo '../' . htmlspecialchars($reservation['main_photo']); ?>" alt="<?php echo htmlspecialchars($reservation['car_name']); ?>" class="cbook-car-img">
                        </div>
                        <div class="cbook-info">
                            <h3 class="cbook-car-title">
                                <?php echo htmlspecialchars($reservation['car_name']); ?>
                                <span class="cbook-car-year"><?php echo htmlspecialchars($reservation['year']); ?></span>
                            </h3>
                            <div class="cbook-details">
                                <div><i class="fas fa-calendar-alt"></i> <strong>Pick Up:</strong> <?php echo htmlspecialchars($pick_up); ?></div>
                                <div><i class="fas fa-calendar-alt"></i> <strong>Drop Off:</strong> <?php echo htmlspecialchars($drop_off); ?></div>
                                <div><i class="fas fa-map-marker-alt"></i> <strong>Pick Up Location:</strong> <?php echo htmlspecialchars($reservation['pick_up_location']); ?></div>
                                <div><i class="fas fa-money-check-alt"></i> <strong>GH₵ <?php echo htmlspecialchars($reservation['price_per_day']); ?>/day</strong></div>
                            </div>
                            <?php if (!empty($reservation['note'])): ?>
                                <div class="cbook-note">
                                    <i class="fas fa-sticky-note"></i>
                                    <span><strong>Note:</strong> <?php echo htmlspecialchars($reservation['note']); ?></span>
                                </div>
                            <?php endif; ?>
                            <div class="cbook-status <?php echo $status_class; ?>">
                                <?php echo $status_icon; ?>
                            </div>
                            <div class="cbook-actions">
                                <?php if ($is_pending): ?>
                                    <form method="get" style="display:inline;">
                                        <input type="hidden" name="edit" value="<?php echo $reservation['id']; ?>">
                                        <button class="cbook-edit-btn" type="submit"><i class="fas fa-edit"></i> Edit</button>
                                    </form>
                                    <form method="post" style="display:inline;" onsubmit="return confirm('Delete this booking?');">
                                        <input type="hidden" name="delete_id" value="<?php echo $reservation['id']; ?>">
                                        <button class="cbook-delete-btn" type="submit"><i class="fas fa-trash-alt"></i> Delete</button>
                                    </form>
                                <?php else: ?>
                                    <button class="cbook-edit-btn" disabled title="You can't edit a <?php echo htmlspecialchars($status); ?> booking"><i class="fas fa-edit"></i> Edit</button>
                                    <button class="cbook-delete-btn" disabled title="You can't delete a <?php echo htmlspecialchars($status); ?> booking"><i class="fas fa-trash-alt"></i> Delete</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                <?php endforeach; ?>
                <?php endif; ?>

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