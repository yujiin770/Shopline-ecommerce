<?php 
$page_title = 'Order History';
$currentAdminPage = 'orders'; // Keep "Orders" active in the sidebar

require_once '../includes/functions.php';
require_admin(); // SECURITY CHECK

require_once '../templates/header_admin.php';
require_once '../templates/sidebar_admin.php';
require_once '../includes/db_connect.php';

// --- FILTER LOGIC FOR HISTORY ---
$sql = "
    SELECT o.id, o.created_at, o.total_amount, o.status, u.full_name 
    FROM orders o
    JOIN users u ON o.user_id = u.id
    WHERE o.status IN ('Delivered', 'Cancelled')
    ORDER BY o.created_at DESC
";
$result = $conn->query($sql);
?>

<style>
    .card-table {
        background: #fff;
        border-radius: 24px;
        border: none;
        box-shadow: 0 10px 30px rgba(0,0,0,0.04);
        overflow: hidden;
    }

    /* TABLE STYLING */
    .table thead th {
        background-color: var(--sl-surface);
        color: #8e8e93;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.7rem;
        letter-spacing: 0.8px;
        padding: 1.2rem 1.5rem;
        border: none;
    }
    .table tbody td { padding: 1.2rem 1.5rem; border-bottom: 1px solid #f2f2f7; vertical-align: middle; }

    .order-ref { font-family: 'Inter', sans-serif; font-weight: 700; color: var(--sl-secondary); }

    /* STATUS PILLS (Consistent with Shopline Design System) */
    .status-pill {
        padding: 6px 14px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 0.75rem;
        display: inline-flex;
        align-items: center;
    }
    .pill-Delivered { background: #e8f5e9; color: #2e7d32; }
    .pill-Cancelled { background: #ffebee; color: #ff3b30; }

    .btn-view {
        background: var(--sl-surface);
        color: var(--sl-secondary);
        border: none;
        border-radius: 10px;
        padding: 8px 16px;
        font-weight: 600;
        font-size: 0.85rem;
        transition: 0.2s;
    }
    .btn-view:hover { background: #e5e5e7; color: #000; }
</style>

<!-- HEADER SECTION -->
<div class="d-flex justify-content-between align-items-end mb-5 mt-2">
    <div>
        <h1 class="fw-bold mb-1">Order History</h1>
        <p class="text-secondary mb-0">Review completed and cancelled transactions.</p>
    </div>
    <a href="manage_orders.php" class="btn btn-primary rounded-pill px-4 fw-bold small">
        <i class="bi bi-arrow-left me-2"></i> Active Orders
    </a>
</div>

<!-- HISTORY TABLE -->
<div class="card-table">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Ref ID</th>
                    <th>Customer</th>
                    <th>Completion Date</th>
                    <th>Final Total</th>
                    <th>Final Status</th>
                    <th class="text-end">Record</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while($order = $result->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <span class="order-ref">#ORD-<?php echo str_pad($order['id'], 5, '0', STR_PAD_LEFT); ?></span>
                        </td>
                        <td>
                            <div class="fw-bold text-dark"><?php echo htmlspecialchars($order['full_name']); ?></div>
                        </td>
                        <td>
                            <div class="small text-dark"><?php echo date('M d, Y', strtotime($order['created_at'])); ?></div>
                            <div class="extra-small text-secondary" style="font-size: 0.75rem;"><?php echo date('g:i A', strtotime($order['created_at'])); ?></div>
                        </td>
                        <td><span class="fw-bold text-dark">$<?php echo number_format($order['total_amount'], 2); ?></span></td>
                        <td>
                            <span class="status-pill pill-<?php echo $order['status']; ?>">
                                <i class="bi bi-circle-fill me-2" style="font-size: 0.4rem;"></i>
                                <?php echo htmlspecialchars($order['status']); ?>
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="order_details_admin.php?id=<?php echo $order['id']; ?>" class="btn btn-view">
                                View Details <i class="bi bi-chevron-right ms-1"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <i class="bi bi-clock-history text-light display-1 d-block mb-3"></i>
                            <p class="text-secondary mb-0">No historical records found.</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php 
$conn->close();
require_once '../templates/footer.php'; 
?>