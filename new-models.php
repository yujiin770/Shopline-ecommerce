<?php
// THIS MUST BE THE VERY FIRST THING IN THE FILE.
session_start();

// Define which page this is, so the navbar can highlight the correct link.
$currentPage = 'new-models'; 
?>
<!doctype html>
<html lang="en" data-bs-theme="dark">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>New Models 2025 · Chrono</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <!-- Corrected CSS Path -->
    <link href="assets/css/product.css" rel="stylesheet" />
    <style>
      :root { --chrono-primary: white; }
      .text-chrono-primary { color: var(--chrono-primary) !important; }
      body { overflow-x: hidden; } /* Prevents horizontal scrollbar */
      .hero-video-wrapper { position: relative; height: 100vh; width: 100%; overflow: hidden; display: flex; align-items: center; justify-content: center; }
      .hero-video { position: absolute; top: 50%; left: 50%; min-width: 100%; min-height: 100%; transform: translate(-50%, -50%); z-index: 0; object-fit: cover; filter: brightness(0.6); }
      .hero-overlay { position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(to bottom, rgba(0,0,0,0.3) 0%, rgba(11,11,11,1) 100%); z-index: 1; }
      .hero-content { position: relative; z-index: 2; text-align: center; opacity: 0; animation: fadeUp 1.5s ease forwards 0.5s; }
      @keyframes fadeUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
      .product-box { position: relative; overflow: hidden; display: flex; flex-direction: column; justify-content: space-between; min-height: 480px; }
      .watch-media-wrapper { flex-grow: 1; display: flex; align-items: center; justify-content: center; padding-bottom: 2rem; }
      .watch-img { max-height: 220px; width: auto; max-width: 90%; filter: drop-shadow(0 15px 25px rgba(0,0,0,0.5)); transition: transform 0.4s ease; }
      .product-box:hover .watch-img { transform: scale(1.1); }
      .bg-dark-gray { background-color: #1a1a1a; }
      @media (min-width: 768px) { .flex-md-equal > * { flex: 1; } }
    </style>
  </head>
  <body>

    <!-- === DYNAMIC NAVIGATION BAR (INLINE) === -->
    <nav class="navbar navbar-expand-md sticky-top border-bottom border-secondary" data-bs-theme="dark" style="background-color: rgba(5,5,5,0.95); backdrop-filter: blur(10px);">
      <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="index.php">
          <img src="assets/img/Chronosbg.png" alt="Chrono Logo" width="65" height="65" class="me-3">
          <span class="fw-bold text-chrono-primary ls-1 font-serif">CHRONO'S ROYALE</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="mainNav">
          <ul class="navbar-nav mx-auto text-uppercase small fw-semibold ls-1 align-items-center">
            <li class="nav-item"><a class="nav-link px-3 <?php if ($currentPage === 'home') echo 'active text-white'; ?>" href="index.php">Home</a></li>
            <li class="nav-item"><a class="nav-link px-3 <?php if ($currentPage === 'watches') echo 'active text-white'; ?>" href="watches.php">Watches</a></li>
            <li class="nav-item"><a class="nav-link px-3 <?php if ($currentPage === 'new-models') echo 'active text-white'; ?>" href="new-models.php">New Models</a></li>
            <li class="nav-item"><a class="nav-link px-3 <?php if ($currentPage === 'about') echo 'active text-white'; ?>" href="about.php">About Us</a></li>
            <li class="nav-item"><a class="nav-link px-3 <?php if ($currentPage === 'contact') echo 'active text-white'; ?>" href="contact.php">Contact Us</a></li>
          </ul>
          <ul class="navbar-nav ms-auto text-uppercase small fw-semibold ls-1">
            <?php if (isset($_SESSION['user_id'])): ?>
                <?php if ($_SESSION['role'] === 'admin'): ?>
                    <li class="nav-item"><a class="nav-link" href="admin/dashboard.php">Admin Panel</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="customer/shop.php">My Account</a></li>
                <?php endif; ?>
            <?php else: ?>
                <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
            <?php endif; ?>
          </ul>
        </div>
      </div>
    </nav>
    <!-- === END OF NAVIGATION BAR === -->

    <main>
      <section class="hero-video-wrapper">
        <video autoplay muted loop playsinline class="hero-video"><source src="assets/video/bg.mp4" type="video/mp4"></video>
        <div class="hero-overlay"></div>
        <div class="container hero-content">
          <h5 class="text-uppercase text-chrono-primary ls-1 mb-3">Watches and Wonders 2025</h5>
          <h1 class="display-1 fw-bold text-white mb-4">The Unveiling</h1>
          <p class="lead text-white-50 mb-5 fs-4">Witness the dawn of a new era.</p>
          <a href="#featured-brands" class="btn btn-outline-light rounded-0 px-5 py-3 text-uppercase ls-1">Discover</a>
        </div>
      </section>

      <div id="featured-brands" class="container text-center pt-5 pb-4">
        <h2 class="display-4 font-serif text-white">Featured New Models</h2>
        <p class="lead text-secondary">An exclusive selection from the world's most prestigious watchmakers.</p>
      </div>
      <div class="container text-center pt-5 pb-3"><h3 class="display-5 font-serif text-white-50">Rolex</h3></div>
      <div class="d-md-flex flex-md-equal w-100 my-md-3 px-md-3">
        <div class="bg-black me-md-3 pt-3 px-3 pt-md-5 px-md-5 text-center product-box border border-secondary border-opacity-25"><div class="my-3 py-3"><h2 class="display-5 text-white">Day-Date</h2><p class="lead text-secondary">The ultimate watch of prestige.</p></div><div class="watch-media-wrapper"><img src="assets/img/5.png" alt="Rolex Day-Date" class="watch-img" loading="lazy"></div></div>
        <div class="bg-dark-gray pt-3 px-3 pt-md-5 px-md-5 text-center product-box border border-secondary border-opacity-25"><div class="my-3 py-3"><h2 class="display-5 text-white">Cosmograph</h2><p class="lead text-white-50">The benchmark for sports chronographs.</p></div><div class="watch-media-wrapper"><img src="assets/img/14.png" alt="Rolex Cosmograph" class="watch-img" loading="lazy"></div></div>
      </div>
      <div class="container text-center pt-5 pb-3"><h3 class="display-5 font-serif text-white-50">Patek Philippe</h3></div>
      <div class="d-md-flex flex-md-equal w-100 my-md-3 px-md-3">
        <div class="bg-dark-gray me-md-3 pt-3 px-3 pt-md-5 px-md-5 text-center product-box border border-secondary border-opacity-25"><div class="my-3 py-3"><h2 class="display-5 text-white">Nautilus</h2><p class="lead text-secondary">An icon of sporting elegance.</p></div><div class="watch-media-wrapper"><img src="assets/img/patek/Patek-Nautilus.png" alt="Patek Philippe Nautilus" class="watch-img" loading="lazy"></div></div>
        <div class="bg-black pt-3 px-3 pt-md-5 px-md-5 text-center product-box border border-secondary border-opacity-25"><div class="my-3 py-3"><h2 class="display-5 text-white">Aquanaut</h2><p class="lead text-white-50">The new wave of modern sport.</p></div><div class="watch-media-wrapper"><img src="assets/img/patek/patek-Aquanaut.png" alt="Patek Philippe Aquanaut" class="watch-img" loading="lazy"></div></div>
      </div>
      <div class="container text-center pt-5 pb-3"><h3 class="display-5 font-serif text-white-50">Audemars Piguet</h3></div>
      <div class="d-md-flex flex-md-equal w-100 my-md-3 px-md-3">
        <div class="bg-black me-md-3 pt-3 px-3 pt-md-5 px-md-5 text-center product-box border border-secondary border-opacity-25"><div class="my-3 py-3"><h2 class="display-5 text-white">Royal Oak</h2><p class="lead text-secondary">A legend in watchmaking history.</p></div><div class="watch-media-wrapper"><img src="assets/img/ap/Ap-Royaloak.png" alt="Audemars Piguet Royal Oak" class="watch-img" loading="lazy"></div></div>
        <div class="bg-dark-gray pt-3 px-3 pt-md-5 px-md-5 text-center product-box border border-secondary border-opacity-25"><div class="my-3 py-3"><h2 class="display-5 text-white">Offshore</h2><p class="lead text-white-50">The revolution of sportiness.</p></div><div class="watch-media-wrapper"><img src="assets/img/AP/Ap-RoyaloakOfsshore.png" alt="Audemars Piguet Royal Oak Offshore" class="watch-img" loading="lazy"></div></div>
      </div>
    </main>

    <footer class="container py-5 border-top border-secondary border-opacity-25 mt-5">
       <div class="row">
        <div class="col-12 col-md-4">
          <img src="assets/img/Chronosbg.png" alt="Chrono Logo" width="60" height="60" class="mb-3">
          <small class="d-block mb-3 text-secondary">&copy; <?php echo date("Y"); ?> Chrono Watch Co. <br>All rights reserved.</small>
        </div>
        <div class="col-6 col-md-4">
          <h5 class="text-white font-serif mb-3">Luxury Watches</h5>
          <ul class="list-unstyled text-small">
            <li class="mb-2"><a class="link-secondary text-decoration-none" href="new-models.php">New watches 2025</a></li>
            <li class="mb-2"><a class="link-secondary text-decoration-none" href="watches.php">Find your watch</a></li>
          </ul>
        </div>
        <div class="col-6 col-md-4">
          <h5 class="text-white font-serif mb-3">Services</h5>
          <ul class="list-unstyled text-small">
            <li class="mb-2"><a class="link-secondary text-decoration-none" href="#">Boutiques</a></li>
            <li class="mb-2"><a class="link-secondary text-decoration-none" href="contact.php">Contact Us</a></li>
          </ul>
        </div>
      </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>