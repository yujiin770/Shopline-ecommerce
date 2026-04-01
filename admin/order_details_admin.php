<?php
$page_title = 'Order Details';
$currentAdminPage = 'orders';

require_once '../includes/functions.php';
require_admin(); 

require_once '../templates/header_admin.php';
require_once '../templates/sidebar_admin.php';
require_once '../includes/db_connect.php';

if (!isset($_GET['id'])) { die("Error: No order ID specified."); }
$order_id = (int)$_GET['id'];

$stmt = $conn->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();
if (!$order) { die("Error: Order not found."); }
$stmt->close();

$items_stmt = $conn->prepare("
    SELECT oi.quantity, oi.price, p.name, p.image_url, c.name as category_name
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    LEFT JOIN categories c ON p.category_id = c.id
    WHERE oi.order_id = ?
");
$items_stmt->bind_param("i", $order_id);
$items_stmt->execute();
$items_result = $items_stmt->get_result();
$order_items = [];
while ($row = $items_result->fetch_assoc()) { $order_items[] = $row; }
$items_stmt->close();

$order_statuses = ['Pending', 'Packed', 'Shipped', 'Delivered', 'Cancelled'];
// LOGIC: Is the order finalized?
$is_finalized = ($order['status'] === 'Delivered' || $order['status'] === 'Cancelled');
?>

<style>
    .details-card { background: #fff; border-radius: 24px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.04); padding: 30px; }
    .img-wrap { background: var(--sl-surface); border-radius: 14px; padding: 8px; width: 70px; height: 70px; display: flex; align-items: center; justify-content: center; }
    .item-row { padding: 15px 0; border-bottom: 1px solid #f2f2f7; }
    .item-row:last-child { border-bottom: none; }
    .status-pill { padding: 6px 14px; border-radius: 50px; font-weight: 700; font-size: 0.75rem; display: inline-flex; align-items: center; }
    .pill-Pending { background: #e5f1ff; color: #007AFF; }
    .pill-Packed { background: #fff8e6; color: #ffab00; }
    .pill-Shipped { background: #f2f2f7; color: #5856d6; }
    .pill-Delivered { background: #e8f5e9; color: #2e7d32; }
    .pill-Cancelled { background: #ffebee; color: #ff3b30; }
    .summary-panel { background: #fff; border-radius: 24px; padding: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.04); position: sticky; top: 100px; }
    .info-label { font-size: 0.7rem; font-weight: 700; text-transform: uppercase; color: #8e8e93; letter-spacing: 0.5px; }
</style>

<div class="d-flex align-items-center mb-5 mt-2">
    <a href="manage_orders.php" class="btn btn-light rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;"><i class="bi bi-chevron-left"></i></a>
    <div>
        <span class="text-secondary small fw-bold text-uppercase">Management</span>
        <h1 class="fw-bold mb-0">Order #<?php echo str_pad($order_id, 5, '0', STR_PAD_LEFT); ?></h1>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="details-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold mb-0">Order Items</h5>
                <span class="status-pill pill-<?php echo $order['status']; ?>"><i class="bi bi-circle-fill me-2" style="font-size: 0.4rem;"></i><?php echo $order['status']; ?></span>
            </div>
            <?php foreach ($order_items as $item): ?>
            <div class="item-row row align-items-center">
                <div class="col-2"><div class="img-wrap"><img src="/Shopline/assets/img/products/<?php echo $item['image_url']; ?>" class="img-fluid"></div></div>
                <div class="col-7">
                    <h6 class="fw-bold mb-1"><?php echo htmlspecialchars($item['name']); ?></h6>
                    <span class="badge bg-light text-secondary rounded-pill fw-normal small"><?php echo htmlspecialchars($item['category_name']); ?></span>
                </div>
                <div class="col-3 text-end"><div class="fw-bold text-dark">$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></div><small class="text-muted"><?php echo $item['quantity']; ?> Unit(s)</small></div>
            </div>
            <?php endforeach; ?>
            <div class="mt-4 pt-3 border-top d-flex justify-content-between">
                <span class="fw-bold text-secondary">Grand Total</span>
                <span class="fw-bold text-primary fs-4">$<?php echo number_format($order['total_amount'], 2); ?></span>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="summary-panel">
            <h5 class="fw-bold mb-4">Delivery & Payment</h5>
            <div class="mb-4">
                <div class="info-label mb-2">Shipping To</div>
                <div class="p-3 rounded-4 bg-light small border"><?php echo htmlspecialchars($order['shipping_address']); ?></div>
            </div>
            <div class="mb-4">
                <div class="info-label mb-2">Transaction Details</div>
                <div class="small">Method: <strong><?php echo htmlspecialchars($order['payment_method']); ?></strong></div>
                <?php if ($order['payment_ref_number']): ?>
                    <div class="small mt-1">Ref ID: <strong class="text-primary"><?php echo htmlspecialchars($order['payment_ref_number']); ?></strong></div>
                <?php endif; ?>
            </div>

            <hr class="my-4 opacity-50">
            
            <div class="info-label mb-3">Update Status</div>
            <?php if ($is_finalized): ?>
                <div class="alert alert-light border-0 small text-center rounded-4">
                    <i class="bi bi-lock-fill me-1"></i> Order is <strong><?php echo $order['status']; ?></strong>.<br>Status cannot be changed.
                </div>
            <?php else: ?>
                <form action="../public/update_order_status_handler.php" method="post">
                    <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">
                    <select name="status" class="form-select border-0 bg-light rounded-3 mb-3 py-2 fw-bold">
                        <?php foreach ($order_statuses as $status): ?>
                            <option value="<?php echo $status; ?>" <?php if ($order['status'] === $status) echo 'selected'; ?>><?php echo $status; ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn btn-primary w-100 rounded-pill fw-bold py-2">Save Changes</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once '../templates/footer.php'; ?>