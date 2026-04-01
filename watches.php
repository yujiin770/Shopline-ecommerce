<?php
// THIS MUST BE THE VERY FIRST THING IN THE FILE.
session_start();

// Define which page this is, so the navbar can highlight the correct link.
$currentPage = 'watches'; 
?>
<!doctype html>
<html lang="en" data-bs-theme="dark">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>The Collection · Chrono</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
      :root {
        --rolex-green: #3f5591;
        --rolex-gray: #1d1d1d;
        --chrono-primary: white;
      }
      body {
        font-family: 'Inter', sans-serif;
        background-color: #050505;
        color: #f5f5f5;
        overflow-x: hidden;
      }
      .font-serif { font-family: 'Playfair Display', serif; }
      .ls-1 { letter-spacing: 1px; }
      .video-hero-section { position: relative; height: 65vh; width: 100%; overflow: hidden; display: flex; align-items: center; justify-content: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
      #modalWatchDescription { text-align: justify; }
      .video-bg { position: absolute; top: 50%; left: 50%; min-width: 100%; min-height: 100%; transform: translate(-50%, -50%); z-index: 0; object-fit: cover; opacity: 0.6; }
      .video-overlay { position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(to bottom, rgba(0,0,0,0.3), #050505); z-index: 1; }
      .hero-content { z-index: 2; position: relative; }
      .watch-card { background-color: var(--rolex-gray); border: 1px solid rgba(255,255,255,0.05); transition: transform 0.3s ease, border-color 0.3s ease; }
      .watch-card:hover { transform: translateY(-5px); border-color: var(--rolex-green); }
      .watch-card-img { height: 250px; background-size: contain; background-repeat: no-repeat; background-position: center; transition: transform 0.5s ease; }
      .watch-card:hover .watch-card-img { transform: scale(1.05); }
      .filter-dropdown .dropdown-toggle { background-color: var(--rolex-gray); border: 1px solid rgba(255,255,255,0.2); min-width: 240px; padding: 0.75rem 1.5rem; transition: all 0.3s ease; }
      .filter-dropdown .dropdown-toggle:hover, .filter-dropdown .dropdown-toggle:focus { background-color: #2a2a2a; border-color: var(--rolex-green); }
      .filter-dropdown .dropdown-menu { background-color: #111; border-color: rgba(255,255,255,0.2); padding: 0.5rem 0; }
      .filter-dropdown .dropdown-item { color: #ccc; padding: 0.75rem 1.5rem; }
      .filter-dropdown .dropdown-item:hover, .filter-dropdown .dropdown-item:focus { background-color: var(--rolex-green); color: white; }
      .filter-dropdown .dropdown-item.active { background-color: var(--rolex-green); color: white; }
      .fade-in { animation: fadeIn 0.5s ease-in-out; }
      @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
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
      <section class="video-hero-section">
        <video autoplay muted loop playsinline class="video-bg">
          <source src="assets/video/rolexbg.mp4" type="video/mp4">
        </video>
        <div class="video-overlay"></div>
        <div class="container text-center hero-content">
          <h1 class="display-1 fw-bold text-white mb-2 font-serif">The Collection</h1>
          <p class="lead text-white-50 fst-italic mb-4">Mastering the art of time.</p>
          <a href="#catalog" class="btn btn-outline-light rounded-pill px-5 py-2 text-uppercase ls-1">Explore Models</a>
        </div>
      </section>

     <div id="catalog" class="container py-5">
        <div class="d-flex justify-content-center mb-5">
          <div class="dropdown filter-dropdown">
            <button class="btn dropdown-toggle text-uppercase fw-semibold" type="button" id="filterDropdownButton" data-bs-toggle="dropdown" aria-expanded="false">All Brands</button>
            <ul class="dropdown-menu" aria-labelledby="filterDropdownButton">
              <li><a class="dropdown-item active" href="#" data-filter="all">All Brands</a></li>
              <li><a class="dropdown-item" href="#" data-filter="rolex">Rolex</a></li>
              <li><a class="dropdown-item" href="#" data-filter="patek">Patek Philippe</a></li>
              <li><a class="dropdown-item" href="#" data-filter="audemars">Audemars Piguet</a></li>
              <li><a class="dropdown-item" href="#" data-filter="cartier">Cartier</a></li>
            </ul>
          </div>
        </div>

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4" id="watch-grid">
          <div class="col watch-item" data-category="rolex">
            <div class="card watch-card h-100 rounded-4 overflow-hidden"><div class="card-body text-center p-4"><h3 class="card-title font-serif text-white">Submariner</h3><p class="card-text text-secondary small text-uppercase ls-1 mb-4">Oystersteel</p><div class="watch-card-img mb-3" style="background-image: url('assets/img/1.png');"></div><div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top border-secondary border-opacity-25"><span class="text-white fw-bold">$9,100</span><button class="btn btn-sm btn-outline-light rounded-pill" data-bs-toggle="modal" data-bs-target="#watchModal" data-watch-img="assets/img/1.png" data-watch-name="Submariner" data-watch-material="Oystersteel" data-watch-price="$9,100" data-watch-desc="The Rolex Submariner is the quintessential divers' watch, a benchmark in its genre. It features a unidirectional rotatable bezel and solid-link Oyster bracelet, engineered for reliability and comfort deep below the waves.">View Details</button></div></div></div>
          </div>
          <div class="col watch-item" data-category="rolex">
            <div class="card watch-card h-100 rounded-4 overflow-hidden"><div class="card-body text-center p-4"><h3 class="card-title font-serif text-white">GMT-Master II</h3><p class="card-text text-secondary small text-uppercase ls-1 mb-4">Oystersteel</p><div class="watch-card-img mb-3" style="background-image: url('assets/img/4.png');"></div><div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top border-secondary border-opacity-25"><span class="text-white fw-bold">$10,700</span><button class="btn btn-sm btn-outline-light rounded-pill" data-bs-toggle="modal" data-bs-target="#watchModal" data-watch-img="assets/img/4.png" data-watch-name="GMT-Master II" data-watch-material="Oystersteel" data-watch-price="$10,700" data-watch-desc="Designed for airborne adventurers, the GMT-Master II allows wearers to track multiple time zones simultaneously. Its robust functionality and instantly recognizable bezel make it a true icon of cosmopolitan life.">View Details</button></div></div></div>
          </div>
          <div class="col watch-item" data-category="rolex">
            <div class="card watch-card h-100 rounded-4 overflow-hidden"><div class="card-body text-center p-4"><h3 class="card-title font-serif text-white">Day-Date 40</h3><p class="card-text text-secondary small text-uppercase ls-1 mb-4">18 ct Gold</p><div class="watch-card-img mb-3" style="background-image: url('assets/img/5.png');"></div><div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top border-secondary border-opacity-25"><span class="text-white fw-bold">$38,500</span><button class="btn btn-sm btn-outline-light rounded-pill" data-bs-toggle="modal" data-bs-target="#watchModal" data-watch-img="assets/img/5.png" data-watch-name="Day-Date 40" data-watch-material="18 ct Gold" data-watch-price="$38,500" data-watch-desc="Known as 'the presidents' watch', the Day-Date was the first wristwatch to display the date and day of the week spelt out in full in a window on the dial. It remains the ultimate symbol of prestige and success.">View Details</button></div></div></div>
          </div>
          <div class="col watch-item" data-category="patek">
            <div class="card watch-card h-100 rounded-4 overflow-hidden"><div class="card-body text-center p-4"><h3 class="card-title font-serif text-white">Nautilus</h3><p class="card-text text-secondary small text-uppercase ls-1 mb-4">Steel</p><div class="watch-card-img mb-3" style="background-image: url('assets/img/patek/Patek-Nautilus.png');"></div><div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top border-secondary border-opacity-25"><span class="text-white fw-bold">$35,000</span><button class="btn btn-sm btn-outline-light rounded-pill" data-bs-toggle="modal" data-bs-target="#watchModal" data-watch-img="assets/img/patek/Patek-Nautilus.png" data-watch-name="Nautilus" data-watch-material="Steel" data-watch-price="$35,000" data-watch-desc="With the rounded octagonal shape of its bezel, the ingenious porthole construction of its case, and its horizontally embossed dial, the Nautilus has epitomized the elegant sports watch since 1976.">View Details</button></div></div></div>
          </div>
          <div class="col watch-item" data-category="patek">
            <div class="card watch-card h-100 rounded-4 overflow-hidden"><div class="card-body text-center p-4"><h3 class="card-title font-serif text-white">Aquanaut</h3><p class="card-text text-secondary small text-uppercase ls-1 mb-4">Rose Gold</p><div class="watch-card-img mb-3" style="background-image: url('assets/img/patek/patek-Aquanaut.png');"></div><div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top border-secondary border-opacity-25"><span class="text-white fw-bold">$42,500</span><button class="btn btn-sm btn-outline-light rounded-pill" data-bs-toggle="modal" data-bs-target="#watchModal" data-watch-img="assets/img/patek/patek-Aquanaut.png" data-watch-name="Aquanaut" data-watch-material="Rose Gold" data-watch-price="$42,500" data-watch-desc="The Aquanaut caused a sensation at its launch in 1997. It's a model of casual elegance that combines a youthful, modern style with the highest standards of watchmaking artistry.">View Details</button></div></div></div>
          </div>
          <div class="col watch-item" data-category="patek">
            <div class="card watch-card h-100 rounded-4 overflow-hidden"><div class="card-body text-center p-4"><h3 class="card-title font-serif text-white">Calatrava</h3><p class="card-text text-secondary small text-uppercase ls-1 mb-4">White Gold</p><div class="watch-card-img mb-3" style="background-image: url('assets/img/patek/patek-Calatrava.png');"></div><div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top border-secondary border-opacity-25"><span class="text-white fw-bold">$29,500</span><button class="btn btn-sm btn-outline-light rounded-pill" data-bs-toggle="modal" data-bs-target="#watchModal" data-watch-img="assets/img/patek/patek-Calatrava.png" data-watch-name="Calatrava" data-watch-material="White Gold" data-watch-price="$29,500" data-watch-desc="The Calatrava is the very essence of the round wristwatch and one of the finest symbols of the Patek Philippe style. Supremely elegant, it charms each new generation of watch lovers with its timeless, understated perfection.">View Details</button></div></div></div>
          </div>
          <div class="col watch-item" data-category="audemars">
            <div class="card watch-card h-100 rounded-4 overflow-hidden"><div class="card-body text-center p-4"><h3 class="card-title font-serif text-white">Royal Oak</h3><p class="card-text text-secondary small text-uppercase ls-1 mb-4">Stainless Steel</p><div class="watch-card-img mb-3" style="background-image: url('assets/img/AP/Ap-Royaloak.png');"></div><div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top border-secondary border-opacity-25"><span class="text-white fw-bold">$26,500</span><button class="btn btn-sm btn-outline-light rounded-pill" data-bs-toggle="modal" data-bs-target="#watchModal" data-watch-img="assets/img/AP/Ap-Royaloak.png" data-watch-name="Royal Oak" data-watch-material="Stainless Steel" data-watch-price="$26,500" data-watch-desc="The Audemars Piguet Royal Oak is a true icon of watch design. Its revolutionary octagonal bezel, secured by eight hexagonal screws, and its integrated bracelet have been breaking the rules since 1972.">View Details</button></div></div></div>
          </div>
          <div class="col watch-item" data-category="audemars">
            <div class="card watch-card h-100 rounded-4 overflow-hidden"><div class="card-body text-center p-4"><h3 class="card-title font-serif text-white">Royal Oak Offshore</h3><p class="card-text text-secondary small text-uppercase ls-1 mb-4">Black Ceramic</p><div class="watch-card-img mb-3" style="background-image: url('assets/img/AP/Ap-RoyaloakOfsshore.png');"></div><div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top border-secondary border-opacity-25"><span class="text-white fw-bold">$38,000</span><button class="btn btn-sm btn-outline-light rounded-pill" data-bs-toggle="modal" data-bs-target="#watchModal" data-watch-img="assets/img/AP/Ap-RoyaloakOfsshore.png" data-watch-name="Royal Oak Offshore" data-watch-material="Black Ceramic" data-watch-price="$38,000" data-watch-desc="The Royal Oak Offshore is the more muscular and robust evolution of its predecessor. It is an extreme sports watch that pushes the boundaries of performance and design.">View Details</button></div></div></div>
          </div>
          <div class="col watch-item" data-category="audemars">
            <div class="card watch-card h-100 rounded-4 overflow-hidden"><div class="card-body text-center p-4"><h3 class="card-title font-serif text-white">Code 11.59</h3><p class="card-text text-secondary small text-uppercase ls-1 mb-4">Pink Gold</p><div class="watch-card-img mb-3" style="background-image: url('assets/img/AP/AP-Code-11.59.png');"></div><div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top border-secondary border-opacity-25"><span class="text-white fw-bold">$32,000</span><button class="btn btn-sm btn-outline-light rounded-pill" data-bs-toggle="modal" data-bs-target="#watchModal" data-watch-img="assets/img/AP/AP-Code-11.59.png" data-watch-name="Code 11.59" data-watch-material="Pink Gold" data-watch-price="$32,000" data-watch-desc="Code 11.59 by Audemars Piguet writes a new page in the manufacturer's history. Its unconventional design features an octagonal middlecase embedded within a round case, creating a modern and timeless aesthetic.">View Details</button></div></div></div>
          </div>
          <div class="col watch-item" data-category="cartier">
            <div class="card watch-card h-100 rounded-4 overflow-hidden"><div class="card-body text-center p-4"><h3 class="card-title font-serif text-white">Santos-Dumont</h3><p class="card-text text-secondary small text-uppercase ls-1 mb-4">Skeleton Hand Wind</p><div class="watch-card-img mb-3" style="background-image: url('assets/img/Cartier/Cartier-Skeleton_Hand_WInd.png');"></div><div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top border-secondary border-opacity-25"><span class="text-white fw-bold">$31,500</span><button class="btn btn-sm btn-outline-light rounded-pill" data-bs-toggle="modal" data-bs-target="#watchModal" data-watch-img="assets/img/Cartier/Cartier-Skeleton_Hand_WInd.png" data-watch-name="Santos-Dumont Skeleton" data-watch-material="Micro-Rotor" data-watch-price="$31,500" data-watch-desc="An icon of design, the Santos-Dumont watch is a tribute to the pioneering aviator. This skeletonized version showcases Cartier's mastery of both form and function, revealing the intricate mechanics within.">View Details</button></div></div></div>
          </div>
          <div class="col watch-item" data-category="cartier">
            <div class="card watch-card h-100 rounded-4 overflow-hidden"><div class="card-body text-center p-4"><h3 class="card-title font-serif text-white">Santos de Cartier</h3><p class="card-text text-secondary small text-uppercase ls-1 mb-4">Steel</p><div class="watch-card-img mb-3" style="background-image: url('assets/img/Cartier/Cartier-Santos-De-Cartier-Watch.png');"></div><div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top border-secondary border-opacity-25"><span class="text-white fw-bold">$7,750</span><button class="btn btn-sm btn-outline-light rounded-pill" data-bs-toggle="modal" data-bs-target="#watchModal" data-watch-img="assets/img/Cartier/Cartier-Santos-De-Cartier-Watch.png" data-watch-name="Santos de Cartier" data-watch-material="Steel" data-watch-price="$7,750" data-watch-desc="The modern interpretation of a classic. The Santos de Cartier watch features the iconic square silhouette and exposed screws, now with an innovative QuickSwitch interchangeable strap system for ultimate versatility.">View Details</button></div></div></div>
          </div>
        </div> 
      </div>
    </main>

    <div class="modal fade" id="watchModal" tabindex="-1">
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-dark text-white">
          <div class="modal-header border-secondary">
            <h5 class="modal-title font-serif fs-3" id="modalWatchName">Watch Name</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <div class="row g-4">
              <div class="col-md-6 text-center">
                <img src="" id="modalWatchImage" class="img-fluid" style="max-height: 400px; filter: drop-shadow(0 10px 15px rgba(0,0,0,0.4));" alt="Watch Image">
              </div>
              <div class="col-md-6 d-flex flex-column justify-content-center">
                <p class="text-secondary text-uppercase ls-1 small" id="modalWatchMaterial">Material</p>
                <p class="lead" id="modalWatchDescription">Watch description will appear here.</p>
                <div class="mt-3"><span class="fs-4 fw-bold" id="modalWatchPrice">$0.00</span></div>
              </div>
            </div>
          </div>
          <div class="modal-footer border-secondary justify-content-between">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
            <a href="login.php" class="btn btn-primary">Buy Now</a>
          </div>
        </div>
      </div>
    </div>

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
    
    <script>
      document.addEventListener('DOMContentLoaded', function() {
        const filterItems = document.querySelectorAll('.dropdown-item');
        const watchItems = document.querySelectorAll('.watch-item');
        const dropdownButton = document.getElementById('filterDropdownButton');
        filterItems.forEach(item => {
          item.addEventListener('click', function(event) {
            event.preventDefault();
            filterItems.forEach(i => i.classList.remove('active'));
            this.classList.add('active');
            const filterValue = this.getAttribute('data-filter');
            dropdownButton.textContent = this.textContent;
            watchItems.forEach(watch => {
              watch.style.display = 'none';
              watch.classList.remove('fade-in');
              if (filterValue === 'all' || watch.getAttribute('data-category') === filterValue) {
                watch.style.display = 'block';
                void watch.offsetWidth; 
                watch.classList.add('fade-in');
              }
            });
          });
        });
      });
    </script>
    <script>
      const watchModal = document.getElementById('watchModal');
      watchModal.addEventListener('show.bs.modal', event => {
        const button = event.relatedTarget;
        const name = button.getAttribute('data-watch-name');
        const material = button.getAttribute('data-watch-material');
        const price = button.getAttribute('data-watch-price');
        const imgSrc = button.getAttribute('data-watch-img');
        const description = button.getAttribute('data-watch-desc');
        const modalName = watchModal.querySelector('#modalWatchName');
        const modalMaterial = watchModal.querySelector('#modalWatchMaterial');
        const modalPrice = watchModal.querySelector('#modalWatchPrice');
        const modalImage = watchModal.querySelector('#modalWatchImage');
        const modalDescription = watchModal.querySelector('#modalWatchDescription');
        modalName.textContent = name;
        modalMaterial.textContent = material;
        modalPrice.textContent = price;
        modalImage.src = imgSrc;
        modalDescription.textContent = description;
      });
    </script>
  </body>
</html>