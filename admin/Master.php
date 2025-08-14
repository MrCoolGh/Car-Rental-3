<?php
session_start();
// Only allow admin or master
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_type'], ['admin'])) {
    header("Location: Login.php");
    exit;
}
require_once '../config/db.php';

$profile_photo = (isset($_SESSION['profile_photo']) && !empty($_SESSION['profile_photo']))
    ? "../" . $_SESSION['profile_photo']
    : "../assets/images/car-4.jpg";

$msg = '';
$edit_user = null;

// Get master/admin full name for nav
$user_fullname = '';
if (isset($_SESSION['user_id'])) {
    $uid = intval($_SESSION['user_id']);
    $stmt = $conn->prepare("SELECT firstname, lastname FROM users WHERE id = ?");
    $stmt->bind_param("i", $uid);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $result->num_rows === 1) {
        $u = $result->fetch_assoc();
        $user_fullname = trim($u['firstname'] . ' ' . $u['lastname']);
    }
    $stmt->close();
}

// Handle Edit: Load user data to edit
if (isset($_GET['edit_user']) && $_SESSION['user_type'] === 'admin') {
    $edit_id = intval($_GET['edit_user']);
    $stmt = $conn->prepare("SELECT id, firstname, lastname, email, phone, user_type FROM users WHERE id = ?");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $result->num_rows === 1) {
        $edit_user = $result->fetch_assoc();
    }
    $stmt->close();
}

// Handle POST actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Add user
    if (isset($_POST['add_user'])) {
        $firstname = trim($_POST['firstname']);
        $lastname = trim($_POST['lastname']);
        $email = trim($_POST['email']);
        $phone = trim($_POST['phone']);
        $password = password_hash(trim($_POST['password']), PASSWORD_DEFAULT);
        $role = $_POST['role'];
        $created_at = date("Y-m-d H:i:s");
        $stmt = $conn->prepare("INSERT INTO users (firstname, lastname, email, phone, password, user_type, profile_photo, created_at) VALUES (?, ?, ?, ?, ?, ?, '', ?)");
        $stmt->bind_param("sssssss", $firstname, $lastname, $email, $phone, $password, $role, $created_at);
        if ($stmt->execute()) {
            $msg = "User added successfully.";
        } else {
            $msg = "Failed to add user: " . $conn->error;
        }
        $stmt->close();
    }
    // Edit user (only master)
    if (isset($_POST['edit_user_submit']) && $_SESSION['user_type'] === 'admin') {
        $edit_id = intval($_POST['edit_id']);
        $firstname = trim($_POST['edit_firstname']);
        $lastname = trim($_POST['edit_lastname']);
        $email = trim($_POST['edit_email']);
        $phone = trim($_POST['edit_phone']);
        $role = $_POST['edit_role'];
        $stmt = $conn->prepare("UPDATE users SET firstname=?, lastname=?, email=?, phone=?, user_type=? WHERE id=?");
        $stmt->bind_param("sssssi", $firstname, $lastname, $email, $phone, $role, $edit_id);
        if ($stmt->execute()) {
            $msg = "User details updated.";
        } else {
            $msg = "Failed to update user: " . $conn->error;
        }
        $stmt->close();
    }
    // Delete user
    if (isset($_POST['delete_user_id'])) {
        $uid = intval($_POST['delete_user_id']);
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $uid);
        if ($stmt->execute()) {
            $msg = "User deleted successfully.";
        } else {
            $msg = "Failed to delete user.";
        }
        $stmt->close();
    }
    // Change user role (only if master, can also use edit now)
    if ($_SESSION['user_type'] === 'admin' && isset($_POST['change_role_user_id'])) {
        $uid = intval($_POST['change_role_user_id']);
        $role = $_POST['new_role'];
        $stmt = $conn->prepare("UPDATE users SET user_type=? WHERE id=?");
        $stmt->bind_param("si", $role, $uid);
        if ($stmt->execute()) {
            $msg = "User role updated.";
        } else {
            $msg = "Failed to update role.";
        }
        $stmt->close();
    }
    // After any POST, reload edit modal if needed
    if (isset($_POST['edit_user_submit'])) {
        header("Location: master.php");
        exit;
    }
}

// Search filter
$search_query = '';
$where_sql = '';
$params = [];
$types = '';
if (isset($_GET['search']) && trim($_GET['search']) !== '') {
    $search_query = trim($_GET['search']);
    $where_sql = "WHERE firstname LIKE ? OR lastname LIKE ? OR email LIKE ? OR phone LIKE ?";
    $like = '%' . $search_query . '%';
    $params = [$like, $like, $like, $like];
    $types = 'ssss';
}

