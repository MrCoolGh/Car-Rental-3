<?php
// Place this PHP block at the very TOP of the file (before DOCTYPE)
global $conn;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once '../config/db.php'; // Database connection

    // Retrieve and sanitize POST data
    $firstname = trim($_POST['firstname']);
    $lastname = trim($_POST['lastname']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];
    $user_type = isset($_POST['user_type']) ? $_POST['user_type'] : 'customer';

    // Hash the password
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // Check if email already exists
    $check_stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check_stmt->bind_param("s", $email);
    $check_stmt->execute();
    $check_stmt->store_result();
    if ($check_stmt->num_rows > 0) {
        echo "<script>alert('This email is already registered. Please use another email or login.');</script>";
        $check_stmt->close();
    } else {
        $check_stmt->close();

        // Handle profile photo upload
        $profile_photo = null;
        if (isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] === UPLOAD_ERR_OK) {
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/jpg', 'image/webp'];
            $file_type = $_FILES['profile_photo']['type'];
            if (in_array($file_type, $allowed_types)) {
                $ext = pathinfo($_FILES['profile_photo']['name'], PATHINFO_EXTENSION);
                $new_filename = uniqid('profile_', true) . '.' . $ext;
                // Save to htdocs/uploads
                $target_dir = $_SERVER['DOCUMENT_ROOT'] . '../assets/images/profiles/';
                if (!is_dir($target_dir)) {
                    mkdir($target_dir, 0755, true);
                }
                $target_file = $target_dir . $new_filename;
                if (move_uploaded_file($_FILES['profile_photo']['tmp_name'], $target_file)) {
                    // Save relative path (for database and HTML use)
                    $profile_photo = 'assets/images/profiles/' . $new_filename;
                }
            }
        }

        // Insert user into the database
        $stmt = $conn->prepare("INSERT INTO users (firstname, lastname, email, phone, password, profile_photo, user_type) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssss", $firstname, $lastname, $email, $phone, $password_hash, $profile_photo, $user_type);

        if ($stmt->execute()) {
            echo "<script>alert('Registration successful! You can now log in.'); window.location='Login.php';</script>";
            exit;
        } else {
            echo "<script>alert('Registration failed: " . htmlspecialchars($stmt->error) . "');</script>";
        }

        $stmt->close();
    }
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <link rel="shortcut icon" href="/assets/images/car-4.jpg" type="image/svg+xml">
    <link rel="stylesheet" href="../assets/css/style.css">
    <!-- NEW SIGNUP CSS -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600&family=Open+Sans&display=swap"
          rel="stylesheet">
</head>

<body>
<!-- ... rest of your HTML unchanged ... -->

