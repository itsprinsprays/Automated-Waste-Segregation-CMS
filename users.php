<?php
// Module 1: User Management
$pageTitle = 'User Management';
require_once __DIR__ . '/includes/header.php';

$message = '';
$error = '';

// Handle Create / Delete User
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'create_user') {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $fullName = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $role = $_POST['role'] ?? 'Operator';

        if (!empty($username) && !empty($password) && !empty($fullName)) {
            try {
                $hash = password_hash($password, PASSWORD_BCRYPT);
                $stmt = $pdo->prepare("INSERT INTO users (username, password, full_name, email, role, status) VALUES (?, ?, ?, ?, ?, 'Active')");
                $stmt->execute([$username, $hash, $fullName, $email, $role]);
                $message = "User '$username' created successfully!";
            } catch (Exception $e) {
                $error = "Error adding user: " . $e->getMessage();
            }
        } else {
            $error = "Please fill in all required fields.";
        }
    } elseif ($action === 'delete_user') {
        $userId = (int)($_POST['user_id'] ?? 0);
        if ($userId === (int)$currentUser['id']) {
            $error = "You cannot delete your own logged-in account!";
        } elseif ($userId > 0) {
            try {
                $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
                $stmt->execute([$userId]);
                $message = "User deleted successfully!";
            } catch (Exception $e) {
                $error = "Error deleting user: " . $e->getMessage();
            }
        }
    }
}

// Fetch users
$users = [];
try {
    $stmt = $pdo->query("SELECT id, username, full_name, email, role, status, created_at FROM users ORDER BY id ASC");
    $users = $stmt->fetchAll();
} catch (Exception $e) {}
?>

<?php require_once __DIR__ . '/includes/sidebar.php'; ?>

<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0 font-weight-bold text-dark">
            <i class="fas fa-users-gear text-primary mr-2"></i>User Management & RBAC
          </h1>
          <p class="text-muted text-sm mb-0">Role-based access control for administrators and collection operators</p>
        </div>
        <div class="col-sm-6 text-sm-right mt-2 mt-sm-0">
          <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addUserModal">
            <i class="fas fa-user-plus mr-1"></i> Add New User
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
          <h3 class="card-title font-weight-bold">System Users</h3>
        </div>
        <div class="card-body p-0 table-responsive">
          <table class="table table-striped table-hover text-sm mb-0">
            <thead class="bg-light text-xs text-muted text-uppercase">
              <tr>
                <th style="width: 60px;">ID</th>
                <th>Username</th>
                <th>Full Name</th>
                <th>Email Address</th>
                <th>Assigned Role</th>
                <th>Status</th>
                <th>Created At</th>
                <th class="text-center" style="width: 100px;">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($users as $u): ?>
                <tr>
                  <td><?= $u['id'] ?></td>
                  <td><strong><?= htmlspecialchars($u['username']) ?></strong></td>
                  <td><?= htmlspecialchars($u['full_name']) ?></td>
                  <td class="text-muted"><?= htmlspecialchars($u['email']) ?></td>
                  <td>
                    <?php if ($u['role'] === 'Admin'): ?>
                      <span class="badge badge-primary"><i class="fas fa-shield-alt mr-1"></i> Admin</span>
                    <?php else: ?>
                      <span class="badge badge-secondary"><i class="fas fa-user mr-1"></i> Operator</span>
                    <?php endif; ?>
                  </td>
                  <td><span class="badge badge-success"><?= $u['status'] ?></span></td>
                  <td class="text-xs text-muted"><?= date('Y-m-d H:i', strtotime($u['created_at'])) ?></td>
                  <td class="text-center">
                    <?php if ($u['id'] !== (int)$currentUser['id']): ?>
                      <form action="users.php" method="post" onsubmit="return confirm('Delete this user account?');" style="display:inline;">
                        <input type="hidden" name="action" value="delete_user">
                        <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                        <button type="submit" class="btn btn-xs btn-outline-danger" title="Delete">
                          <i class="fas fa-trash"></i>
                        </button>
                      </form>
                    <?php else: ?>
                      <span class="badge badge-light border text-muted">Current</span>
                    <?php endif; ?>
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

<!-- Modal Add User -->
<div class="modal fade" id="addUserModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <form action="users.php" method="post">
        <input type="hidden" name="action" value="create_user">
        <div class="modal-header">
          <h5 class="modal-title font-weight-bold">Create User Account</h5>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label>Username <span class="text-danger">*</span></label>
            <input type="text" name="username" class="form-control" required placeholder="e.g. john_doe">
          </div>
          <div class="form-group">
            <label>Password <span class="text-danger">*</span></label>
            <input type="password" name="password" class="form-control" required placeholder="••••••••">
          </div>
          <div class="form-group">
            <label>Full Name <span class="text-danger">*</span></label>
            <input type="text" name="full_name" class="form-control" required placeholder="e.g. John Doe">
          </div>
          <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" class="form-control" placeholder="john@example.com">
          </div>
          <div class="form-group">
            <label>Role</label>
            <select name="role" class="form-control">
              <option value="Admin">Administrator (Full Access)</option>
              <option value="Operator" selected>Operator / Staff (Collection Access)</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary font-weight-bold">Save User</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
