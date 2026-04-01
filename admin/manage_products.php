<?php 
$page_title = 'Manage Products';
$currentAdminPage = 'products';

require_once '../includes/functions.php';
require_admin(); // SECURITY CHECK

require_once '../templates/header_admin.php';
require_once '../templates/sidebar_admin.php';
require_once '../includes/db_connect.php';

// --- DATA FETCHING LOGIC (UNCHANGED) ---
$search_term = isset($_GET['search']) ? trim($_GET['search']) : '';
$category_filter = isset($_GET['category']) ? (int)$_GET['category'] : 0;

$categories_result = $conn->query("SELECT * FROM categories ORDER BY name ASC");
$categories = [];
while ($cat_row = $categories_result->fetch_assoc()) { $categories[] = $cat_row; }

$sql = "SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id";
$conditions = []; $params = []; $types = '';
if (!empty($search_term)) { $conditions[] = "p.name LIKE ?"; $params[] = "%" . $search_term . "%"; $types .= 's'; }
if ($category_filter > 0) { $conditions[] = "p.category_id = ?"; $params[] = $category_filter; $types .= 'i'; }
if (count($conditions) > 0) { $sql .= " WHERE " . implode(' AND ', $conditions); }
$sql .= " ORDER BY p.id DESC";

$stmt = $conn->prepare($sql);
if (!empty($params)) { $stmt->bind_param($types, ...$params); }
$stmt->execute();
$result = $stmt->get_result();

$message = ''; $message_type = '';
if(isset($_SESSION['message'])) {
    $message = $_SESSION['message']; $message_type = $_SESSION['message_type'];
    unset($_SESSION['message'], $_SESSION['message_type']);
}
?>

