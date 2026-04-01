<?php
// THIS MUST BE THE VERY FIRST THING IN THE FILE.
session_start();

// Define which page this is, so the navbar can highlight the correct link.
$currentPage = 'about'; 
?>
<!doctype html>
<html lang="en" data-bs-theme="dark">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>About Us · Chrono</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <!-- Corrected CSS Path -->
    <link href="assets/css/product.css" rel="stylesheet" />
    
    <style>
      :root { 
        --chrono-primary: #3f5591; 
      }
      body {
        overflow-x: hidden;
      }
      .font-serif {
        font-family: 'Playfair Display', serif;
      }
      .ls-1 { letter-spacing: 1px; }
      .about-hero {
        position: relative;
        height: 80vh;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        border-bottom: 1px solid rgba(255,255,255,0.1);
      }
      .hero-video-bg {
        position: absolute;
        top: 50%;
        left: 50%;
        min-width: 100%;
        min-height: 100%;
        transform: translate(-50%, -50%);
        z-index: 0;
        object-fit: cover;
        filter: brightness(0.6);
      }
      .hero-overlay {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background: linear-gradient(to bottom, rgba(0,0,0,0.2), #050505);
        z-index: 1;
      }
      .logo-showcase-img {
        max-width: 80%;
        height: auto;
        filter: drop-shadow(0 20px 30px rgba(0,0,0,0.6));
      }
      .partner-card { position: relative; overflow: hidden; border-radius: 4px; height: 450px; }
      .partner-img { width: 100%; height: 100%; object-fit: cover; transition: transform 1s ease; }
      .partner-card:hover .partner-img { transform: scale(1.05); }
      .partner-overlay { position: absolute; bottom: 0; left: 0; right: 0; padding: 2rem; background: linear-gradient(to top, rgba(0,0,0,0.9), transparent); }
      .reveal-up { opacity: 0; transform: translateY(30px); transition: opacity 1s ease, transform 1s ease; }
      .reveal-up.visible { opacity: 1; transform: translateY(0); }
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
      <section class="about-hero">
        <video autoplay muted loop playsinline class="hero-video-bg">
            <source src="assets/video/Rolex Watchmaking – What makes a Rolex a Rolex_.mp4" type="video/mp4">
        </video>
        <div class="hero-overlay"></div>
        <div class="container position-relative z-2">
            <div class="row justify-content-center">
                <div class="col-lg-9 text-center reveal-up">
                    <h5 class="text-uppercase text-white ls-1 mb-3">Chronos Royale</h5>
                    <h1 class="display-1 fw-bold text-white mb-4 font-serif">A Legacy of<br>Excellence</h1>
                    <p class="lead text-white-50 fs-4">Discover the heritage and values that define every timepiece we create.</p>
                </div>
            </div>
        </div>
      </section>

      <section class="py-5 my-5">
        <div class="container">
          <div class="row align-items-center g-5">
            <div class="col-lg-6 text-center reveal-up"><img src="assets/img/Chronosbg.png" alt="Chronos Royale Logo" class="logo-showcase-img"></div>
            <div class="col-lg-6 reveal-up" style="transition-delay: 0.2s;">
              <h2 class="display-4 font-serif text-white mb-4">The Emblem of Mastery</h2>
              <p class="text-secondary fs-5 mb-4">As a premier luxury watch retailer, our emblem is a testament to our core values, meticulously designed to represent the spirit of Chronos Royale.</p>
              <div class="mb-3"><h5 class="text-white font-serif">The Griffin</h5><p class="text-secondary">Symbolizing wisdom and power, the griffin stands vigilant, representing our mastery over the art of watchmaking and our commitment to protecting its timeless traditions.</p></div>
              <div class="mb-3"><h5 class="text-white font-serif">The Laurel Wreath</h5><p class="text-secondary">A symbol of victory and honor, the laurel wreath signifies our perpetual pursuit of excellence and the celebrated achievements in horological innovation.</p></div>
              <div><h5 class="text-white font-serif">The Crown & Gear</h5><p class="text-secondary">At the heart of the shield, the crown asserts our sovereign status in luxury, while the gear represents the pinnacle of precision engineering that powers every one of our masterpieces.</p></div>
            </div>
          </div>
        </div>
      </section>

       <section class="py-5 my-5 bg-dark-subtle bg-opacity-10">
        <div class="container py-4">
            <div class="row mb-5 text-center"><div class="col-lg-8 mx-auto reveal-up"><h2 class="display-4 font-serif text-white mb-3">Our Enduring Partnerships</h2><p class="lead text-secondary">Chronos Royale is proud to be present at the world's most prestigious sporting and cultural events, celebrating human achievement and perseverance.</p></div></div>
            <div class="row g-4">
                <div class="col-md-6 reveal-up"><div class="partner-card shadow-lg"><img src="assets/img/22.jpg" alt="Tennis" class="partner-img" loading="lazy"><div class="partner-overlay"><h3 class="font-serif text-white">Tennis</h3><p class="text-white-50 mb-0">Partner of all four Grand Slam tournaments.</p></div></div></div>
                <div class="col-md-6 reveal-up" style="transition-delay: 0.2s;"><div class="partner-card shadow-lg"><img src="assets/img/23.jpg" alt="Motor Sport" class="partner-img" loading="lazy"><div class="partner-overlay"><h3 class="font-serif text-white">Motor Sport</h3><p class="text-white-50 mb-0">Global Partner of Formula 1®.</p></div></div></div>
            </div>
        </div>
      </section>
    </main>

    <footer class="container py-5 border-top border-secondary border-opacity-25 mt-5">
      <div class="row">
        <div class="col-12 col-md-4"><img src="assets/img/Chronosbg.png" alt="Chrono Logo" width="60" height="60" class="mb-3"><small class="d-block mb-3 text-secondary">&copy; <?php echo date("Y"); ?> Chrono Watch Co. <br>All rights reserved.</small></div>
        <div class="col-6 col-md-4"><h5 class="text-white font-serif mb-3">Explore</h5><ul class="list-unstyled text-small"><li class="mb-2"><a class="link-secondary text-decoration-none" href="new-models.php">New watches 2025</a></li><li class="mb-2"><a class="link-secondary text-decoration-none" href="watches.php">Find your watch</a></li></ul></div>
        <div class="col-6 col-md-4"><h5 class="text-white font-serif mb-3">Our Company</h5><ul class="list-unstyled text-small"><li class="mb-2"><a class="link-secondary text-decoration-none" href="about.php">About Us</a></li><li class="mb-2"><a class="link-secondary text-decoration-none" href="#">Boutiques</a></li><li class="mb-2"><a class="link-secondary text-decoration-none" href="contact.php">Contact Us</a></li></ul></div>
      </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
      const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => { if (entry.isIntersecting) { entry.target.classList.add('visible'); } });
      }, { threshold: 0.1 });
      document.querySelectorAll('.reveal-up').forEach((el) => { observer.observe(el); });
    </script>
  </body>
</html>