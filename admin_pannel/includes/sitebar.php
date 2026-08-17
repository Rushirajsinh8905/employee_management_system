<?php
// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION["username"])) {
  header('location:admin_login.php');
}
?>
<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <div class="sidebar">
    <!-- Sidebar user panel (optional) -->
    <div class="user-panel mt-3 pb-3 mb-3 d-flex">
      <div class="image">
        <img src="logo.png" class="img-circle elevation-2" alt="User Image">
      </div>
      <div class="info">
        <a href="#" class="d-block">Invisible Fiction</a>
      </div>
    </div>
    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
        <li class="nav-item">
          <a href="dashboard.php" class="nav-link">
            <i class="nav-icon fas fa-th"></i>
            <p>Dashboard</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="details_admin.php" class="nav-link">
            <i class="nav-icon fas fa-user-shield"></i>
            <p>Admin Details Page</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="details_employee.php" class="nav-link">
            <i class="nav-icon fas fa-users"></i>
            <p>Employee Details Page</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="details_intern.php" class="nav-link">
            <i class="nav-icon fas fa-user-graduate"></i>
            <p>Intern Details Page</p>
          </a>
        </li>
        <li class="nav-item">
          <div class="text-center mt-4 mb-3">
            <a href="logout.php" class="btn btn-danger nav-link"><i class="fa fa-sign-out" aria-hidden="true"></i>
            <p>Logout</p>
            </a>
          </div>
        </li>
      </ul>
    </nav>
  </div>
</aside>
