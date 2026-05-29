<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Welcome — Portfolio</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@600;700;800&display=swap" />
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: 'Inter', system-ui, sans-serif;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background-color: #000;
      background-image:
        linear-gradient(rgba(0,0,0,.60), rgba(0,0,0,.60)),
        url('assets/images/moon.png');
      background-size: cover;
      background-position: center center;
      background-attachment: fixed;
      background-repeat: no-repeat;
      padding: 2rem;
    }

    .welcome-card {
      background: rgba(255, 255, 255, 0.07);
      backdrop-filter: blur(18px);
      -webkit-backdrop-filter: blur(18px);
      border: 1px solid rgba(255, 255, 255, 0.18);
      border-radius: 16px;
      padding: 3rem 2.75rem;
      width: 100%;
      max-width: 420px;
      box-shadow: 0 8px 40px rgba(0, 0, 0, 0.55);
      text-align: center;
    }

    .badge {
      display: inline-block;
      background: rgba(245, 158, 11, 0.15);
      color: #f59e0b;
      border: 1px solid rgba(245, 158, 11, 0.35);
      border-radius: 20px;
      font-size: 0.72rem;
      font-weight: 600;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      padding: 0.3rem 0.9rem;
      margin-bottom: 1.5rem;
    }

    h1 {
      font-family: 'Poppins', system-ui, sans-serif;
      font-size: 1.75rem;
      font-weight: 800;
      color: #ffffff;
      letter-spacing: -0.3px;
      line-height: 1.25;
      margin-bottom: 0.85rem;
    }

    h1 span {
      color: #f59e0b;
    }

    p {
      color: rgba(255, 255, 255, 0.5);
      font-size: 0.875rem;
      line-height: 1.7;
      margin-bottom: 2rem;
    }

    .btn-login {
      display: inline-block;
      width: 100%;
      padding: 0.75rem 1rem;
      background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
      color: #ffffff;
      text-decoration: none;
      border-radius: 30px;
      font-size: 0.88rem;
      font-weight: 700;
      letter-spacing: 2px;
      text-transform: uppercase;
      transition: box-shadow 0.2s, transform 0.15s;
    }

    .btn-login:hover {
      box-shadow: 0 6px 24px rgba(245, 158, 11, 0.45);
      transform: translateY(-2px);
      color: #ffffff;
    }

    .btn-login:active {
      transform: translateY(0);
    }

    .divider {
      height: 1px;
      background: rgba(255, 255, 255, 0.1);
      margin: 1.75rem 0;
    }

    .footer-text {
      color: rgba(255, 255, 255, 0.25);
      font-size: 0.72rem;
      letter-spacing: 0.5px;
    }
  </style>
</head>
<body>

  <div class="welcome-card">
    <div class="badge">Final Examination · BS INFOTECH 3C</div>
    <h1>Welcome to My <span>Portfolio</span></h1>
    <p>A comprehensive showcase of HTML, CSS, PHP, and MySQL skills — 12 activities in one place.</p>
    <a href="login.php" class="btn-login">Enter Portfolio</a>
    <div class="divider"></div>
    <div class="footer-text">Jhon Darrin G. Moreno</div>
  </div>

</body>
</html>
