<?php
session_start();
if (!isset($_SESSION['user_id']) || (isset($_SESSION['role']) && $_SESSION['role'] !== 'customer')) {
    header("Location: Login.php");
    exit;
}
require_once '../config/db.php';

$user_id = $_SESSION['user_id'];
$msg = "";

// Fetch latest user info for form display
$stmt = $conn->prepare("SELECT firstname, lastname, phone, email, profile_photo FROM users WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($firstname, $lastname, $phone, $email, $profile_photo);
$stmt->fetch();
$stmt->close();

// Handle profile UPDATE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['profile_update'])) {
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $email_new = trim($_POST['email']);
    $profile_photo_path = $profile_photo;

    // Handle profile photo upload
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/jpg', 'image/webp'];
        $file_type = $_FILES['profile_picture']['type'];
        if (in_array($file_type, $allowed_types)) {
            $ext = pathinfo($_FILES['profile_picture']['name'], PATHINFO_EXTENSION);
            $new_filename = uniqid('profile_', true) . '.' . $ext;
            $target_dir = '../assets/images/profiles/';
            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0755, true);
            }
            $target_file = $target_dir . $new_filename;
            if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], $target_file)) {
                $profile_photo_path = 'assets/images/profiles/' . $new_filename;
            }
        }
    }

    // Split name into firstname, lastname (if space present)
    $name_parts = explode(' ', $name, 2);
    $firstname_new = $name_parts[0];
    $lastname_new = isset($name_parts[1]) ? $name_parts[1] : '';

    // Update DB
    $stmt = $conn->prepare("UPDATE users SET firstname=?, lastname=?, phone=?, email=?, profile_photo=? WHERE id=?");
    $stmt->bind_param("sssssi", $firstname_new, $lastname_new, $phone, $email_new, $profile_photo_path, $user_id);
    if ($stmt->execute()) {
        $msg = "Profile updated successfully!";
        $_SESSION['firstname'] = $firstname_new;
        $_SESSION['lastname'] = $lastname_new;
        $_SESSION['phone'] = $phone;
        $_SESSION['email'] = $email_new;
        $_SESSION['profile_photo'] = $profile_photo_path;
        $firstname = $firstname_new;
        $lastname = $lastname_new;
        $profile_photo = $profile_photo_path;
        $email = $email_new;
    } else {
        $msg = "Profile update failed: " . htmlspecialchars($stmt->error);
    }
    $stmt->close();
}

// Handle PASSWORD CHANGE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    $stmt = $conn->prepare("SELECT password FROM users WHERE id=?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($db_password);
    $stmt->fetch();
    $stmt->close();

    if (!password_verify($current_password, $db_password)) {
        $msg = "Current password is incorrect.";
    } elseif ($new_password !== $confirm_password) {
        $msg = "New passwords do not match.";
    } elseif (strlen($new_password) < 6) {
        $msg = "New password must be at least 6 characters.";
    } else {
        $new_password_hash = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET password=? WHERE id=?");
        $stmt->bind_param("si", $new_password_hash, $user_id);
        if ($stmt->execute()) {
            $msg = "Password updated successfully!";
        } else {
            $msg = "Password update failed: " . htmlspecialchars($stmt->error);
        }
        $stmt->close();
    }
}

// Use latest info for display
$profile_photo_url = !empty($profile_photo) ? "../" . $profile_photo : "../assets/images/car-5.jpg";
$name_full = trim($firstname . ' ' . $lastname);

// For JS prefill
$name_js = htmlspecialchars($name_full, ENT_QUOTES);
$phone_js = htmlspecialchars($phone, ENT_QUOTES);
$email_js = htmlspecialchars($email, ENT_QUOTES);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile</title>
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
                    <a href="AdminPage.php" class="navbar-link " data-nav-link>Home</a>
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
                <img src="<?php echo htmlspecialchars($profile_photo_url); ?>" alt="Profile" class="header-profile-avatar" id="profileAvatarNav">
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
    <div class="profile-panel-container">
        <div class="profile-card">
            <h2 class="profile-title">My Profile</h2>
            <?php if ($msg): ?>
                <div class="msg" style="color:#155724;background:#d4edda;padding:10px;border-radius:5px;margin-bottom:10px;"><?php echo htmlspecialchars($msg); ?></div>
            <?php endif; ?>
            <form id="profileForm" enctype="multipart/form-data" method="post" autocomplete="off">
                <div class="profile-avatar-wrap">
                    <img src="<?php echo htmlspecialchars($profile_photo_url); ?>" alt="Profile Picture" class="profile-avatar" id="profileAvatarPreview">
                    <input type="file" accept="image/*" class="profile-avatar-input" id="profileAvatarInput" name="profile_picture">
                </div>
                <div class="profile-form-group">
                    <span class="profile-current-label">Current: <?php echo htmlspecialchars($name_full); ?></span>
                    <label for="profileName"><i class="fas fa-user"></i> Change Name</label>
                    <input type="text" id="profileName" name="name" class="profile-form-input" placeholder="Your Name" value="<?php echo htmlspecialchars($name_full); ?>">
                </div>
                <div class="profile-form-group">
                    <span class="profile-current-label">Current: <?php echo htmlspecialchars($phone); ?></span>
                    <label for="profilePhone"><i class="fas fa-phone"></i> Change Phone Number</label>
                    <input type="tel" id="profilePhone" name="phone" class="profile-form-input" placeholder="Your Phone Number" pattern="[0-9+\s\-]{7,}" value="<?php echo htmlspecialchars($phone); ?>">
                </div>
                <div class="profile-form-group">
                    <span class="profile-current-label">Current: <?php echo htmlspecialchars($email); ?></span>
                    <label for="profileEmail"><i class="fas fa-envelope"></i> Change Email</label>
                    <input type="email" id="profileEmail" name="email" class="profile-form-input" placeholder="Your Email" value="<?php echo htmlspecialchars($email); ?>">
                </div>
                <button type="submit" name="profile_update" class="profile-form-btn">Save Changes</button>
            </form>
        </div>
        <div class="change-password-card">
            <div class="change-password-title"><i class="fas fa-key"></i> Change Password</div>
            <form id="changePasswordForm" method="post" autocomplete="off">
                <div class="change-password-group">
                    <label for="currentPassword" class="change-password-label"><i class="fas fa-lock"></i> Current Password</label>
                    <input type="password" id="currentPassword" name="current_password" class="change-password-input" required>
                </div>
                <div class="change-password-group">
                    <label for="newPassword" class="change-password-label"><i class="fas fa-lock-open"></i> New Password</label>
                    <input type="password" id="newPassword" name="new_password" class="change-password-input" required>
                </div>
                <div class="change-password-group">
                    <label for="confirmPassword" class="change-password-label"><i class="fas fa-lock"></i> Confirm New Password</label>
                    <input type="password" id="confirmPassword" name="confirm_password" class="change-password-input" required>
                </div>
                <button type="submit" name="change_password" class="change-password-btn">Update Password</button>
            </form>
        </div>
    </div>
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

        // Prefill fields with latest info (if JS is needed, here for reference)
        document.getElementById('profileName').value = "<?php echo $name_js; ?>";
        document.getElementById('profilePhone').value = "<?php echo $phone_js; ?>";
        document.getElementById('profileEmail').value = "<?php echo $email_js; ?>";
    });
</script>
<script src="../assets/js/app.js"></script>
<script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>

</body>
</html>