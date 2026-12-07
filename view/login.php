<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - GIM</title>

    <!-- view/css/style.css কানেক্ট করা হলো -->
    <link rel="stylesheet" href="view/css/style.css">
</head>
<body class="gim-login-body">

    <div class="gim-login-layout">
        <!-- Left Side: Tall Vertical Image -->
        <div class="gim-login-pic-box">
            <img id="gimLoginImg" src="view/image/index.jpg" alt="GIM Picture">
        </div>

        <!-- Right Side: Login Form -->
        <div class="gim-login-form-box">
            <form id="gimLoginForm" action="login_process.php" method="POST" class="gim-login-card">
                <h2 class="gim-login-title">Login</h2>

                <label class="gim-login-label" for="gimUserInput">Enter Username or Email</label>
                <input class="gim-login-input" type="text" id="gimUserInput" name="user_input" placeholder="Enter username or email" required>

                <label class="gim-login-label" for="gimPassInput">Enter Password</label>
                <input class="gim-login-input" type="password" id="gimPassInput" name="password" placeholder="Enter password" required>

                <button type="submit" id="gimLoginSubmitBtn" class="gim-login-btn gim-login-submit">Submit</button>
                <button type="button" id="gimLoginBackBtn" class="gim-login-btn gim-login-back" onclick="window.location.href='index.php'">Back</button>
            </form>
        </div>
    </div>

</body>
</html>