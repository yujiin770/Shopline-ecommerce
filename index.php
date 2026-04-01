<?php
session_start();
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Shopline | Innovation at your Fingertips</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
    :root { 
        --sl-primary: #1e7fe7ff;    
        --sl-secondary: #1D1D1F;  
        --sl-accent: #5AC8FA;     
        --sl-bg: #FFFFFF;         
        --sl-surface: #F5F5F7;    
    }

    html { scroll-behavior: smooth; }
    body { 
        font-family: 'Inter', sans-serif; 
        background-color: var(--sl-bg); 
        color: var(--sl-secondary);
        -webkit-font-smoothing: antialiased;
    }

    /* PREMIUM NAVBAR */
    .navbar {
        background-color: rgba(245, 245, 247, 0.8) !important;
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border-bottom: 1px solid rgba(0,0,0,0.1);
        padding: 0.8rem 0;
        z-index: 1050;
    }
    .navbar-brand img { 
        height: 50px; 
        width: auto; 
    }
    .nav-link {
        color: var(--sl-secondary) !important;
        font-size: 0.9rem;
        font-weight: 500;
        margin: 0 15px;
    }

    /* RESPONSIVE CAROUSEL */
    #heroCarousel { width: 100%; }
    .carousel-inner, .carousel-item, .carousel-item img { 
        height: 100vh; 
        width: 100%; 
        object-fit: cover; 
        object-position: center;
    }

    @media (max-width: 768px) {
        .carousel-inner, .carousel-item, .carousel-item img { 
            height: 70vh !important;
        }
        .hero-title {
            font-size: 2.5rem !important;
            letter-spacing: -1px !important;
        }
        .navbar-brand img { height: 40px; }
    }

    .carousel-caption-custom {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        text-align: center;
        width: 90%;
        z-index: 10;
        color: #fff;
    }
    .hero-title {
        font-size: 4.5rem;
        font-weight: 700;
        letter-spacing: -2px;
        margin-bottom: 0.5rem;
        opacity: 0.98; 
        text-shadow: 0 4px 20px rgba(0,0,0,0.4);
    }
    .hero-subtitle {
        font-size: 1.25rem;
        font-weight: 400;
        max-width: 750px;
        margin: 0 auto 2rem auto;
        opacity: 0.85;
        text-shadow: 0 2px 10px rgba(0,0,0,0.3);
    }

    .hero-overlay {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(0,0,0,0.2);
    }

    .btn-shop {
        background-color: #fff;
        color: #000;
        border-radius: 8px;
        padding: 14px 35px;
        font-weight: 600;
        text-decoration: none;
        margin-right: 12px;
        transition: 0.3s;
    }
    .btn-learn {
        background-color: rgba(255,255,255,0.15);
        backdrop-filter: blur(10px);
        color: #fff;
        border: 1.5px solid rgba(255,255,255,0.5);
        border-radius: 8px;
        padding: 14px 35px;
        font-weight: 600;
        text-decoration: none;
        transition: 0.3s;
    }

    /* SECTIONS */
    section { padding: 100px 0; }
    .section-surface { background-color: var(--sl-surface); }
    .section-title { font-size: 3rem; font-weight: 700; text-align: center; margin-bottom: 60px; }

    /* EQUAL HEIGHT PRODUCT CARDS */
    .product-card {
        background: #fff;
        border-radius: 24px;
        padding: 40px;
        border: none;
        transition: 0.4s ease;
        display: flex;
        flex-direction: column;
        height: 100%;
    }
    .product-card p { flex-grow: 1; }
    .product-card img {
        height: 200px;
        width: auto;
        object-fit: contain;
        margin-bottom: 1.5rem;
    }
    .product-card:hover { transform: translateY(-8px); box-shadow: 0 20px 40px rgba(0,0,0,0.06); }

    /* CONTACT ICONS */
    .contact-info-icon {
        width: 45px;
        height: 45px;
        background-color: var(--sl-primary);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        margin-right: 15px;
    }

    .carousel-indicators [data-bs-target] {
        width: 8px; height: 8px; border-radius: 50%; opacity: 0.5;
    }
    .carousel-indicators .active { opacity: 1; }

      .hover-link:hover {
        color: var(--sl-primary) !important;
        text-decoration: underline !important;
    }
    .social-icons a:hover {
        color: var(--sl-primary) !important;
    }
    </style>
  </head>
  <body>

   <nav class="navbar navbar-expand-md fixed-top">
      <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="#home">
          <img src="assets/img/Applelogo.png" alt="Shopline Logo"> 
          <span class="ms-2 fw-bold text-uppercase">Shopline</span>
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
          <ul class="navbar-nav mx-auto">
            <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="#products">Products</a></li>
            <li class="nav-item"><a class="nav-link" href="#about">About Us</a></li>
            <li class="nav-item"><a class="nav-link" href="#contact">Contact us</a></li>
          </ul>
          
          <div class="ms-auto">
             <a class="btn btn-dark px-4 py-2" href="login.php" style="border-radius:8px; font-weight: 500;">Login</a>
          </div>
        </div>
      </div>
    </nav>

    <main>
      <!-- HERO CAROUSEL -->
      <section id="home" class="p-0">
          <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
              <div class="carousel-indicators">
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="3"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="4"></button>
              </div>
              
              <div class="carousel-inner">
                  <div class="carousel-item active">
                      <div class="hero-overlay"></div>
                      <img src="assets/img/AppleBG/AppleBG1.png" alt="iPhone 17 Pro">
                      <div class="carousel-caption-custom">
                          <h1 class="hero-title">iPhone 17 Pro</h1>
                          <p class="hero-subtitle">The first 48MP triple-lens system with 8x optical zoom. Driven by the A19 Pro chip for unprecedented intelligence.</p>
                          <div class="d-flex justify-content-center">
                              <a href="#products" class="btn-shop">Shop</a>
                              <a href="#about" class="btn-learn">Learn More</a>
                          </div>
                      </div>
                  </div>

                  <div class="carousel-item">
                      <div class="hero-overlay"></div>
                      <img src="assets/img/AppleBG/AppleBG2.webp" alt="Apple Watch Ultra 3">
                      <div class="carousel-caption-custom">
                          <h1 class="hero-title">Watch Ultra 3</h1>
                          <p class="hero-subtitle">Adventure redefined with 5G connectivity and 72-hour battery life. Featuring groundbreaking hypertension detection.</p>
                          <div class="d-flex justify-content-center">
                              <a href="#products" class="btn-shop">Explore</a>
                              <a href="#contact" class="btn-learn">Contact</a>
                          </div>
                      </div>
                  </div>

                  <div class="carousel-item">
                      <div class="hero-overlay"></div>
                      <img src="assets/img/AppleBG/AppleBG3.webp" alt="MacBook Pro M5">
                      <div class="carousel-caption-custom">
                          <h1 class="hero-title">MacBook Pro</h1>
                          <p class="hero-subtitle">The M5 chip delivers 3.5x faster AI processing. Available now with a stunning nano-texture Liquid Retina XDR display.</p>
                          <div class="d-flex justify-content-center">
                              <a href="#products" class="btn-shop">Buy Now</a>
                              <a href="#about" class="btn-learn">Tech Specs</a>
                          </div>
                      </div>
                  </div>

                  <div class="carousel-item">
                      <div class="hero-overlay"></div>
                      <img src="assets/img/AppleBG/AppleBG4.png" alt="iPad Pro M5">
                      <div class="carousel-caption-custom">
                          <h1 class="hero-title">iPad Pro</h1>
                          <p class="hero-subtitle">Thinner than ever, more powerful than imaginable. Experience 4x the GPU compute power for high-end creative work.</p>
                          <div class="d-flex justify-content-center">
                              <a href="#products" class="btn-shop">Shop</a>
                              <a href="#about" class="btn-learn">Learn</a>
                          </div>
                      </div>
                  </div>

                  <div class="carousel-item">
                      <div class="hero-overlay"></div>
                      <img src="assets/img/AppleBG/AppleBG5.jpg" alt="iPhone Air">
                      <div class="carousel-caption-custom">
                          <h1 class="hero-title">iPhone Air</h1>
                          <p class="hero-subtitle">Apple's thinnest design ever at just 0.22 inches. Light as a feather, powered by the core of innovation.</p>
                          <div class="d-flex justify-content-center">
                              <a href="#products" class="btn-shop">Discover</a>
                              <a href="#about" class="btn-learn">Watch Film</a>
                          </div>
                      </div>
                  </div>
              </div>
          </div>
      </section>

      <!-- PRODUCTS SECTION -->
      <section id="products" class="section-surface">
          <div class="container">
              <h2 class="section-title">2025 Lineup</h2>
              <div class="row g-4">
                  <!-- Product 1 -->
                  <div class="col-md-4">
                      <div class="product-card text-center h-100">
                          <img src="assets/img/AppleProducts/AirpodsMax2.png" alt="AirPods Max 2">
                          <h3 class="fw-bold mb-2">AirPods Max 2</h3>
                          <p class="text-secondary small mb-3">Lossless audio via USB-C and studio-quality recording for pros.</p>
                          <h4 class="fw-bold mb-4" style="color: var(--sl-primary);">$549.00</h4>
                          <div class="d-grid">
                              <button class="btn btn-outline-dark rounded-pill fw-bold" data-bs-toggle="modal" data-bs-target="#modalAirPods">View Details</button>
                          </div>
                      </div>
                  </div>

                  <!-- Product 2 -->
                  <div class="col-md-4">
                      <div class="product-card text-center h-100">
                          <img src="assets/img/AppleProducts/Vision2.png" alt="Vision Pro 2">
                          <h3 class="fw-bold mb-2">Vision Pro 2</h3>
                          <p class="text-secondary small mb-3">The future of spatial computing, now lighter and with the M5 chip.</p>
                          <h4 class="fw-bold mb-4" style="color: var(--sl-primary);">$3,499.00</h4>
                          <div class="d-grid">
                              <button class="btn btn-outline-dark rounded-pill fw-bold" data-bs-toggle="modal" data-bs-target="#modalVision">View Details</button>
                          </div>
                      </div>
                  </div>

                  <!-- Product 3 -->
                  <div class="col-md-4">
                      <div class="product-card text-center h-100">
                          <img src="assets/img/AppleProducts/AppleTV4k.png" alt="Apple TV 4K">
                          <h3 class="fw-bold mb-2">Apple TV 4K</h3>
                          <p class="text-secondary small mb-3">Console-quality gaming in your living room with the A17 Pro chip.</p>
                          <h4 class="fw-bold mb-4" style="color: var(--sl-primary);">$129.00</h4>
                          <div class="d-grid">
                              <button class="btn btn-outline-dark rounded-pill fw-bold" data-bs-toggle="modal" data-bs-target="#modalTV">View Details</button>
                          </div>
                      </div>
                  </div>

                  <!-- Product 4 -->
                  <div class="col-md-4">
                      <div class="product-card text-center h-100">
                          <img src="assets/img/AppleProducts/MacBookAirM3.png" alt="MacBook Air">
                          <h3 class="fw-bold mb-2">MacBook Air M3</h3>
                          <p class="text-secondary small mb-3">Strikingly thin and fast. Built for Apple Intelligence.</p>
                          <h4 class="fw-bold mb-4" style="color: var(--sl-primary);">$999.00</h4>
                          <div class="d-grid">
                              <button class="btn btn-outline-dark rounded-pill fw-bold" data-bs-toggle="modal" data-bs-target="#modalMacBook">View Details</button>
                          </div>
                      </div>
                  </div>

                  <!-- Product 5 -->
                  <div class="col-md-4">
                      <div class="product-card text-center h-100">
                          <img src="assets/img/AppleProducts/Ipadpro.png" alt="iPad Pro">
                          <h3 class="fw-bold mb-2">iPad Pro</h3>
                          <p class="text-secondary small mb-3">Thinpossible. Featuring the world’s most advanced display.</p>
                          <h4 class="fw-bold mb-4" style="color: var(--sl-primary);">$899.00</h4>
                          <div class="d-grid">
                              <button class="btn btn-outline-dark rounded-pill fw-bold" data-bs-toggle="modal" data-bs-target="#modaliPad">View Details</button>
                          </div>
                      </div>
                  </div>

                  <!-- Product 6 -->
                  <div class="col-md-4">
                      <div class="product-card text-center h-100">
                          <img src="assets/img/AppleProducts/WatchSeries10.png" alt="Watch Series 10">
                          <h3 class="fw-bold mb-2">Watch Series 10</h3>
                          <p class="text-secondary small mb-3">Thinner. Faster. The ultimate partner for a healthy life.</p>
                          <h4 class="fw-bold mb-4" style="color: var(--sl-primary);">$399.00</h4>
                          <div class="d-grid">
                              <button class="btn btn-outline-dark rounded-pill fw-bold" data-bs-toggle="modal" data-bs-target="#modalWatch">View Details</button>
                          </div>
                      </div>
                  </div>
              </div>
          </div>
      </section>

      <!-- NEW ABOUT US SECTION -->
      <section id="about">
          <div class="container">
              <div class="row align-items-center">
                  <div class="col-md-5 text-center mb-5 mb-md-0">
                      <!-- YOUR LOGO -->
                      <img src="assets/img/Applelogo.png" alt="Shopline Retail" class="img-fluid" style="max-height: 650px; filter: drop-shadow(0 10px 20px rgba(0,0,0,0.05));">
                  </div>
                  <div class="col-md-7 ps-md-5">
                      <h2 class="fw-bold mb-4 display-5">About Shopline</h2>
                      <p class="lead mb-4">We are more than just a store; we are your premier technology partner. Shopline is a leading retailer dedicated to providing the complete Apple ecosystem to innovators and creators.</p>
                      <p class="text-secondary">Founded with a vision to make advanced technology accessible, we pride ourselves on exceptional customer service and deep product expertise. Whether you are looking for your first iPhone or building a professional studio with Mac, we provide the curated experience you deserve.</p>
                      <div class="mt-4">
                          <a href="#products" class="btn btn-primary px-4 py-2 fw-bold" style="background: var(--sl-primary); border: none; border-radius: 8px;">Explore Our Inventory</a>
                      </div>
                  </div>
              </div>
          </div>
      </section>

      <!-- MODIFIED CONTACT SECTION -->
      <section id="contact" class="section-surface">
          <div class="container">
              <h2 class="section-title">Get in Touch</h2>
              <div class="row justify-content-center">
                  <div class="col-lg-10">
                      <div class="bg-white rounded-5 shadow-sm p-4 p-md-5 overflow-hidden">
                          <div class="row g-5">
                              <!-- CONTACT INFO -->
                              <div class="col-md-5">
                                  <h3 class="fw-bold mb-4">Store Information</h3>
                                  <p class="text-secondary mb-5">Have a question? Our team of specialists is ready to assist you with any inquiry.</p>
                                  
                                  <div class="d-flex align-items-center mb-4">
                                      <div class="contact-info-icon"><i class="bi bi-geo-alt"></i></div>
                                      <div><h6 class="mb-0 fw-bold">Visit Us</h6><small class="text-secondary">123 Innovation Plaza, Tech City</small></div>
                                  </div>
                                  <div class="d-flex align-items-center mb-4">
                                      <div class="contact-info-icon"><i class="bi bi-envelope"></i></div>
                                      <div><h6 class="mb-0 fw-bold">Email</h6><small class="text-secondary">support@shopline.com</small></div>
                                  </div>
                                  <div class="d-flex align-items-center">
                                      <div class="contact-info-icon"><i class="bi bi-telephone"></i></div>
                                      <div><h6 class="mb-0 fw-bold">Phone</h6><small class="text-secondary">+1 (800) SHOPLINE</small></div>
                                  </div>
                              </div>

                              <!-- CONTACT FORM -->
                              <div class="col-md-7">
                                  <form>
                                      <div class="mb-4">
                                          <label class="form-label small fw-bold text-secondary">Full Name</label>
                                          <input type="text" class="form-control border-0 py-3 px-4 shadow-none" style="background: var(--sl-surface); border-radius: 12px;" placeholder="Enter your name">
                                      </div>
                                      <div class="mb-4">
                                          <label class="form-label small fw-bold text-secondary">Email Address</label>
                                          <input type="email" class="form-control border-0 py-3 px-4 shadow-none" style="background: var(--sl-surface); border-radius: 12px;" placeholder="name@example.com">
                                      </div>
                                      <div class="mb-4">
                                          <label class="form-label small fw-bold text-secondary">Message</label>
                                          <textarea class="form-control border-0 py-3 px-4 shadow-none" rows="4" style="background: var(--sl-surface); border-radius: 12px;" placeholder="How can we help you?"></textarea>
                                      </div>
                                      <button type="submit" class="btn btn-primary w-100 py-3 fw-bold border-0 shadow-sm" style="background: var(--sl-primary); border-radius: 12px;">Send Message</button>
                                  </form>
                              </div>
                          </div>
                      </div>
                  </div>
              </div>
          </div>
      </section>
    </main>

    <!-- MODALS -->
    <!-- Modal 1: AirPods Max 2 -->
    <div class="modal fade" id="modalAirPods" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 p-4 shadow-lg">
                <div class="modal-header border-0 pb-0">
                    <h3 class="fw-bold">AirPods Max 2</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <img src="assets/img/AppleProducts/AirpodsMax2.png" class="img-fluid mb-4" style="max-height: 250px;">
                    <p class="text-secondary">AirPods Max 2 combine high-fidelity audio with industry-leading Active Noise Cancellation to deliver an unparalleled listening experience. Every part of their custom-built driver works to produce sound with ultra-low distortion across the audible range.</p>
                    <h2 class="fw-bold mt-4" style="color: var(--sl-primary);">$549.00</h2>
                </div>
                <div class="modal-footer border-0 justify-content-center">
                    <button type="button" class="btn btn-primary px-5 py-3 fw-bold rounded-pill border-0" style="background: var(--sl-primary);">Add to Cart</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal 2: Vision Pro 2 -->
    <div class="modal fade" id="modalVision" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 p-4 shadow-lg">
                <div class="modal-header border-0 pb-0">
                    <h3 class="fw-bold">Vision Pro 2</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <img src="assets/img/AppleProducts/Vision2.png" class="img-fluid mb-4" style="max-height: 250px;">
                    <p class="text-secondary">Vision Pro 2 seamlessly blends digital content with your physical space. Featuring an upgraded M5 chip, ultra-high-resolution displays, and an even lighter ergonomic design for all-day comfort.</p>
                    <h2 class="fw-bold mt-4" style="color: var(--sl-primary);">$3,499.00</h2>
                </div>
                <div class="modal-footer border-0 justify-content-center">
                    <button type="button" class="btn btn-primary px-5 py-3 fw-bold rounded-pill border-0" style="background: var(--sl-primary);">Add to Cart</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal 3: Apple TV 4K -->
    <div class="modal fade" id="modalTV" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 p-4 shadow-lg">
                <div class="modal-header border-0 pb-0">
                    <h3 class="fw-bold">Apple TV 4K</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <img src="assets/img/AppleProducts/AppleTV4k.png" class="img-fluid mb-4" style="max-height: 250px;">
                    <p class="text-secondary">Apple TV 4K brings the best of TV together with your favorite Apple devices and services. With the A17 Pro chip, it powers an incredible 4K HDR experience and brings next-gen gaming to your home.</p>
                    <h2 class="fw-bold mt-4" style="color: var(--sl-primary);">$129.00</h2>
                </div>
                <div class="modal-footer border-0 justify-content-center">
                    <button type="button" class="btn btn-primary px-5 py-3 fw-bold rounded-pill border-0" style="background: var(--sl-primary);">Add to Cart</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal 4: MacBook Air -->
    <div class="modal fade" id="modalMacBook" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 p-4 shadow-lg">
                <div class="modal-header border-0 pb-0">
                    <h3 class="fw-bold">MacBook Air M3</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <img src="assets/img/AppleProducts/MacBookAirM3.png" class="img-fluid mb-4" style="max-height: 250px;">
                    <p class="text-secondary">The world’s most popular laptop is better than ever. With the M3 chip, MacBook Air is up to 60 percent faster than the model with M1. It’s built for Apple Intelligence, so you can work, play, and create like never before.</p>
                    <h2 class="fw-bold mt-4" style="color: var(--sl-primary);">$999.00</h2>
                </div>
                <div class="modal-footer border-0 justify-content-center">
                    <button type="button" class="btn btn-primary px-5 py-3 fw-bold rounded-pill border-0" style="background: var(--sl-primary);">Add to Cart</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal 5: iPad Pro -->
    <div class="modal fade" id="modaliPad" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 p-4 shadow-lg">
                <div class="modal-header border-0 pb-0">
                    <h3 class="fw-bold">iPad Pro</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <img src="assets/img/AppleProducts/Ipadpro.png" class="img-fluid mb-4" style="max-height: 250px;">
                    <p class="text-secondary">The new iPad Pro is strikingly thin, featuring outrageous performance with the Apple M4 chip, a breakthrough Ultra Retina XDR display, and superfast Wi-Fi 6E. It's the ultimate iPad experience.</p>
                    <h2 class="fw-bold mt-4" style="color: var(--sl-primary);">$899.00</h2>
                </div>
                <div class="modal-footer border-0 justify-content-center">
                    <button type="button" class="btn btn-primary px-5 py-3 fw-bold rounded-pill border-0" style="background: var(--sl-primary);">Add to Cart</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal 6: Apple Watch Series 10 -->
    <div class="modal fade" id="modalWatch" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 p-4 shadow-lg">
                <div class="modal-header border-0 pb-0">
                    <h3 class="fw-bold">Watch Series 10</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <img src="assets/img/AppleProducts/WatchSeries10.png" class="img-fluid mb-4" style="max-height: 250px;">
                    <p class="text-secondary">Apple Watch Series 10 features a larger, more advanced display, faster charging, and water temperature and depth sensing. It provides deeper insights into your health and fitness than ever before.</p>
                    <h2 class="fw-bold mt-4" style="color: var(--sl-primary);">$399.00</h2>
                </div>
                <div class="modal-footer border-0 justify-content-center">
                    <button type="button" class="btn btn-primary px-5 py-3 fw-bold rounded-pill border-0" style="background: var(--sl-primary);">Add to Cart</button>
                </div>
            </div>
        </div>
    </div>

    <!-- FOOTER SECTION -->
