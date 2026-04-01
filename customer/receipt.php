<?php
require_once '../includes/functions.php';
require_customer(); // SECURITY CHECK

require_once '../includes/db_connect.php';

// --- 1. VALIDATION AND FETCHING ORDER ---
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

// --- 2. FETCH ORDERED ITEMS ---
$items_stmt = $conn->prepare("SELECT oi.quantity, oi.price, p.name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
$items_stmt->bind_param("i", $order_id);
$items_stmt->execute();
$items_result = $items_stmt->get_result();
$order_items = [];
while ($item_row = $items_result->fetch_assoc()) { $order_items[] = $item_row; }
$items_stmt->close();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Receipt #ORD-<?php echo str_pad($order_id, 5, '0', STR_PAD_LEFT); ?> | Shopline</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --sl-primary: #007AFF;
            --sl-secondary: #1D1D1F;
            --sl-surface: #F5F5F7;
        }
        body { 
            background-color: #f8f9fa; 
            font-family: 'Inter', sans-serif; 
            color: var(--sl-secondary); 
            padding: 40px 0;
        }
        .receipt-wrapper {
            background-color: #fff;
            max-width: 850px;
            margin: 0 auto;
            padding: 60px;
            border-radius: 20px;
            box-shadow: 0 10px 50px rgba(0,0,0,0.05);
            position: relative;
        }
        .logo-img { height: 50px; margin-bottom: 10px; }
        .receipt-header h1 { font-weight: 700; letter-spacing: -1px; }
        
        .info-label { font-size: 0.75rem; text-transform: uppercase; font-weight: 700; color: #86868b; letter-spacing: 0.5px; }
        .info-value { font-weight: 600; font-size: 0.95rem; }

        .table thead th {
            background-color: var(--sl-surface);
            border: none;
            font-size: 0.75rem;
            text-transform: uppercase;
            padding: 15px;
        }
        .table tbody td { padding: 20px 15px; border-bottom: 1px solid #f2f2f7; }
        
        .total-section { background-color: var(--sl-surface); border-radius: 15px; padding: 30px; }
        
        .btn-print { background-color: var(--sl-primary); border: none; padding: 12px 25px; border-radius: 10px; font-weight: 600; }
        
        @media print {
            body { background-color: #fff; padding: 0; }
            .receipt-wrapper { box-shadow: none; border: none; max-width: 100%; padding: 20px; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>

    <div class="receipt-wrapper">
        <!-- Receipt Header -->
        <div class="row align-items-center mb-5">
            <div class="col-sm-6">
                <img src="../assets/img/Applelogo.png" alt="Shopline" class="logo-img">
                <h1 class="mb-0">Shopline</h1>
                <p class="text-secondary small">Authorized Retailer</p>
            </div>
            <div class="col-sm-6 text-sm-end">
                <h4 class="fw-bold text-primary">Electronic Receipt</h4>
                <div class="mt-3">
                    <span class="info-label">Order Reference</span><br>
                    <span class="info-value">#ORD-<?php echo str_pad($order_id, 5, '0', STR_PAD_LEFT); ?></span>
                </div>
            </div>
        </div>

        <hr class="my-5 opacity-10">

        <!-- Billing & Dates -->
        <div class="row mb-5">
            <div class="col-sm-4">
                <div class="info-label mb-1">Date Issued</div>
                <div class="info-value"><?php echo date('F d, Y', strtotime($order['created_at'])); ?></div>
            </div>
            <div class="col-sm-4">
                <div class="info-label mb-1">Payment Method</div>
                <div class="info-value"><?php echo htmlspecialchars($order['payment_method'] ?? 'Online Payment'); ?></div>
            </div>
            <div class="col-sm-4 text-sm-end">
                <div class="info-label mb-1">Customer</div>
                <div class="info-value"><?php echo htmlspecialchars($_SESSION['user_full_name']); ?></div>
            </div>
        </div>

        <!-- Table -->
        <div class="table-responsive mb-5">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Item Description</th>
                        <th class="text-center">Qty</th>
                        <th class="text-end">Unit Price</th>
                        <th class="text-end">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($order_items as $item): ?>
                    <tr>
                        <td><span class="fw-bold"><?php echo htmlspecialchars($item['name']); ?></span></td>
                        <td class="text-center"><?php echo $item['quantity']; ?></td>
                        <td class="text-end">$<?php echo number_format($item['price'], 2); ?></td>
                        <td class="text-end fw-bold">$<?php echo number_format($item['quantity'] * $item['price'], 2); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Totals & Shipping -->
        <div class="row g-4">
            <div class="col-md-6">
                <div class="info-label mb-2">Shipping Address</div>
                <p class="small text-secondary" style="white-space: pre-wrap; line-height: 1.6;"><?php echo htmlspecialchars($order['shipping_address']); ?></p>
            </div>
            <div class="col-md-5 offset-md-1">
                <div class="total-section">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-secondary small">Subtotal</span>
                        <span class="fw-bold">$<?php echo number_format($order['total_amount'], 2); ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-secondary small">Shipping</span>
                        <span class="text-success fw-bold">FREE</span>
                    </div>
                    <div class="d-flex justify-content-between border-top pt-3">
                        <span class="fw-bold h5 mb-0">Total Paid</span>
                        <span class="fw-bold h5 mb-0 text-primary">$<?php echo number_format($order['total_amount'], 2); ?></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-5 pt-5 text-center border-top">
            <p class="text-muted small">This is a system-generated receipt. Thank you for shopping with Shopline.</p>
            <p class="fw-bold small">shopline-retail.com</p>
        </div>
    </div>

    <!-- Actions -->
    <div class="text-center mt-4 no-print pb-5">
        <button onclick="window.print()" class="btn btn-primary btn-print me-2">
            <i class="bi bi-printer me-2"></i> Print Receipt
        </button>
        <a href="my_orders.php" class="btn btn-outline-secondary px-4 py-2" style="border-radius:10px;">
            Return to Orders
        </a>
    </div>

</body>
</html>