<?php
// Module 8: Daily/Weekly/Monthly Reports
$pageTitle = 'Reports & Analytics';
require_once __DIR__ . '/includes/header.php';

$range = $_GET['range'] ?? 'all';

$dateCondition = "";
if ($range === 'daily') {
    $dateCondition = "WHERE r.timestamp >= CURDATE()";
} elseif ($range === 'weekly') {
    $dateCondition = "WHERE r.timestamp >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
} elseif ($range === 'monthly') {
    $dateCondition = "WHERE r.timestamp >= DATE_SUB(NOW(), INTERVAL 30 DAY)";
}

// Fetch Aggregate Report by Category
$categoryReport = [];
$totalWasteKg = 0.0;
$totalWasteCount = 0;
try {
    $sql = "
        SELECT c.name AS category_name, c.color_code,
               COUNT(r.id) AS total_items,
               COALESCE(SUM(r.weight_kg), 0) AS total_weight_kg,
               COALESCE(AVG(r.weight_kg), 0) AS avg_item_weight
        FROM waste_categories c
        LEFT JOIN waste_records r ON c.id = r.category_id $dateCondition
        GROUP BY c.id, c.name, c.color_code
        ORDER BY total_weight_kg DESC
    ";
    $stmt = $pdo->query($sql);
    $categoryReport = $stmt->fetchAll();

    foreach ($categoryReport as $row) {
        $totalWasteKg += (float)$row['total_weight_kg'];
        $totalWasteCount += (int)$row['total_items'];
    }
} catch (Exception $e) {}

