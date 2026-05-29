<?php
// ============================================================
//  setup_admin.php
//  Run this ONCE to insert a properly hashed admin user.
//  ⚠️  DELETE THIS FILE after running it!
// ============================================================
require_once 'config.php';

// ── Change these to your desired credentials ──────────────────
$username = '2023-00898';
$password = 'password';
// ─────────────────────────────────────────────────────────────

$hashed = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

// Delete existing admin if any, then insert fresh
$conn->query("DELETE FROM users WHERE username = '$username'");

$stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
$stmt->bind_param('ss', $username, $hashed);

if ($stmt->execute()) {
    echo '<div style="font-family:sans-serif; padding:2rem; color:#166534; background:#dcfce7; border-radius:8px; max-width:500px; margin:2rem auto;">';
    echo '<h2>✅ Admin user created!</h2>';
    echo '<p><strong>Username:</strong> ' . htmlspecialchars($username) . '</p>';
    echo '<p><strong>Password:</strong> ' . htmlspecialchars($password) . '</p>';
    echo '<p style="margin-top:1rem; color:#991b1b; font-weight:bold;">⚠️ DELETE this file (setup_admin.php) immediately after setup!</p>';
    echo '<a href="login.php" style="display:inline-block; margin-top:1rem; padding:.5rem 1rem; background:#2563eb; color:white; border-radius:6px; text-decoration:none;">Go to Login →</a>';
    echo '</div>';
} else {
    echo '<div style="color:red;">Error: ' . $conn->error . '</div>';
}

$stmt->close();
$conn->close();
?>
