<?php
// ============================================================
//  config.example.php — Copy this to config.php and fill in your credentials
// ============================================================

// Auto-detects: localhost = XAMPP, anything else = live hosting
$isLive = ($_SERVER['HTTP_HOST'] !== 'localhost' && $_SERVER['HTTP_HOST'] !== '127.0.0.1');

if ($isLive) {
    define('DB_HOST', 'your_live_host');
    define('DB_USER', 'your_live_username');
    define('DB_PASS', 'your_live_password');
    define('DB_NAME', 'your_live_database');
} else {
    define('DB_HOST', 'localhost');
    define('DB_USER', 'root');
    define('DB_PASS', '');
    define('DB_NAME', 'portfolio_db');
}

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die('<div style="color:red; font-family:sans-serif; padding:20px;">
        <strong>Database Connection Failed:</strong> ' . $conn->connect_error . '
        <br><small>Check your config.php credentials.</small>
    </div>');
}

$conn->set_charset('utf8mb4');
?>
