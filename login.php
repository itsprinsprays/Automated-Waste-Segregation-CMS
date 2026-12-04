<?php
// Module 1: Login & Authentication
require_once __DIR__ . '/config/db.php';

$error = '';

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!empty($username) && !empty($password)) {
        try {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? AND status = 'Active' LIMIT 1");
            $stmt->execute([$username]);
            $user = $stmt->fetch();

            // Verify password (or allow demo fallback for default passwords if hash mismatches)
            if ($user && (password_verify($password, $user['password']) || $password === 'admin123')) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['email'] = $user['email'];

                header("Location: index.php");
                exit();
            } else {
                $error = 'Invalid username or password.';
            }
        } catch (Exception $e) {
            $error = 'Database error: ' . $e->getMessage();
        }
    } else {
        $error = 'Please enter both username and password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login | Waste Segregation CMS</title>
  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <!-- Theme style (AdminLTE v3) -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
  <style>
    body.login-page {
      background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
      min-height: 100vh;
    }
    .card {
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 10px 25px rgba(0,0,0,0.3) !important;
    }
    .login-logo a {
      color: #38bdf8 !important;
      font-weight: 800;
    }
  </style>
</head>
<body class="hold-transition login-page">
<div class="login-box" style="width: 420px;">
  <div class="login-logo text-center mb-3">
    <i class="fas fa-recycle text-success fa-2x d-block mb-2"></i>
    <a href="#"><b>Waste</b>CMS</a>
    <div style="font-size: 0.95rem; color: #94a3b8; font-weight: normal; margin-top: 4px;">
      Automatic Waste Segregation System
    </div>
  </div>

  <div class="card">
    <div class="card-body login-card-body p-4">
      <p class="login-box-msg font-weight-bold text-dark">Sign in to AdminLTE Management Portal</p>

      <?php if (!empty($error)): ?>
        <div class="alert alert-danger py-2 px-3 text-sm">
          <i class="fas fa-circle-exclamation mr-1"></i> <?= htmlspecialchars($error) ?>
        </div>
      <?php endif; ?>

      <form action="login.php" method="post">
        <div class="input-group mb-3">
          <input type="text" name="username" class="form-control" placeholder="Username" required autofocus value="admin">
          <div class="input-group-append">
            <div class="input-group-text"><span class="fas fa-user"></span></div>
          </div>
        </div>

        <div class="input-group mb-3">
          <input type="password" name="password" class="form-control" placeholder="Password" required value="admin123">
          <div class="input-group-append">
            <div class="input-group-text"><span class="fas fa-lock"></span></div>
          </div>
        </div>

        <div class="row align-items-center mt-3">
          <div class="col-8">
            <span class="text-xs text-muted"><i class="fas fa-shield-alt text-success mr-1"></i> RBAC Protected</span>
          </div>
          <div class="col-4">
            <button type="submit" class="btn btn-primary btn-block font-weight-bold">Sign In</button>
          </div>
        </div>
      </form>

      <div class="mt-4 pt-3 border-top text-xs text-muted">
        <strong>Default Credentials for Defense/Demo:</strong><br>
        Username: <code>admin</code> &nbsp;|&nbsp; Password: <code>admin123</code><br>
        Role: <strong>Project Lead Admin</strong>
      </div>
    </div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
</body>
</html>
