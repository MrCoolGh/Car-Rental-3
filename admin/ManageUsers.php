<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
// Only allow admins
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: Login.php");
    exit;
}
require_once '../config/db.php';

// Use admin's uploaded profile photo or fallback to default
$profile_photo = (isset($_SESSION['profile_photo']) && !empty($_SESSION['profile_photo']))
    ? "../" . $_SESSION['profile_photo']
    : "../assets/images/car-4.jpg";

// Fetch all users for table
$users = [];
$sql = "SELECT id, firstname, lastname, email, phone, user_type, profile_photo, created_at FROM users ORDER BY created_at DESC";
$result = $conn->query($sql);
if (!$result) {
    die("Database query failed: " . $conn->error . " | Query: $sql");
}
while ($row = $result->fetch_assoc()) {
    $users[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users</title>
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
<header class="header" data-header>
    <div class="container">
        <div class="overlay" data-overlay></div>
        <a href="#" class="logo">
            <img src="../assets/images/logo.svg" alt="Ridex logo">
        </a>
        <nav class="navbar" data-navbar>
            <ul class="navbar-list">
                <li>
                    <a href="AdminPage.php" class="navbar-link" data-nav-link>Home</a>
                </li>
                <li>
                    <a href="AdminBookings.php" class="navbar-link" data-nav-link>Bookings</a>
                </li>
                <li>
                    <a href="AdminAddCar.php" class="navbar-link " data-nav-link>Add Car</a>
                </li>
                <li>
                    <a href="ManageUsers.php" class="navbar-link active-link" data-nav-link>Users</a>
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
    <div class="admin-main-container">
        <div class="admin-title-row">
            <div class="admin-title">
                <a href="Master.php"><i class="fas fa-users"></i> Users</a>
            </div>

            <div class="admin-search-box">
                <input type="text" id="userSearchInput" class="admin-search-input" placeholder="Search by name, email...">
                <button class="user-action-btn" style="padding:0.48rem 1.1rem;" onclick="searchUsers()"><i class="fas fa-search"></i> Search</button>
            </div>
        </div>

        <div style="overflow-x:auto;">
            <table class="user-table" id="usersTable">
                <thead>
                <tr>
                    <th>Avatar</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Role</th>
                    <th>Joined</th>
                </tr>
                </thead>
                <tbody id="usersTableBody">
                <?php foreach ($users as $user): ?>
                    <tr data-user-id="<?php echo $user['id']; ?>">
                        <td>
                            <img src="<?php echo !empty($user['profile_photo']) ? '../' . htmlspecialchars($user['profile_photo']) : 'assets/images/default-avatar.png'; ?>"
                                 class="user-avatar" alt="User">
                        </td>
                        <td><?php echo htmlspecialchars(trim($user['firstname'] . ' ' . $user['lastname'])); ?></td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td><?php echo htmlspecialchars($user['phone']); ?></td>
                        <td>
                            <span class="user-status<?php echo ($user['user_type'] === 'admin') ? ' admin' : ''; ?> role-label">
                                <?php echo ucfirst($user['user_type']); ?>
                            </span>
                        </td>
                        <td><?php echo htmlspecialchars(date('Y-m-d', strtotime($user['created_at']))); ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>



<script>
    function searchUsers() {
        alert('User search not implemented. Use SQL LIKE in backend for real search.');
    }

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