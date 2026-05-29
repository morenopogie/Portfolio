<?php
// ============================================================
//  members.php — Activity 12: Members Only Protected Page
// ============================================================
session_start();

// ── GUARD: Redirect to login if not authenticated ────────────
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$pageTitle  = 'Members Only — Activity 12';
$activePage = 'act12';
$rootPath   = '';

require_once 'config.php';

// Calculate session duration
$duration = '';
if (isset($_SESSION['login_time'])) {
    $secs = time() - $_SESSION['login_time'];
    $m    = floor($secs / 60);
    $s    = $secs % 60;
    $duration = "{$m}m {$s}s";
}

// Fetch all users for the members list
$usersResult = $conn->query("SELECT id, username, created_at FROM users ORDER BY id ASC");
$usersList   = [];
while ($row = $usersResult->fetch_assoc()) $usersList[] = $row;

include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="page-wrapper">

  <div class="page-header">
    <span class="badge-tag">Activity 12 · PHP Sessions</span>
    <h1>Members Only Area</h1>
    <p>This page is protected by <code>$_SESSION</code>. Only authenticated users can see this content.</p>
  </div>

  <!-- Session Info Banner -->
  <div class="card" style="background:rgba(34,197,94,.08);">
    <div class="members-header">
      <div>
        <div class="card-title" style="border:none; padding:0; margin-bottom:.5rem; color:#86efac;">
          Authentication Successful
        </div>
        <p style="color:#86efac; font-size:.9rem;">
          Welcome back! You have been granted access to the Members Only area.
        </p>
      </div>
      <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>

    <!-- Session data table -->
    <div class="table-wrap" style="margin-top:1rem;">
      <table class="data-table">
        <thead>
          <tr>
            <th>Session Variable</th>
            <th>Value</th>
            <th>Description</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><code>$_SESSION['user']</code></td>
            <td><strong><?= htmlspecialchars($_SESSION['user']) ?></strong></td>
            <td>Logged-in username</td>
          </tr>
          <tr>
            <td><code>$_SESSION['user_id']</code></td>
            <td><?= (int)($_SESSION['user_id'] ?? 0) ?></td>
            <td>User's database ID</td>
          </tr>
          <tr>
            <td><code>$_SESSION['login_time']</code></td>
            <td><?= date('Y-m-d H:i:s', $_SESSION['login_time'] ?? time()) ?></td>
            <td>Timestamp of login</td>
          </tr>
          <tr>
            <td>Session Duration</td>
            <td><?= $duration ?></td>
            <td>How long since login</td>
          </tr>
          <tr>
            <td><code>session_id()</code></td>
            <td style="font-size:.75rem; word-break:break-all;"><?= session_id() ?></td>
            <td>PHP session token</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

  <!-- How Session Works: Code Explanation -->
  <div class="card">
    <div class="card-title">How Session Management Works</div>

    <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem; font-size:.88rem;">

      <div>
        <h4 style="color:var(--primary); margin-bottom:.5rem;">login.php (Authentication)</h4>
        <pre style="background:var(--dark); color:#e2e8f0; padding:1rem; border-radius:6px; overflow-x:auto; font-size:.78rem; line-height:1.6;"><?php echo htmlspecialchars(
'<?php
session_start();

// Fetch user from database
$stmt = $conn->prepare(
  "SELECT * FROM users WHERE username=?"
);
$stmt->bind_param(\'s\', $username);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// Verify password hash
if ($user && password_verify($password, $user[\'password\'])) {
  // ✅ Set session variables
  $_SESSION[\'user\']       = $user[\'username\'];
  $_SESSION[\'user_id\']    = $user[\'id\'];
  $_SESSION[\'login_time\'] = time();

  // Redirect to protected page
  header(\'Location: members.php\');
  exit;
} else {
  $error = "Invalid credentials.";
}
'); ?></pre>
      </div>

      <div>
        <h4 style="color:var(--danger); margin-bottom:.5rem;">members.php (Guard / Protection)</h4>
        <pre style="background:var(--dark); color:#e2e8f0; padding:1rem; border-radius:6px; overflow-x:auto; font-size:.78rem; line-height:1.6;"><?php echo htmlspecialchars(
'<?php
session_start();

// ── GUARD ──────────────────────────
// Check if user is logged in.
// If NOT → redirect to login page.
if (!isset($_SESSION[\'user\'])) {
  header(\'Location: login.php\');
  exit;  // STOP execution
}

// Only reaches here if logged in ✅
echo "Welcome " . $_SESSION[\'user\'];
'); ?></pre>

        <h4 style="color:var(--success); margin-bottom:.5rem; margin-top:1rem;">logout.php (Destroy Session)</h4>
        <pre style="background:var(--dark); color:#e2e8f0; padding:1rem; border-radius:6px; overflow-x:auto; font-size:.78rem; line-height:1.6;"><?php echo htmlspecialchars(
'<?php
session_start();

// Clear all session variables
$_SESSION = [];

// Destroy the session cookie
session_destroy();

// Redirect to login
header(\'Location: login.php\');
exit;
'); ?></pre>
      </div>
    </div>
  </div>

  <!-- Registered Users -->
  <div class="card">
    <div class="card-title">Registered Users</div>
    <div class="table-wrap">
      <table class="data-table">
        <thead>
          <tr><th>ID</th><th>Username</th><th>Registered</th><th>Status</th></tr>
        </thead>
        <tbody>
          <?php foreach ($usersList as $u): ?>
          <tr>
            <td><?= $u['id'] ?></td>
            <td>
              <strong><?= htmlspecialchars($u['username']) ?></strong>
              <?php if ($u['username'] === $_SESSION['user']): ?>
                <span style="background:var(--success); color:#fff; font-size:.7rem; padding:.1rem .4rem; border-radius:10px; margin-left:.3rem;">YOU</span>
              <?php endif; ?>
            </td>
            <td><?= date('M d, Y', strtotime($u['created_at'])) ?></td>
            <td><span style="color:var(--success);">● Active</span></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="flex gap-1 flex-wrap mt-2">
    <a href="php/activity11.php" class="btn btn-success">← Activity 11</a>
    <a href="portfolio.php" class="btn btn-outline">Home</a>
    <a href="logout.php" class="btn btn-danger">Logout</a>
  </div>

</div>

<?php
$conn->close();
include 'includes/footer.php';
?>