<!--- #HEADER-->
<header class="header" data-header>
    <div class="container">

        <div class="overlay" data-overlay></div>

        <a href="index.php" class="logo">
            <img src="../assets/images/logo.svg" alt="Ridex logo">
        </a>

        <nav class="navbar" data-navbar>
            <ul class="navbar-list">

                <li>
                    <a href="index.php" class="navbar-link" data-nav-link>Home</a>
                </li>

                <li>
                    <a href="index.php" class="navbar-link" data-nav-link>About Us</a>
                </li>

                <li>
                    <a href="index.php" class="navbar-link" data-nav-link>Contact Us</a>
                </li>

                <li>
                    <a href="Login.php" class="navbar-link" data-nav-link>Login</a>
                </li>

                <li>
                    <a href="Register.php" class="navbar-link active-link" data-nav-link>Register</a>
                </li>
            </ul>
        </nav>

        <div class="header-actions">

            <div class="header-contact">
                <a href="tel:+233543877778" class="contact-link">+233 (0) 543877778</a>

                <span class="contact-time">Mon - Sat: 9:00 am - 6:00 pm</span>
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
    <section class="signup__container">

        <form class="signup-box" id="signup" method="POST" enctype="multipart/form-data">
            <div class="signup-top">
                <span>Have an account? <a href="Login.php">Login</a></span>
                <header class="signup-title">Sign Up</header>
            </div>
            <div class="signup-two-fields">
                <div class="signup-input-wrapper">
                    <label>
                        <input type="text" class="signup-input" name="firstname" placeholder="Firstname" autocomplete="off" required>
                    </label>
                    <i class="fas fa-user"></i>
                </div>
                <div class="signup-input-wrapper">
                    <label>
                        <input type="text" class="signup-input" name="lastname" placeholder="Lastname" autocomplete="off" required>
                    </label>
                    <i class="fas fa-user"></i>
                </div>
            </div>
            <div class="signup-input-wrapper">
                <label>
                    <input type="email" class="signup-input" name="email" placeholder="Email" autocomplete="off" required>
                </label>
                <i class="fas fa-envelope"></i>
            </div>
            <div class="signup-input-wrapper">
                <label>
                    <input type="phone" class="signup-input" name="phone" placeholder="Number" autocomplete="off" required>
                </label>
                <i class="fas fa-phone"></i>
            </div>
            <div class="signup-input-wrapper">
                <label>
                    <input type="password" class="signup-input" name="password" placeholder="Password" autocomplete="off" required>
                </label>
                <i class="fas fa-lock"></i>
            </div>

            <!-- Photo Upload Section Start -->
            <div class="signup-input-wrapper signup-photo-wrapper">
                <label for="signup-photo-input" class="signup-photo-label">
                    <input type="file" id="signup-photo-input" name="profile_photo" class="signup-photo-input" accept="image/*" required>
                    <span class="signup-photo-btn"><i class="fas fa-camera"></i> Select Photo</span>
                    <span class="signup-photo-filename" id="signup-photo-filename">No file chosen</span>
                </label>
                <div class="signup-photo-preview" id="signup-photo-preview"></div>
            </div>
            <!-- Photo Upload Section End -->

            <div class="signup-input-wrapper">
                <input type="submit" class="signup-submit" value="Register">
            </div>



            <div class="signup-bottom-row">
                <div>
                    <label><a href="index.php">Terms & conditions</a></label>
                </div>
            </div>
        </form>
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
    document.addEventListener('DOMContentLoaded', function() {
        const photoInput = document.getElementById('signup-photo-input');
        const fileNameSpan = document.getElementById('signup-photo-filename');
        const photoPreviewDiv = document.getElementById('signup-photo-preview');
        const allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/jpg', 'image/webp'];

        photoInput.addEventListener('change', function() {
            const file = this.files[0];
            fileNameSpan.textContent = file ? file.name : 'No file chosen';
            photoPreviewDiv.innerHTML = '';
            if (file && allowedTypes.includes(file.type)) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.alt = "Profile Preview";
                    photoPreviewDiv.appendChild(img);
                }
                reader.readAsDataURL(file);
            }
        });

        // User type logic: always ensure one is selected, default to customer if none checked
        const signupForm = document.getElementById('signup');
        signupForm.addEventListener('submit', function(e) {
            // Photo validation
            const file = photoInput.files[0];
            if (!file) {
                alert('Please select a profile photo.');
                photoInput.focus();
                e.preventDefault();
                return;
            }
            if (!allowedTypes.includes(file.type)) {
                alert('Please select a valid image file (jpg, jpeg, png, gif, webp).');
                photoInput.value = '';
                fileNameSpan.textContent = 'No file chosen';
                photoPreviewDiv.innerHTML = '';
                e.preventDefault();
                return;
            }
            // Ensure user type is set (default to customer if not selected)
            const userTypeRadios = document.getElementsByName('user_type');
            let userTypeSelected = false;
            for (let radio of userTypeRadios) {
                if (radio.checked) {
                    userTypeSelected = true;
                    break;
                }
            }
            if (!userTypeSelected) {
                document.getElementById('user-type-customer').checked = true; // fallback, should not happen
            }
            // Form can be submitted
        });
    });
    
</script>

<script src="../assets/js/app.js"></script>
<script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
</body>
</html>