// Daily breakdown for Bar Chart
$trendLabels = [];
$trendData = [];
try {
    $stmtTrend = $pdo->query("
        SELECT DATE(timestamp) AS rec_date, COUNT(*) AS count_items, SUM(weight_kg) AS sum_kg
        FROM waste_records
        GROUP BY DATE(timestamp)
        ORDER BY rec_date ASC
        LIMIT 7
    ");
    while ($t = $stmtTrend->fetch()) {
        $trendLabels[] = $t['rec_date'];
        $trendData[] = (float)$t['sum_kg'];
    }
} catch (Exception $e) {}
?>

<?php require_once __DIR__ . '/includes/sidebar.php'; ?>

<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0 font-weight-bold text-dark">
            <i class="fas fa-chart-pie text-primary mr-2"></i>Waste Segregation Reports & Analytics
          </h1>
          <p class="text-muted text-sm mb-0">Periodic analytical breakdown for ecological compliance and system assessment</p>
        </div>
        <div class="col-sm-6 text-sm-right mt-2 mt-sm-0">
          <button onclick="window.print()" class="btn btn-primary">
            <i class="fas fa-print mr-1"></i> Print / Export Report
          </button>
        </div>
      </div>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">

      <!-- Range Filter Tabs -->
      <div class="card card-outline card-primary shadow-sm mb-3">
        <div class="card-body py-2">
          <div class="d-flex align-items-center flex-wrap">
            <span class="mr-3 font-weight-bold text-sm">Select Time Horizon:</span>
            <div class="btn-group btn-group-sm">
              <a href="reports.php?range=daily" class="btn <?= ($range === 'daily') ? 'btn-primary' : 'btn-outline-primary' ?>">Today (Daily)</a>
              <a href="reports.php?range=weekly" class="btn <?= ($range === 'weekly') ? 'btn-primary' : 'btn-outline-primary' ?>">Past 7 Days (Weekly)</a>
              <a href="reports.php?range=monthly" class="btn <?= ($range === 'monthly') ? 'btn-primary' : 'btn-outline-primary' ?>">Past 30 Days (Monthly)</a>
              <a href="reports.php?range=all" class="btn <?= ($range === 'all') ? 'btn-primary' : 'btn-outline-primary' ?>">All Time</a>
            </div>
            <div class="ml-auto text-sm text-muted mt-2 mt-md-0">
              Report Generated on: <strong><?= date('F d, Y h:i A') ?></strong>
            </div>
          </div>
        </div>
      </div>

      <!-- Executive Summary Cards -->
      <div class="row">
        <div class="col-md-6 col-12">
          <div class="info-box shadow-sm">
            <span class="info-box-icon bg-success"><i class="fas fa-scale-balanced"></i></span>
            <div class="info-box-content">
              <span class="info-box-text text-uppercase text-xs text-muted">Total Segregated Weight</span>
              <span class="info-box-number display-4 font-weight-bold" style="font-size: 2rem;"><?= number_format($totalWasteKg, 3) ?> <small>kg</small></span>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-12">
          <div class="info-box shadow-sm">
            <span class="info-box-icon bg-info"><i class="fas fa-cubes"></i></span>
            <div class="info-box-content">
              <span class="info-box-text text-uppercase text-xs text-muted">Total Inserted Waste Items</span>
              <span class="info-box-number display-4 font-weight-bold" style="font-size: 2rem;"><?= number_format($totalWasteCount) ?> <small>units</small></span>
            </div>
          </div>
        </div>
      </div>

      <!-- Category Summary Table -->
      <div class="card card-outline card-primary shadow-sm">
        <div class="card-header">
          <h3 class="card-title font-weight-bold">
            <i class="fas fa-table mr-2 text-primary"></i>Waste Classification Performance Breakdown
          </h3>
        </div>
        <div class="card-body p-0 table-responsive">
          <table class="table table-striped table-bordered text-sm mb-0">
            <thead class="bg-light text-xs text-muted text-uppercase">
              <tr>
                <th>Waste Category</th>
                <th class="text-center">Total Items</th>
                <th class="text-right">Accumulated Weight (kg)</th>
                <th class="text-right">Average Item Weight (kg)</th>
                <th class="text-center">Share of Total Weight</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($categoryReport as $rep): 
                $percent = $totalWasteKg > 0 ? ($rep['total_weight_kg'] / $totalWasteKg) * 100 : 0;
              ?>
                <tr>
                  <td>
                    <span class="badge mr-2" style="background-color: <?= htmlspecialchars($rep['color_code']) ?>; color:#fff;">&nbsp;</span>
                    <strong><?= htmlspecialchars($rep['category_name']) ?></strong>
                  </td>
                  <td class="text-center font-weight-bold"><?= number_format($rep['total_items']) ?></td>
                  <td class="text-right font-weight-bold"><?= number_format($rep['total_weight_kg'], 3) ?> kg</td>
                  <td class="text-right text-muted"><?= number_format($rep['avg_item_weight'], 3) ?> kg</td>
                  <td class="text-center">
                    <span class="badge badge-secondary"><?= number_format($percent, 1) ?>%</span>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
            <tfoot class="bg-light font-weight-bold">
              <tr>
                <td>Grand Total:</td>
                <td class="text-center"><?= number_format($totalWasteCount) ?></td>
                <td class="text-right text-success font-weight-bold"><?= number_format($totalWasteKg, 3) ?> kg</td>
                <td class="text-right">-</td>
                <td class="text-center">100.0%</td>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>

      <!-- Daily Trend Chart -->
      <div class="card card-outline card-info shadow-sm mt-3">
        <div class="card-header">
          <h3 class="card-title font-weight-bold">
            <i class="fas fa-chart-line mr-2 text-info"></i>Daily Segregation Weight Trend (kg)
          </h3>
        </div>
        <div class="card-body">
          <div style="position: relative; height: 260px;">
            <canvas id="trendChart"></canvas>
          </div>
        </div>
      </div>

    </div>
  </section>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

<script>
  document.addEventListener("DOMContentLoaded", function () {
    const ctx = document.getElementById('trendChart').getContext('2d');
    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: <?= json_encode($trendLabels) ?>,
        datasets: [{
          label: 'Total Waste Weight (kg)',
          data: <?= json_encode($trendData) ?>,
          backgroundColor: '#2563eb',
          borderRadius: 4
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
          y: {
            beginAtZero: true,
            title: { display: true, text: 'Kilograms (kg)' }
          }
        }
      }
    });
  });
</script>
