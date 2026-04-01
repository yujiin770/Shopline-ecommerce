<?php 
$page_title = 'Sales Reports';
$currentAdminPage = 'reports';

require_once '../includes/functions.php';
require_admin(); // SECURITY CHECK

require_once '../templates/header_admin.php';
require_once '../templates/sidebar_admin.php';
require_once '../includes/db_connect.php';

// --- DATA LOGIC (Unchanged) ---
$revenue_query = "SELECT SUM(total_amount) as total FROM orders WHERE status != 'Cancelled'";
$total_revenue = $conn->query($revenue_query)->fetch_assoc()['total'] ?? 0;

$orders_query = "SELECT COUNT(*) as total FROM orders";
$total_orders = $conn->query($orders_query)->fetch_assoc()['total'] ?? 0;

$users_query = "SELECT COUNT(*) as total FROM users WHERE role = 'customer'";
$total_customers = $conn->query($users_query)->fetch_assoc()['total'] ?? 0;

$products_query = "SELECT SUM(stock) as total FROM products";
$total_stock = $conn->query($products_query)->fetch_assoc()['total'] ?? 0;

$sales_sql = "SELECT o.id, u.full_name, o.total_amount, o.status, o.created_at 
              FROM orders o 
              JOIN users u ON o.user_id = u.id 
              ORDER BY o.created_at DESC LIMIT 10";
$sales_result = $conn->query($sales_sql);
?>

<style>
    /* PREMIUM REPORT STYLES */
    .report-kpi-card {
        background: #fff;
        border-radius: 20px;
        border: none;
        box-shadow: 0 4px 20px rgba(0,0,0,0.02);
        padding: 25px;
        height: 100%;
        transition: transform 0.2s;
    }
    .report-kpi-card:hover { transform: translateY(-5px); }

    .icon-box {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        margin-bottom: 15px;
    }

    .card-main {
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

    /* STATUS PILLS (Consistent with Orders Page) */
    .status-pill {
        padding: 6px 14px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 0.75rem;
        display: inline-flex;
        align-items: center;
    }
    .pill-Pending   { background: #e5f1ff; color: #007AFF; }
    .pill-Packed    { background: #fff8e6; color: #ffab00; }
    .pill-Shipped   { background: #f2f2f7; color: #5856d6; }
    .pill-Delivered { background: #e8f5e9; color: #2e7d32; }
    .pill-Cancelled { background: #ffebee; color: #ff3b30; }

    @media print {
        .sidebar, .mobile-header, .btn-print { display: none !important; }
        .content-wrapper { margin-left: 0 !important; padding: 0 !important; }
        .report-kpi-card { border: 1px solid #eee; box-shadow: none; }
    }
</style>

<!-- HEADER SECTION -->
<div class="d-flex justify-content-between align-items-end mb-5 mt-2">
    <div>
        <h1 class="fw-bold mb-1">Sales Reports</h1>
        <p class="text-secondary mb-0">Comprehensive overview of Shopline's commercial performance.</p>
    </div>
    <button onclick="window.print()" class="btn btn-outline-dark rounded-pill px-4 fw-bold small btn-print">
        <i class="bi bi-printer me-2"></i> Export PDF
    </button>
</div>

<!-- KPI ROW -->
<div class="row g-4 mb-5">
    <!-- Revenue -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="report-kpi-card">
            <div class="icon-box" style="background: #e8f5e9; color: #2e7d32;"><i class="bi bi-currency-dollar"></i></div>
            <small class="text-secondary fw-bold text-uppercase" style="font-size: 0.65rem; letter-spacing: 0.5px;">Gross Revenue</small>
            <h3 class="fw-bold mb-0 text-dark mt-1">$<?php echo number_format($total_revenue, 2); ?></h3>
        </div>
    </div>

    <!-- Orders -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="report-kpi-card">
            <div class="icon-box" style="background: #e5f1ff; color: #007AFF;"><i class="bi bi-cart-check"></i></div>
            <small class="text-secondary fw-bold text-uppercase" style="font-size: 0.65rem; letter-spacing: 0.5px;">Total Orders</small>
            <h3 class="fw-bold mb-0 text-dark mt-1"><?php echo number_format($total_orders); ?></h3>
        </div>
    </div>

    <!-- Customers -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="report-kpi-card">
            <div class="icon-box" style="background: #f3e5f5; color: #7b1fa2;"><i class="bi bi-people"></i></div>
            <small class="text-secondary fw-bold text-uppercase" style="font-size: 0.65rem; letter-spacing: 0.5px;">Customer Base</small>
            <h3 class="fw-bold mb-0 text-dark mt-1"><?php echo number_format($total_customers); ?></h3>
        </div>
    </div>

    <!-- Stock -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="report-kpi-card">
            <div class="icon-box" style="background: #fff8e6; color: #ffab00;"><i class="bi bi-box-seam"></i></div>
            <small class="text-secondary fw-bold text-uppercase" style="font-size: 0.65rem; letter-spacing: 0.5px;">Inventory Level</small>
            <h3 class="fw-bold mb-0 text-dark mt-1"><?php echo number_format($total_stock); ?></h3>
        </div>
    </div>
</div>

<!-- DATA TABLE -->
<div class="card-main">
    <div class="p-4 border-bottom">
        <h5 class="fw-bold mb-0">Recent Transactions Audit</h5>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Ref ID</th>
                    <th>Customer Identity</th>
                    <th>Transaction Value</th>
                    <th>Status</th>
                    <th class="text-end">Execution Date</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($sales_result && $sales_result->num_rows > 0): ?>
                    <?php while($row = $sales_result->fetch_assoc()): ?>
                        <tr>
                            <td class="text-secondary small">#ORD-<?php echo str_pad($row['id'], 5, '0', STR_PAD_LEFT); ?></td>
                            <td><span class="fw-bold text-dark"><?php echo htmlspecialchars($row['full_name']); ?></span></td>
                            <td><span class="fw-bold text-dark">$<?php echo number_format($row['total_amount'], 2); ?></span></td>
                            <td>
                                <span class="status-pill pill-<?php echo $row['status']; ?>">
                                    <i class="bi bi-circle-fill me-2" style="font-size: 0.4rem;"></i>
                                    <?php echo $row['status']; ?>
                                </span>
                            </td>
                            <td class="text-end text-secondary small">
                                <?php echo date('M d, Y', strtotime($row['created_at'])); ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <p class="text-secondary mb-0">No historical transaction data available.</p>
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