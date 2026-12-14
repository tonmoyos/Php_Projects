<?php
session_start();

// ইতিমধ্যে লগইন করা থাকলে সরাসরি profile.php তে নিয়ে যাবে
if (isset($_SESSION['user_id'])) {
    header('Location: profile.php');
    exit;
}

$error = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - GIM</title>

    <!-- CSS কানেক্ট করা হলো -->
    <link rel="stylesheet" href="../css/login.css">
</head>
<body class="gim-login-body">

    <div class="gim-login-layout">
        <!-- Left Side: Tall Vertical Image -->
        <div class="gim-login-pic-box">
            <img id="gimLoginImg" src="../image/logingym.jpeg" alt="GIM Gym">
        </div>

        <!-- Right Side: Login Form -->
        <div class="gim-login-form-box">
            <form id="gimLoginForm" action="login_process.php" method="POST" class="gim-login-card" novalidate>
                <h2 class="gim-login-title">Login</h2>

                <div id="gimJsAlert" class="gim-login-error" style="display: none;"></div>

                <?php if ($error !== ''): ?>
                    <p class="gim-login-error">
                        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                    </p>
                <?php endif; ?>

                <label class="gim-login-label" for="gimUserInput">Enter Username or Email</label>
                <input class="gim-login-input" type="text" id="gimUserInput" name="user_input" placeholder="Enter username or email" required>

                <label class="gim-login-label" for="gimPassInput">Enter Password</label>
                <div class="gim-password-wrapper">
                    <input class="gim-login-input gim-password-input" type="password" id="gimPassInput" name="password" placeholder="Enter password" required>
                    <button type="button" id="gimTogglePassBtn" class="gim-toggle-pass-btn" aria-label="Show password">Show</button>
                </div>

                <button type="submit" id="gimLoginSubmitBtn" class="gim-login-btn gim-login-submit">Submit</button>
                <button type="button" id="gimLoginBackBtn" class="gim-login-btn gim-login-back" onclick="window.location.href='profile.php'">Back</button>
            </form>
        </div>
    </div>

    <!-- JavaScript কানেক্ট করা হলো -->
    <script src="../js/login.js"></script>
</body>
</html>