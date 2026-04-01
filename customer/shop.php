<?php 
$page_title = 'Shop Tech';
$currentCustomerPage = 'shop';

require_once '../includes/functions.php';
require_customer(); // SECURITY CHECK

require_once '../templates/header_customer.php';
require_once '../templates/sidebar_customer.php';
require_once '../includes/db_connect.php';

// --- DATA FETCHING ---
$search_term = isset($_GET['search']) ? trim($_GET['search']) : '';
$category_filter = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$categories_result = $conn->query("SELECT * FROM categories ORDER BY name ASC");

$sql = "SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.stock > 0";
if(!empty($search_term)) { $sql .= " AND p.name LIKE '%$search_term%'"; }
if($category_filter > 0) { $sql .= " AND p.category_id = $category_filter"; }
$sql .= " ORDER BY p.id DESC";
$result = $conn->query($sql);
?>

<style>
    /* PREVENT LAYOUT SHIFT */
    .content-wrapper { padding-top: 2rem !important; }

    /* MOBILE-FRIENDLY SEARCH BAR (LAZADA/SHOPEE STYLE) */
    .search-container {
        background: #fff;
        border-radius: 12px;
        padding: 6px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        border: 1px solid #f0f0f0;
        transition: all 0.3s ease;
    }
    .search-container:focus-within {
        border-color: var(--sl-primary);
        box-shadow: 0 4px 25px rgba(0, 122, 255, 0.1);
    }
    .search-input {
        border: none !important;
        box-shadow: none !important;
        font-size: 0.95rem;
    }
    .category-select-mini {
        border: none !important;
        box-shadow: none !important;
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--sl-secondary);
        width: 130px;
        border-left: 1.5px solid #eee !important;
        border-radius: 0 !important;
        cursor: pointer;
    }

    /* TYPOGRAPHY RESPONSIVENESS */
    @media (max-width: 768px) {
        .shop-title { font-size: 1.8rem !important; text-align: center; }
        .shop-subtitle { font-size: 0.9rem !important; text-align: center; margin-bottom: 2rem !important; }
        .category-select-mini { width: 100px; padding-left: 5px; }
        .search-btn-text { display: none; } /* Hide text on mobile button */
        .search-btn-icon { margin: 0 !important; }
    }

    /* PREMIUM SHOPEE CARD REFINEMENT */
    .product-card-retail {
        background: #fff;
        border-radius: 12px;
        border: 1px solid #f2f2f7;
        overflow: hidden;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        height: 100%;
        display: flex;
        flex-direction: column;
        animation: fadeInUp 0.6s ease backwards;
    }
    .product-card-retail:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 30px rgba(0,0,0,0.08);
        border-color: var(--sl-primary);
    }

    .img-aspect {
        position: relative;
        padding-top: 100%;
        background: #fdfdfd;
    }
    .img-aspect img {
        position: absolute;
        top: 50%; left: 50%;
        transform: translate(-50%, -50%);
        max-width: 80%;
        max-height: 80%;
        object-fit: contain;
    }

    .card-body-retail { padding: 12px; display: flex; flex-direction: column; flex-grow: 1; }
    
    .cat-tag {
        font-size: 0.65rem;
        font-weight: 800;
        text-transform: uppercase;
        color: var(--sl-primary);
        background: rgba(0, 122, 255, 0.05);
        padding: 2px 8px;
        border-radius: 4px;
        display: inline-block;
        margin-bottom: 8px;
    }

    .p-title {
        font-size: 0.9rem;
        font-weight: 600;
        color: #1d1d1f;
        margin-bottom: 10px;
        height: 2.6rem;
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
    }

    .price-action { display: flex; justify-content: space-between; align-items: center; margin-top: auto; }
    .price-text { font-size: 1.15rem; font-weight: 700; color: var(--sl-primary); }

    .btn-quick-add {
        width: 32px; height: 32px;
        border-radius: 8px;
        background: var(--sl-primary);
        color: #fff;
        border: none;
        display: flex; align-items: center; justify-content: center;
        transition: 0.2s;
    }
    .btn-quick-add:hover { transform: scale(1.1); background: #0056b3; }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(15px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Modal Tweaks */
    .modal-content-p { border-radius: 24px; border: none; overflow: hidden; }
    .btn-bag { border-radius: 12px; padding: 14px; font-weight: 700; }
</style>

<div class="container mb-5">
    <!-- Search and Header Row -->
    <div class="row align-items-center g-4 mt-2">
        <div class="col-lg-5">
            <h1 class="fw-bold shop-title mb-1">Flash Tech Picks</h1>
            <p class="text-secondary shop-subtitle mb-0">Discover the next generation of Apple technology.</p>
        </div>
        <div class="col-lg-7">
            <form action="shop.php" method="get" class="search-container d-flex align-items-center">
                <i class="bi bi-search ms-3 text-muted"></i>
                <input type="text" name="search" class="form-control search-input" placeholder="Search for products..." value="<?php echo htmlspecialchars($search_term); ?>">
                
                <select name="category" onchange="this.form.submit()" class="form-select category-select-mini">
                    <option value="0">All Items</option>
                    <?php while($cat = $categories_result->fetch_assoc()): ?>
                        <option value="<?php echo $cat['id']; ?>" <?php if($category_filter == $cat['id']) echo 'selected'; ?>><?php echo htmlspecialchars($cat['name']); ?></option>
                    <?php endwhile; ?>
                </select>

                <button type="submit" class="btn btn-primary rounded-3 px-3 py-2 ms-2">
                    <i class="bi bi-search search-btn-icon me-lg-2"></i>
                    <span class="search-btn-text fw-bold small">Search</span>
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Product Grid -->
<div class="container pb-5">
    <div class="row g-3 g-md-4">
        <?php if ($result && $result->num_rows > 0): 
            $i = 0;
            while($product = $result->fetch_assoc()): 
                $i++;
                $img = !empty($product["image_url"]) ? "/Shopline/assets/img/products/" . $product["image_url"] : "/Shopline/assets/img/watch_placeholder.png";
                $modalId = "modal" . $product['id'];
        ?>
            <div class="col-6 col-md-4 col-lg-2">
                <div class="product-card-retail" style="animation-delay: <?php echo $i * 0.05; ?>s;" data-bs-toggle="modal" data-bs-target="#<?php echo $modalId; ?>">
                    <div class="img-aspect">
                        <img src="<?php echo $img; ?>" alt="Product">
                    </div>
                    <div class="card-body-retail">
                        <div class="cat-tag"><?php echo htmlspecialchars($product['category_name']); ?></div>
                        <h6 class="p-title"><?php echo htmlspecialchars($product['name']); ?></h6>
                        <div class="price-action">
                            <span class="price-text">$<?php echo number_format($product['price']); ?></span>
                            
                            <form class="add-to-cart-form" onclick="event.stopPropagation();" method="post">
                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="btn-quick-add">
                                    <span class="btn-text"><i class="bi bi-plus-lg"></i></span>
                                    <span class="spinner-border spinner-border-sm d-none"></span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- PRODUCT DETAIL MODAL -->
            <div class="modal fade" id="<?php echo $modalId; ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content modal-content-p">
                        <div class="row g-0">
                            <div class="col-md-5 d-flex align-items-center justify-content-center p-5" style="background: #fbfbfd;">
                                <img src="<?php echo $img; ?>" class="img-fluid" alt="Product" style="max-height: 300px; transform: scale(1.1);">
                            </div>
                            <div class="col-md-7 p-4 p-lg-5">
                                <div class="d-flex justify-content-between">
                                    <span class="badge bg-primary-subtle text-primary mb-3"><?php echo htmlspecialchars($product['category_name']); ?></span>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <h2 class="fw-bold mb-2"><?php echo htmlspecialchars($product['name']); ?></h2>
                                <h3 class="text-primary fw-bold mb-4">$<?php echo number_format($product['price'], 2); ?></h3>
                                
                                <p class="text-secondary small mb-4" style="line-height: 1.7;">
                                    <?php echo !empty($product['description']) ? nl2br(htmlspecialchars($product['description'])) : "Experience premium craftsmanship and cutting-edge technology with the all-new Shopline collection."; ?>
                                </p>

                                <div class="d-flex align-items-center gap-3">
                                    <div class="flex-grow-1">
                                        <form class="add-to-cart-form" method="post">
                                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                            <input type="hidden" name="quantity" value="1">
                                            <button type="submit" class="btn btn-primary btn-bag w-100">
                                                <span class="btn-text"><i class="bi bi-bag-check-fill me-2"></i> Add to Bag</span>
                                                <span class="spinner-border spinner-border-sm d-none"></span>
                                            </button>
                                        </form>
                                    </div>
                                    <div class="text-end">
                                        <div class="text-secondary small fw-bold">Stock Available</div>
                                        <div class="fw-bold"><?php echo $product['stock']; ?> units</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="col-12 text-center py-5">
            <i class="bi bi-search fs-1 text-muted opacity-25"></i>
            <p class="mt-3 text-secondary">No items found matching your search.</p>
        </div>
    <?php endif; ?>
</div>

<div class="toast-container position-fixed bottom-0 end-0 p-3"></div>

<?php require_once '../templates/footer.php'; ?>