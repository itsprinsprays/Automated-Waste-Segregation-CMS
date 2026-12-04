<?php
// Sidebar Navigation - All 10 Required CMS Modules
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <!-- Brand Logo -->
  <a href="index.php" class="brand-link">
    <i class="fas fa-trash-can-arrow-up brand-image text-success ml-3 mr-2" style="font-size: 1.5rem; line-height: 1.8;"></i>
    <span class="brand-text font-weight-bold" style="color: #38bdf8;">WasteCMS</span>
  </a>

  <!-- Sidebar -->
  <div class="sidebar">
    <!-- Sidebar user panel -->
    <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center">
      <div class="image">
        <i class="fas fa-circle-user fa-2x text-light"></i>
      </div>
      <div class="info">
        <a href="users.php" class="d-block font-weight-bold"><?= htmlspecialchars($currentUser['full_name']) ?></a>
        <small class="text-muted"><i class="fas fa-shield-halved text-success mr-1"></i><?= htmlspecialchars($currentUser['role']) ?></small>
      </div>
    </div>

    <!-- Sidebar Menu -->
    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column nav-child-indent" data-widget="treeview" role="menu" data-accordion="false">
        
        <li class="nav-header text-uppercase text-xs text-muted">Core Monitoring</li>
        
        <!-- Module 2: Dashboard and Analytics -->
        <li class="nav-item">
          <a href="index.php" class="nav-link <?= ($currentPage == 'index.php') ? 'active' : '' ?>">
            <i class="nav-icon fas fa-gauge-high"></i>
            <p>1. Dashboard & Analytics</p>
          </a>
        </li>

        <!-- Module 3: Waste Category Management -->
        <li class="nav-item">
          <a href="categories.php" class="nav-link <?= ($currentPage == 'categories.php') ? 'active' : '' ?>">
            <i class="nav-icon fas fa-tags"></i>
            <p>2. Waste Categories</p>
          </a>
        </li>

        <!-- Module 5: Bin Management -->
        <li class="nav-item">
          <a href="bins.php" class="nav-link <?= ($currentPage == 'bins.php') ? 'active' : '' ?>">
            <i class="nav-icon fas fa-dumpster"></i>
            <p>3. Bin Capacity Mgt</p>
          </a>
        </li>

        <li class="nav-header text-uppercase text-xs text-muted">Hardware & Records</li>

        <!-- Module 4: Waste Collection Records -->
        <li class="nav-item">
          <a href="records.php" class="nav-link <?= ($currentPage == 'records.php') ? 'active' : '' ?>">
            <i class="nav-icon fas fa-clipboard-list"></i>
            <p>4. Collection Records</p>
          </a>
        </li>

        <!-- Module 6: Sensor Monitoring -->
        <li class="nav-item">
          <a href="sensors.php" class="nav-link <?= ($currentPage == 'sensors.php') ? 'active' : '' ?>">
            <i class="nav-icon fas fa-wave-square"></i>
            <p>5. Sensor Monitoring</p>
          </a>
        </li>

        <!-- Module 7: Waste Segregation Logs -->
        <li class="nav-item">
          <a href="logs.php" class="nav-link <?= ($currentPage == 'logs.php') ? 'active' : '' ?>">
            <i class="nav-icon fas fa-list-check"></i>
            <p>6. Segregation Logs</p>
          </a>
        </li>

        <!-- Module 8: Daily/Weekly/Monthly Reports -->
        <li class="nav-item">
          <a href="reports.php" class="nav-link <?= ($currentPage == 'reports.php') ? 'active' : '' ?>">
            <i class="nav-icon fas fa-chart-pie"></i>
            <p>7. Analytical Reports</p>
          </a>
        </li>

        <li class="nav-header text-uppercase text-xs text-muted">System Administration</li>

        <!-- Module 9: Device Management -->
        <li class="nav-item">
          <a href="devices.php" class="nav-link <?= ($currentPage == 'devices.php') ? 'active' : '' ?>">
            <i class="nav-icon fas fa-microchip"></i>
            <p>8. Device Management</p>
          </a>
        </li>

        <!-- Module 10: Notifications and Alerts -->
        <li class="nav-item">
          <a href="notifications.php" class="nav-link <?= ($currentPage == 'notifications.php') ? 'active' : '' ?>">
            <i class="nav-icon fas fa-bell"></i>
            <p>9. Alerts & Warnings</p>
          </a>
        </li>

        <!-- Module 1: User Management -->
        <li class="nav-item">
          <a href="users.php" class="nav-link <?= ($currentPage == 'users.php') ? 'active' : '' ?>">
            <i class="nav-icon fas fa-users-gear"></i>
            <p>10. User Management</p>
          </a>
        </li>

        <li class="nav-item mt-3">
          <a href="logout.php" class="nav-link text-danger">
            <i class="nav-icon fas fa-right-from-bracket"></i>
            <p>Logout</p>
          </a>
        </li>

      </ul>
    </nav>
  </div>
</aside>
