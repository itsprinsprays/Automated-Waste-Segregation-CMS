<?php
// Module 9: Device Management
$pageTitle = 'Device Management';
require_once __DIR__ . '/includes/header.php';

$message = '';
$error = '';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['action']) && $_POST['action'] === 'ping') {
    $deviceId = (int)$_POST['device_id'];
    try {
        $stmt = $pdo->prepare("UPDATE device_management SET status = 'Online', last_ping = CURRENT_TIMESTAMP WHERE id = ?");
        $stmt->execute([$deviceId]);
        $message = "Simulated ping received! Hardware unit marked Online.";
    } catch (Exception $e) {
        $error = "Error updating device: " . $e->getMessage();
    }
}

// Fetch devices
$devices = [];
try {
    $stmt = $pdo->query("SELECT * FROM device_management ORDER BY id ASC");
    $devices = $stmt->fetchAll();
} catch (Exception $e) {}
?>

<?php require_once __DIR__ . '/includes/sidebar.php'; ?>

<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0 font-weight-bold text-dark">
            <i class="fas fa-microchip text-primary mr-2"></i>Device Management & Hardware Units
          </h1>
          <p class="text-muted text-sm mb-0">Manage registered Arduino Mega, ESP32, and ESP8266 IoT nodes</p>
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

      <?php if (!empty($error)): ?>
        <div class="alert alert-danger alert-dismissible fade show text-sm" role="alert">
          <i class="fas fa-exclamation-triangle mr-1"></i> <?= htmlspecialchars($error) ?>
          <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
      <?php endif; ?>

      <div class="card card-outline card-primary shadow-sm">
        <div class="card-header">
          <h3 class="card-title font-weight-bold">Registered Hardware Devices</h3>
        </div>
        <div class="card-body p-0 table-responsive">
          <table class="table table-striped table-hover align-middle mb-0 text-sm">
            <thead class="bg-light text-xs text-muted text-uppercase">
              <tr>
                <th>Device ID</th>
                <th>Device Name</th>
                <th>Device Code</th>
                <th>Network IP</th>
                <th>MAC Address</th>
                <th>Firmware</th>
                <th>Status</th>
                <th>Last Ping</th>
                <th class="text-center">Action</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($devices as $d): ?>
                <tr>
                  <td>#<?= $d['id'] ?></td>
                  <td><strong><?= htmlspecialchars($d['device_name']) ?></strong></td>
                  <td><code><?= htmlspecialchars($d['device_code']) ?></code></td>
                  <td><?= htmlspecialchars($d['ip_address']) ?></td>
                  <td class="text-muted"><?= htmlspecialchars($d['mac_address']) ?></td>
                  <td><span class="badge badge-light border"><?= htmlspecialchars($d['firmware_version']) ?></span></td>
                  <td>
                    <?php if ($d['status'] === 'Online'): ?>
                      <span class="badge badge-success"><i class="fas fa-circle mr-1" style="font-size: 8px;"></i> Online</span>
                    <?php else: ?>
                      <span class="badge badge-danger"><i class="fas fa-circle mr-1" style="font-size: 8px;"></i> Offline</span>
                    <?php endif; ?>
                  </td>
                  <td class="text-xs text-muted"><?= date('Y-m-d H:i:s', strtotime($d['last_ping'])) ?></td>
                  <td class="text-center">
                    <form action="devices.php" method="post" style="display:inline;">
                      <input type="hidden" name="action" value="ping">
                      <input type="hidden" name="device_id" value="<?= $d['id'] ?>">
                      <button type="submit" class="btn btn-xs btn-outline-primary" title="Test Wi-Fi Ping">
                        <i class="fas fa-wifi mr-1"></i> Test Ping
                      </button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Integration Information Card -->
      <div class="card card-outline card-secondary shadow-sm mt-3">
        <div class="card-header">
          <h3 class="card-title font-weight-bold">
            <i class="fas fa-plug text-primary mr-1"></i> Arduino / ESP Wi-Fi Integration Endpoint
          </h3>
        </div>
        <div class="card-body text-sm">
          <p class="mb-2">Your Arduino Mega (with ESP8266/ESP32 Wi-Fi shield) posts sensor data to the CMS via this REST endpoint:</p>
          <div class="p-3 bg-light border rounded mb-3">
            <code>POST http://&lt;YOUR_PC_IP&gt;/CMS/api/record_waste.php</code>
          </div>
          <p class="text-muted mb-0">Payload format: JSON containing <code>device_code</code>, <code>category</code>, <code>weight</code>, and sensor telemetry.</p>
        </div>
      </div>

    </div>
  </section>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
