<?php
// Module 10: Notifications and Alerts
$pageTitle = 'Notifications & Alerts';
require_once __DIR__ . '/includes/header.php';

$message = '';

// Mark all as read
if (isset($_GET['action']) && $_GET['action'] === 'mark_all_read') {
    try {
        $pdo->query("UPDATE notifications SET is_read = 1 WHERE is_read = 0");
        $message = "All notifications marked as read.";
    } catch (Exception $e) {}
}

// Fetch notifications
$notifications = [];
try {
    $stmt = $pdo->query("SELECT * FROM notifications ORDER BY created_at DESC LIMIT 50");
    $notifications = $stmt->fetchAll();
} catch (Exception $e) {}
?>

<?php require_once __DIR__ . '/includes/sidebar.php'; ?>

<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0 font-weight-bold text-dark">
            <i class="fas fa-bell text-primary mr-2"></i>System Notifications & Bin Alerts
          </h1>
          <p class="text-muted text-sm mb-0">Automated threshold triggers, overflow warnings, and operational events</p>
        </div>
        <div class="col-sm-6 text-sm-right mt-2 mt-sm-0">
          <a href="notifications.php?action=mark_all_read" class="btn btn-sm btn-outline-primary">
            <i class="fas fa-check-double mr-1"></i> Mark All as Read
          </a>
        </div>
      </div>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">

      <?php if (!empty($message)): ?>
        <div class="alert alert-success alert-dismissible fade show text-sm" role="alert">
          <i class="fas fa-check-circle mr-1"></i> <?= htmlspecialchars($message) ?>
          <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
      <?php endif; ?>

      <div class="card card-outline card-primary shadow-sm">
        <div class="card-header">
          <h3 class="card-title font-weight-bold">Recent System Notifications</h3>
        </div>
        <div class="card-body p-0">
          <ul class="list-group list-group-flush">
            <?php if (!empty($notifications)): ?>
              <?php foreach ($notifications as $n): 
                $iconClass = 'fa-info-circle text-info';
                $borderClass = '';
                if ($n['type'] === 'warning') {
                  $iconClass = 'fa-triangle-exclamation text-warning';
                } elseif ($n['type'] === 'danger') {
                  $iconClass = 'fa-circle-xmark text-danger';
                } elseif ($n['type'] === 'success') {
                  $iconClass = 'fa-circle-check text-success';
                }
              ?>
                <li class="list-group-item d-flex justify-content-between align-items-center <?= ($n['is_read'] == 0) ? 'bg-light font-weight-bold' : '' ?>">
                  <div class="d-flex align-items-center">
                    <i class="fas <?= $iconClass ?> fa-lg mr-3"></i>
                    <div>
                      <div class="text-dark"><?= htmlspecialchars($n['title']) ?></div>
                      <div class="text-xs text-muted font-weight-normal"><?= htmlspecialchars($n['message']) ?></div>
                    </div>
                  </div>
                  <div class="text-right">
                    <span class="text-xs text-muted"><?= date('M d, H:i', strtotime($n['created_at'])) ?></span>
                    <?php if ($n['is_read'] == 0): ?>
                      <span class="badge badge-warning ml-2">New</span>
                    <?php endif; ?>
                  </div>
                </li>
              <?php endforeach; ?>
            <?php else: ?>
              <li class="list-group-item text-center text-muted py-4">No notifications logged.</li>
            <?php endif; ?>
          </ul>
        </div>
      </div>

    </div>
  </section>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