<style>
    /* PREMIUM LAYOUT STYLES */
    .card-main { background: #fff; border-radius: 24px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.04); overflow: hidden; }
    .card-filter { background: #fff; border-radius: 20px; border: none; padding: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.02); }

    .form-control, .form-select { 
        background-color: var(--sl-surface); border: 1.5px solid transparent; border-radius: 10px; padding: 10px 15px; font-size: 0.9rem;
    }
    .form-control:focus { border-color: var(--sl-primary); background-color: #fff; box-shadow: none; }

    /* TABLE STYLING */
    .table thead th { background-color: var(--sl-surface); color: #8e8e93; font-weight: 700; text-transform: uppercase; font-size: 0.7rem; letter-spacing: 0.8px; padding: 1.2rem 1rem; border: none; }
    .table tbody td { padding: 1rem; border-bottom: 1px solid #f2f2f7; vertical-align: middle; }
    
    .product-thumb { width: 50px; height: 50px; border-radius: 10px; object-fit: contain; background: var(--sl-surface); padding: 5px; }
    
    .cat-badge { background: #e5f1ff; color: #007AFF; font-weight: 700; font-size: 0.7rem; padding: 5px 12px; border-radius: 50px; }
    .stock-badge { font-weight: 700; font-size: 0.85rem; }
    .stock-low { color: #ff3b30; }
    
    /* MODAL STYLES */
    .modal-content { border-radius: 28px; border: none; }
    .modal-header { border-bottom: 1px solid #f2f2f7; padding: 1.5rem 2rem; }
    .modal-body { padding: 2rem; }
    .modal-footer { border-top: 1px solid #f2f2f7; padding: 1.5rem 2rem; }
</style>

<!-- HEADER SECTION -->
<div class="d-flex justify-content-between align-items-end mb-5">
    <div>
        <h1 class="fw-bold mb-1">Product Inventory</h1>
        <p class="text-secondary mb-0">Add, edit, and manage your Shopline retail collection.</p>
    </div>
    <button type="button" class="btn btn-primary rounded-pill px-4 fw-bold" data-bs-toggle="modal" data-bs-target="#addProductModal">
        <i class="bi bi-plus-lg me-2"></i> Add Product
    </button>
</div>

<?php if ($message): ?>
    <div class="alert alert-<?php echo $message_type; ?> border-0 rounded-4 shadow-sm mb-4">
        <i class="bi bi-info-circle me-2"></i> <?php echo $message; ?>
    </div>
<?php endif; ?>

<!-- FILTER SECTION -->
<div class="card-filter mb-4">
    <form action="manage_products.php" method="get" id="filter-form" class="row g-3 align-items-center">
        <div class="col-md-8">
            <div class="input-group">
                <span class="input-group-text bg-transparent border-0 pe-0 text-secondary"><i class="bi bi-search"></i></span>
                <input type="text" name="search" id="search-input" class="form-control border-0 bg-transparent" placeholder="Search product name..." value="<?php echo htmlspecialchars($search_term); ?>">
            </div>
        </div>
        <div class="col-md-4">
            <select name="category" id="category-select" class="form-select border-0">
                <option value="0">All Categories</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?php echo $category['id']; ?>" <?php if ($category_filter == $category['id']) echo 'selected'; ?>><?php echo htmlspecialchars($category['name']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </form>
</div>

<!-- PRODUCTS TABLE -->
<div class="card-main">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th style="width: 80px;">ID</th>
                    <th style="width: 100px;">Visual</th>
                    <th>Product Details</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th class="text-end">Options</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): 
                        $imageUrl = !empty($row["image_url"]) ? "/Shopline/assets/img/products/" . htmlspecialchars($row["image_url"]) : "/Shopline/assets/img/watch_placeholder.png";
                        $low_stock = $row['stock'] <= 5;
                    ?>
                        <tr>
                            <td class="text-secondary small">#<?php echo str_pad($row['id'], 4, '0', STR_PAD_LEFT); ?></td>
                            <td><img src="<?php echo $imageUrl; ?>" class="product-thumb" alt="Product"></td>
                            <td><span class="fw-bold text-dark"><?php echo htmlspecialchars($row['name']); ?></span></td>
                            <td><span class="cat-badge text-uppercase"><?php echo htmlspecialchars($row["category_name"] ?? 'General'); ?></span></td>
                            <td><span class="fw-bold text-dark">$<?php echo number_format($row["price"], 2); ?></span></td>
                            <td>
                                <span class="stock-badge <?php echo $low_stock ? 'stock-low' : 'text-dark'; ?>">
                                    <?php echo $row['stock']; ?> 
                                    <?php if($low_stock) echo '<i class="bi bi-exclamation-triangle ms-1"></i>'; ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <button type="button" class="btn btn-sm btn-light border-0 rounded-3 edit-btn me-1" 
                                    data-bs-toggle="modal" data-bs-target="#editProductModal" 
                                    data-id="<?php echo $row['id']; ?>" 
                                    data-name="<?php echo htmlspecialchars($row['name']); ?>" 
                                    data-description="<?php echo htmlspecialchars($row['description']); ?>" 
                                    data-price="<?php echo $row['price']; ?>" 
                                    data-stock="<?php echo $row['stock']; ?>" 
                                    data-category="<?php echo $row['category_id']; ?>">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <a href="../public/delete_product_handler.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-light text-danger border-0 rounded-3 delete-btn">
                                    <i class="bi bi-trash3"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="7" class="text-center py-5 text-secondary">No products found matching your inventory.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ADD PRODUCT MODAL -->
<div class="modal fade" id="addProductModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form action="../public/add_product_handler.php" method="post" enctype="multipart/form-data">
        <div class="modal-header"><h5 class="fw-bold mb-0">New Inventory Entry</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Name</label><input type="text" name="name" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label">Category</label>
                <select name="category_id" class="form-select" required><option value="">Select...</option><?php foreach ($categories as $cat): ?><option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option><?php endforeach; ?></select>
            </div>
            <div class="col-12"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="3"></textarea></div>
            <div class="col-md-6"><label class="form-label">Price ($)</label><input type="number" name="price" class="form-control" step="0.01" required></div>
            <div class="col-md-6"><label class="form-label">Available Stock</label><input type="number" name="stock" class="form-control" required></div>
            <div class="col-12"><label class="form-label">Product Image</label><input type="file" name="image" class="form-control" accept="image/*"></div>
          </div>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary rounded-pill px-4">Create Product</button></div>
      </form>
    </div>
  </div>
</div>

<!-- EDIT PRODUCT MODAL -->
<div class="modal fade" id="editProductModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form action="../public/edit_product_handler.php" method="post" enctype="multipart/form-data">
        <div class="modal-header"><h5 class="fw-bold mb-0">Modify Product Data</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
          <input type="hidden" name="id" id="edit-id">
          <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Name</label><input type="text" name="name" id="edit-name" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label">Category</label>
                <select name="category_id" id="edit-category" class="form-select" required><?php foreach ($categories as $cat): ?><option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option><?php endforeach; ?></select>
            </div>
            <div class="col-12"><label class="form-label">Description</label><textarea name="description" id="edit-description" class="form-control" rows="3"></textarea></div>
            <div class="col-md-6"><label class="form-label">Price ($)</label><input type="number" name="price" id="edit-price" class="form-control" step="0.01" required></div>
            <div class="col-md-6"><label class="form-label">Stock</label><input type="number" name="stock" id="edit-stock" class="form-control" required></div>
            <div class="col-12"><label class="form-label">New Image (Optional)</label><input type="file" name="image" class="form-control" accept="image/*"></div>
          </div>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Discard</button><button type="submit" class="btn btn-primary rounded-pill px-4">Save Changes</button></div>
      </form>
    </div>
  </div>
</div>

<?php 
$conn->close();
require_once '../templates/footer.php'; 
?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const filterForm = document.getElementById('filter-form');
    const searchInput = document.getElementById('search-input');
    const categorySelect = document.getElementById('category-select');
    let searchTimeout;

    categorySelect.addEventListener('change', () => filterForm.submit());
    searchInput.addEventListener('keyup', () => {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => filterForm.submit(), 500);
    });

    // Populate Edit Modal
    document.querySelectorAll('.edit-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('edit-id').value = this.dataset.id;
            document.getElementById('edit-name').value = this.dataset.name;
            document.getElementById('edit-description').value = this.dataset.description;
            document.getElementById('edit-price').value = this.dataset.price;
            document.getElementById('edit-stock').value = this.dataset.stock;
            document.getElementById('edit-category').value = this.dataset.category;
        });
    });

    // Delete Confirmation (Consistency with rest of app)
    document.querySelectorAll('.delete-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const url = this.href;
            Swal.fire({
                title: 'Delete Product?',
                text: 'This action cannot be undone and may affect active orders.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ff3b30',
                cancelButtonColor: '#007aff',
                confirmButtonText: 'Yes, Delete'
            }).then(res => { if (res.isConfirmed) window.location.href = url; });
        });
    });
});
</script>