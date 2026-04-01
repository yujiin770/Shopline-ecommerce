<?php
$page_title = 'Shopping Bag';
$currentCustomerPage = 'cart';

require_once '../includes/functions.php';
require_customer(); // SECURITY CHECK

require_once '../templates/header_customer.php';
require_once '../templates/sidebar_customer.php'; // This is your horizontal navbar
require_once '../includes/db_connect.php';

$cart_items = [];
if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    $product_ids = array_keys($_SESSION['cart']);
    if (!empty($product_ids)) {
        $ids_string = implode(',', array_fill(0, count($product_ids), '?'));
        $stmt = $conn->prepare("
            SELECT p.id, p.name, p.price, p.image_url, p.stock, c.name as category_name 
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.id
            WHERE p.id IN ($ids_string)
        ");
        $types = str_repeat('i', count($product_ids));
        $params = $product_ids;
        $bind_params = []; $bind_params[] = &$types;
        for ($i = 0; $i < count($params); $i++) { $bind_params[] = &$params[$i]; }
        call_user_func_array([$stmt, 'bind_param'], $bind_params);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $row['quantity'] = $_SESSION['cart'][$row['id']];
            $cart_items[] = $row;
        }
        $stmt->close();
    }
}
?>

<style>
    .cart-card {
        background: #ffffff;
        border-radius: 28px;
        border: none;
        box-shadow: 0 10px 40px rgba(0,0,0,0.04);
    }
    .summary-card {
        background: #ffffff;
        border-radius: 28px;
        border: none;
        box-shadow: 0 10px 40px rgba(0,0,0,0.04);
        position: sticky;
        top: 100px;
    }
    .item-row {
        padding: 25px 0;
        border-bottom: 1px solid #f2f2f7;
    }
    .item-row:last-child { border-bottom: none; }
    
    .product-img-wrapper {
        background: var(--sl-surface);
        border-radius: 18px;
        padding: 10px;
        width: 100px;
        height: 100px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .qty-control {
        background: var(--sl-surface);
        border-radius: 50px;
        padding: 5px;
        display: inline-flex;
        align-items: center;
    }
    .qty-btn {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        border: none;
        background: #fff;
        color: var(--sl-secondary);
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        transition: 0.2s;
    }
    .qty-btn:disabled { opacity: 0.5; box-shadow: none; }
    .qty-btn:hover:not(:disabled) { transform: scale(1.1); }

    .btn-checkout {
        background: var(--sl-primary);
        color: #fff;
        border: none;
        border-radius: 16px;
        padding: 16px;
        font-weight: 600;
        transition: 0.3s;
    }
    .btn-checkout:hover:not(:disabled) { background: #0062cc; transform: translateY(-2px); }
    
    .form-check-input:checked { background-color: var(--sl-primary); border-color: var(--sl-primary); }
</style>

<div class="mb-5">
    <h1 class="fw-bold mb-1">Shopping Bag</h1>
    <p class="text-secondary">Review your items before checking out.</p>
</div>

<?php if (isset($_SESSION['message'])): ?>
    <div class="alert alert-<?php echo $_SESSION['message_type'] ?? 'success'; ?> border-0 rounded-4 shadow-sm mb-4">
        <i class="bi bi-info-circle me-2"></i> <?php echo $_SESSION['message']; unset($_SESSION['message'], $_SESSION['message_type']); ?>
    </div>
<?php endif; ?>

<div class="row g-4">
    <!-- Items Section -->
    <div class="col-lg-8">
        <div class="cart-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="select-all-checkbox">
                    <label class="form-check-label fw-semibold ms-2" for="select-all-checkbox">
                        Select all items (<?php echo count($cart_items); ?>)
                    </label>
                </div>
                <?php if (!empty($cart_items)): ?>
                    <span class="text-muted small">Free Shipping applied</span>
                <?php endif; ?>
            </div>

            <?php if (!empty($cart_items)): ?>
                <?php foreach ($cart_items as $item): 
                    $img = !empty($item["image_url"]) ? "/Shopline/assets/img/products/" . $item["image_url"] : "/Shopline/assets/img/watch_placeholder.png";
                ?>
                <div class="item-row row align-items-center">
                    <div class="col-1 text-center">
                        <input class="form-check-input item-checkbox" type="checkbox" 
                               value="<?php echo $item['id']; ?>" 
                               data-price="<?php echo $item['price']; ?>" 
                               data-quantity="<?php echo $item['quantity']; ?>">
                    </div>
                    <div class="col-3 col-md-2">
                        <div class="product-img-wrapper">
                            <img src="<?php echo $img; ?>" class="img-fluid" alt="product">
                        </div>
                    </div>
                    <div class="col-8 col-md-4">
                        <h6 class="fw-bold mb-1"><?php echo htmlspecialchars($item['name']); ?></h6>
                        <span class="badge bg-light text-secondary rounded-pill fw-normal"><?php echo htmlspecialchars($item['category_name']); ?></span>
                    </div>
                    <div class="col-6 col-md-3 mt-3 mt-md-0 text-center">
                        <form action="../public/update_cart_handler.php" method="post" class="qty-control">
                            <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                            <button type="submit" name="action" value="decrease" class="qty-btn" <?php if ($item['quantity'] <= 1) echo 'disabled'; ?>><i class="bi bi-dash"></i></button>
                            <span class="px-3 fw-bold"><?php echo $item['quantity']; ?></span>
                            <button type="submit" name="action" value="increase" class="qty-btn" <?php if ($item['quantity'] >= $item['stock']) echo 'disabled'; ?>><i class="bi bi-plus"></i></button>
                        </form>
                    </div>
                    <div class="col-6 col-md-2 mt-3 mt-md-0 text-end">
                        <div class="fw-bold fs-5 mb-1">$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></div>
                        <a href="../public/remove_from_cart_handler.php?id=<?php echo $item['id']; ?>" class="text-danger text-decoration-none small remove-item-btn">
                            <i class="bi bi-trash3 me-1"></i> Remove
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-center py-5">
                    <div class="mb-4">
                        <i class="bi bi-bag-x text-light" style="font-size: 5rem;"></i>
                    </div>
                    <h4 class="fw-bold">Your bag is empty.</h4>
                    <p class="text-secondary">Items you add to your bag will appear here.</p>
                    <a href="shop.php" class="btn btn-primary px-4 py-2 rounded-pill mt-3">Continue Shopping</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Summary Section -->
    <div class="col-lg-4">
        <div class="summary-card p-4">
            <h4 class="fw-bold mb-4">Summary</h4>
            <div class="d-flex justify-content-between mb-3">
                <span class="text-secondary">Subtotal (<span id="selected-items-count">0</span> items)</span>
                <span class="fw-semibold" id="subtotal-price">$0.00</span>
            </div>
            <div class="d-flex justify-content-between mb-3">
                <span class="text-secondary">Shipping</span>
                <span class="text-success fw-semibold">FREE</span>
            </div>
            <div class="d-flex justify-content-between mb-4 border-top pt-3 mt-2">
                <span class="fs-5 fw-bold">Total</span>
                <span class="fs-4 fw-bold text-primary" id="total-price">$0.00</span>
            </div>
            
            <form action="checkout.php" method="post" id="checkout-form">
    <input type="hidden" name="selected_items" id="selected-items-input">
    <button type="submit" id="checkout-btn" class="btn btn-checkout w-100" disabled>Check Out</button>
</form>
            
            <div class="mt-4 text-center">
                <p class="text-secondary extra-small">
                    <i class="bi bi-shield-lock me-1"></i> Secure Checkout Guaranteed
                </p>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const selectAll = document.getElementById('select-all-checkbox');
    const checkboxes = document.querySelectorAll('.item-checkbox');
    const subtotalEl = document.getElementById('subtotal-price');
    const totalEl = document.getElementById('total-price');
    const countEl = document.getElementById('selected-items-count');
    const checkoutBtn = document.getElementById('checkout-btn');
    const selectedInput = document.getElementById('selected-items-input');

    function update() {
        let subtotal = 0;
        let count = 0;
        let ids = [];

        checkboxes.forEach(cb => {
            if (cb.checked) {
                subtotal += parseFloat(cb.dataset.price) * parseInt(cb.dataset.quantity);
                count++;
                ids.push(cb.value);
            }
        });

        const formatted = '$' + subtotal.toLocaleString(undefined, { minimumFractionDigits: 2 });
        subtotalEl.textContent = formatted;
        totalEl.textContent = formatted;
        countEl.textContent = count;
        checkoutBtn.disabled = count === 0;
        selectedInput.value = ids.join(',');
    }

    selectAll?.addEventListener('change', function() {
        checkboxes.forEach(cb => cb.checked = this.checked);
        update();
    });

    checkboxes.forEach(cb => {
        cb.addEventListener('change', () => {
            if (!cb.checked) selectAll.checked = false;
            else if ([...checkboxes].every(c => c.checked)) selectAll.checked = true;
            update();
        });
    });

    // Remove Confirmation
    document.querySelectorAll('.remove-item-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const url = this.href;
            Swal.fire({
                title: 'Remove item?',
                text: 'Are you sure you want to remove this product from your bag?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ff3b30',
                cancelButtonColor: '#007aff',
                confirmButtonText: 'Yes, remove'
            }).then(res => { if (res.isConfirmed) window.location.href = url; });
        });
    });

    update();
});
</script>

<?php 
$conn->close();
require_once '../templates/footer.php'; 
?>