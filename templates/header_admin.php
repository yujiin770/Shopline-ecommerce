<?php require_once __DIR__ . '/../includes/functions.php'; ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?php echo isset($page_title) ? $page_title . ' | Shopline Admin' : 'Shopline Admin Portal'; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
       :root {
        --sl-primary: #007AFF; --sl-secondary: #1D1D1F; --sl-surface: #F5F5F7;
        --sidebar-width: 280px;
      } 
      body { background-color: var(--sl-surface); font-family: 'Inter', sans-serif; margin: 0; -webkit-font-smoothing: antialiased; }
      
      /* MOBILE HEADER (Visible only on mobile) */
      .mobile-header {
        background-color: #fff;
        border-bottom: 1px solid #e5e5e7;
        padding: 15px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        position: sticky;
        top: 0;
        z-index: 1020;
      }

      /* ADMIN SIDEBAR: Fixed for Desktop */
      .sidebar {
        position: fixed; top: 0; left: 0; height: 100vh; width: var(--sidebar-width);
        background-color: #fff; border-right: 1px solid #e5e5e7; z-index: 1040;
        display: flex; flex-direction: column; padding: 2.5rem 1.5rem;
      }

      /* Push content to the right on Desktop */
      .content-wrapper {
        margin-left: var(--sidebar-width); padding: 4rem 3rem;
        width: calc(100% - var(--sidebar-width)); min-height: 100vh;
      }

      .sidebar .nav-link, .offcanvas .nav-link { 
        color: #8e8e93; font-weight: 500; padding: 0.8rem 1.2rem; border-radius: 12px;
        margin-bottom: 5px; display: flex; align-items: center; transition: 0.2s;
      }
      .sidebar .nav-link i, .offcanvas .nav-link i { font-size: 1.2rem; width: 28px; margin-right: 10px; }
      .sidebar .nav-link:hover, .offcanvas .nav-link:hover { background-color: #f5f5f7; color: var(--sl-secondary); }
      .sidebar .nav-link.active, .offcanvas .nav-link.active { background-color: var(--sl-primary); color: #fff !important; }
      
      .admin-panel-badge {
        background-color: #e5f1ff; color: var(--sl-primary); font-size: 0.65rem;
        font-weight: 800; padding: 4px 10px; border-radius: 6px; letter-spacing: 0.5px;
      }

      .avatar-circle { width: 40px; height: 40px; background: var(--sl-primary); color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; }

      @media (max-width: 992px) {
        .sidebar { display: none !important; }
        .content-wrapper { margin-left: 0; width: 100%; padding: 2rem; }
      }
    </style>
</head>
<body>

<!-- MOBILE TOP BAR WITH BURGER ICON -->
<header class="mobile-header d-lg-none">
    <div class="d-flex align-items-center">
        <img src="../assets/img/Applelogo.png" height="30" alt="Logo">
        <span class="ms-2 fw-bold text-dark">SHOPLINE</span>
    </div>
    <button class="btn border-0 p-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu">
        <i class="bi bi-list fs-1 text-dark"></i>
    </button>
</header>