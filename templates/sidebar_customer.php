<?php
if (!isset($currentCustomerPage)) { $currentCustomerPage = ''; }
$cart_count = 0;
if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $qty) { $cart_count += $qty; }
}
?>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <!-- Logo -->
        <a class="navbar-brand d-flex align-items-center" href="/Shopline/customer/shop.php">
            <img src="/Shopline/assets/img/Applelogo.png" alt="Logo" height="70">
            <span class="ms-2 fw-bold text-uppercase" style="letter-spacing: -0.5px;">Shopline</span>
        </a>

        <!-- Mobile Toggle -->
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#customerNav">
            <i class="bi bi-list fs-2"></i>
        </button>

        <!-- Links -->
        <div class="collapse navbar-collapse" id="customerNav">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?php if ($currentCustomerPage === 'shop') echo 'active'; ?>" href="/Shopline/customer/shop.php">Shop</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php if ($currentCustomerPage === 'orders') echo 'active'; ?>" href="/Shopline/customer/my_orders.php">My Orders</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php if ($currentCustomerPage === 'profile') echo 'active'; ?>" href="/Shopline/customer/profile.php">Profile</a>
                </li>
            </ul>

            <!-- User & Cart -->
            <div class="d-flex align-items-center">
                <a href="/Shopline/customer/cart.php" class="nav-link position-relative me-3">
                    <i class="bi bi-bag fs-5"></i>
                    <span class="cart-count-badge position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger <?php if ($cart_count == 0) echo 'd-none'; ?>">
                        <?php echo $cart_count; ?>
                    </span>
                </a>
                
                <div class="dropdown">
                    <a href="#" class="nav-link dropdown-toggle d-flex align-items-center" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle fs-5 me-2"></i>
                        <span class="fw-semibold small d-none d-md-inline"><?php echo htmlspecialchars($_SESSION['user_full_name']); ?></span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-4 mt-2">
                        <li><a class="dropdown-item py-2" href="/Shopline/customer/profile.php"><i class="bi bi-person me-2"></i> Profile</a></li>
                        <li><hr class="dropdown-divider opacity-50"></li>
                        <li><a class="dropdown-item py-2 logout-btn text-danger" href="/Shopline/public/logout.php"><i class="bi bi-box-arrow-right me-2"></i> Sign out</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</nav>

<div class="content-wrapper">
    <div class="container">