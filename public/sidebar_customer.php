<?php
// Ensure a default is set if not defined in the page
if (!isset($currentCustomerPage)) {
    $currentCustomerPage = '';
}
?>

<style>
    /* DESKTOP SIDEBAR STYLING */
    .sidebar {
        background-color: #1A1A1A !important;
        width: 260px;
        height: 100vh;
        position: fixed;
        left: 0;
        top: 0;
        border-right: 1px solid #222;
        z-index: 1000;
    }

    /* THE BLUE ACTIVE TAB - RESTORED #3f5591 */
    .sidebar .nav-link.active {
        background-color: #3f5591 !important; 
        color: #ffffff !important;
        font-weight: 600;
        border-radius: 8px;
    }

    .sidebar .nav-link {
        color: #adb5bd;
        padding: 0.8rem 1rem;
        margin-bottom: 0.5rem;
        transition: 0.3s;
    }

    .sidebar .nav-link:hover:not(.active) {
        background-color: #1a1a1a;
        color: #ffffff;
    }

    /* MAIN CONTENT AREA ADJUSTMENT */
    .content-wrapper {
        margin-left: 260px;
        padding: 40px;
        background-color: #000000;
        min-height: 100vh;
        width: calc(100% - 260px);
    }

    /* RESPONSIVE: HIDE DESKTOP SIDEBAR ON MOBILE */
    @media (max-width: 991.98px) {
        .sidebar { display: none !important; }
        .content-wrapper { 
            margin-left: 0; 
            width: 100%; 
            padding: 20px; 
        }
    }
</style>

<!-- === DESKTOP SIDEBAR === -->
<nav class="sidebar p-3 d-none d-lg-flex flex-column">
    <div class="text-center mb-5">
        <a href="../index.php" class="text-decoration-none">
            <img src="../assets/img/Chronosbg.png" alt="Logo" width="80" height="80">
            <h5 class="font-serif text-white mt-3" style="letter-spacing: 2px;">CHRONO ROYALE</h5>
        </a>
    </div>

    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item">
            <a href="shop.php" class="nav-link <?php echo ($currentCustomerPage === 'shop') ? 'active' : ''; ?>">
                <i class="bi bi-shop me-2"></i> Shop
            </a>
        </li>
        <li class="nav-item">
            <a href="my_orders.php" class="nav-link <?php echo ($currentCustomerPage === 'orders') ? 'active' : ''; ?>">
                <i class="bi bi-receipt me-2"></i> My Orders
            </a>
        </li>
        <li class="nav-item">
            <a href="cart.php" class="nav-link <?php echo ($currentCustomerPage === 'cart') ? 'active' : ''; ?>">
                <i class="bi bi-cart me-2"></i> Cart
            </a>
        </li>
    </ul>

    <hr class="text-secondary">

    <!-- USER DROPDOWN -->
    <div class="dropdown">
        <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle p-2" data-bs-toggle="dropdown">
            <i class="bi bi-person-circle fs-4 me-2" style="color: #3f5591;"></i>
            <strong><?php echo htmlspecialchars($_SESSION['user_full_name'] ?? 'Guest'); ?></strong>
        </a>
        <ul class="dropdown-menu dropdown-menu-dark text-small shadow">
            <li><a class="dropdown-item" href="profile.php">Profile</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item logout-btn" href="../public/logout.php" style="cursor: pointer;">Sign out</a></li>
        </ul>
    </div>
</nav>

<!-- === MOBILE RESPONSIVE SIDEBAR (OFFCANVAS) === -->
<div class="offcanvas offcanvas-start bg-dark text-white" tabindex="-1" id="mobileMenu">
    <div class="offcanvas-header border-bottom border-secondary d-flex flex-column align-items-center">
        <!-- LOGO RESTORED FOR MOBILE -->
        <div class="py-3 text-center">
            <img src="../assets/img/Chronosbg.png" alt="Logo" width="60" height="60">
            <h5 class="font-serif text-white mt-2 mb-0">CHRONO ROYALE</h5>
        </div>
        <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column p-3">
        <ul class="nav nav-pills flex-column mb-auto">
             <li class="nav-item mb-2">
                 <a href="shop.php" class="nav-link <?php echo ($currentCustomerPage === 'shop') ? 'active' : ''; ?>">
                     <i class="bi bi-shop me-2"></i> Shop
                 </a>
             </li>
             <li class="nav-item mb-2">
                 <a href="my_orders.php" class="nav-link <?php echo ($currentCustomerPage === 'orders') ? 'active' : ''; ?>">
                     <i class="bi bi-receipt me-2"></i> My Orders
                 </a>
             </li>
             <li class="nav-item mb-2">
                 <a href="cart.php" class="nav-link <?php echo ($currentCustomerPage === 'cart') ? 'active' : ''; ?>">
                     <i class="bi bi-cart me-2"></i> Cart
                 </a>
             </li>
        </ul>
        <hr class="text-secondary">
        <div class="d-grid mt-3">
            <button class="btn btn-danger logout-btn"><i class="bi bi-box-arrow-right me-2"></i>Sign Out</button>
        </div>
    </div>
</div>

<!-- START MAIN CONTENT WRAPPER -->
<div class="content-wrapper">

<!-- LOGOUT CONFIRMATION SCRIPT -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Find all logout buttons (Desktop and Mobile)
    const logoutBtns = document.querySelectorAll('.logout-btn');

    logoutBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            
            // If the button is a <a> tag, use its href, otherwise use fixed path
            const logoutUrl = this.tagName === 'A' ? this.href : '../public/logout.php';

            Swal.fire({
                title: 'Are you sure?',
                text: "You will be logged out of your session.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3f5591', // Match active color
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, sign me out!',
                background: '#1a1a1a',
                color: '#ffffff'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '/public/logout.php';
                }
            });
        });
    });
});
</script>