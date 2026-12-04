<?php
// Module 2: Dashboard and Analytics
$pageTitle = 'Dashboard & Analytics';
require_once __DIR__ . '/includes/header.php';

// Fetch Metrics from Database
// 1. Total waste records count
$totalItems = 0;
$totalWeight = 0.0;
try {
    $stmtTotals = $pdo->query("SELECT COUNT(*) AS total_count, COALESCE(SUM(weight_kg), 0) AS total_kg FROM waste_records");
    $rowTotals = $stmtTotals->fetch();
    $totalItems = $rowTotals['total_count'];
    $totalWeight = number_format((float)$rowTotals['total_kg'], 2);
} catch (Exception $e) {}

// 2. Fetch Waste Bins status
$bins = [];
try {
    $stmtBins = $pdo->query("
        SELECT b.*, c.name AS category_name, c.color_code, c.icon 
        FROM waste_bins b
        JOIN waste_categories c ON b.category_id = c.id
        ORDER BY b.id ASC
    ");
    $bins = $stmtBins->fetchAll();
} catch (Exception $e) {}

// 3. Fetch Category Distribution for Chart
$catLabels = [];
$catWeights = [];
$catCounts = [];
$catColors = [];
try {
    $stmtCat = $pdo->query("
        SELECT c.name, c.color_code, 
               COUNT(r.id) AS item_count, 
               COALESCE(SUM(r.weight_kg), 0) AS total_kg
        FROM waste_categories c
        LEFT JOIN waste_records r ON c.id = r.category_id
        GROUP BY c.id, c.name, c.color_code
        ORDER BY c.id ASC
    ");
    while ($row = $stmtCat->fetch()) {
        $catLabels[] = $row['name'];
        $catWeights[] = (float)$row['total_kg'];
        $catCounts[] = (int)$row['item_count'];
        $catColors[] = $row['color_code'];
    }
} catch (Exception $e) {}

// 4. Fetch Device Info
$device = null;
try {
    $stmtDev = $pdo->query("SELECT * FROM device_management ORDER BY id ASC LIMIT 1");
    $device = $stmtDev->fetch();
} catch (Exception $e) {}

// 5. Fetch Recent Waste Records
$recentRecords = [];
try {
    $stmtRec = $pdo->query("
        SELECT r.*, c.name AS category_name, c.color_code, b.bin_name
        FROM waste_records r
        JOIN waste_categories c ON r.category_id = c.id
        JOIN waste_bins b ON r.bin_id = b.id
        ORDER BY r.timestamp DESC
        LIMIT 7
    ");
    $recentRecords = $stmtRec->fetchAll();
} catch (Exception $e) {}

// 6. Active Alerts Count
$activeAlertsCount = 0;
try {
    $stmtAlerts = $pdo->query("SELECT COUNT(*) AS cnt FROM notifications WHERE is_read = 0");
    $activeAlertsCount = $stmtAlerts->fetch()['cnt'] ?? 0;
} catch (Exception $e) {}
?>

<?php require_once __DIR__ . '/includes/sidebar.php'; ?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2 align-items-center">
        <div class="col-sm-6">
          <h1 class="m-0 font-weight-bold text-dark">
            <i class="fas fa-gauge-high text-primary mr-2"></i>Dashboard & Analytics
          </h1>
          <p class="text-muted text-sm mb-0">Real-time telemetry and waste management overview</p>
        </div>
        <div class="col-sm-6 text-sm-right mt-2 mt-sm-0">
          <a href="api/simulate_hardware.php" class="btn btn-sm btn-warning mr-1 font-weight-bold" title="Simulate dropping waste item into Arduino">
            <i class="fas fa-bolt mr-1"></i> Simulate Waste Drop
          </a>
          <a href="bins.php" class="btn btn-sm btn-outline-primary mr-1">
            <i class="fas fa-dumpster mr-1"></i> Check Bins
          </a>
          <a href="reports.php" class="btn btn-sm btn-success">
            <i class="fas fa-file-export mr-1"></i> Generate Report
          </a>
        </div>
      </div>
    </div>
  </div>

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">

      <!-- Small boxes (Stat cards) -->
      <div class="row">
        <!-- 1. Total Items -->
        <div class="col-lg-3 col-6">
          <div class="small-box bg-info shadow-sm">
            <div class="inner">
              <h3><?= number_format($totalItems) ?></h3>
              <p>Total Items Segregated</p>
            </div>
            <div class="icon">
              <i class="fas fa-recycle"></i>
            </div>
            <a href="records.php" class="small-box-footer">View Details <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>

        <!-- 2. Total Weight -->
        <div class="col-lg-3 col-6">
          <div class="small-box bg-success shadow-sm">
            <div class="inner">
              <h3><?= $totalWeight ?> <sup style="font-size: 20px">kg</sup></h3>
              <p>Total Waste Weight</p>
            </div>
            <div class="icon">
              <i class="fas fa-scale-balanced"></i>
            </div>
            <a href="records.php" class="small-box-footer">View Logs <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>

        <!-- 3. Hardware Status -->
        <div class="col-lg-3 col-6">
          <div class="small-box <?= ($device && $device['status'] === 'Online') ? 'bg-primary' : 'bg-secondary' ?> shadow-sm">
            <div class="inner">
              <h3 style="font-size: 1.8rem;"><?= $device ? htmlspecialchars($device['status']) : 'Offline' ?></h3>
              <p>Arduino Controller</p>
            </div>
            <div class="icon">
              <i class="fas fa-microchip"></i>
            </div>
            <a href="devices.php" class="small-box-footer">Hardware Info <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>

        <!-- 4. Active Alerts -->
        <div class="col-lg-3 col-6">
          <div class="small-box <?= ($activeAlertsCount > 0) ? 'bg-warning' : 'bg-secondary' ?> shadow-sm">
            <div class="inner">
              <h3><?= $activeAlertsCount ?></h3>
              <p>System Alerts & Warnings</p>
            </div>
            <div class="icon">
              <i class="fas fa-triangle-exclamation"></i>
            </div>
            <a href="notifications.php" class="small-box-footer">View Alerts <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>
      </div>

      <!-- Real-time Bin Capacity Row -->
      <div class="row">
        <div class="col-12">
          <div class="card card-outline card-primary shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
              <h3 class="card-title font-weight-bold">
                <i class="fas fa-dumpster mr-2 text-primary"></i>Live Waste Bin Capacity & Ultrasonic Level Monitoring
              </h3>
              <div class="card-tools ml-auto">
                <span class="badge badge-light border">Height: 35 cm per bin</span>
              </div>
            </div>
            <div class="card-body">
              <div class="row">
                <?php foreach ($bins as $bin): 
                  $fill = (int)$bin['current_fill_percent'];
                  $progressColor = 'bg-success';
                  $badgeColor = 'badge-success';
                  if ($fill >= 80) {
                    $progressColor = 'bg-danger';
                    $badgeColor = 'badge-danger';
                  } elseif ($fill >= 60) {
                    $progressColor = 'bg-warning';
                    $badgeColor = 'badge-warning';
                  }
                ?>
                  <div class="col-md-4 mb-3">
                    <div class="p-3 border rounded bg-white shadow-sm">
                      <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="font-weight-bold text-dark">
                          <i class="fas <?= htmlspecialchars($bin['icon']) ?> mr-1" style="color: <?= htmlspecialchars($bin['color_code']) ?>;"></i>
                          <?= htmlspecialchars($bin['bin_name']) ?>
                        </span>
                        <span class="badge <?= $badgeColor ?>"><?= $bin['status'] ?></span>
                      </div>
                      
                      <div class="d-flex justify-content-between text-xs text-muted mb-1">
                        <span>Fill Level: <strong><?= $fill ?>%</strong></span>
                        <span>Ultrasonic: <strong><?= $bin['current_distance_cm'] ?> cm</strong></span>
                      </div>
                      
                      <div class="progress progress-sm rounded mb-3" style="height: 12px;">
                        <div class="progress-bar <?= $progressColor ?> progress-bar-striped progress-bar-animated" 
                             role="progressbar" 
                             style="width: <?= $fill ?>%" 
                             aria-valuenow="<?= $fill ?>" aria-valuemin="0" aria-valuemax="100"></div>
                      </div>

                      <div class="d-flex justify-content-between text-xs text-muted pt-2 border-top">
                        <span>Load Cell Weight: <strong><?= $bin['current_weight_kg'] ?> kg</strong></span>
                        <span>Max Cap: <strong><?= $bin['max_weight_kg'] ?> kg</strong></span>
                      </div>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Charts & Recent Records Row -->
      <div class="row">
        <!-- Chart: Waste Distribution per Category -->
        <div class="col-lg-5">
          <div class="card card-outline card-info shadow-sm" style="height: 480px;">
            <div class="card-header">
              <h3 class="card-title font-weight-bold">
                <i class="fas fa-chart-pie mr-2 text-info"></i>Waste Distribution by Category
              </h3>
            </div>
            <div class="card-body d-flex flex-column justify-content-center align-items-center">
              <div style="position: relative; height: 280px; width: 100%;">
                <canvas id="categoryChart"></canvas>
              </div>
              <div class="mt-3 text-center text-xs text-muted">
                Based on actual segregation measurements recorded by Arduino Mega
              </div>
            </div>
          </div>
        </div>

        <!-- Recent Collection Activities Table -->
        <div class="col-lg-7">
          <div class="card card-outline card-success shadow-sm" style="height: 480px;">
            <div class="card-header d-flex justify-content-between align-items-center">
              <h3 class="card-title font-weight-bold">
                <i class="fas fa-clock-rotate-left mr-2 text-success"></i>Recent Waste Segregation Activity
              </h3>
              <div class="card-tools ml-auto">
                <a href="records.php" class="btn btn-tool text-primary font-weight-bold">View All</a>
              </div>
            </div>
            <div class="card-body table-responsive p-0">
              <table class="table table-hover table-striped text-nowrap align-middle">
                <thead>
                  <tr class="text-xs text-muted text-uppercase">
                    <th>Time</th>
                    <th>Category</th>
                    <th>Detected Item</th>
                    <th>Weight</th>
                    <th>Target Bin</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (!empty($recentRecords)): ?>
                    <?php foreach ($recentRecords as $rec): ?>
                      <tr>
                        <td class="text-xs text-muted">
                          <?= date('M d, H:i:s', strtotime($rec['timestamp'])) ?>
                        </td>
                        <td>
                          <span class="badge" style="background-color: <?= htmlspecialchars($rec['color_code']) ?>; color: #fff;">
                            <?= htmlspecialchars($rec['category_name']) ?>
                          </span>
                        </td>
                        <td>
                          <small class="font-weight-bold"><?= htmlspecialchars($rec['detected_material']) ?></small>
                        </td>
                        <td>
                          <span class="badge badge-light border"><?= $rec['weight_kg'] ?> kg</span>
                        </td>
                        <td>
                          <small class="text-muted"><?= htmlspecialchars($rec['bin_name']) ?></small>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  <?php else: ?>
                    <tr>
                      <td colspan="5" class="text-center text-muted py-4">No waste records logged yet.</td>
                    </tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

    </div>
  </section>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

<!-- ChartJS Initialization -->
<script>
  document.addEventListener("DOMContentLoaded", function () {
    const ctx = document.getElementById('categoryChart').getContext('2d');
    new Chart(ctx, {
      type: 'doughnut',
      data: {
        labels: <?= json_encode($catLabels) ?>,
        datasets: [{
          data: <?= json_encode($catWeights) ?>,
          backgroundColor: <?= json_encode($catColors) ?>,
          borderWidth: 2,
          borderColor: '#ffffff'
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            position: 'bottom',
            labels: {
              boxWidth: 14,
              font: { size: 12 }
            }
          },
          tooltip: {
            callbacks: {
              label: function(context) {
                return ' ' + context.label + ': ' + context.parsed + ' kg';
              }
            }
          }
        }
      }
    });
  });
</script>
