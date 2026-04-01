<?php
require_once 'includes/db_connect.php';
require_once 'includes/functions.php';

if (is_logged_in()) {
    header('Location: ' . (is_admin() ? 'admin/dashboard.php' : 'customer/shop.php'));
    exit();
}

$email = '';
$security_question = '';
$error = $_SESSION['reset_errors'][0] ?? ''; 
unset($_SESSION['reset_errors']);

$email_to_check = $_SESSION['reset_email_for_repost'] ?? ($_POST['email'] ?? '');
unset($_SESSION['reset_email_for_repost']);

if (!empty($email_to_check)) {
    $email = $email_to_check;
    if ($stmt = $conn->prepare("SELECT security_question FROM users WHERE email = ?")) {
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($user = $result->fetch_assoc()) {
            $security_question = $user['security_question'];
        } else {
            if (empty($error)) {
                $error = "No account found with that email address.";
            }
        }
        $stmt->close();
    } else {
        $error = "A database error occurred.";
    }
}
$conn->close();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Reset Password | Shopline</title>
    <!-- Premium Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    
    <style>
      :root {
        --sl-primary: #007AFF;    /* Electric Blue */
        --sl-secondary: #1D1D1F;  /* Deep Space Gray */
        --sl-surface: #F5F5F7;    /* Soft Silver */
        --logo-size: 75px;        /* Logo Size Control */
      }

      body { 
        background-color: var(--sl-surface); 
        font-family: 'Inter', sans-serif; 
        color: var(--sl-secondary);
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0;
      }

      /* Premium Centered Card */
      .reset-card {
        background-color: #ffffff;
        padding: 50px 40px;
        border-radius: 28px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.05);
        width: 100%;
        max-width: 460px;
        border: none;
        transition: transform 0.3s ease;
      }

      .logo-img {
        height: var(--logo-size);
        width: auto;
        margin-bottom: 20px;
        object-fit: contain;
      }

      .form-label { 
        font-weight: 600; 
        font-size: 0.85rem; 
        color: #6e6e73; 
        margin-bottom: 8px; 
      }

      .form-control {
        background-color: var(--sl-surface);
        border: 1.5px solid transparent;
        border-radius: 12px;
        padding: 14px 16px;
        font-size: 1rem;
        transition: all 0.2s ease;
      }

      .form-control:focus {
        background-color: #fff;
        border-color: var(--sl-primary);
        box-shadow: 0 0 0 4px rgba(0, 122, 255, 0.1);
        outline: none;
      }

      .btn-primary {
        background-color: var(--sl-primary);
        border: none;
        border-radius: 12px;
        padding: 14px;
        font-weight: 700;
        letter-spacing: -0.2px;
        transition: all 0.3s ease;
      }

      .btn-primary:hover {
        background-color: #0062cc;
        transform: translateY(-1px);
        box-shadow: 0 8px 15px rgba(0, 122, 255, 0.2);
      }

      .back-link {
        color: var(--sl-primary);
        text-decoration: none;
        font-weight: 600;
        font-size: 0.95rem;
        transition: opacity 0.2s;
      }

      .back-link:hover {
        opacity: 0.7;
        text-decoration: underline;
      }

      .alert-custom {
        border-radius: 14px;
        border: none;
        font-size: 0.9rem;
        font-weight: 500;
        background-color: #ff3b3015;
        color: #ff3b30;
        padding: 15px;
      }

      @media (max-width: 576px) {
        body { padding: 20px; }
        .reset-card { padding: 40px 25px; border-radius: 20px; }
        :root { --logo-size: 60px; }
      }
    </style>
</head>
<body>
    <div class="reset-card text-center">
        <!-- SHOPLINE LOGO -->
        <a href="index.php">
            <img src="assets/img/Applelogo.png" alt="Shopline Logo" class="logo-img">
        </a>
        
        <h2 class="fw-bold mb-2">Account Recovery</h2>
        
        <?php if ($error): ?>
            <div class="alert alert-custom mb-4">
                <i class="bi bi-exclamation-circle-fill me-2"></i> <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <?php if (empty($security_question)): // Step 1: Email Input ?>
            <p class="text-secondary small mb-4">Enter the email address associated with your account to verify your identity.</p>
            
            <form action="forgot_password.php" method="post">
                <div class="text-start mb-4">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="name@example.com" required autofocus>
                </div>
                <button type="submit" class="btn btn-primary w-100 mb-3">Verify Email</button>
            </form>

        <?php else: // Step 2: Security Question & Reset ?>
            <p class="text-secondary small mb-4">Identity confirmed. Please answer your security question to set a new password.</p>
            
            <form action="public/reset_password_handler.php" method="post" class="text-start">
                <input type="hidden" name="email" value="<?php echo htmlspecialchars($email); ?>">
                
                <div class="mb-4">
                    <label class="form-label text-primary">Security Question</label>
                    <div class="p-3 bg-light rounded-3 small fw-bold text-dark border mb-2">
                        <?php echo htmlspecialchars($security_question); ?>
                    </div>
                    <input type="text" name="security_answer" class="form-control" placeholder="Your Answer" required>
                </div>

                <hr class="my-4 opacity-10">

                <div class="mb-3">
                    <label class="form-label">New Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Minimum 8 characters" required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Confirm New Password</label>
                    <input type="password" name="confirm_password" class="form-control" placeholder="Repeat new password" required>
                </div>

                <button type="submit" class="btn btn-primary w-100">Update Password</button>
            </form>
        <?php endif; ?>

        <div class="mt-4 pt-2">
            <a href="login.php" class="back-link">
                <i class="bi bi-arrow-left me-1"></i> Back to Sign In
            </a>
        </div>
    </div>
</body>
</html>