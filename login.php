<?php
// ============================================================
//  login.php — Activity 12: Session Management
// ============================================================
session_start();

if (isset($_SESSION['user'])) {
    header('Location: portfolio.php');
    exit;
}

require_once 'config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Please enter both username and password.';
    } else {
        $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ?");
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $res  = $stmt->get_result();
        $user = $res->fetch_assoc();
        $stmt->close();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user']       = $user['username'];
            $_SESSION['user_id']    = $user['id'];
            $_SESSION['login_time'] = time();
            header('Location: portfolio.php');
            exit;
        } else {
            $error = 'Invalid username or password. Please try again.';
        }
    }
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login — Portfolio</title>
  <!-- Google Fonts: Poppins + Inter -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@600;700;800&display=swap" />
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    /* ── Login page overrides ─────────────────────────────────── */
    body {
      font-family: 'Inter', system-ui, sans-serif;
      background: #000;
      margin: 0;
      padding: 0;
    }

    .login-wrapper {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 2rem;
      background-image: url('assets/images/moon.png');
      background-size: cover;
      background-position: center center;
      background-repeat: no-repeat;
      background-attachment: fixed;
    }

    /* ── Glassmorphism card ───────────────────────────────────── */
    .login-glass {
      background: rgba(255, 255, 255, 0.07);
      backdrop-filter: blur(18px);
      -webkit-backdrop-filter: blur(18px);
      border: 1px solid rgba(255, 255, 255, 0.18);
      border-radius: 16px;
      padding: 2.75rem 2.5rem 2.25rem;
      width: 100%;
      max-width: 380px;
      box-shadow: 0 8px 40px rgba(0, 0, 0, 0.55);
    }

    /* ── Title ────────────────────────────────────────────────── */
    .login-glass-title {
      font-family: 'Poppins', system-ui, sans-serif;
      text-align: center;
      font-size: 1.35rem;
      font-weight: 800;
      color: #ffffff;
      letter-spacing: 4px;
      text-transform: uppercase;
      margin-bottom: 2.25rem;
    }

    /* ── Underline-only inputs ────────────────────────────────── */
    .glass-field {
      margin-bottom: 1.6rem;
    }

    .glass-input {
      width: 100%;
      background: transparent;
      border: none;
      border-bottom: 1px solid rgba(255, 255, 255, 0.45);
      padding: 0.55rem 0.1rem;
      color: #ffffff;
      font-size: 0.88rem;
      outline: none;
      transition: border-color 0.2s;
      font-family: 'Inter', system-ui, sans-serif;
    }

    .glass-input::placeholder {
      color: rgba(255, 255, 255, 0.45);
      font-size: 0.83rem;
    }

    .glass-input:focus {
      border-bottom-color: #ffffff;
    }

    /* ── Checkbox row ─────────────────────────────────────────── */
    .glass-check-row {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      margin-bottom: 0.25rem;
    }

    .glass-check-row input[type="checkbox"] {
      accent-color: #f59e0b;
      width: 13px;
      height: 13px;
      cursor: pointer;
      flex-shrink: 0;
    }

    .glass-check-row label {
      color: rgba(255, 255, 255, 0.6);
      font-size: 0.75rem;
      cursor: pointer;
      line-height: 1.4;
    }

    /* ── Submit button ────────────────────────────────────────── */
    .btn-glass {
      display: block;
      width: 100%;
      margin-top: 1.6rem;
      padding: 0.7rem 1rem;
      background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
      color: #ffffff;
      border: none;
      border-radius: 30px;
      font-size: 0.88rem;
      font-weight: 700;
      letter-spacing: 2px;
      text-transform: uppercase;
      cursor: pointer;
      transition: box-shadow 0.2s, transform 0.15s;
    }

    .btn-glass:hover {
      box-shadow: 0 6px 24px rgba(245, 158, 11, 0.45);
      transform: translateY(-1px);
    }

    .btn-glass:active {
      transform: translateY(0);
    }

    /* ── Error message ────────────────────────────────────────── */
    .glass-error {
      background: rgba(220, 38, 38, 0.25);
      color: #fca5a5;
      padding: 0.65rem 0.9rem;
      border-radius: 8px;
      font-size: 0.8rem;
      margin-bottom: 1.5rem;
      text-align: center;
    }

    /* ── Footer links ─────────────────────────────────────────── */
    .glass-footer {
      text-align: center;
      margin-top: 1.5rem;
    }

    .glass-footer a {
      color: rgba(255, 255, 255, 0.4);
      font-size: 0.76rem;
      text-decoration: none;
      transition: color 0.2s;
      letter-spacing: .3px;
    }

    .glass-footer a:hover {
      color: rgba(255, 255, 255, 0.85);
    }
  </style>
</head>
<body>

<div class="login-wrapper">
  <div class="login-glass">

    <div class="login-glass-title">Login</div>

    <?php if ($error): ?>
      <div class="glass-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
      <div class="glass-field">
        <input
          type="text"
          name="username"
          class="glass-input"
          required
          autocomplete="username"
          placeholder="Student ID"
          value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
        >
      </div>

      <div class="glass-field" style="position:relative;">
        <input
          type="password"
          name="password"
          id="passwordInput"
          class="glass-input"
          required
          autocomplete="current-password"
          placeholder="Password"
          style="padding-right:2rem;"
        >
        <button type="button" id="togglePassword" aria-label="Show password" style="position:absolute;right:0;bottom:.55rem;background:none;border:none;cursor:pointer;padding:0;line-height:1;">
          <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" width="17" height="17" fill="none" viewBox="0 0 24 24" stroke="rgba(255,255,255,0.45)" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
          </svg>
          <svg id="eyeOffIcon" xmlns="http://www.w3.org/2000/svg" width="17" height="17" fill="none" viewBox="0 0 24 24" stroke="rgba(255,255,255,0.45)" stroke-width="2" style="display:none;">
            <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.268-2.943-9.542-7a9.97 9.97 0 012.563-4.17M6.343 6.343A9.97 9.97 0 0112 5c4.478 0 8.268 2.943 9.542 7a9.97 9.97 0 01-1.272 2.563M6.343 6.343L3 3m3.343 3.343l11.314 11.314M3 3l18 18"/>
          </svg>
        </button>
      </div>

      <div class="glass-check-row">
        <input type="checkbox" id="terms" name="terms">
        <label for="terms">I agree to the terms and conditions</label>
      </div>

      <button type="submit" class="btn-glass">Login</button>
    </form>


  </div>
</div>

<script>
  var btn = document.getElementById('togglePassword');
  var input = document.getElementById('passwordInput');
  var eyeIcon = document.getElementById('eyeIcon');
  var eyeOffIcon = document.getElementById('eyeOffIcon');
  btn.addEventListener('click', function () {
    var show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    eyeIcon.style.display    = show ? 'none'  : '';
    eyeOffIcon.style.display = show ? ''      : 'none';
  });
</script>
</body>
</html>
