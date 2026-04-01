<?php
$page_title = 'Order Details';
$currentCustomerPage = 'orders';

require_once '../includes/functions.php';
require_customer(); // SECURITY CHECK

require_once '../templates/header_customer.php';
require_once '../templates/sidebar_customer.php'; // This is your horizontal navbar
require_once '../includes/db_connect.php';

// --- VALIDATION AND FETCHING ORDER ---
if (!isset($_GET['id'])) { die("Error: No order ID specified."); }
$order_id = (int)$_GET['id'];
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $order_id, $user_id);
$stmt->execute();
$order_result = $stmt->get_result();
if ($order_result->num_rows === 0) { die("Error: Order not found."); }
$order = $order_result->fetch_assoc();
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
while ($item_row = $items_result->fetch_assoc()) { $order_items[] = $item_row; }
$items_stmt->close();
?>

<style>
    .details-card {
        background: #ffffff;
        border-radius: 28px;
        border: none;
        box-shadow: 0 10px 40px rgba(0,0,0,0.04);
        padding: 35px;
    }

    /* Product Image Wrapper consistent with Cart */
    .img-wrap {
        background: var(--sl-surface);
        border-radius: 16px;
        padding: 8px;
        width: 80px;
        height: 80px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* Tinted Pills consistent with My Orders */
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

    /* Summary Card consistent with Checkout */
    .summary-dark {
        background: var(--sl-secondary);
        color: #fff;
        border-radius: 28px;
        padding: 35px;
        position: sticky;
        top: 100px;
    }

    .item-row {
        padding: 20px 0;
        border-bottom: 1px solid #f2f2f7;
    }
    .item-row:last-child { border-bottom: none; }
</style>

<!-- Header Nav -->
<div class="d-flex align-items-center mb-5">
    <a href="my_orders.php" class="btn btn-light rounded-circle p-2 me-3" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center;">
        <i class="bi bi-chevron-left"></i>
    </a>
    <div>
        <span class="text-secondary small fw-bold text-uppercase">Order History</span>
        <h1 class="fw-bold mb-0">Order #<?php echo str_pad($order_id, 5, '0', STR_PAD_LEFT); ?></h1>
    </div>
</div>

<div class="row g-4">
    <!-- Left Column: Items -->
    <div class="col-lg-8">
        <div class="details-card">
            <h4 class="fw-bold mb-4">Purchased Items</h4>
            <?php foreach ($order_items as $item): 
                $imageUrl = !empty($item["image_url"]) ? "/Shopline/assets/img/products/" . htmlspecialchars($item["image_url"]) : "/Shopline/assets/img/watch_placeholder.png";
            ?>
            <div class="item-row row align-items-center">
                <div class="col-3 col-md-2">
                    <div class="img-wrap">
                        <img src="<?php echo $imageUrl; ?>" class="img-fluid" alt="Product">
                    </div>
                </div>
                <div class="col-6 col-md-7">
                    <h6 class="fw-bold mb-1"><?php echo htmlspecialchars($item['name']); ?></h6>
                    <p class="text-secondary small mb-0"><?php echo htmlspecialchars($item['category_name'] ?? 'General'); ?></p>
                    <small class="text-muted fw-medium"><?php echo $item['quantity']; ?> unit<?php echo $item['quantity'] > 1 ? 's' : ''; ?></small>
                </div>
                <div class="col-3 col-md-3 text-end">
                    <div class="fw-bold fs-5">$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></div>
                    <small class="text-muted">$<?php echo number_format($item['price'], 2); ?> ea.</small>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    
    <!-- Right Column: Summary -->
    <div class="col-lg-4">
        <div class="summary-dark shadow-lg">
            <h4 class="fw-bold mb-4">Summary</h4>
            
            <div class="d-flex justify-content-between mb-2">
                <span class="opacity-75">Order Date</span>
                <span><?php echo date('M d, Y', strtotime($order['created_at'])); ?></span>
            </div>
            
            <div class="d-flex justify-content-between mb-4 align-items-center">
                <span class="opacity-75">Status</span>
                <?php 
                    $pill = 'pill-pending';
                    switch($order['status']) {
                        case 'Packed':    $pill = 'pill-packed'; break;
                        case 'Shipped':   $pill = 'pill-shipped'; break;
                        case 'Delivered': $pill = 'pill-delivered'; break;
                        case 'Cancelled': $pill = 'pill-cancelled'; break;
                    }
                ?>
                <span class="status-pill <?php echo $pill; ?>"><?php echo $order['status']; ?></span>
            </div>

            <hr class="opacity-25 my-4">

            <div class="d-flex justify-content-between mb-2">
                <span class="opacity-75">Subtotal</span>
                <span class="fw-bold">$<?php echo number_format($order['total_amount'], 2); ?></span>
            </div>
            <div class="d-flex justify-content-between mb-3">
                <span class="opacity-75">Shipping</span>
                <span class="text-success fw-bold">FREE</span>
            </div>
            
            <div class="d-flex justify-content-between fs-4 fw-bold mb-4">
                <span>Total</span>
                <span>$<?php echo number_format($order['total_amount'], 2); ?></span>
            </div>

            <hr class="opacity-25 my-4">

            <h6 class="fw-bold mb-2 opacity-75">Shipping Address</h6>
            <p class="small text-white-50 mb-0" style="white-space: pre-wrap; line-height: 1.6;"><?php echo htmlspecialchars($order['shipping_address']); ?></p>
            
            <div class="mt-5">
                <a href="receipt.php?id=<?php echo $order_id; ?>" target="_blank" class="btn btn-outline-light w-100 rounded-pill fw-bold">
                    <i class="bi bi-printer me-2"></i> Print Receipt
                </a>
            </div>
        </div>
    </div>
</div>

<?php 
$conn->close();
require_once '../templates/footer.php'; 
?>