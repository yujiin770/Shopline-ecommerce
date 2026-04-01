<?php 
$page_title = 'Active Orders';
$currentAdminPage = 'orders';

require_once '../includes/functions.php';
require_admin(); // SECURITY CHECK

require_once '../templates/header_admin.php';
require_once '../templates/sidebar_admin.php';
require_once '../includes/db_connect.php';

// --- ADVANCED FILTER LOGIC (UNCHANGED) ---
$search_term = isset($_GET['search']) ? trim($_GET['search']) : '';
$status_filter = isset($_GET['status']) ? trim($_GET['status']) : '';
$start_date = isset($_GET['start_date']) ? trim($_GET['start_date']) : '';
$end_date = isset($_GET['end_date']) ? trim($_GET['end_date']) : '';

$sql = "
    SELECT o.id, o.created_at, o.total_amount, o.status, o.payment_ref_number, u.full_name 
    FROM orders o
    JOIN users u ON o.user_id = u.id
";
$conditions = ["o.status IN ('Pending', 'Packed', 'Shipped')"];
$params = [];
$types = '';
if (!empty($search_term)) { $conditions[] = "u.full_name LIKE ?"; $params[] = "%" . $search_term . "%"; $types .= 's'; }
if (!empty($status_filter)) { $conditions[] = "o.status = ?"; $params[] = $status_filter; $types .= 's'; }
if (!empty($start_date)) { $conditions[] = "DATE(o.created_at) >= ?"; $params[] = $start_date; $types .= 's'; }
if (!empty($end_date)) { $conditions[] = "DATE(o.created_at) <= ?"; $params[] = $end_date; $types .= 's'; }

if (!empty($conditions)) {
    $sql .= " WHERE " . implode(' AND ', $conditions);
}
$sql .= " ORDER BY o.created_at DESC";

$stmt = $conn->prepare($sql);
if (!empty($params)) { $stmt->bind_param($types, ...$params); }
$stmt->execute();
$result = $stmt->get_result();

$active_statuses = ['Pending', 'Packed', 'Shipped'];
?>

<style>
    .card-filter {
        background: #fff;
        border-radius: 20px;
        border: none;
        box-shadow: 0 4px 20px rgba(0,0,0,0.02);
        padding: 25px;
    }
    .card-table {
        background: #fff;
        border-radius: 24px;
        border: none;
        box-shadow: 0 10px 30px rgba(0,0,0,0.04);
        overflow: hidden;
    }
    
    .form-label { font-weight: 600; font-size: 0.75rem; color: #8e8e93; text-transform: uppercase; letter-spacing: 0.5px; }
    .form-control, .form-select {
        background-color: var(--sl-surface);
        border: 1.5px solid transparent;
        border-radius: 10px;
        padding: 10px 15px;
        font-size: 0.9rem;
    }
    .form-control:focus { border-color: var(--sl-primary); background-color: #fff; box-shadow: none; }

    /* FANTASTIC TABLE STYLING */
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

    /* STATUS PILLS */
    .status-pill {
        padding: 6px 14px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 0.75rem;
        display: inline-flex;
        align-items: center;
    }
    .pill-pending { background: #e5f1ff; color: #007AFF; }
    .pill-packed  { background: #fff8e6; color: #ffab00; }
    .pill-shipped { background: #f2f2f7; color: #5856d6; }
    
    .ref-indicator {
        width: 8px;
        height: 8px;
        background-color: #007AFF;
        border-radius: 50%;
        display: inline-block;
        margin-left: 5px;
        box-shadow: 0 0 8px rgba(0, 122, 255, 0.5);
    }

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

<div class="d-flex justify-content-between align-items-end mb-5">
    <div>
        <h1 class="fw-bold mb-1">Active Orders</h1>
        <p class="text-secondary mb-0">Manage and process ongoing customer transactions.</p>
    </div>
    <a href="manage_history.php" class="btn btn-outline-dark rounded-pill px-4 fw-bold small">
        <i class="bi bi-clock-history me-2"></i> Order History
    </a>
</div>

<!-- FILTER FORM -->
<div class="card-filter mb-4">
    <form action="manage_orders.php" method="get" id="filter-form">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Search Customer</label>
                <input type="text" name="search" class="form-control" placeholder="Type name..." value="<?php echo htmlspecialchars($search_term); ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">All Active</option>
                    <?php foreach ($active_statuses as $status): ?>
                        <option value="<?php echo $status; ?>" <?php if ($status_filter == $status) echo 'selected'; ?>><?php echo $status; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Start Date</label>
                <input type="date" name="start_date" class="form-control" value="<?php echo htmlspecialchars($start_date); ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">End Date</label>
                <input type="date" name="end_date" class="form-control" value="<?php echo htmlspecialchars($end_date); ?>">
            </div>
        </div>
    </form>
</div>

<!-- ORDERS TABLE -->
<div class="card-table">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Order Ref</th>
                    <th>Customer Name</th>
                    <th>Date & Time</th>
                    <th>Total Amount</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while($order = $result->fetch_assoc()): 
                        $status = $order['status'];
                        $pill_class = 'pill-pending';
                        if ($status === 'Packed') $pill_class = 'pill-packed';
                        if ($status === 'Shipped') $pill_class = 'pill-shipped';
                    ?>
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
                            <span class="status-pill <?php echo $pill_class; ?>">
                                <i class="bi bi-circle-fill me-2" style="font-size: 0.4rem;"></i>
                                <?php echo htmlspecialchars($order['status']); ?>
                            </span>
                            <?php if (!empty($order['payment_ref_number'])): ?>
                                <span class="ref-indicator" title="Reference number submitted"></span>
                            <?php endif; ?>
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
                            <i class="bi bi-inbox text-light display-1 d-block mb-3"></i>
                            <p class="text-secondary mb-0">No active orders found matching your criteria.</p>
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

<script>
document.addEventListener('DOMContentLoaded', function () {
    const filterForm = document.getElementById('filter-form');
    const inputs = filterForm.querySelectorAll('input, select');
    let searchTimeout;

    function submitFilterForm() { filterForm.submit(); }

    inputs.forEach(input => {
        if (input.type === 'date' || input.tagName === 'SELECT') {
            input.addEventListener('change', submitFilterForm);
        } else if (input.type === 'text') {
            input.addEventListener('keyup', () => {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(submitFilterForm, 500);
            });
        }
    });
});
</script>