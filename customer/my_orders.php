<?php 
$page_title = 'My Orders';
$currentCustomerPage = 'orders';

require_once '../includes/functions.php';
require_customer(); // SECURITY CHECK

require_once '../templates/header_customer.php';
require_once '../templates/sidebar_customer.php'; // This is your horizontal navbar
require_once '../includes/db_connect.php';

// --- FETCH ORDERS ---
$user_id = $_SESSION['user_id'];
$sql = "SELECT id, created_at, total_amount, status FROM orders WHERE user_id = ? ORDER BY id DESC"; // Newest first is better for UX
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<style>
    .orders-card {
        background: #ffffff;
        border-radius: 24px;
        border: none;
        box-shadow: 0 10px 30px rgba(0,0,0,0.04);
        overflow: hidden;
    }

    .table thead th {
        background-color: var(--sl-surface);
        color: #6e6e73;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
        padding: 1.2rem 1.5rem;
        border: none;
    }

    .table tbody td {
        padding: 1.5rem;
        border-bottom: 1px solid #f2f2f2;
        color: var(--sl-secondary);
        font-size: 0.95rem;
    }

    .order-id {
        font-family: 'Monaco', 'Consolas', monospace;
        color: var(--sl-primary);
        font-weight: 600;
        background: rgba(0, 122, 255, 0.05);
        padding: 4px 10px;
        border-radius: 6px;
    }

    /* FANTASTIC STATUS PILLS */
    .status-pill {
        padding: 6px 14px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.8rem;
        display: inline-block;
    }
    .pill-pending   { background: #e3f2fd; color: #1976d2; }
    .pill-packed    { background: #fff3e0; color: #f57c00; }
    .pill-shipped   { background: #f3e5f5; color: #7b1fa2; }
    .pill-delivered { background: #e8f5e9; color: #2e7d32; }
    .pill-cancelled { background: #ffebee; color: #c62828; }

    .btn-action {
        border-radius: 50px;
        padding: 6px 18px;
        font-weight: 600;
        font-size: 0.85rem;
        transition: all 0.2s;
    }
    .btn-receipt { color: var(--sl-primary); border: 1.5px solid var(--sl-primary); }
    .btn-receipt:hover { background: var(--sl-primary); color: white; }
    
    .btn-details { background: var(--sl-surface); color: var(--sl-secondary); border: none; }
    .btn-details:hover { background: #e8e8ed; }

    .empty-state {
        padding: 100px 0;
        text-align: center;
    }
    .empty-state i {
        font-size: 4rem;
        color: #d2d2d7;
        margin-bottom: 20px;
    }
</style>

<div class="row mb-4 align-items-end">
    <div class="col">
        <h1 class="fw-bold mb-1">Your Orders</h1>
        <p class="text-secondary">Track your latest Shopline purchases and downloads.</p>
    </div>
</div>

<div class="orders-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Order Reference</th>
                    <th>Date</th>
                    <th>Total Value</th>
                    <th>Status</th>
                    <th class="text-end">Options</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while($order = $result->fetch_assoc()): 
                        $status = $order['status'];
                        $pill_class = 'pill-pending';
                        switch ($status) {
                            case 'Pending':   $pill_class = 'pill-pending'; break;
                            case 'Packed':    $pill_class = 'pill-packed'; break;
                            case 'Shipped':   $pill_class = 'pill-shipped'; break;
                            case 'Delivered': $pill_class = 'pill-delivered'; break;
                            case 'Cancelled': $pill_class = 'pill-cancelled'; break;
                        }
                    ?>
                    <tr>
                        <td><span class="order-id">#ORD-<?php echo str_pad($order['id'], 5, '0', STR_PAD_LEFT); ?></span></td>
                        <td>
                            <div class="fw-medium"><?php echo date('M d, Y', strtotime($order['created_at'])); ?></div>
                            <small class="text-muted"><?php echo date('g:i A', strtotime($order['created_at'])); ?></small>
                        </td>
                        <td><span class="fw-bold">$<?php echo number_format($order['total_amount'], 2); ?></span></td>
                        <td>
                            <div class="status-pill <?php echo $pill_class; ?>">
                                <i class="bi bi-dot"></i> <?php echo $status; ?>
                            </div>
                        </td>
                        <td class="text-end">
                            <a href="receipt.php?id=<?php echo $order['id']; ?>" class="btn btn-action btn-receipt me-2" target="_blank">
                                <i class="bi bi-printer"></i> Receipt
                            </a>
                            <a href="order_details.php?id=<?php echo $order['id']; ?>" class="btn btn-action btn-details">
                                Details
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <i class="bi bi-box-seam"></i>
                                <h4 class="fw-bold">No orders found</h4>
                                <p class="text-secondary">It looks like you haven't made a purchase yet.</p>
                                <a href="shop.php" class="btn btn-primary px-4">Start Shopping</a>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php 
$stmt->close();
$conn->close();
require_once '../templates/footer.php'; 
?>