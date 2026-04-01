<?php
session_start();
require_once __DIR__ . '/includes/functions.php';

// Redirect if already logged in
if (is_logged_in()) {
    if (is_admin()) { header('Location: /Shopline/admin/dashboard.php'); exit(); }
    elseif (is_customer()) { header('Location: /Shopline/customer/shop.php'); exit(); }
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0"/> 
    <title>Sign In | Shopline Retail</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <style>
      :root {
        --sl-primary: #007AFF; --sl-secondary: #1D1D1F; --sl-bg: #FFFFFF; --sl-surface: #F5F5F7;
        --logo-height: 70px; 
      }
      body, html { height: 100%; margin: 0; font-family: 'Inter', sans-serif; background-color: var(--sl-bg); overflow-x: hidden; }
      .auth-wrapper { display: flex; min-height: 100vh; width: 100%; }
      
      /* Image side */
      .auth-side-image {
        flex: 1.3; background: linear-gradient(rgba(0,0,0,0.1), rgba(0,0,0,0.3)), url('/Shopline/assets/img/AppleBG/LoginBG.webp'); 
        background-size: cover; background-position: center; display: flex; flex-direction: column; justify-content: flex-end; padding: 60px;
      }
      .branding-box { background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.2); border-radius: 30px; padding: 40px; color: white; max-width: 500px; }

      /* Form side */
      .auth-side-form { flex: 1; display: flex; flex-direction: column; justify-content: center; align-items: center; padding: 40px; background: #fff; z-index: 10; }
      .login-inner { width: 100%; max-width: 400px; }
      .login-logo { height: var(--logo-height); width: auto; margin-bottom: 10px; }
      
      .form-label { font-weight: 600; font-size: 0.85rem; color: #6e6e73; margin-bottom: 8px; }
      .form-control, .form-select { border: 1.5px solid #d2d2d7; border-radius: 12px; padding: 14px 18px; font-size: 1rem; transition: all 0.2s; }
      .form-control:focus { border-color: var(--sl-primary); box-shadow: 0 0 0 4px rgba(0, 122, 255, 0.1); outline: none; }

      .btn-primary-shop { background-color: var(--sl-primary); color: #fff !important; border: none; border-radius: 12px; padding: 16px; font-weight: 700; width: 100%; transition: 0.3s; margin-top: 10px; }
      .btn-primary-shop:hover { background-color: #0062cc; transform: translateY(-1px); }

      .text-link { color: var(--sl-primary); text-decoration: none; font-weight: 600; }
      .text-link:hover { text-decoration: underline; }

      @media (max-width: 1024px) { .auth-side-image { flex: 1; } .auth-side-form { flex: 1.2; } }
      @media (max-width: 768px) { .auth-side-image { display: none; } .auth-side-form { width: 100%; } }
    </style>
  </head>
  <body>

    <div class="auth-wrapper">
      <div class="auth-side-image">
          <div class="branding-box">
              <h2 class="fw-bold mb-3">Innovation starts here.</h2>
              <p class="mb-0 opacity-75">Sign in to Shopline to discover the latest Apple products and manage your premium collection.</p>
          </div>
      </div>

      <div class="auth-side-form">
        <div class="login-inner text-center">
            <div class="auth-header">
              <img src="/Shopline/assets/img/Applelogo.png" alt="Shopline" class="login-logo">
              <h2 class="text-uppercase mb-4 fw-bold">Shopline</h2>
            </div>

            <!-- LOGIN -->
            <div id="loginForm" class="text-start">
              <h4 class="fw-bold mb-1">Sign in</h4>
              <p class="text-secondary small mb-4">Please enter your credentials to continue.</p>
              <form action="public/login_handler.php" method="post">
                <div class="mb-3"><label class="form-label">Email address</label><input type="email" class="form-control" name="email" required></div>
                <div class="mb-2"><label class="form-label">Password</label><input type="password" class="form-control" name="password" required></div>
                <div class="text-end mb-4"><a href="forgot_password.php" class="text-link small">Forgot Password?</a></div>
                <button class="btn btn-primary-shop" type="submit">Sign In</button>
              </form>
              <div class="mt-4 text-center"><p class="text-secondary small">Don't have an account? <a href="#" id="showRegister" class="text-link">Create one for free</a></p></div>
            </div>

            <!-- REGISTER -->
            <div id="registerForm" style="display: none;" class="text-start">
              <h4 class="fw-bold mb-1">Join Shopline</h4>
              <p class="text-secondary small mb-4">Create your retail account today.</p>
              <form action="public/register_handler.php" method="post">
                <div class="mb-3"><label class="form-label">Full Name</label><input type="text" class="form-control" name="fullName" required></div>
                <div class="mb-3"><label class="form-label">Email Address</label><input type="email" class="form-control" name="email" required></div>
                <div class="row g-2 mb-3">
                  <div class="col-6"><label class="form-label">Password</label><input type="password" class="form-control" name="password" required></div>
                  <div class="col-6"><label class="form-label">Confirm</label><input type="password" class="form-control" name="confirmPassword" required></div>
                </div>
                <div class="mb-3">
                  <label class="form-label">Security Question</label>
                  <select class="form-select" name="security_question" required>
                    <option value="" disabled selected>Select...</option>
                    <option value="What was your first pet's name?">First pet's name?</option>
                    <option value="What city were you born in?">Birth city?</option>
                  </select>
                </div>
                <div class="mb-4"><label class="form-label">Your Answer</label><input type="text" class="form-control" name="security_answer" required></div>
                <button class="btn btn-primary-shop" type="submit">Register Account</button>
              </form>
              <div class="mt-4 text-center"><p class="text-secondary small">Already a member? <a href="#" id="showLogin" class="text-link">Sign in here</a></p></div>
            </div>

            <div class="mt-5 pt-3 text-center"><p class="extra-small text-muted" style="font-size: 0.7rem;">© 2025 Shopline Inc. All rights reserved.</p></div>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
      const logF = document.getElementById('loginForm'), regF = document.getElementById('registerForm');
      document.getElementById('showRegister').onclick = (e) => { e.preventDefault(); logF.style.display='none'; regF.style.display='block'; };
      document.getElementById('showLogin').onclick = (e) => { e.preventDefault(); regF.style.display='none'; logF.style.display='block'; };

      <?php
        if (isset($_SESSION['errors'])) {
            echo "Swal.fire({ icon: 'error', title: 'Oops...', html: " . json_encode(implode('<br>', $_SESSION['errors'])) . " });";
            echo "logF.style.display='none'; regF.style.display='block';";
            unset($_SESSION['errors']);
        }
        elseif (isset($_GET['status']) && $_GET['status'] == 'reg_success') {
            echo "Swal.fire({ icon: 'success', title: 'Welcome!', text: 'Account created. You can now login.' });";
        }
        elseif (isset($_GET['error'])) {
            $t = 'Error'; $m = 'Try again.';
            if($_GET['error'] == 'invalid') $m = 'Incorrect email or password.';
            if($_GET['error'] == 'locked') { $t = 'Account Locked'; $m = 'Too many failed attempts. Please wait 2 minutes.'; }
            echo "Swal.fire({ icon: 'error', title: '$t', text: '$m', confirmButtonColor: '#007AFF' });";
        }
      ?>
    </script>
  </body>
</html>