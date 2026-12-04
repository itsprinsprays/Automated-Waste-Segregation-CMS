<?php
// Header include with AdminLTE 3 CDN
require_once __DIR__ . '/auth.php';

// Fetch unread notifications count
$unreadCount = 0;
try {
    $stmtNotif = $pdo->query("SELECT COUNT(*) AS cnt FROM notifications WHERE is_read = 0");
    $unreadCount = $stmtNotif->fetch()['cnt'] ?? 0;
} catch (Exception $e) {}

// Device status
$deviceOnline = false;
try {
    $stmtDev = $pdo->query("SELECT status, last_ping FROM device_management ORDER BY id ASC LIMIT 1");
    $devRow = $stmtDev->fetch();
    if ($devRow && $devRow['status'] === 'Online') {
        $deviceOnline = true;
    }
} catch (Exception $e) {}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' | ' : '' ?>Waste Segregation CMS</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <!-- Theme style (AdminLTE v3) -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
  <!-- DataTables BS4 -->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap4.min.css">
  <!-- Custom Overrides -->
  <style>
    .brand-link { background-color: #1e293b !important; }
    .main-sidebar { background-color: #0f172a !important; }
    .nav-sidebar .nav-link.active { background-color: #2563eb !important; color: #fff !important; }
    .badge-status-online { background-color: #22c55e; color: #fff; padding: 4px 8px; border-radius: 12px; font-size: 0.75rem; }
    .badge-status-offline { background-color: #ef4444; color: #fff; padding: 4px 8px; border-radius: 12px; font-size: 0.75rem; }
    .content-wrapper { background-color: #f8fafc; }
  </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light border-bottom-0 shadow-sm">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="index.php" class="nav-link font-weight-bold text-dark">
          <i class="fas fa-recycle text-success mr-1"></i> Auto Waste Segregation CMS
        </a>
      </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto align-items-center">
      <!-- Arduino Device Indicator -->
      <li class="nav-item mr-3">
        <?php if ($deviceOnline): ?>
          <span class="badge-status-online" title="Arduino Hardware Connected via Wi-Fi">
            <i class="fas fa-microchip mr-1"></i> Arduino: ONLINE
          </span>
        <?php else: ?>
          <span class="badge-status-offline" title="Arduino Hardware Disconnected">
            <i class="fas fa-plug-circle-xmark mr-1"></i> Arduino: OFFLINE
          </span>
        <?php endif; ?>
      </li>

      <!-- Notifications Dropdown Menu -->
      <li class="nav-item dropdown mr-2">
        <a class="nav-link" href="notifications.php">
          <i class="far fa-bell"></i>
          <?php if ($unreadCount > 0): ?>
            <span class="badge badge-warning navbar-badge"><?= $unreadCount ?></span>
          <?php endif; ?>
        </a>
      </li>

      <!-- User Dropdown Menu -->
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" data-toggle="dropdown" href="#">
          <i class="fas fa-user-circle text-primary mr-1"></i>
          <span class="d-none d-md-inline"><?= htmlspecialchars($currentUser['full_name']) ?></span>
        </a>
        <div class="dropdown-menu dropdown-menu-right">
          <span class="dropdown-header">Role: <strong><?= htmlspecialchars($currentUser['role']) ?></strong></span>
          <div class="dropdown-divider"></div>
          <a href="users.php" class="dropdown-item">
            <i class="fas fa-users-cog mr-2"></i> User Management
          </a>
          <a href="devices.php" class="dropdown-item">
            <i class="fas fa-microchip mr-2"></i> Device Settings
          </a>
          <div class="dropdown-divider"></div>
          <a href="logout.php" class="dropdown-item text-danger">
            <i class="fas fa-sign-out-alt mr-2"></i> Logout
          </a>
        </div>
      </li>
    </ul>
  </nav>
  <!-- /.navbar -->
