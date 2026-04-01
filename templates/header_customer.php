<?php require_once __DIR__ . '/../includes/functions.php'; ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?php echo isset($page_title) ? $page_title . ' | Shopline' : 'Shopline Retail'; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
       :root {
        --sl-primary: #007AFF; --sl-secondary: #1D1D1F; --sl-bg: #FFFFFF; --sl-surface: #F5F5F7;
      } 
      body { background-color: var(--sl-surface); font-family: 'Inter', sans-serif; color: var(--sl-secondary); }

      .navbar {
        background-color: rgba(255, 255, 255, 0.8) !important;
        backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
        border-bottom: 1px solid rgba(0,0,0,0.1);
      }
      .nav-link { font-weight: 500; color: var(--sl-secondary) !important; transition: 0.2s; }
      .nav-link:hover, .nav-link.active { color: var(--sl-primary) !important; }

      .content-wrapper { padding: 6rem 0; min-height: 100vh; }
      .cart-count-badge { font-size: 0.65rem; padding: 0.35em 0.6em; }
    </style>
</head>
<body>