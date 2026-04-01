<?php
if (!isset($currentAdminPage)) { $currentAdminPage = ''; }
?>
<!-- === DESKTOP SIDEBAR (Static/Fixed) === -->
<nav class="sidebar d-none d-lg-flex">
    <div class="mb-5">
        <a href="../index.php" class="text-decoration-none d-flex align-items-center px-2">
            <img src="../assets/img/Applelogo.png" alt="Shopline" height="40">
            <div class="ms-3">
                <h5 class="fw-bold text-dark mb-0">SHOPLINE</h5>
                <div class="admin-panel-badge text-uppercase">Admin Panel</div>
            </div>
        </a>
    </div>

    <ul class="nav flex-column mb-auto">
        <li class="nav-item">
            <a href="dashboard.php" class="nav-link <?php echo ($currentAdminPage == 'dashboard') ? 'active' : ''; ?>">
                <i class="bi bi-grid-fill"></i> Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a href="manage_orders.php" class="nav-link <?php echo ($currentAdminPage == 'orders') ? 'active' : ''; ?>">
                <i class="bi bi-cart-fill"></i> Orders
            </a>
        </li>
        <li class="nav-item">
            <a href="manage_products.php" class="nav-link <?php echo ($currentAdminPage == 'products') ? 'active' : ''; ?>">
                <i class="bi bi-box-seam-fill"></i> Products
            </a>
        </li>
        <li class="nav-item">
            <a href="manage_users.php" class="nav-link <?php echo ($currentAdminPage == 'users') ? 'active' : ''; ?>">
                <i class="bi bi-people-fill"></i> Accounts
            </a>
        </li>
        <li class="nav-item">
            <a href="reports.php" class="nav-link <?php echo ($currentAdminPage == 'reports') ? 'active' : ''; ?>">
                <i class="bi bi-graph-up-arrow"></i> Reports
            </a>
        </li>
    </ul>

    <div class="dropdown mt-auto border-top pt-4 px-2">
        <a href="#" class="d-flex align-items-center text-dark text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
            <div class="avatar-circle me-3"><?php echo strtoupper(substr($_SESSION['user_full_name'], 0, 1)); ?></div>
            <div class="overflow-hidden">
                <div class="fw-bold text-truncate" style="max-width: 120px;"><?php echo htmlspecialchars($_SESSION['user_full_name']); ?></div>
                <div class="text-secondary small" style="font-size: 0.7rem;">System Admin</div>
            </div>
        </a>
        <ul class="dropdown-menu border-0 shadow-lg rounded-4 mt-2">
            <li><a class="dropdown-item py-2" href="profile.php"><i class="bi bi-person me-2"></i> Profile</a></li>
            <li><hr class="dropdown-divider opacity-50"></li>
            <li><a class="dropdown-item py-2 logout-btn text-danger" href="../public/logout.php"><i class="bi bi-box-arrow-right me-2"></i> Sign out</a></li>
        </ul>
    </div>
</nav>

<!-- === MOBILE OFFCANVAS SIDEBAR (Opens via Burger Icon) === -->
<div class="offcanvas offcanvas-start border-0 shadow" tabindex="-1" id="mobileMenu">
    <div class="offcanvas-header border-bottom p-4">
        <div class="d-flex align-items-center">
            <img src="../assets/img/Applelogo.png" height="35">
            <h5 class="fw-bold mb-0 ms-2">SHOPLINE</h5>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column p-4">
        <ul class="nav flex-column mb-auto">
             <li class="nav-item"><a href="dashboard.php" class="nav-link <?php echo ($currentAdminPage == 'dashboard') ? 'active' : ''; ?>"><i class="bi bi-grid-fill"></i> Dashboard</a></li>
             <li class="nav-item"><a href="manage_orders.php" class="nav-link <?php echo ($currentAdminPage == 'orders') ? 'active' : ''; ?>"><i class="bi bi-cart-fill"></i> Orders</a></li>
             <li class="nav-item"><a href="manage_products.php" class="nav-link <?php echo ($currentAdminPage == 'products') ? 'active' : ''; ?>"><i class="bi bi-box-seam-fill"></i> Products</a></li>
             <li class="nav-item"><a href="manage_users.php" class="nav-link <?php echo ($currentAdminPage == 'users') ? 'active' : ''; ?>"><i class="bi bi-people-fill"></i> Accounts</a></li>
             <li class="nav-item"><a href="reports.php" class="nav-link <?php echo ($currentAdminPage == 'reports') ? 'active' : ''; ?>"><i class="bi bi-graph-up-arrow"></i> Reports</a></li>
        </ul>
        <div class="mt-auto border-top pt-4">
            <a href="../public/logout.php" class="nav-link text-danger logout-btn p-0">
                <i class="bi bi-box-arrow-right"></i> Sign out
            </a>
        </div>
    </div>
</div>

<!-- Main Content Area Starts -->
<div class="content-wrapper">