<?php
// Module 3: Waste Category Management
$pageTitle = 'Waste Category Management';
require_once __DIR__ . '/includes/header.php';

$message = '';
$error = '';

// Handle Add/Edit/Delete
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'create') {
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $color = $_POST['color_code'] ?? '#28a745';
        $icon = $_POST['icon'] ?? 'fa-recycle';

        if (!empty($name)) {
            try {
                $stmt = $pdo->prepare("INSERT INTO waste_categories (name, description, color_code, icon) VALUES (?, ?, ?, ?)");
                $stmt->execute([$name, $description, $color, $icon]);
                $message = "Category '$name' created successfully!";
            } catch (Exception $e) {
                $error = "Error adding category: " . $e->getMessage();
            }
        } else {
            $error = "Category name cannot be empty.";
        }
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            try {
                $stmt = $pdo->prepare("DELETE FROM waste_categories WHERE id = ?");
                $stmt->execute([$id]);
                $message = "Category deleted successfully!";
            } catch (Exception $e) {
                $error = "Error deleting category: " . $e->getMessage();
            }
        }
    }
}

// Fetch categories
$categories = [];
try {
    $stmt = $pdo->query("SELECT * FROM waste_categories ORDER BY id ASC");
    $categories = $stmt->fetchAll();
} catch (Exception $e) {}
?>

<?php require_once __DIR__ . '/includes/sidebar.php'; ?>

<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0 font-weight-bold text-dark">
            <i class="fas fa-tags text-primary mr-2"></i>Waste Category Management
          </h1>
          <p class="text-muted text-sm mb-0">Configure supported segregation categories, colors, and sensory attributes</p>
        </div>
        <div class="col-sm-6 text-sm-right mt-2 mt-sm-0">
          <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addCategoryModal">
            <i class="fas fa-plus mr-1"></i> Add Category
          </button>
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
          <h3 class="card-title font-weight-bold">Configured Waste Classification Types</h3>
        </div>
        <div class="card-body p-0 table-responsive">
          <table class="table table-striped table-hover align-middle mb-0">
            <thead class="bg-light text-xs text-muted text-uppercase">
              <tr>
                <th style="width: 60px;">ID</th>
                <th>Category Name</th>
                <th>Color Badge</th>
                <th>Description</th>
                <th>Created At</th>
                <th style="width: 120px; text-align: center;">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($categories as $cat): ?>
                <tr>
                  <td><?= $cat['id'] ?></td>
                  <td>
                    <i class="fas <?= htmlspecialchars($cat['icon'] ?? 'fa-cube') ?> mr-2" style="color: <?= htmlspecialchars($cat['color_code']) ?>;"></i>
                    <strong><?= htmlspecialchars($cat['name']) ?></strong>
                  </td>
                  <td>
                    <span class="badge px-3 py-2" style="background-color: <?= htmlspecialchars($cat['color_code']) ?>; color: #fff;">
                      <?= htmlspecialchars($cat['color_code']) ?>
                    </span>
                  </td>
                  <td class="text-sm text-muted">
                    <?= htmlspecialchars($cat['description']) ?>
                  </td>
                  <td class="text-xs text-muted">
                    <?= date('Y-m-d H:i', strtotime($cat['created_at'])) ?>
                  </td>
                  <td class="text-center">
                    <form action="categories.php" method="post" onsubmit="return confirm('Are you sure you want to delete this category?');" style="display:inline;">
                      <input type="hidden" name="action" value="delete">
                      <input type="hidden" name="id" value="<?= $cat['id'] ?>">
                      <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                        <i class="fas fa-trash-alt"></i>
                      </button>
                    </form>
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

<!-- Modal Add Category -->
<div class="modal fade" id="addCategoryModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <form action="categories.php" method="post">
        <input type="hidden" name="action" value="create">
        <div class="modal-header">
          <h5 class="modal-title font-weight-bold">Add Waste Category</h5>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label>Category Name <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control" required placeholder="e.g. Hazardous / Electronic Waste">
          </div>
          <div class="form-group">
            <label>Color Code</label>
            <input type="color" name="color_code" class="form-control" value="#6f42c1" style="height: 42px;">
          </div>
          <div class="form-group">
            <label>FontAwesome Icon Class</label>
            <input type="text" name="icon" class="form-control" value="fa-battery-full" placeholder="e.g. fa-leaf, fa-trash-alt, fa-cube">
          </div>
          <div class="form-group">
            <label>Description & Material Criteria</label>
            <textarea name="description" class="form-control" rows="3" placeholder="Explain what items fall under this category and which sensor detects them."></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary font-weight-bold">Save Category</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
