<?php
require_once 'includes/db_connect.php';
require_once 'includes/functions.php';

$token = $_GET['token'] ?? $_SESSION['reset_token'] ?? '';
$errors = $_SESSION['reset_errors'] ?? [];
unset($_SESSION['reset_errors'], $_SESSION['reset_token']);

$is_token_valid = false;
$error_message = '';

if (!empty($token)) {
    // Correctly query for the reset_token
    $stmt = $conn->prepare("SELECT id FROM users WHERE reset_token = ? AND reset_token_expiry > NOW()");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $is_token_valid = true;
    } else {
        $error_message = "This password reset link is invalid or has expired.";
    }
} else if (empty($errors)) {
    $error_message = "No reset token provided.";
}
?>
<!doctype html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="utf-8" /><meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Create New Password · Chrono Royale</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    
    <!-- === REUSING THE SAME STYLES FROM forgot_password.php === -->
    <style>
      :root {
        --chrono-primary: #3f5591;
        --chrono-black: #000000;
        --chrono-dark-gray: #1a1a1a;
        --chrono-border: #333333;
        --chrono-white: #ffffff;
        --chrono-text-muted: #888888;
      }
      html, body { height: 100%; margin: 0; padding: 0; font-family: 'Inter', sans-serif; background-color: var(--chrono-black); }
      .font-serif { font-family: 'Playfair Display', serif; }
      
      .form-container {
        background-color: #131212ff;
        padding: 3rem;
        border-radius: 0.5rem;
        border: 1px solid var(--chrono-border);
        width: 100%;
        max-width: 450px;
      }
      .form-floating > .form-control, .form-control { background-color: var(--chrono-dark-gray); border: 1px solid var(--chrono-border); color: var(--chrono-white); }
      .form-floating > .form-control:focus, .form-control:focus { background-color: var(--chrono-dark-gray); border-color: var(--chrono-primary); box-shadow: 0 0 0 0.2rem rgba(63, 85, 145, 0.5); }
      .btn-primary { background-color: var(--chrono-primary); border-color: var(--chrono-primary); }
      
      .back-link {
        color: var(--chrono-text-muted);
        text-decoration: none;
        transition: color 0.2s ease;
      }
      .back-link:hover {
        color: var(--chrono-white);
      }
      .swal2-popup { background-color: #1a1a1a !important; color: #ffffff !important; }
      .swal2-title { color: #ffffff !important; }
      .swal2-confirm { background-color: var(--chrono-primary) !important; }
    </style>
</head>
<body>
    <div class="container d-flex align-items-center justify-content-center" style="height: 100vh;">
        <div class="form-container mx-auto text-center">
            <a href="index.php"><img src="assets/img/Chronosbg.png" alt="Logo" width="100" class="mb-4"></a>
            <h2 class="font-serif text-white">Create New Password</h2>

            <?php if ($is_token_valid): ?>
                <p class="text-muted mb-4">Please enter and confirm your new password below.</p>
                <form action="public/reset_password_handler.php" method="post">
                    <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
                    <div class="form-floating mb-3">
                        <input type="password" name="password" class="form-control" id="password" placeholder="New Password" required>
                        <label for="password">New Password</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="password" name="confirm_password" class="form-control" id="confirm_password" placeholder="Confirm New Password" required>
                        <label for="confirm_password">Confirm New Password</label>
                    </div>
                    <button class="btn btn-primary w-100 py-2" type="submit">Reset Password</button>
                </form>
            <?php else: ?>
                <div class="alert alert-danger"><?php echo $error_message; ?></div>
            <?php endif; ?>
            
            <div class="text-center mt-4">
                <a href="login.php" class="back-link">Back to Login</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        <?php
        if (!empty($errors)) {
            $error_html = implode('<br>', $errors);
            echo "Swal.fire({ icon: 'error', title: 'Password Invalid', html: " . json_encode($error_html) . " });";
        }
        ?>
    </script>
</body>
</html>