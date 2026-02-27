<?php
$pageTitle = 'Home';
require_once 'header.php';

// Optional category filter
$catFilter = isset($_GET['cat']) ? (int)$_GET['cat'] : 0;
$search    = isset($_GET['q']) ? trim($_GET['q']) : '';

$pdo = getPDO();

// Fetch categories for sidebar
$cats = $pdo->query('SELECT * FROM categories ORDER BY name')->fetchAll();

// Build product query
$sql    = 'SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE 1=1';
$params = [];
if ($catFilter) {
    $sql .= ' AND p.category_id = ?';
    $params[] = $catFilter;
}
if ($search !== '') {
    $sql .= ' AND (p.name LIKE ? OR p.description LIKE ?)';
    $params[] = "%$search%";
    $params[] = "%$search%";
}
$sql .= ' ORDER BY p.id DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

// New Arrivals – featured product(s)
$newArrivals = $pdo->query("SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.name LIKE '%ANTIGRAVITY 360%' ORDER BY p.id DESC LIMIT 1")->fetchAll();
?>

<!-- Hero -->
<div class="hero-section text-center">
    <h1><i class="bi bi-shop"></i> Welcome to ZenCartopia</h1>
    <p class="lead mb-3">Discover amazing products at unbeatable prices</p>
    <form class="row g-2 justify-content-center" method="get">
        <div class="col-auto">
            <input type="text" name="q" class="form-control" placeholder="Search products..." value="<?php echo htmlspecialchars($search); ?>">
        </div>
        <div class="col-auto">
            <button class="btn btn-light" type="submit"><i class="bi bi-search"></i> Search</button>
        </div>
    </form>
</div>

<div class="row">
    <!-- Sidebar: Categories -->
    <div class="col-lg-3 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white"><i class="bi bi-tags"></i> Categories</div>
            <ul class="list-group list-group-flush">
                <li class="list-group-item <?php echo !$catFilter ? 'active' : ''; ?>">
                    <a href="index.php" class="text-decoration-none <?php echo !$catFilter ? 'text-white' : ''; ?>">All Products</a>
                </li>
                <?php foreach ($cats as $c): ?>
                    <li class="list-group-item <?php echo $catFilter === (int)$c['id'] ? 'active' : ''; ?>">
                        <a href="index.php?cat=<?php echo $c['id']; ?>" class="text-decoration-none <?php echo $catFilter === (int)$c['id'] ? 'text-white' : ''; ?>"><?php echo htmlspecialchars($c['name']); ?></a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <!-- New Arrivals sidebar -->
        <?php if (!empty($newArrivals)): ?>
        <div class="card shadow-sm mt-3 border-success">
            <div class="card-header bg-success text-white"><i class="bi bi-stars"></i> New Arrival</div>
            <?php foreach ($newArrivals as $na): ?>
                <a href="product.php?id=<?php echo $na['id']; ?>" class="text-decoration-none">
                    <img src="<?php echo htmlspecialchars($na['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($na['name']); ?>" style="height:180px;object-fit:cover;">
                </a>
                <div class="card-body">
                    <h6 class="card-title fw-bold mb-1">
                        <a href="product.php?id=<?php echo $na['id']; ?>" class="text-decoration-none text-dark"><?php echo htmlspecialchars($na['name']); ?></a>
                    </h6>
                    <p class="text-muted small mb-2"><?php echo mb_strimwidth(htmlspecialchars($na['description']), 0, 120, '...'); ?></p>
                    <p class="mb-2"><small class="text-muted">Starting at</small><br><span class="price-tag">£<?php echo number_format($na['price'], 2); ?></span></p>
                    <?php if ($na['stock'] > 0): ?>
                        <form action="cart_actions.php" method="post">
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="product_id" value="<?php echo $na['id']; ?>">
                            <button class="btn btn-success btn-sm w-100"><i class="bi bi-cart-plus"></i> Add to Cart</button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>

    <!-- Product Grid -->
    <div class="col-lg-9">
        <?php if (empty($products)): ?>
            <div class="alert alert-info">No products found.</div>
        <?php else: ?>
            <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4">
                <?php foreach ($products as $p): ?>
                    <div class="col">
                        <div class="card product-card shadow-sm h-100">
                            <a href="product.php?id=<?php echo $p['id']; ?>">
                                <img src="<?php echo htmlspecialchars($p['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($p['name']); ?>">
                            </a>
                            <div class="card-body d-flex flex-column">
                                <h6 class="card-title">
                                    <a href="product.php?id=<?php echo $p['id']; ?>" class="text-decoration-none text-dark"><?php echo htmlspecialchars($p['name']); ?></a>
                                </h6>
                                <span class="badge bg-secondary mb-2" style="width:fit-content;"><?php echo htmlspecialchars($p['category_name'] ?? 'Uncategorized'); ?></span>
                                <div class="mt-auto d-flex justify-content-between align-items-center">
                                    <span class="price-tag">$<?php echo number_format($p['price'], 2); ?></span>
                                    <?php if ($p['stock'] <= 0): ?>
                                        <span class="badge bg-danger">Out of stock</span>
                                    <?php elseif ($p['stock'] <= LOW_STOCK_THRESHOLD): ?>
                                        <span class="badge bg-warning text-dark badge-low-stock">Only <?php echo $p['stock']; ?> left</span>
                                    <?php endif; ?>
                                </div>
                                <?php if ($p['stock'] > 0): ?>
                                    <form action="cart_actions.php" method="post" class="mt-2">
                                        <input type="hidden" name="action" value="add">
                                        <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
                                        <button class="btn btn-primary btn-sm w-100"><i class="bi bi-cart-plus"></i> Add to Cart</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'footer.php'; ?>
