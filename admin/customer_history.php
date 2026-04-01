<?php
$page_title = 'Customer History';
$currentAdminPage = 'users';

require_once '../includes/functions.php';
require_admin(); 

require_once '../templates/header_admin.php';
require_once '../templates/sidebar_admin.php';
require_once '../includes/db_connect.php';

if (!isset($_GET['user_id'])) { die("Error: User ID specified."); }
$user_id = (int)$_GET['user_id'];

// Get Customer Info
$user_stmt = $conn->prepare("SELECT full_name, email, role, created_at FROM users WHERE id = ?");
$user_stmt->bind_param("i", $user_id);
$user_stmt->execute();
$customer = $user_stmt->get_result()->fetch_assoc();

// Block access if admin (Admins don't have purchase histories)
if (!$customer || $customer['role'] === 'admin') {
    header('Location: manage_users.php');
    exit();
}

$orders = $conn->query("SELECT * FROM orders WHERE user_id = $user_id ORDER BY created_at DESC");
?>

<style>
    .card-retail { background: #fff; border-radius: 24px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.04); overflow: hidden; }
    .avatar-lg { width: 65px; height: 65px; background: var(--sl-primary); color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.8rem; font-weight: 700; }
    .table thead th { background-color: var(--sl-surface); color: #8e8e93; font-weight: 700; text-transform: uppercase; font-size: 0.7rem; padding: 1.2rem 1.5rem; border: none; }
    .table tbody td { padding: 1.2rem 1.5rem; border-bottom: 1px solid #f2f2f7; vertical-align: middle; }
</style>

<div class="d-flex align-items-center mb-5 mt-2">
    <a href="manage_users.php" class="btn btn-light rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;"><i class="bi bi-chevron-left"></i></a>
    <div>
        <span class="text-secondary small fw-bold text-uppercase">Account Audit</span>
        <h1 class="fw-bold mb-0">Purchase History</h1>
    </div>
</div>

<div class="card-retail p-4 mb-4 d-flex align-items-center">
    <div class="avatar-lg me-4"><?php echo strtoupper(substr($customer['full_name'], 0, 1)); ?></div>
    <div>
        <h4 class="fw-bold mb-0 text-dark"><?php echo htmlspecialchars($customer['full_name']); ?></h4>
        <p class="text-secondary mb-0"><?php echo htmlspecialchars($customer['email']); ?></p>
        <small class="text-muted">Customer since <?php echo date('M Y', strtotime($customer['created_at'])); ?></small>
    </div>
</div>

<div class="card-retail">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Reference</th>
                    <th>Date Placed</th>
                    <th>Total Value</th>
                    <th>Status</th>
                    <th class="text-end pe-4">Record</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($orders->num_rows > 0): ?>
                    <?php while($row = $orders->fetch_assoc()): ?>
                    <tr>
                        <td class="ps-4 fw-bold text-dark">#ORD-<?php echo str_pad($row['id'], 5, '0', STR_PAD_LEFT); ?></td>
                        <td>
                            <div class="fw-bold text-dark"><?php echo date('M d, Y', strtotime($row['created_at'])); ?></div>
                            <small class="text-secondary"><?php echo date('g:i A', strtotime($row['created_at'])); ?></small>
                        </td>
                        <td><span class="fw-bold text-primary">$<?php echo number_format($row['total_amount'], 2); ?></span></td>
                        <td><span class="badge rounded-pill bg-light text-dark px-3 border"><?php echo $row['status']; ?></span></td>
                        <td class="text-end pe-4">
                            <a href="order_details_admin.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-light fw-bold px-3">View Details</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="5" class="text-center py-5 text-secondary">This customer has no recorded orders.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../templates/footer.php'; ?>