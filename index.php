<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Digibuild — Welcome</title>
  <link rel="icon" type="image/png" href="logo1.png">
  <link rel="stylesheet" href="style.css">
</head>
<body class="page-login">
  <div class="wrap">
    <main class="card">
      <h1>Welcome to Digibuild</h1>
      <p style="color: var(--muted); margin-bottom: 24px;">Please select an option to continue:</p>
      
      <div style="display: flex; flex-direction: column; gap: 12px;">
        <a href="login.php" style="display: block; padding: 12px; background: rgba(0, 209, 255, 0.1); border: 1px solid rgba(0, 209, 255, 0.2); border-radius: 8px; text-align: center; color: var(--accent); font-weight: 500; transition: all 0.2s;">
          User Login
        </a>
        <a href="admin_login.php" style="display: block; padding: 12px; background: rgba(0, 209, 255, 0.1); border: 1px solid rgba(0, 209, 255, 0.2); border-radius: 8px; text-align: center; color: var(--accent); font-weight: 500; transition: all 0.2s;">
          Admin Login
        </a>
        <a href="register.php" style="display: block; padding: 12px; background: rgba(255, 255, 255, 0.02); border: 1px solid rgba(255, 255, 255, 0.06); border-radius: 8px; text-align: center; color: var(--muted); font-weight: 500; transition: all 0.2s;">
          Register New Account
        </a>
      </div>
      
      <footer class="hint" style="margin-top: 24px;">
        <p style="margin: 0;">Digibuild Authentication System</p>
      </footer>
    </main>
  </div>
</body>
</html>
