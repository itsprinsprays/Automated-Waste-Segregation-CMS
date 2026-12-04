<?php
// Module 5: Bin Management
$pageTitle = 'Bin Management';
require_once __DIR__ . '/includes/header.php';

$message = '';
$error = '';

// Handle Emptying Bin
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['action']) && $_POST['action'] === 'empty_bin') {
    $binId = (int)($_POST['bin_id'] ?? 0);
    $emptiedBy = trim($_POST['emptied_by'] ?? $currentUser['full_name']);
    $remarks = trim($_POST['remarks'] ?? 'Scheduled physical clearing');

    if ($binId > 0) {
        try {
            // Get current weight before reset
            $stmtCur = $pdo->prepare("SELECT current_weight_kg FROM waste_bins WHERE id = ?");
            $stmtCur->execute([$binId]);
            $curWeight = (float)($stmtCur->fetch()['current_weight_kg'] ?? 0.0);

            // Insert into bin_collection_logs
            $stmtLog = $pdo->prepare("INSERT INTO bin_collection_logs (bin_id, emptied_by, weight_collected_kg, remarks) VALUES (?, ?, ?, ?)");
            $stmtLog->execute([$binId, $emptiedBy, $curWeight, $remarks]);

            // Reset bin fill level & weight
            $stmtReset = $pdo->prepare("UPDATE waste_bins SET current_fill_percent = 0, current_distance_cm = bin_height_cm, current_weight_kg = 0.0, status = 'Normal', last_emptied_at = CURRENT_TIMESTAMP WHERE id = ?");
            $stmtReset->execute([$binId]);

            $message = "Bin successfully cleared! Recorded {$curWeight} kg in collection history.";
        } catch (Exception $e) {
            $error = "Error clearing bin: " . $e->getMessage();
        }
    }
}

