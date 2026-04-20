<?php
require_once __DIR__ . '/init.php';
require_login('customer', 'customer_login.php');
$pdo = getPDO();

$search   = trim($_GET['search'] ?? '');
$location = trim($_GET['location'] ?? '');

$params = [];
$where  = 'r.status = "approved"';

if ($search !== '') {
    $where   .= ' AND r.name LIKE ?';
    $params[] = '%' . $search . '%';
}
if ($location !== '') {
    $where   .= ' AND (r.city LIKE ? OR r.address LIKE ?)';
    $like     = '%' . $location . '%';
    $params[] = $like;
    $params[] = $like;
}

$stmt = $pdo->prepare("SELECT r.*, u.name AS owner_name FROM restaurants r JOIN users u ON r.user_id = u.id WHERE $where ORDER BY r.created_at DESC");
$stmt->execute($params);
$restaurants = $stmt->fetchAll();

include __DIR__ . '/partials/header.php';
?>

<!-- Page Header -->
<div class="page-header">
    <h3><i class="bi bi-shop me-2" style="color:#ff4f18;"></i>Browse Restaurants</h3>
    <a href="customer_orders.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-receipt me-1"></i>My Orders</a>
</div>

<!-- Search Bar -->
<div class="card mb-4 border-0" style="background:linear-gradient(135deg,#ff4f18,#ff8c42);border-radius:1rem;box-shadow:0 8px 24px rgba(255,79,24,.3);">
    <div class="card-body p-4">
        <form method="get" class="row g-2">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-white border-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-0" placeholder="Search restaurant name..." value="<?php echo e($search); ?>">
                </div>
            </div>
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-white border-0"><i class="bi bi-geo-alt text-muted"></i></span>
                    <input type="text" name="location" class="form-control border-0" placeholder="Filter by city or area..." value="<?php echo e($location); ?>">
                </div>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button class="btn btn-dark flex-grow-1"><i class="bi bi-search me-1"></i>Search</button>
                <?php if ($search || $location): ?>
                    <a href="customer_dashboard.php" class="btn btn-outline-light"><i class="bi bi-x"></i></a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<?php if (!$restaurants): ?>
    <div class="alert alert-info text-center py-5">
        <i class="bi bi-shop-window" style="font-size:3rem;display:block;margin-bottom:.75rem;opacity:.4;"></i>
        <strong>No restaurants found.</strong>
        <?php if ($search || $location): ?>
            <div class="mt-1 text-muted">Try a different search or <a href="customer_dashboard.php">clear filters</a>.</div>
        <?php else: ?>
            <div class="mt-1 text-muted">Check back later — restaurants will appear here once approved.</div>
        <?php endif; ?>
    </div>
<?php else: ?>
    <div class="row g-3">
        <?php foreach ($restaurants as $r): ?>
            <div class="col-md-4 col-sm-6">
                <div class="card h-100 border-0 restaurant-card">
                    <?php if ($r['logo_path']): ?>
                        <img src="<?php echo e($r['logo_path']); ?>" class="card-img-top" alt="<?php echo e($r['name']); ?>" style="height:160px;object-fit:cover;border-radius:1rem 1rem 0 0;">
                    <?php else: ?>
                        <div class="restaurant-placeholder">🍽️</div>
                    <?php endif; ?>
                    <div class="card-body p-3">
                        <h5 class="mb-1" style="font-family:'Syne',sans-serif;font-weight:700;"><?php echo e($r['name']); ?></h5>
                        <p class="text-muted small mb-1"><i class="bi bi-geo-alt me-1"></i><?php echo e($r['address']); ?>, <?php echo e($r['city']); ?></p>
                        <p class="text-muted small mb-3"><i class="bi bi-person me-1"></i><?php echo e($r['owner_name']); ?></p>
                        <a href="restaurant_menu.php?id=<?php echo (int)$r['id']; ?>" class="btn btn-primary btn-sm w-100">
                            <i class="bi bi-menu-button-wide me-1"></i>View Menu
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php include __DIR__ . '/partials/footer.php'; ?>