<footer class="pt-5 pb-4 border-top" style="background-color: var(--sl-surface);">
    <div class="container mt-4">
        <div class="row g-4 justify-content-between">
            
            <!-- Column 1: Brand & Description -->
            <div class="col-6 col-md-3">
                <div class="footer-logo mb-3">
                    <img src="assets/img/Applelogo.png" alt="Shopline Logo" style="height: 35px; width: auto;">
                    <span class="ms-2 fw-bold text-uppercase" style="font-size: 1.1rem; letter-spacing: -0.5px;">Shopline</span>
                </div>
                <p class="text-secondary small" style="line-height: 1.6;">
                    Your premier destination for the complete Apple ecosystem. As an authorized retailer, we deliver innovation, performance, and expert service to our community.
                </p>
            </div>

            <!-- Column 2: Shop -->
            <div class="col-6 col-md-2">
                <h6 class="fw-bold mb-3 small text-uppercase">Shop</h6>
                <ul class="list-unstyled small">
                    <li class="mb-2"><a href="#products" class="text-secondary text-decoration-none hover-link">iPhone</a></li>
                    <li class="mb-2"><a href="#products" class="text-secondary text-decoration-none hover-link">Mac</a></li>
                    <li class="mb-2"><a href="#products" class="text-secondary text-decoration-none hover-link">iPad</a></li>
                    <li class="mb-2"><a href="#products" class="text-secondary text-decoration-none hover-link">Apple Watch</a></li>
                </ul>
            </div>

            <!-- Column 3: Company -->
            <div class="col-6 col-md-2">
                <h6 class="fw-bold mb-3 small text-uppercase">Company</h6>
                <ul class="list-unstyled small">
                    <li class="mb-2"><a href="#about" class="text-secondary text-decoration-none hover-link">About Us</a></li>
                    <li class="mb-2"><a href="#" class="text-secondary text-decoration-none hover-link">Our Retailers</a></li>
                    <li class="mb-2"><a href="#" class="text-secondary text-decoration-none hover-link">Careers</a></li>
                    <li class="mb-2"><a href="#" class="text-secondary text-decoration-none hover-link">Newsroom</a></li>
                </ul>
            </div>

            <!-- Column 4: Support -->
            <div class="col-6 col-md-2">
                <h6 class="fw-bold mb-3 small text-uppercase">Support</h6>
                <ul class="list-unstyled small">
                    <li class="mb-2"><a href="#contact" class="text-secondary text-decoration-none hover-link">Contact Us</a></li>
                    <li class="mb-2"><a href="#" class="text-secondary text-decoration-none hover-link">Order Status</a></li>
                    <li class="mb-2"><a href="#" class="text-secondary text-decoration-none hover-link">Warranty</a></li>
                    <li class="mb-2"><a href="#" class="text-secondary text-decoration-none hover-link">Safety</a></li>
                </ul>
            </div>
        </div>

        <!-- Bottom Bar: Copyright & Socials -->
        <div class="row pt-4 mt-5 border-top align-items-center">
            <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                <p class="text-secondary extra-small m-0" style="font-size: 0.75rem;">
                    Copyright © 2025 Shopline Inc. All rights reserved. 
                    <span class="mx-2">|</span> 
                    <a href="#" class="text-secondary text-decoration-none me-2">Privacy Policy</a>
                    <a href="#" class="text-secondary text-decoration-none me-2">Terms of Use</a>
                </p>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <div class="social-icons">
                    <a href="#" class="text-secondary me-3"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="text-secondary me-3"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="text-secondary me-3"><i class="bi bi-twitter-x"></i></a>
                    <a href="#" class="text-secondary"><i class="bi bi-youtube"></i></a>
                </div>
            </div>
        </div>
    </div>
</footer>


    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Using Bootstrap Icons for Contact section -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
  </body>
</html>