<?php
// Module 4: Waste Collection Records
$pageTitle = 'Waste Collection Records';
require_once __DIR__ . '/includes/header.php';

$filterCat = isset($_GET['category']) ? (int)$_GET['category'] : 0;

$whereClause = "";
$params = [];
if ($filterCat > 0) {
    $whereClause = "WHERE r.category_id = ?";
    $params[] = $filterCat;
}

// Fetch Records
$records = [];
try {
    $sql = "
        SELECT r.*, c.name AS category_name, c.color_code, b.bin_name, d.device_name
        FROM waste_records r
        JOIN waste_categories c ON r.category_id = c.id
        JOIN waste_bins b ON r.bin_id = b.id
        LEFT JOIN device_management d ON r.device_id = d.id
        $whereClause
        ORDER BY r.timestamp DESC
    ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $records = $stmt->fetchAll();
} catch (Exception $e) {}

// Fetch Categories for filter dropdown
$categories = [];
try {
    $stmtCat = $pdo->query("SELECT id, name FROM waste_categories ORDER BY id ASC");
    $categories = $stmtCat->fetchAll();
} catch (Exception $e) {}
?>

<?php require_once __DIR__ . '/includes/sidebar.php'; ?>

<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0 font-weight-bold text-dark">
            <i class="fas fa-clipboard-list text-primary mr-2"></i>Waste Collection Records
          </h1>
          <p class="text-muted text-sm mb-0">Complete historical repository of segregated waste items logged by Arduino</p>
        </div>
        <div class="col-sm-6 text-sm-right mt-2 mt-sm-0">
          <button onclick="window.print()" class="btn btn-sm btn-outline-secondary">
            <i class="fas fa-print mr-1"></i> Print Records
          </button>
        </div>
      </div>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">

      <!-- Filter Bar -->
      <div class="card card-outline card-primary shadow-sm mb-3">
        <div class="card-body py-2">
          <form method="get" action="records.php" class="form-inline">
            <label class="mr-2 text-sm font-weight-bold">Filter by Category:</label>
            <select name="category" class="form-control form-control-sm mr-2" onchange="this.form.submit()">
              <option value="0">-- All Categories --</option>
              <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>" <?= ($filterCat === (int)$cat['id']) ? 'selected' : '' ?>>
                  <?= htmlspecialchars($cat['name']) ?>
                </option>
              <?php endforeach; ?>
            </select>
            <?php if ($filterCat > 0): ?>
              <a href="records.php" class="btn btn-sm btn-outline-danger">Reset</a>
            <?php endif; ?>

            <div class="ml-auto text-sm">
              <span class="mr-3">Records Found: <strong><?= count($records) ?></strong></span>
              <span>Total Weight: <strong><?= number_format(array_sum(array_column($records, 'weight_kg')), 3) ?> kg</strong></span>
            </div>
          </form>
        </div>
      </div>

      <!-- Records Table -->
      <div class="card shadow-sm">
        <div class="card-body table-responsive">
          <table class="table table-bordered table-striped datatable-init">
            <thead class="bg-light text-xs text-muted text-uppercase">
              <tr>
                <th style="width: 70px;">Record ID</th>
                <th>Timestamp</th>
                <th>Category</th>
                <th>Detected Material / Classification</th>
                <th>Weight (Load Cell)</th>
                <th>Target Bin</th>
                <th>Source Device</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($records as $r): ?>
                <tr>
                  <td>#<?= $r['id'] ?></td>
                  <td class="text-xs text-muted">
                    <?= date('Y-m-d H:i:s', strtotime($r['timestamp'])) ?>
                  </td>
                  <td>
                    <span class="badge" style="background-color: <?= htmlspecialchars($r['color_code']) ?>; color: #fff;">
                      <?= htmlspecialchars($r['category_name']) ?>
                    </span>
                  </td>
                  <td>
                    <strong><?= htmlspecialchars($r['detected_material']) ?></strong>
                  </td>
                  <td>
                    <span class="badge badge-light border font-weight-bold"><?= number_format($r['weight_kg'], 3) ?> kg</span>
                  </td>
                  <td class="text-sm">
                    <?= htmlspecialchars($r['bin_name']) ?>
                  </td>
                  <td class="text-xs text-muted">
                    <?= htmlspecialchars($r['device_name'] ?? 'Arduino Unit 01') ?>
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
