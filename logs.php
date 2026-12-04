<?php
// Module 7: Waste Segregation Logs
$pageTitle = 'Waste Segregation Logs';
require_once __DIR__ . '/includes/header.php';

// Fetch Segregation Sequence Logs
$logs = [];
try {
    $stmt = $pdo->query("
        SELECT r.id AS record_id, r.timestamp, r.detected_material, r.weight_kg,
               c.name AS category_name, c.color_code, b.bin_name, d.device_name
        FROM waste_records r
        JOIN waste_categories c ON r.category_id = c.id
        JOIN waste_bins b ON r.bin_id = b.id
        LEFT JOIN device_management d ON r.device_id = d.id
        ORDER BY r.timestamp DESC
        LIMIT 50
    ");
    $logs = $stmt->fetchAll();
} catch (Exception $e) {}
?>

<?php require_once __DIR__ . '/includes/sidebar.php'; ?>

<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0 font-weight-bold text-dark">
            <i class="fas fa-list-check text-primary mr-2"></i>Waste Segregation Decision Logs
          </h1>
          <p class="text-muted text-sm mb-0">Step-by-step sorting verification and mechanical actuation sequence</p>
        </div>
      </div>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">

      <!-- How Sorting Works Banner -->
      <div class="callout callout-info shadow-sm bg-white">
        <h5><i class="fas fa-robot text-info mr-1"></i> Arduino Segregation Flowchart:</h5>
        <p class="text-sm text-muted mb-0">
          <strong>1. Detection:</strong> IR Sensor breaks beam when waste enters 25×25 cm input hatch &rarr;
          <strong>2. Weighing:</strong> Load cell records weight in sorting chamber &rarr;
          <strong>3. Metal Test:</strong> Inductive sensor checks for metallic eddy currents &rarr;
          <strong>4. Dielectric Test:</strong> Capacitive sensor checks for moisture / organic density &rarr;
          <strong>5. Actuation:</strong> MG996R high-torque servo rotates flap to designated container (0°, 60°, or 120°) &rarr;
          <strong>6. Telemetry:</strong> ESP32 posts record to CMS via HTTP REST API.
        </p>
      </div>

      <div class="card card-outline card-primary shadow-sm">
        <div class="card-header">
          <h3 class="card-title font-weight-bold">Segregation Audit Trail</h3>
        </div>
        <div class="card-body table-responsive">
          <table class="table table-bordered table-striped datatable-init">
            <thead class="bg-light text-xs text-muted text-uppercase">
              <tr>
                <th>Log ID</th>
                <th>Time</th>
                <th>Classified Category</th>
                <th>Item Detected</th>
                <th>Measured Weight</th>
                <th>Servo Actuation Target</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($logs as $l): ?>
                <tr>
                  <td>#SEG-<?= str_pad($l['record_id'], 4, '0', STR_PAD_LEFT) ?></td>
                  <td class="text-xs text-muted"><?= date('Y-m-d H:i:s', strtotime($l['timestamp'])) ?></td>
                  <td>
                    <span class="badge" style="background-color: <?= htmlspecialchars($l['color_code']) ?>; color:#fff;">
                      <?= htmlspecialchars($l['category_name']) ?>
                    </span>
                  </td>
                  <td><strong><?= htmlspecialchars($l['detected_material']) ?></strong></td>
                  <td><span class="badge badge-light border"><?= $l['weight_kg'] ?> kg</span></td>
                  <td>
                    <i class="fas fa-arrows-turn-to-dots text-primary mr-1"></i>
                    <?= htmlspecialchars($l['bin_name']) ?>
                  </td>
                  <td>
                    <span class="badge badge-success"><i class="fas fa-check mr-1"></i> Sorted Successfully</span>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </section>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
