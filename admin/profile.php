<?php 
$page_title = 'Account Settings';
$currentAdminPage = 'profile';

require_once '../includes/functions.php';
require_admin(); // SECURITY CHECK

require_once '../templates/header_admin.php';
require_once '../templates/sidebar_admin.php';
require_once '../includes/db_connect.php';

// Fetch current admin data
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT full_name, email, security_question, created_at FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();
?>

<style>
    .card-settings {
        background: #fff;
        border-radius: 24px;
        border: none;
        box-shadow: 0 10px 30px rgba(0,0,0,0.03);
        padding: 35px;
        height: 100%;
    }
    
    .form-label { font-weight: 600; font-size: 0.8rem; color: #8e8e93; text-transform: uppercase; letter-spacing: 0.5px; }
    
    .form-control {
        background-color: var(--sl-surface);
        border: 1.5px solid transparent;
        border-radius: 12px;
        padding: 12px 18px;
        transition: all 0.2s ease;
    }
    
    .form-control:focus {
        background-color: #fff;
        border-color: var(--sl-primary);
        box-shadow: 0 0 0 4px rgba(0, 122, 255, 0.1);
    }

    .form-control:disabled {
        background-color: #f2f2f7;
        color: #8e8e93;
        cursor: not-allowed;
    }

    .btn-action {
        background-color: var(--sl-primary);
        color: #fff;
        border: none;
        border-radius: 12px;
        padding: 12px 25px;
        font-weight: 700;
        transition: 0.3s;
    }
    .btn-action:hover { background-color: #0062cc; transform: translateY(-1px); color: #fff; }

    .admin-avatar-large {
        width: 90px;
        height: 90px;
        background: var(--sl-primary);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        font-weight: 700;
        margin: 0 auto 20px;
        box-shadow: 0 10px 20px rgba(0, 122, 255, 0.2);
    }

    .status-indicator {
        background: #e6f9f5;
        color: #00b894;
        padding: 5px 15px;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 700;
        display: inline-block;
    }
</style>

<div class="mb-5 mt-2">
    <h1 class="fw-bold mb-1">My Profile</h1>
    <p class="text-secondary">Manage your administrator credentials and security settings.</p>
</div>

<!-- MESSAGES -->
<?php if (isset($_SESSION['message'])): ?>
    <div class="alert alert-<?php echo $_SESSION['message_type']; ?> border-0 rounded-4 shadow-sm mb-4 p-3 d-flex align-items-center">
        <i class="bi bi-info-circle-fill me-3 fs-5"></i>
        <div><?php echo $_SESSION['message']; unset($_SESSION['message'], $_SESSION['message_type']); ?></div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row g-4">
    <!-- LEFT COLUMN: FORMS -->
    <div class="col-lg-8">
        <!-- Personal Information -->
        <div class="card-settings mb-4">
            <h5 class="fw-bold mb-4 text-dark">Personal Information</h5>
            <form action="../public/update_profile_handler.php" method="post">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Full Identity</label>
                        <input type="text" name="full_name" class="form-control" value="<?php echo htmlspecialchars($user['full_name']); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                    </div>
                    <div class="col-12 mt-4">
                        <button type="submit" name="update_details" class="btn btn-action px-4">Update Details</button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Password Update -->
        <div class="card-settings">
            <h5 class="fw-bold mb-4 text-dark">Password Management</h5>
            <form action="../public/update_profile_handler.php" method="post">
                <div class="mb-3">
                    <label class="form-label">Current Access Key</label>
                    <input type="password" name="current_password" class="form-control" placeholder="••••••••" required>
                </div>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label">New Password</label>
                        <input type="password" name="new_password" class="form-control" placeholder="8-15 characters" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Confirm New Password</label>
                        <input type="password" name="confirm_password" class="form-control" placeholder="Repeat new password" required>
                    </div>
                </div>
                <button type="submit" name="change_password" class="btn btn-action px-4">Save New Password</button>
            </form>
        </div>
    </div>

    <!-- RIGHT COLUMN: OVERVIEW -->
    <div class="col-lg-4">
        <!-- Admin Identity Card -->
        <div class="card-settings text-center mb-4">
            <div class="admin-avatar-large">
                <?php echo strtoupper(substr($user['full_name'], 0, 1)); ?>
            </div>
            <h4 class="fw-bold mb-1 text-dark"><?php echo htmlspecialchars($user['full_name']); ?></h4>
            <p class="text-secondary small mb-3">Administrator</p>
            <div class="status-indicator mb-4">
                <i class="bi bi-shield-lock-fill me-1"></i> System Verified
            </div>
            <div class="border-top pt-3">
                <small class="text-muted">Account active since <?php echo date('M d, Y', strtotime($user['created_at'] ?? 'now')); ?></small>
            </div>
        </div>

        <!-- Security Question Box -->
        <div class="card-settings" style="height: auto;">
            <h6 class="fw-bold mb-3 text-dark">Security Protocol</h6>
            <div class="mb-2">
                <label class="form-label small">Primary Question</label>
                <div class="p-3 rounded-3 bg-light small text-secondary border">
                    <?php echo htmlspecialchars($user['security_question']); ?>
                </div>
            </div>
            <p class="text-muted extra-small mt-3 mb-0" style="font-size: 0.7rem; line-height: 1.5;">
                <i class="bi bi-info-circle me-1"></i>
                For security reasons, your recovery question cannot be modified through this panel. Please contact the Head Administrator for system-level changes.
            </p>
        </div>
    </div>
</div>

<?php 
$conn->close();
require_once '../templates/footer.php'; 
?>