// Users list
$users = [];
if ($where_sql) {
    $sql = "SELECT * FROM users $where_sql ORDER BY id DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
    if (!$result) die("SQL Error: " . $conn->error);
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
    $stmt->close();
} else {
    $result = $conn->query("SELECT * FROM users ORDER BY id DESC");
    if (!$result) die("SQL Error: " . $conn->error);
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Users</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/master.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css"/>
</head>
<body>
<header class="up-header">
    <div class="up-header-bar">
        <div class="up-header-logo-group">
            <span class="up-header-title">User Management</span>
        </div>
        <nav class="up-nav">
            <a href="ManageUsers.php" class="up-nav-link">
                <i class="fas fa-tachometer-alt"></i>
                Admin Dashboard
            </a>
        </nav>
        <div class="up-header-profile">
            <img src="<?php echo htmlspecialchars($profile_photo); ?>" alt="Profile" class="up-header-avatar">
            <span class="up-header-name"><?php echo htmlspecialchars($user_fullname); ?></span>
            <a href="../public/Login.php" class="up-header-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>
</header>
<main class="up-main">
    <?php if ($msg): ?>
        <div class="up-alert"><?php echo htmlspecialchars($msg); ?></div>
    <?php endif; ?>
    <section class="up-section">
        <div class="up-panel-header">
            <h2 class="up-panel-title"><i class="fas fa-users"></i> Users</h2>
            <form class="up-searchbar" method="get" action="master.php" autocomplete="off">
                <input type="text" name="search" placeholder="Search users..." value="<?php echo htmlspecialchars($search_query); ?>">
                <?php if ($search_query): ?>
                    <a href="master.php" class="up-searchbar-clear" title="Clear search"><i class="fas fa-times"></i></a>
                <?php endif; ?>
                <button type="submit"><i class="fas fa-search"></i></button>
            </form>
            <button class="up-btn up-btn-add" id="showAddUserModal"><i class="fas fa-user-plus"></i> New User</button>
        </div>
        <div class="up-table-wrap">
            <table class="up-table">
                <thead>
                <tr>
                    <th>ID</th>
                    <th>First</th>
                    <th>Last</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Role</th>
                    <th>Created</th>
                    <?php if ($_SESSION['user_type'] === 'admin'): ?>
                        <th>Edit</th>
                    <?php endif; ?>
                    <?php if ($_SESSION['user_type'] === 'admin'): ?>
                        <th>Change Role</th>
                    <?php endif; ?>
                    <th>Delete</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?php echo $user['id']; ?></td>
                        <td><?php echo htmlspecialchars($user['firstname']); ?></td>
                        <td><?php echo htmlspecialchars($user['lastname']); ?></td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td><?php echo htmlspecialchars($user['phone']); ?></td>
                        <td>
                            <span class="up-badge up-badge-<?php echo htmlspecialchars($user['user_type']); ?>">
                                <?php echo ucfirst($user['user_type']); ?>
                            </span>
                        </td>
                        <td><?php echo htmlspecialchars($user['created_at'] ?? ''); ?></td>
                        <?php if ($_SESSION['user_type'] === 'admin'): ?>
                            <td>
                                <a href="master.php?edit_user=<?php echo $user['id']; ?>" class="up-btn up-btn-sm up-btn-edit"><i class="fas fa-edit"></i> Edit</a>
                            </td>
                        <?php endif; ?>
                        <?php if ($_SESSION['user_type'] === 'admin'): ?>
                            <td>
                                <form method="post" class="up-inline-form">
                                    <input type="hidden" name="change_role_user_id" value="<?php echo $user['id']; ?>">
                                    <select name="new_role" class="up-role-select">
                                        <option value="customer" <?php if($user['user_type']=="customer") echo "selected"; ?>>Customer</option>
                                        <option value="admin" <?php if($user['user_type']=="admin") echo "selected"; ?>>Admin</option>
                                    </select>
                                    <button type="submit" class="up-btn up-btn-sm up-btn-blue"><i class="fas fa-sync"></i></button>
                                </form>
                            </td>
                        <?php endif; ?>
                        <td>
                            <?php if ($user['user_type'] != "admin" || $_SESSION['user_type'] === 'admin'): ?>
                                <form method="post" class="up-inline-form" onsubmit="return confirm('Delete this user?');">
                                    <input type="hidden" name="delete_user_id" value="<?php echo $user['id']; ?>">
                                    <button type="submit" class="up-btn up-btn-sm up-btn-red"><i class="fas fa-trash"></i></button>
                                </form>
                            <?php else: ?>
                                <span class="up-disabled">Not allowed</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Add User Modal -->
        <div class="up-modal" id="addUserModal">
            <div class="up-modal-content">
                <span class="up-modal-close" id="closeAddUserModal">&times;</span>
                <h3>Add New User</h3>
                <form class="up-form" method="post" autocomplete="off">
                    <input type="hidden" name="add_user" value="1">
                    <div class="up-form-row">
                        <label>First Name</label>
                        <input type="text" name="firstname" required>
                    </div>
                    <div class="up-form-row">
                        <label>Last Name</label>
                        <input type="text" name="lastname" required>
                    </div>
                    <div class="up-form-row">
                        <label>Email</label>
                        <input type="email" name="email" required>
                    </div>
                    <div class="up-form-row">
                        <label>Phone</label>
                        <input type="text" name="phone" required>
                    </div>
                    <div class="up-form-row">
                        <label>Password</label>
                        <input type="password" name="password" required>
                    </div>
                    <div class="up-form-row">
                        <label>Role</label>
                        <select name="role">
                            <option value="customer">Customer</option>
                            <option value="admin">Admin</option>
                            <?php if ($_SESSION['user_type'] === 'master'): ?>
                                <option value="master">Master</option>
                            <?php endif; ?>
                        </select>
                    </div>
                    <button type="submit" class="up-btn up-btn-add" style="width:100%"><i class="fas fa-plus"></i> Add User</button>
                </form>
            </div>
        </div>

        <!-- Edit User Modal -->
        <?php if ($edit_user): ?>
            <div class="up-modal" id="editUserModal" style="display:flex;">
                <div class="up-modal-content">
                    <span class="up-modal-close" id="closeEditUserModal">&times;</span>
                    <h3>Edit User</h3>
                    <form class="up-form" method="post" autocomplete="off">
                        <input type="hidden" name="edit_user_submit" value="1">
                        <input type="hidden" name="edit_id" value="<?php echo $edit_user['id']; ?>">
                        <div class="up-form-row">
                            <label>First Name</label>
                            <input type="text" name="edit_firstname" value="<?php echo htmlspecialchars($edit_user['firstname']); ?>" required>
                        </div>
                        <div class="up-form-row">
                            <label>Last Name</label>
                            <input type="text" name="edit_lastname" value="<?php echo htmlspecialchars($edit_user['lastname']); ?>" required>
                        </div>
                        <div class="up-form-row">
                            <label>Email</label>
                            <input type="email" name="edit_email" value="<?php echo htmlspecialchars($edit_user['email']); ?>" required>
                        </div>
                        <div class="up-form-row">
                            <label>Phone</label>
                            <input type="text" name="edit_phone" value="<?php echo htmlspecialchars($edit_user['phone']); ?>" required>
                        </div>
                        <div class="up-form-row">
                            <label>Role</label>
                            <select name="edit_role">
                                <option value="user" <?php if($edit_user['user_type']=="customer") echo "selected"; ?>>Customer</option>
                                <option value="admin" <?php if($edit_user['user_type']=="admin") echo "selected"; ?>>Admin</option>
                            </select>
                        </div>
                        <button type="submit" class="up-btn up-btn-edit" style="width:100%"><i class="fas fa-save"></i> Save Changes</button>
                    </form>
                </div>
            </div>
            <script>
                document.body.style.overflow = "hidden";
                document.getElementById('closeEditUserModal').onclick = function () {
                    window.location.href = 'master.php';
                }
            </script>
        <?php else: ?>
            <script>
                document.body.style.overflow = "";
            </script>
        <?php endif; ?>

    </section>
</main>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Add User Modal
        const addUserModal = document.getElementById('addUserModal');
        const showAddUserModal = document.getElementById('showAddUserModal');
        const closeAddUserModal = document.getElementById('closeAddUserModal');
        showAddUserModal && showAddUserModal.addEventListener('click', () => {
            addUserModal.style.display = 'flex';
        });
        closeAddUserModal && closeAddUserModal.addEventListener('click', () => {
            addUserModal.style.display = 'none';
        });
        window.addEventListener('click', (e) => {
            if (e.target === addUserModal) addUserModal.style.display = 'none';
        });
    });
</script>
</body>
</html>