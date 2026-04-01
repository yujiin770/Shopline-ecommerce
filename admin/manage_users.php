<?php 
$page_title = 'Manage Accounts';
$currentAdminPage = 'users';

require_once '../includes/functions.php';
require_admin(); 

require_once '../templates/header_admin.php';
require_once '../templates/sidebar_admin.php';
require_once '../includes/db_connect.php';

$search_term = isset($_GET['search']) ? trim($_GET['search']) : '';
$role_filter = isset($_GET['role']) ? trim($_GET['role']) : '';

$sql = "SELECT id, full_name, email, role FROM users";
$conditions = []; $params = []; $types = '';
if (!empty($search_term)) {
    $conditions[] = "(full_name LIKE ? OR email LIKE ?)";
    $params[] = "%$search_term%"; $params[] = "%$search_term%";
    $types .= 'ss';
}
if (!empty($role_filter)) { $conditions[] = "role = ?"; $params[] = $role_filter; $types .= 's'; }
if (count($conditions) > 0) { $sql .= " WHERE " . implode(' AND ', $conditions); }
$sql .= " ORDER BY id ASC";

$stmt = $conn->prepare($sql);
if (!empty($params)) { $stmt->bind_param($types, ...$params); }
$stmt->execute();
$result = $stmt->get_result();

// Handle messages from handlers
$message = $_SESSION['message'] ?? '';
$message_type = $_SESSION['message_type'] ?? 'info';
unset($_SESSION['message'], $_SESSION['message_type']);
?>

