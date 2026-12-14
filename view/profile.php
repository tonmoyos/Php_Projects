<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$userInput = trim($_POST['user_input'] ?? '');
$password  = $_POST['password'] ?? '';

if ($userInput === '' || $password === '') {
    $_SESSION['login_error'] = 'Username/Email and Password are required.';
    header('Location: login.php');
    exit;
}

// Database connection settings
$host   = 'localhost';
$dbname = 'gim_db';
$dbUser = 'root';
$dbPass = '';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $dbUser,
        $dbPass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );

    $stmt = $pdo->prepare(
        'SELECT id, username, email, password FROM users WHERE username = :login OR email = :login LIMIT 1'
    );
    $stmt->execute(['login' => $userInput]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id']  = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['email']    = $user['email'];

        // লগইন সফল হলে সরাসরি profile.php তে নিয়ে যাবে
        header('Location: profile.php');
        exit;
    }

    $_SESSION['login_error'] = 'Invalid username/email or password.';
    header('Location: login.php');
    exit;

} catch (PDOException $e) {
    error_log('Login DB Error: ' . $e->getMessage());
    $_SESSION['login_error'] = 'Database connection error. Please try again.';
    header('Location: login.php');
    exit;
}