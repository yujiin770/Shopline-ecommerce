<?php 
$page_title = 'Overview';
$currentAdminPage = 'dashboard';

require_once '../includes/functions.php';
require_admin(); 

require_once '../templates/header_admin.php';
require_once '../templates/sidebar_admin.php';
require_once '../includes/db_connect.php';

// --- DATA FETCHING ---
$total_sales = $conn->query("SELECT SUM(total_amount) as total FROM orders WHERE status = 'Delivered'")->fetch_assoc()['total'] ?? 0;
$pending_orders = $conn->query("SELECT COUNT(id) as count FROM orders WHERE status = 'Pending'")->fetch_assoc()['count'] ?? 0;
$active_products = $conn->query("SELECT COUNT(id) as count FROM products WHERE stock > 0")->fetch_assoc()['count'] ?? 0;
$recent_orders = $conn->query("SELECT o.id, o.total_amount, u.full_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 5");

$chart_labels = []; $chart_data = [];
for ($i = 6; $i >= 0; $i--) { 
    $date = date('Y-m-d', strtotime("-$i days"));
    $chart_labels[] = date('M d', strtotime($date));
    $daily = $conn->query("SELECT SUM(total_amount) as total FROM orders WHERE DATE(created_at) = '$date' AND status != 'Cancelled'")->fetch_assoc()['total'] ?? 0;
    $chart_data[] = (float)$daily;
}
?>

<style>
    /* --- FANTASTIC ANIMATIONS --- */
    
    /* 1. The Entrance Animation */
    @keyframes revealUp {
        from { opacity: 0; transform: translateY(30px) scale(0.98); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }

    .reveal {
        opacity: 0;
        animation: revealUp 0.8s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
    }

    /* Staggered Delays */
    .delay-1 { animation-delay: 0.1s; }
    .delay-2 { animation-delay: 0.2s; }
    .delay-3 { animation-delay: 0.3s; }
    .delay-4 { animation-delay: 0.4s; }
    .delay-5 { animation-delay: 0.5s; }

    /* 2. Premium Card Interactions */
    .card-premium {
        background: #fff;
        border-radius: 24px;
        border: none;
        box-shadow: 0 10px 30px rgba(0,0,0,0.03);
        padding: 1.5rem;
        height: 100%;
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        position: relative;
        overflow: hidden;
    }

    /* Hover "Lift" effect with subtle glow */
    .card-premium:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(0, 122, 255, 0.1);
    }

    /* 3. Icon Pulse Animation */
    .kpi-icon-circle {
        width: 55px; height: 55px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        margin-right: 1.2rem;
        transition: transform 0.5s ease;
    }
    .card-premium:hover .kpi-icon-circle {
        transform: rotate(15deg) scale(1.1);
    }

    /* 4. Recent Activity Row Transition */
    .activity-item {
        transition: background 0.3s ease, padding-left 0.3s ease;
        border-radius: 12px;
        margin: 0 -10px;
        padding: 12px 10px;
    }
    .activity-item:hover {
        background: var(--sl-surface);
        padding-left: 15px;
    }

    .btn-view-all {
        transition: all 0.3s ease;
        background: var(--sl-surface);
        border: none;
    }
    .btn-view-all:hover {
        background: var(--sl-secondary);
        color: white !important;
        letter-spacing: 1px;
    }
</style>

<div class="mb-5 mt-2 reveal">
    <h1 class="fw-bold mb-1">Store Overview</h1>
    <p class="text-secondary">Welcome back, Administrator. Here is your Shopline summary.</p>
</div>

