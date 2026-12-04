<?php
// Module 6: Sensor Monitoring
$pageTitle = 'Sensor Monitoring';
require_once __DIR__ . '/includes/header.php';

// Fetch Sensor Logs
$sensorLogs = [];
try {
    $stmt = $pdo->query("
        SELECT s.*, d.device_name
        FROM sensor_logs s
        LEFT JOIN device_management d ON s.device_id = d.id
        ORDER BY s.timestamp DESC
        LIMIT 50
    ");
    $sensorLogs = $stmt->fetchAll();
} catch (Exception $e) {}
?>

<?php require_once __DIR__ . '/includes/sidebar.php'; ?>

<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0 font-weight-bold text-dark">
            <i class="fas fa-wave-square text-primary mr-2"></i>Sensor Monitoring & Hardware Telemetry
          </h1>
          <p class="text-muted text-sm mb-0">Live status and readouts from Arduino Mega & Uno sensor arrays</p>
        </div>
      </div>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">

      <!-- Sensor Cards Row -->
      <div class="row">
        <!-- IR Sensor -->
        <div class="col-md-3 col-sm-6">
          <div class="info-box shadow-sm">
            <span class="info-box-icon bg-info"><i class="fas fa-satellite-dish"></i></span>
            <div class="info-box-content">
              <span class="info-box-text text-xs text-muted">Waste Insertion</span>
              <span class="info-box-number">IR Sensor</span>
              <span class="text-xs text-success"><i class="fas fa-check-circle"></i> Beam Ready (Pin 2)</span>
            </div>
          </div>
        </div>

        <!-- Inductive Sensor -->
        <div class="col-md-3 col-sm-6">
          <div class="info-box shadow-sm">
            <span class="info-box-icon bg-primary"><i class="fas fa-magnet"></i></span>
            <div class="info-box-content">
              <span class="info-box-text text-xs text-muted">Metal Detection</span>
              <span class="info-box-number">Inductive Sensor</span>
              <span class="text-xs text-primary"><i class="fas fa-bolt"></i> NPN Proximity (Pin 3)</span>
            </div>
          </div>
        </div>

        <!-- Capacitive Sensor -->
        <div class="col-md-3 col-sm-6">
          <div class="info-box shadow-sm">
            <span class="info-box-icon bg-warning"><i class="fas fa-fingerprint"></i></span>
            <div class="info-box-content">
              <span class="info-box-text text-xs text-muted">Organic / Dielectric</span>
              <span class="info-box-number">Capacitive Sensor</span>
              <span class="text-xs text-dark"><i class="fas fa-circle-dot"></i> Moisture/Plastic (Pin 4)</span>
            </div>
          </div>
        </div>

        <!-- Load Cell + HX711 -->
        <div class="col-md-3 col-sm-6">
          <div class="info-box shadow-sm">
            <span class="info-box-icon bg-success"><i class="fas fa-weight-scale"></i></span>
            <div class="info-box-content">
              <span class="info-box-text text-xs text-muted">Weight Measurement</span>
              <span class="info-box-number">HX711 Load Cell</span>
              <span class="text-xs text-success"><i class="fas fa-scale-balanced"></i> 5kg Calibrated (Pins A0, A1)</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Sensor Logs Table -->
      <div class="card card-outline card-primary shadow-sm mt-3">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h3 class="card-title font-weight-bold">
            <i class="fas fa-microchip mr-2 text-primary"></i>Live Sensor Trigger Logs
          </h3>
          <div class="card-tools ml-auto">
            <button onclick="location.reload()" class="btn btn-sm btn-outline-primary">
              <i class="fas fa-sync-alt mr-1"></i> Refresh Telemetry
            </button>
          </div>
        </div>
        <div class="card-body p-0 table-responsive">
          <table class="table table-striped table-hover text-sm mb-0">
            <thead class="bg-light text-xs text-muted text-uppercase">
              <tr>
                <th style="width: 80px;">Log ID</th>
                <th>Timestamp</th>
                <th>Sensor Module</th>
                <th>Raw Sensor Value</th>
                <th>Interpretation & Arduino Logic</th>
                <th>Device</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($sensorLogs)): ?>
                <?php foreach ($sensorLogs as $log): ?>
                  <tr>
                    <td>#<?= $log['id'] ?></td>
                    <td class="text-xs text-muted"><?= date('Y-m-d H:i:s', strtotime($log['timestamp'])) ?></td>
                    <td>
                      <span class="badge badge-info"><?= htmlspecialchars($log['sensor_type']) ?></span>
                    </td>
                    <td><code><?= htmlspecialchars($log['raw_value']) ?></code></td>
                    <td><strong><?= htmlspecialchars($log['interpretation']) ?></strong></td>
                    <td class="text-xs text-muted"><?= htmlspecialchars($log['device_name'] ?? 'Unit 1') ?></td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr>
                  <td colspan="6" class="text-center text-muted py-4">No sensor events logged yet.</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </section>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
