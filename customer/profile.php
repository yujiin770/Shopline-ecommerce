<?php 
$page_title = 'My Profile';
$currentCustomerPage = 'profile';

require_once '../includes/functions.php';
require_customer(); // SECURITY CHECK

require_once '../templates/header_customer.php';
require_once '../templates/sidebar_customer.php'; // This is your horizontal navbar
require_once '../includes/db_connect.php';

// Fetch current user data
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT full_name, email, security_question, created_at FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();
?>

<style>
    .profile-card {
        background: #ffffff;
        border-radius: 28px;
        border: none;
        box-shadow: 0 10px 40px rgba(0,0,0,0.04);
        padding: 35px;
    }
    
    .form-label { font-weight: 600; font-size: 0.85rem; color: #6e6e73; margin-bottom: 8px; }
    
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
        color: #86868b;
        cursor: not-allowed;
    }

    .btn-save {
        background-color: var(--sl-primary);
        color: #fff;
        border: none;
        border-radius: 12px;
        padding: 12px 25px;
        font-weight: 600;
        transition: 0.3s;
    }
    .btn-save:hover { background-color: #0062cc; transform: translateY(-1px); color: #fff; }

    .avatar-placeholder {
        width: 80px;
        height: 80px;
        background: var(--sl-primary);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 20px;
    }

    .security-badge {
        background: #e8f5e9;
        color: #2e7d32;
        padding: 4px 12px;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 700;
    }
</style>

<div class="mb-5">
    <h1 class="fw-bold mb-1">Account Settings</h1>
    <p class="text-secondary">Manage your personal information and security preferences.</p>
</div>

<!-- Messages -->
<?php if (isset($_SESSION['message'])): ?>
    <div class="alert alert-<?php echo $_SESSION['message_type']; ?> border-0 rounded-4 shadow-sm mb-4">
        <i class="bi bi-info-circle me-2"></i> <?php echo $_SESSION['message']; unset($_SESSION['message'], $_SESSION['message_type']); ?>
    </div>
<?php endif; ?>

<div class="row g-4">
    <!-- Main Content -->
    <div class="col-lg-8">
        <!-- Profile Info -->
        <div class="profile-card mb-4">
            <h4 class="fw-bold mb-4">Personal Details</h4>
            <form action="../public/update_profile_handler.php" method="post">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="full_name" class="form-control" value="<?php echo htmlspecialchars($user['full_name']); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                    </div>
                    <div class="col-12 mt-4">
                        <button type="submit" name="update_details" class="btn btn-save">Save Changes</button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Password Change -->
        <div class="profile-card">
            <h4 class="fw-bold mb-4">Update Password</h4>
            <form action="../public/update_profile_handler.php" method="post">
                <div class="mb-3">
                    <label class="form-label">Current Password</label>
                    <input type="password" name="current_password" class="form-control" placeholder="Enter current password" required>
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
                <button type="submit" name="change_password" class="btn btn-save">Update Password</button>
            </form>
        </div>
    </div>

    <!-- Sidebar Info -->
    <div class="col-lg-4">
        <div class="profile-card text-center mb-4">
            <div class="d-flex justify-content-center">
                <div class="avatar-placeholder">
                    <?php echo strtoupper(substr($user['full_name'], 0, 1)); ?>
                </div>
            </div>
            <h5 class="fw-bold mb-1"><?php echo htmlspecialchars($user['full_name']); ?></h5>
            <p class="text-secondary small mb-3">Customer since <?php echo date('M Y', strtotime($user['created_at'] ?? 'now')); ?></p>
            <span class="security-badge"><i class="bi bi-shield-check me-1"></i> Verified Account</span>
        </div>

        <div class="profile-card">
            <h6 class="fw-bold mb-3">Account Security</h6>
            <div class="mb-3">
                <label class="form-label small">Primary Security Question</label>
                <input type="text" class="form-control small" value="<?php echo htmlspecialchars($user['security_question']); ?>" disabled readonly>
            </div>
            <p class="text-muted extra-small mb-0" style="font-size: 0.75rem; line-height: 1.5;">
                Your security question is used for account recovery. To change this, please contact Shopline support for identity verification.
            </p>
        </div>
    </div>
</div>

<?php 
$conn->close();
require_once '../templates/footer.php'; 
?>