<?php 
// 1. SESSION START MUST BE FIRST
session_start();

$page_title = 'Checkout';
$currentCustomerPage = 'checkout';

require_once '../includes/functions.php';
require_customer(); // SECURITY CHECK

require_once '../templates/header_customer.php'; // ENSURE THIS FILENAME IS CORRECT
require_once '../templates/sidebar_customer.php';
require_once '../includes/db_connect.php';

// 2. CHECKOUT LOGIC: Ensure items are coming from the Cart
if ($_SERVER["REQUEST_METHOD"] === "POST" && !empty($_POST['selected_items'])) {
    // If we just arrived from Cart, set the items into a specific checkout session
    $_SESSION['checkout_cart'] = [];
    $selected_ids = explode(',', $_POST['selected_items']);
    foreach ($selected_ids as $id) {
        $id = (int)$id;
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['checkout_cart'][$id] = $_SESSION['cart'][$id];
        }
    }
}

// 3. REDIRECT PROTECTION: If the checkout session is STILL empty, go back to bag
if (empty($_SESSION['checkout_cart'])) {
    $_SESSION['message'] = "Your bag is empty or no items were selected.";
    $_SESSION['message_type'] = "warning";
    header('Location: cart.php');
    exit();
}

// Handle errors from failed order attempts
$errors = $_SESSION['checkout_errors'] ?? [];
$old_input = $_SESSION['old_input'] ?? [];
unset($_SESSION['checkout_errors'], $_SESSION['old_input']);

// 4. CALCULATE TOTALS
$total_price = 0;
$product_ids = array_keys($_SESSION['checkout_cart']);
$ids_string = implode(',', array_fill(0, count($product_ids), '?'));
$stmt = $conn->prepare("SELECT id, price FROM products WHERE id IN ($ids_string)");
$stmt->bind_param(str_repeat('i', count($product_ids)), ...$product_ids);
$stmt->execute();
$result = $stmt->get_result();
$product_prices = [];
while ($row = $result->fetch_assoc()) { $product_prices[$row['id']] = $row['price']; }
foreach ($_SESSION['checkout_cart'] as $pid => $qty) { $total_price += ($product_prices[$pid] ?? 0) * $qty; }
$stmt->close();
?>