// Fetch bins
$bins = [];
try {
    $stmt = $pdo->query("
        SELECT b.*, c.name AS category_name, c.color_code, c.icon
        FROM waste_bins b
        JOIN waste_categories c ON b.category_id = c.id
        ORDER BY b.id ASC
    ");
    $bins = $stmt->fetchAll();
} catch (Exception $e) {}

// Fetch collection history
$history = [];
try {
    $stmtHist = $pdo->query("
        SELECT l.*, b.bin_name
        FROM bin_collection_logs l
        JOIN waste_bins b ON l.bin_id = b.id
        ORDER BY l.collection_time DESC
        LIMIT 10
    ");
    $history = $stmtHist->fetchAll();
} catch (Exception $e) {}
?>

<?php require_once __DIR__ . '/includes/sidebar.php'; ?>

<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0 font-weight-bold text-dark">
            <i class="fas fa-dumpster text-primary mr-2"></i>Waste Bin Capacity Management
          </h1>
          <p class="text-muted text-sm mb-0">Ultrasonic distance sensing, weight thresholds, and collection cycles</p>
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

      <!-- Bins Status Grid -->
      <div class="row">
        <?php foreach ($bins as $bin): 
          $fill = (int)$bin['current_fill_percent'];
          $cardBorder = 'card-success';
          $progressColor = 'bg-success';
          if ($fill >= 80) {
            $cardBorder = 'card-danger';
            $progressColor = 'bg-danger';
          } elseif ($fill >= 60) {
            $cardBorder = 'card-warning';
            $progressColor = 'bg-warning';
          }
        ?>
          <div class="col-md-4">
            <div class="card card-outline <?= $cardBorder ?> shadow-sm">
              <div class="card-header">
                <h3 class="card-title font-weight-bold">
                  <i class="fas <?= htmlspecialchars($bin['icon']) ?> mr-1" style="color: <?= htmlspecialchars($bin['color_code']) ?>;"></i>
                  <?= htmlspecialchars($bin['bin_name']) ?>
                </h3>
                <div class="card-tools">
                  <span class="badge <?= ($fill >= 80) ? 'badge-danger' : (($fill >= 60) ? 'badge-warning' : 'badge-success') ?>">
                    <?= $bin['status'] ?>
                  </span>
                </div>
              </div>
              <div class="card-body">
                <div class="text-center my-3">
                  <h1 class="display-4 font-weight-bold mb-0"><?= $fill ?><small>%</small></h1>
                  <span class="text-xs text-muted text-uppercase tracking-wider">Fill Level (Capacity)</span>
                </div>

                <div class="progress progress-lg rounded mb-3" style="height: 18px;">
                  <div class="progress-bar <?= $progressColor ?> progress-bar-striped progress-bar-animated" 
                       style="width: <?= $fill ?>%">
                    <?= $fill ?>%
                  </div>
                </div>

                <ul class="list-group list-group-unbordered text-sm mb-3">
                  <li class="list-group-item d-flex justify-content-between">
                    <span>Category:</span>
                    <strong><?= htmlspecialchars($bin['category_name']) ?></strong>
                  </li>
                  <li class="list-group-item d-flex justify-content-between">
                    <span>Ultrasonic Distance:</span>
                    <span><strong><?= $bin['current_distance_cm'] ?></strong> / <?= $bin['bin_height_cm'] ?> cm</span>
                  </li>
                  <li class="list-group-item d-flex justify-content-between">
                    <span>Load Cell Weight:</span>
                    <span><strong><?= $bin['current_weight_kg'] ?></strong> / <?= $bin['max_weight_kg'] ?> kg</span>
                  </li>
                  <li class="list-group-item d-flex justify-content-between">
                    <span>Physical Dimensions:</span>
                    <span>25 × 30 × 35 cm</span>
                  </li>
                  <li class="list-group-item d-flex justify-content-between">
                    <span>Last Emptied:</span>
                    <span class="text-xs text-muted"><?= date('M d, H:i', strtotime($bin['last_emptied_at'])) ?></span>
                  </li>
                </ul>

                <button type="button" class="btn btn-outline-danger btn-block font-weight-bold" 
                        data-toggle="modal" data-target="#emptyBinModal<?= $bin['id'] ?>">
                  <i class="fas fa-broom mr-1"></i> Empty & Log Collection
                </button>
              </div>
            </div>
          </div>

          <!-- Modal Empty Bin -->
          <div class="modal fade" id="emptyBinModal<?= $bin['id'] ?>" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                <form action="bins.php" method="post">
                  <input type="hidden" name="action" value="empty_bin">
                  <input type="hidden" name="bin_id" value="<?= $bin['id'] ?>">
                  <div class="modal-header">
                    <h5 class="modal-title font-weight-bold">Confirm Bin Collection</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                  </div>
                  <div class="modal-body">
                    <p>Are you emptying <strong><?= htmlspecialchars($bin['bin_name']) ?></strong>?</p>
                    <div class="form-group">
                      <label>Collected By (Operator / Staff)</label>
                      <input type="text" name="emptied_by" class="form-control" value="<?= htmlspecialchars($currentUser['full_name']) ?>" required>
                    </div>
                    <div class="form-group">
                      <label>Weight Cleared</label>
                      <input type="text" class="form-control" value="<?= $bin['current_weight_kg'] ?> kg" readonly>
                    </div>
                    <div class="form-group">
                      <label>Remarks / Disposal Destination</label>
                      <input type="text" name="remarks" class="form-control" placeholder="e.g. Dispatched to campus composting facility">
                    </div>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger font-weight-bold">Empty & Reset Bin</button>
                  </div>
                </form>
              </div>
            </div>
          </div>

        <?php endforeach; ?>
      </div>

      <!-- Collection Audit History -->
      <div class="card card-outline card-secondary shadow-sm mt-3">
        <div class="card-header">
          <h3 class="card-title font-weight-bold">
            <i class="fas fa-history mr-2"></i>Bin Emptying & Collection History Log
          </h3>
        </div>
        <div class="card-body p-0 table-responsive">
          <table class="table table-striped table-hover text-sm mb-0">
            <thead class="bg-light text-xs text-muted text-uppercase">
              <tr>
                <th>Collection Time</th>
                <th>Bin</th>
                <th>Collected By</th>
                <th>Weight Cleared</th>
                <th>Remarks</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($history as $h): ?>
                <tr>
                  <td><?= date('Y-m-d H:i:s', strtotime($h['collection_time'])) ?></td>
                  <td><strong><?= htmlspecialchars($h['bin_name']) ?></strong></td>
                  <td><?= htmlspecialchars($h['emptied_by']) ?></td>
                  <td><span class="badge badge-success"><?= $h['weight_collected_kg'] ?> kg</span></td>
                  <td class="text-muted"><?= htmlspecialchars($h['remarks']) ?></td>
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