<style>
    .card-filter { background: #fff; border-radius: 20px; border: none; padding: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.02); }
    .card-table { background: #fff; border-radius: 24px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.04); overflow: hidden; }
    .form-control, .form-select { background-color: var(--sl-surface); border: 1.5px solid transparent; border-radius: 10px; padding: 10px 15px; }
    .form-control:focus { border-color: var(--sl-primary); background-color: #fff; box-shadow: none; }
    .table thead th { background-color: var(--sl-surface); color: #8e8e93; font-weight: 700; text-transform: uppercase; font-size: 0.7rem; letter-spacing: 0.8px; padding: 1.2rem 1.5rem; border: none; }
    .table tbody td { padding: 1.2rem 1.5rem; border-bottom: 1px solid #f2f2f7; vertical-align: middle; }
    .modal-content { border-radius: 28px; border: none; }
</style>

<div class="d-flex justify-content-between align-items-end mb-5">
    <div>
        <h1 class="fw-bold mb-1">User Accounts</h1>
        <p class="text-secondary mb-0">Manage system administrators and customer profiles.</p>
    </div>
    <button class="btn btn-primary rounded-pill px-4 fw-bold" data-bs-toggle="modal" data-bs-target="#addUserModal">
        <i class="bi bi-person-plus-fill me-2"></i> Add User
    </button>
</div>

<?php if ($message): ?>
    <div class="alert alert-<?php echo $message_type; ?> border-0 rounded-4 shadow-sm mb-4">
        <?php echo $message; ?>
    </div>
<?php endif; ?>

<div class="card-filter mb-4">
    <form action="manage_users.php" method="get" id="filter-form" class="row g-3 align-items-center">
        <div class="col-md-8"><input type="text" name="search" id="search-input" class="form-control border-0 bg-light" placeholder="Search by name or email..." value="<?php echo htmlspecialchars($search_term); ?>"></div>
        <div class="col-md-4">
            <select name="role" id="role-select" class="form-select border-0 bg-light">
                <option value="">All Roles</option>
                <option value="admin" <?php if($role_filter == 'admin') echo 'selected'; ?>>Admins Only</option>
                <option value="customer" <?php if($role_filter == 'customer') echo 'selected'; ?>>Customers Only</option>
            </select>
        </div>
    </form>
</div>

<div class="card-table">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4">ID</th>
                    <th>Full Name</th>
                    <th>Email Address</th>
                    <th>Role</th>
                    <th class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): 
                    $isAdmin = ($row['role'] == 'admin');
                ?>
                <tr>
                    <td class="ps-4 text-secondary small">#USR-<?php echo $row['id']; ?></td>
                    <td class="fw-bold"><?php echo htmlspecialchars($row['full_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><span class="badge rounded-pill <?php echo $isAdmin ? 'bg-success-subtle text-success' : 'bg-primary-subtle text-primary'; ?> px-3"><?php echo ucfirst($row['role']); ?></span></td>
                    <td class="text-end pe-4">
                        <?php if(!$isAdmin): ?>
                            <a href="customer_history.php?user_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-light rounded-3 me-1" title="Order History"><i class="bi bi-clock-history text-primary"></i></a>
                        <?php endif; ?>
                        
                        <!-- EDIT BUTTON -->
                        <button type="button" class="btn btn-sm btn-light rounded-3 me-1 edit-user-btn" 
                                data-bs-toggle="modal" 
                                data-bs-target="#editUserModal" 
                                data-id="<?php echo $row['id']; ?>" 
                                data-name="<?php echo htmlspecialchars($row['full_name']); ?>" 
                                data-email="<?php echo htmlspecialchars($row['email']); ?>" 
                                data-role="<?php echo $row['role']; ?>">
                            <i class="bi bi-pencil"></i>
                        </button>

                        <!-- DELETE BUTTON -->
                        <a href="../public/delete_user_handler.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-light text-danger rounded-3 delete-btn">
                            <i class="bi bi-trash3"></i>
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ADD USER MODAL -->
<div class="modal fade" id="addUserModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="../public/add_user_handler.php" method="post">
                <div class="modal-header border-0 p-4"><h5 class="fw-bold mb-0">Create New User</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body p-4 pt-0">
                    <div class="mb-3"><label class="form-label small fw-bold">Full Name</label><input type="text" class="form-control" name="fullName" required></div>
                    <div class="mb-3"><label class="form-label small fw-bold">Email</label><input type="email" class="form-control" name="email" required></div>
                    <div class="mb-3"><label class="form-label small fw-bold">Password</label><input type="password" class="form-control" name="password" required></div>
                    <div class="mb-0"><label class="form-label small fw-bold">Role</label><select class="form-select" name="role" required><option value="customer">Customer</option><option value="admin">Admin</option></select></div>
                </div>
                <div class="modal-footer border-0 p-4"><button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary rounded-pill px-4">Register User</button></div>
            </form>
        </div>
    </div>
</div>

<!-- EDIT USER MODAL -->
<div class="modal fade" id="editUserModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="../public/edit_user_handler.php" method="post">
                <div class="modal-header border-0 p-4"><h5 class="fw-bold mb-0">Edit Account Settings</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body p-4 pt-0">
                    <input type="hidden" name="id" id="edit-user-id">
                    <div class="mb-3"><label class="form-label small fw-bold">Full Name</label><input type="text" class="form-control" name="fullName" id="edit-user-name" required></div>
                    <div class="mb-3"><label class="form-label small fw-bold">Email Address</label><input type="email" class="form-control" name="email" id="edit-user-email" required></div>
                    <div class="mb-3"><label class="form-label small fw-bold">Account Role</label><select class="form-select" name="role" id="edit-user-role" required><option value="customer">Customer</option><option value="admin">Admin</option></select></div>
                    <div class="mb-0"><label class="form-label small fw-bold">New Password (Optional)</label><input type="password" class="form-control" name="password" placeholder="Leave blank to keep current"></div>
                </div>
                <div class="modal-footer border-0 p-4"><button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Discard</button><button type="submit" class="btn btn-primary rounded-pill px-4">Save Changes</button></div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const filterForm = document.getElementById('filter-form');
    
    // Auto-submit on change
    document.getElementById('role-select').addEventListener('change', () => filterForm.submit());
    
    // Auto-submit on search (delay)
    document.getElementById('search-input').addEventListener('keyup', () => { 
        clearTimeout(window.t); 
        window.t = setTimeout(() => filterForm.submit(), 500); 
    });

    // --- POPULATE EDIT MODAL LOGIC ---
    const editButtons = document.querySelectorAll('.edit-user-btn');
    editButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('edit-user-id').value = this.dataset.id;
            document.getElementById('edit-user-name').value = this.dataset.name;
            document.getElementById('edit-user-email').value = this.dataset.email;
            document.getElementById('edit-user-role').value = this.dataset.role;
        });
    });

    // --- DELETE CONFIRMATION LOGIC ---
    const deleteButtons = document.querySelectorAll('.delete-btn');
    deleteButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const deleteUrl = this.href;

            Swal.fire({
                title: 'Delete User Account?',
                text: "This will permanently remove this user from the system.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ff3b30',
                cancelButtonColor: '#8e8e93',
                confirmButtonText: 'Yes, Delete',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = deleteUrl;
                }
            });
        });
    });
});
</script>

<?php 
$stmt->close();
$conn->close();
require_once '../templates/footer.php'; 
?>