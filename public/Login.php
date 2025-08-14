<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once '../config/db.php'; // Adjust path if needed

    // Get and sanitize POST values
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    // Prepare and execute query
    $stmt = $conn->prepare("SELECT id, password, user_type FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    // Check if user exists
    if ($stmt->num_rows === 1) {
        $stmt->bind_result($user_id, $password_hash, $user_type);
        $stmt->fetch();
        if (password_verify($password, $password_hash)) {
            // Set session variables if needed
            $_SESSION['user_id'] = $user_id;
            $_SESSION['email'] = $email;
            $_SESSION['user_type'] = $user_type;

            // Redirect based on user type
            if ($user_type === 'admin') {
                header('Location: ../admin/AdminPage.php');
                exit;
            } else {
                header('Location: ../customer/CustomerPage.php');
                exit;
            }
        } else {
            echo "<script>alert('Incorrect password.');</script>";
        }
    } else {
        echo "<script>alert('No account found with that email.');</script>";
    }
    $stmt->close();
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="shortcut icon" href="./assets/logo.svg" type="image/svg+xml">
    <link rel="stylesheet" href="../assets/css/style.css">
    <!-- NEW LOGIN CSS -->
    <link rel="stylesheet" href="login.css">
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
                    <a href="Login.html" class="navbar-link active-link" data-nav-link>Login</a>
                </li>
                <li>
                    <a href="Register.php" class="navbar-link" data-nav-link>Register</a>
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
    <section class="login__container">

        <form class="login-box" id="login" method="POST">
            <div class="login-top">
                <span>Don't have an account? <a href="Register.php">Register</a></span>
                <header class="login-title">Login</header>
            </div>
            <div class="login-input-wrapper">
                <label>
                    <input type="email" class="login-input" name="email" placeholder="Email" autocomplete="off" required>
                </label>
                <i class="fas fa-envelope"></i>
            </div>
            <div class="login-input-wrapper">
                <label>
                    <input type="password" class="login-input" name="password" placeholder="Password" autocomplete="off" required>
                </label>
                <i class="fas fa-lock"></i>
            </div>
            <div class="login-input-wrapper">
                <input type="submit" class="login-submit" value="Login">
            </div>
            <div class="login-bottom-row">

                <div>
                    <label>
                        <a href="#" id="forgot-pass-toggle">Forgot password?</a>
                    </label>
                </div>
            </div>
            <!-- Forgot Password Box (hidden by default) -->
            <div class="forgot-password-box" id="forgot-password-box">
                <div class="forgot-password-title">
                    <i class="fas fa-unlock-alt"></i>
                    Forgot Password
                </div>
                <textarea class="forgot-password-textarea" placeholder="Enter your email to reset password" ></textarea>
                <button type="button" class="forgot-password-submit">Send Reset Link</button>
                <button type="button" class="forgot-password-cancel" id="forgot-pass-cancel">Cancel</button>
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

<script src="../assets/js/app.js"></script>
<script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const forgotToggle = document.getElementById('forgot-pass-toggle');
        const forgotBox = document.getElementById('forgot-password-box');
        const forgotCancel = document.getElementById('forgot-pass-cancel');
        const loginInputs = document.querySelectorAll('#login .login-input-wrapper, #login .login-submit, #login .login-bottom-row');
        let forgotOpen = false;

        // Show forgot password textarea on click
        forgotToggle.addEventListener('click', function (e) {
            e.preventDefault();
            forgotBox.style.display = 'flex';
            // Hide login fields
            loginInputs.forEach(el => { el.style.display = 'none'; });
            forgotOpen = true;
        });

        // Hide forgot password textarea on cancel
        forgotCancel.addEventListener('click', function () {
            forgotBox.style.display = 'none';
            // Show login fields
            loginInputs.forEach(el => { el.style.display = ''; });
            forgotOpen = false;
        });
    });
</script>
</body>
</html>