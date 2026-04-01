<?php 
$page_title = 'Order Confirmed';
$currentCustomerPage = 'orders';

require_once '../includes/functions.php';
require_customer(); // SECURITY CHECK

require_once '../templates/header_customer.php';
require_once '../templates/sidebar_customer.php'; // This is your horizontal navbar
require_once '../includes/db_connect.php';

// Get order details from session
$order_id = $_SESSION['latest_order_id'] ?? null;
$payment_method = $_SESSION['latest_payment_method'] ?? null;
unset($_SESSION['latest_order_id'], $_SESSION['latest_payment_method']); // Clear after use

// Redirect if accessed directly without an order
if (!$order_id) {
    header('Location: my_orders.php');
    exit();
}

$show_ref_form = ($payment_method === 'GCash' || $payment_method === 'Bank Transfer');
?>

<style>
    .success-container {
        max-width: 600px;
        margin: 50px auto;
        text-align: center;
    }

    /* Premium Check Icon */
    .success-icon-wrapper {
        width: 100px;
        height: 100px;
        background-color: #34C759; /* Apple-style Success Green */
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 30px;
        font-size: 3.5rem;
        box-shadow: 0 15px 35px rgba(52, 199, 89, 0.2);
        animation: scaleIn 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    @keyframes scaleIn {
        from { transform: scale(0); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }

    .verification-card {
        background: #ffffff;
        border-radius: 28px;
        border: none;
        box-shadow: 0 10px 40px rgba(0,0,0,0.04);
        padding: 40px;
        margin-top: 40px;
    }

    .form-control-ref {
        background-color: var(--sl-surface);
        border: 2px solid transparent;
        border-radius: 14px;
        padding: 14px 20px;
        font-weight: 600;
        transition: 0.2s;
    }
    .form-control-ref:focus {
        background-color: #fff;
        border-color: var(--sl-primary);
        box-shadow: 0 0 0 4px rgba(0, 122, 255, 0.1);
        outline: none;
    }

    .btn-submit-ref {
        background-color: var(--sl-primary);
        color: white;
        border: none;
        border-radius: 14px;
        padding: 14px 30px;
        font-weight: 700;
        transition: 0.3s;
    }
    .btn-submit-ref:hover {
        background-color: #0062cc;
        transform: translateY(-2px);
    }

    .action-btns .btn {
        border-radius: 14px;
        padding: 14px 30px;
        font-weight: 600;
        margin: 0 5px;
        transition: 0.3s;
    }
</style>

<div class="success-container">
    <div class="success-icon-wrapper">
        <i class="bi bi-check-lg"></i>
    </div>

    <h1 class="fw-bold mb-2">Order Confirmed!</h1>
    <p class="text-secondary fs-5">Thank you for choosing Shopline. <br>Your order <span class="text-dark fw-bold">#ORD-<?php echo str_pad($order_id, 5, '0', STR_PAD_LEFT); ?></span> is now being processed.</p>

    <?php if ($show_ref_form): ?>
        <!-- REFERENCE NUMBER FORM -->
        <div class="verification-card">
            <h5 class="fw-bold mb-3"><i class="bi bi-shield-lock me-2 text-primary"></i> Payment Verification</h5>
            <p class="text-secondary small mb-4">We noticed you paid via <strong><?php echo $payment_method; ?></strong>. Please enter your reference number below so we can verify and ship your items immediately.</p>
            
            <form action="../public/submit_ref_number_handler.php" method="post">
                <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">
                <div class="d-flex gap-2">
                    <input type="text" name="ref_number" class="form-control-ref flex-grow-1" placeholder="Reference / Transaction ID" required>
                    <button type="submit" class="btn-submit-ref">Submit</button>
                </div>
            </form>
        </div>
    <?php else: ?>
        <p class="text-secondary mt-4">A confirmation email has been sent to your inbox. You can track your package status in your order history.</p>
    <?php endif; ?>

    <div class="action-btns mt-5">
        <a href="shop.php" class="btn btn-light px-4">Continue Shopping</a>
        <a href="my_orders.php" class="btn btn-primary px-4">View Orders</a>
    </div>
</div>

<?php 
require_once '../templates/footer.php'; 
?>