<!-- KPI CARDS SECTION -->
<div class="row g-4 mb-5">
    <div class="col-md-4">
        <div class="card-premium d-flex align-items-center reveal delay-1">
            <div class="kpi-icon-circle" style="background: #e5f1ff; color: #007AFF;">
                <i class="bi bi-wallet2 fs-4"></i>
            </div>
            <div>
                <small class="text-secondary fw-bold text-uppercase" style="font-size: 0.65rem; letter-spacing: 1px;">Revenue</small>
                <h3 class="fw-bold mb-0 text-dark">$<?php echo number_format($total_sales, 2); ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-premium d-flex align-items-center reveal delay-2">
            <div class="kpi-icon-circle" style="background: #fff8e6; color: #ffab00;">
                <i class="bi bi-clock-history fs-4"></i>
            </div>
            <div>
                <small class="text-secondary fw-bold text-uppercase" style="font-size: 0.65rem; letter-spacing: 1px;">Orders</small>
                <h3 class="fw-bold mb-0 text-dark"><?php echo $pending_orders; ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-premium d-flex align-items-center reveal delay-3">
            <div class="kpi-icon-circle" style="background: #e6f9f5; color: #00b894;">
                <i class="bi bi-box-seam fs-4"></i>
            </div>
            <div>
                <small class="text-secondary fw-bold text-uppercase" style="font-size: 0.65rem; letter-spacing: 1px;">In Stock</small>
                <h3 class="fw-bold mb-0 text-dark"><?php echo $active_products; ?></h3>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- CHART SECTION -->
    <div class="col-lg-8 reveal delay-4">
        <div class="card-premium">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold mb-0">Sales Performance</h5>
                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1">Last 7 Days</span>
            </div>
            <div style="height: 350px;">
                <canvas id="salesChart"></canvas>
            </div>
        </div>
    </div>
    
    <!-- RECENT ACTIVITY -->
    <div class="col-lg-4 reveal delay-5">
        <div class="card-premium d-flex flex-column">
            <h5 class="fw-bold mb-4">Recent Transactions</h5>
            <div class="flex-grow-1">
                <?php while($order = $recent_orders->fetch_assoc()): ?>
                    <div class="activity-item d-flex justify-content-between align-items-center border-bottom border-light">
                        <div>
                            <div class="fw-bold small text-dark">#ORD-<?php echo str_pad($order['id'], 5, '0', STR_PAD_LEFT); ?></div>
                            <div class="text-secondary" style="font-size: 0.7rem;"><?php echo htmlspecialchars($order['full_name']); ?></div>
                        </div>
                        <div class="fw-bold text-primary">$<?php echo number_format($order['total_amount']); ?></div>
                    </div>
                <?php endwhile; ?>
            </div>
            <a href="manage_orders.php" class="btn btn-view-all w-100 rounded-pill fw-bold small mt-4 py-3">
                VIEW ALL ORDERS
            </a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('salesChart').getContext('2d');
    
    // Smooth Gradient for Chart
    const gradient = ctx.createLinearGradient(0, 0, 0, 350);
    gradient.addColorStop(0, 'rgba(0, 122, 255, 0.15)');
    gradient.addColorStop(1, 'rgba(0, 122, 255, 0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($chart_labels); ?>,
            datasets: [{
                data: <?php echo json_encode($chart_data); ?>,
                borderColor: '#007AFF',
                borderWidth: 4,
                tension: 0.4,
                fill: true,
                backgroundColor: gradient,
                pointRadius: 0,
                pointHoverRadius: 7,
                pointHoverBackgroundColor: '#fff',
                pointHoverBorderColor: '#007AFF',
                pointHoverBorderWidth: 3
            }]
        },
        options: {
            maintainAspectRatio: false,
            animation: {
                duration: 2000,
                easing: 'easeOutQuart'
            },
            plugins: { legend: { display: false } },
            scales: {
                y: { 
                    beginAtZero: true, 
                    grid: { color: '#f2f2f7', borderDash: [5, 5] },
                    ticks: { color: '#8e8e93', font: { size: 11 } }
                },
                x: { grid: { display: false }, ticks: { color: '#8e8e93', font: { size: 11 } } }
            }
        }
    });
});
</script>

<?php 
$conn->close();
require_once '../templates/footer.php'; 
?>