<style>
    .checkout-card {
        background: #ffffff;
        border-radius: 28px;
        border: none;
        box-shadow: 0 10px 40px rgba(0,0,0,0.04);
        padding: 40px;
    }
    .form-label { font-weight: 600; font-size: 0.85rem; color: #6e6e73; }
    .form-control { background-color: var(--sl-surface); border: 1.5px solid transparent; border-radius: 12px; padding: 14px; transition: 0.2s; }
    .form-control:focus { background-color: #fff; border-color: var(--sl-primary); box-shadow: 0 0 0 4px rgba(0, 122, 255, 0.1); }

    .payment-option { 
        cursor: pointer; transition: all 0.2s ease; border-radius: 16px !important;
        border: 2px solid var(--sl-surface) !important; margin-bottom: 12px; background: #fff; padding: 20px !important;
    }
    .payment-option:hover { border-color: #d2d2d7 !important; }
    .payment-option input[type="radio"] { display: none; }
    .payment-option.selected { border-color: var(--sl-primary) !important; background-color: rgba(0, 122, 255, 0.02); }
    .payment-icon { height: 28px; width: auto; margin-right: 15px; }

    /* LIGHT-THEMED SUMMARY STICKY */
.summary-sticky { 
    position: sticky; 
    top: 100px; 
    background: #ffffff; /* Changed from dark to white */
    color: var(--sl-secondary); /* Changed text to dark gray */
    border-radius: 28px; 
    padding: 35px; 
    box-shadow: 0 10px 40px rgba(0,0,0,0.05); /* Added premium soft shadow */
    border: 1px solid rgba(0,0,0,0.05); /* Subtle border for definition */
}

/* Adjusting labels and lines for the light background */
.summary-sticky .opacity-75 { opacity: 0.6 !important; color: #6e6e73; }
.summary-sticky hr { border-color: #f2f2f7; opacity: 1; margin: 20px 0; }
.summary-sticky .text-success { color: #34c759 !important; } /* Apple Success Green */

.btn-place-order { 
    background: var(--sl-primary); 
    color: #fff; 
    border: none; 
    border-radius: 14px; 
    padding: 16px; 
    font-weight: 700; 
    width: 100%; 
    transition: 0.3s; 
}
.btn-place-order:hover { background: #0062cc; transform: translateY(-2px); color: #fff; }
</style>

<!-- Breadcrumb Header -->
<div class="d-flex align-items-center mb-5 mt-3">
    <a href="cart.php" class="btn btn-light rounded-circle p-0 me-3 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
        <i class="bi bi-chevron-left"></i>
    </a>
    <div>
        <span class="text-secondary small fw-bold text-uppercase">Back to Bag</span>
        <h1 class="fw-bold mb-0">Checkout</h1>
    </div>
</div>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger border-0 rounded-4 p-3 mb-4 shadow-sm">
        <ul class="mb-0 small"><?php foreach ($errors as $error): ?><li><?php echo htmlspecialchars($error); ?></li><?php endforeach; ?></ul>
    </div>
<?php endif; ?>

<!-- ENSURE ACTION PATH IS CORRECT -->
<form action="../public/place_order_handler.php" method="post" id="checkout-form-main">
    <div class="row g-4">
        <!-- SHIPPING & PAYMENT -->
        <div class="col-lg-8">
            <div class="checkout-card mb-4">
                <h4 class="fw-bold mb-4">Shipping Details</h4>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="full_name" class="form-control" value="<?php echo htmlspecialchars($old_input['full_name'] ?? $_SESSION['user_full_name']); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Contact Number</label>
                        <input type="tel" name="contact_number" class="form-control" value="<?php echo htmlspecialchars($old_input['contact_number'] ?? ''); ?>" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Address</label>
                        <textarea name="shipping_address" class="form-control" rows="3" required><?php echo htmlspecialchars($old_input['shipping_address'] ?? ''); ?></textarea>
                    </div>
                </div>
            </div>

            <div class="checkout-card">
                <h4 class="fw-bold mb-4">Payment Method</h4>
                <div class="list-group">
                    <label class="list-group-item payment-option d-flex justify-content-between align-items-center" data-bs-toggle="modal" data-bs-target="#paymentModal" data-payment-type="GCash">
                        <div class="d-flex align-items-center">
                            <img src="../assets/img/payment/gcash.jpg" class="payment-icon" onerror="this.src='https://placehold.co/40x40?text=GC'">
                            <span class="fw-bold">GCash</span>
                        </div>
                        <input type="radio" name="payment_method" value="GCash" required>
                    </label>

                    <label class="list-group-item payment-option d-flex justify-content-between align-items-center" data-bs-toggle="modal" data-bs-target="#paymentModal" data-payment-type="Bank Transfer">
                        <div class="d-flex align-items-center">
                            <img src="../assets/img/payment/bdo.webp" class="payment-icon" onerror="this.src='https://placehold.co/40x40?text=Bank'">
                            <span class="fw-bold">Bank Transfer</span>
                        </div>
                        <input type="radio" name="payment_method" value="Bank Transfer">
                    </label>

                    <label class="list-group-item payment-option d-flex justify-content-between align-items-center" data-bs-toggle="modal" data-bs-target="#paymentModal" data-payment-type="COD">
                        <div class="d-flex align-items-center">
                            <img src="../assets/img/payment/cod.png" class="payment-icon" onerror="this.src='https://placehold.co/40x40?text=COD'">
                            <span class="fw-bold">Cash on Delivery</span>
                        </div>
                        <input type="radio" name="payment_method" value="COD">
                    </label>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
    <div class="summary-sticky">
        <h4 class="fw-bold mb-4">Order Summary</h4>
        
        <div class="d-flex justify-content-between mb-2">
            <span class="opacity-75 small fw-bold text-uppercase">Items Total</span>
            <span class="fw-bold">$<?php echo number_format($total_price, 2); ?></span>
        </div>
        
        <div class="d-flex justify-content-between mb-3">
            <span class="opacity-75 small fw-bold text-uppercase">Shipping</span>
            <span class="text-success fw-bold">FREE</span>
        </div>
        
        <hr>
        
        <div class="d-flex justify-content-between align-items-center mb-4 mt-2">
            <span class="fs-4 fw-bold">Total</span>
            <span class="fs-3 fw-bold text-dark">$<?php echo number_format($total_price, 2); ?></span>
        </div>
        
        <button type="submit" class="btn-place-order">Place Order</button>
        
        <div class="mt-4 text-center">
            <p class="extra-small text-muted mb-0" style="font-size: 0.75rem;">
                <i class="bi bi-shield-check me-1"></i> Shopline Secure Checkout
            </p>
        </div>
    </div>
</div>

</form>

<!-- Payment Modal -->
<div class="modal fade" id="paymentModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 rounded-4 shadow-lg">
      <div class="modal-header border-0 pb-0">
        <h5 class="modal-title fw-bold" id="modalTitle">Payment Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body text-center">
        <img src="" id="modalImage" class="img-fluid rounded-3 mb-3" style="max-height: 200px; display: none; margin: 0 auto;">
        <div id="modalBodyContent" class="small text-secondary"></div>
      </div>
      <div class="modal-footer border-0">
          <button type="button" class="btn btn-primary w-100 rounded-pill fw-bold" data-bs-dismiss="modal">Confirm Method</button>
      </div>
    </div>
  </div>
</div>

<?php 
$conn->close();
require_once '../templates/footer.php'; 
?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const paymentOptions = document.querySelectorAll('.payment-option');
    const modalTitle = document.getElementById('modalTitle');
    const modalImage = document.getElementById('modalImage');
    const modalBodyContent = document.getElementById('modalBodyContent');

    paymentOptions.forEach(option => {
        option.addEventListener('click', function () {
            // Unselect others
            paymentOptions.forEach(opt => opt.classList.remove('selected'));
            // Select this one
            this.classList.add('selected');
            this.querySelector('input[type="radio"]').checked = true;

            const type = this.getAttribute('data-payment-type');
            
            switch(type) {
                case 'GCash':
                    modalTitle.textContent = 'Pay via GCash';
                    modalImage.src = '../assets/img/payment/gcash.jpg';
                    modalImage.style.display = 'block';
                    modalBodyContent.innerHTML = `<p>Scan the Shopline QR code. Save your reference number!</p>`;
                    break;
                case 'Bank Transfer':
                    modalTitle.textContent = 'Bank Transfer';
                    modalImage.style.display = '../assets/img/payment/bdo.webp';
                    modalBodyContent.innerHTML = `<p>Shopline Retail Inc.<br>BDO Unibank: 0012 3456 7890</p>`;
                    break;
                case 'COD':
                    modalTitle.textContent = 'Cash on Delivery';
                    modalImage.style.display = '../assets/img/payment/cod.png';
                    modalBodyContent.innerHTML = `<p>Prepare exact amount for our courier upon delivery.</p>`;
                    break;
            }
        });
    });
});
</script>