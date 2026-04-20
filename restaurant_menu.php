<?php
require_once __DIR__ . '/init.php';
require_login('customer', 'customer_login.php');
$pdo = getPDO();

$restaurant_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare('SELECT * FROM restaurants WHERE id = ? AND status = "approved"');
$stmt->execute([$restaurant_id]);
$restaurant = $stmt->fetch();

if (!$restaurant) {
    header('Location: ' . BASE_URL . 'customer_dashboard.php');
    exit;
}

// Handle add to cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['menu_item_id'])) {
    $menu_item_id = (int)$_POST['menu_item_id'];
    $quantity     = max(1, (int)($_POST['quantity'] ?? 1));

    $stmt = $pdo->prepare('SELECT * FROM menu_items WHERE id = ? AND restaurant_id = ? AND is_active = 1');
    $stmt->execute([$menu_item_id, $restaurant_id]);
    $item = $stmt->fetch();

    if ($item) {
        if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
        if (!isset($_SESSION['cart'][$menu_item_id])) {
            $_SESSION['cart'][$menu_item_id] = [
                'id'            => $item['id'],
                'name'          => $item['name'],
                'price'         => (float)$item['price'],
                'quantity'      => 0,
                'restaurant_id' => $restaurant_id,
            ];
        }
        $_SESSION['cart'][$menu_item_id]['quantity'] += $quantity;
        $_SESSION['flash_success'] = htmlspecialchars($item['name']) . ' added to cart!';
    }

    header('Location: ' . BASE_URL . 'restaurant_menu.php?id=' . $restaurant_id);
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM menu_items WHERE restaurant_id = ? AND is_active = 1 ORDER BY created_at DESC');
$stmt->execute([$restaurant_id]);
$menu_items = $stmt->fetchAll();

$cartCount = array_sum(array_column($_SESSION['cart'] ?? [], 'quantity'));

include __DIR__ . '/partials/header.php';
?>

<!-- Restaurant Banner -->
<div class="card border-0 mb-4" style="background:linear-gradient(135deg,#0d1117,#1e293b);color:#fff;border-radius:1rem;overflow:hidden;">
    <div class="card-body p-4 d-flex flex-wrap align-items-center gap-3 justify-content-between">
        <div class="d-flex align-items-center gap-3">
            <?php if ($restaurant['logo_path']): ?>
                <img src="<?php echo e($restaurant['logo_path']); ?>" style="width:64px;height:64px;object-fit:cover;border-radius:.75rem;border:2px solid rgba(255,255,255,.2);" alt="Logo">
            <?php else: ?>
                <div style="width:64px;height:64px;background:rgba(255,79,24,.25);border-radius:.75rem;display:flex;align-items:center;justify-content:center;font-size:1.8rem;">🍽️</div>
            <?php endif; ?>
            <div>
                <h3 style="font-family:'Syne',sans-serif;font-weight:800;margin:0;"><?php echo e($restaurant['name']); ?></h3>
                <p style="color:rgba(255,255,255,.6);margin:0;font-size:.875rem;"><i class="bi bi-geo-alt me-1"></i><?php echo e($restaurant['address']); ?>, <?php echo e($restaurant['city']); ?></p>
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="cart.php" class="btn btn-primary btn-sm position-relative">
                <i class="bi bi-cart3 me-1"></i>Cart
                <?php if ($cartCount > 0): ?>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning text-dark" style="font-size:.65rem;"><?php echo $cartCount; ?></span>
                <?php endif; ?>
            </a>
            <a href="customer_dashboard.php" class="btn btn-outline-light btn-sm"><i class="bi bi-arrow-left me-1"></i>Back</a>
        </div>
    </div>
</div>

<?php if (isset($_SESSION['flash_success'])): ?>
    <div class="alert alert-success d-flex align-items-center gap-2">
        <i class="bi bi-check-circle-fill"></i>
        <?php echo $_SESSION['flash_success']; unset($_SESSION['flash_success']); ?>
        <a href="cart.php" class="ms-auto btn btn-sm btn-success">View Cart</a>
    </div>
<?php endif; ?>

<?php if (!$menu_items): ?>
    <div class="alert alert-info text-center py-5">
        <i class="bi bi-journal-x" style="font-size:3rem;display:block;margin-bottom:.75rem;opacity:.4;"></i>
        <strong>No menu items yet.</strong>
        <div class="text-muted mt-1">This restaurant hasn't added any items.</div>
    </div>
<?php else: ?>
    <div class="row g-3">
        <?php foreach ($menu_items as $item): ?>
            <div class="col-md-4 col-sm-6">
                <div class="card h-100 border-0 menu-card">
                    <?php if ($item['image_path']): ?>
                        <img src="<?php echo e($item['image_path']); ?>" class="card-img-top" style="height:160px;object-fit:cover;border-radius:1rem 1rem 0 0;" alt="<?php echo e($item['name']); ?>">
                    <?php else: ?>
                        <div class="menu-placeholder">🍛</div>
                    <?php endif; ?>
                    <div class="card-body p-3 d-flex flex-column">
                        <h6 style="font-family:'Syne',sans-serif;font-weight:700;margin-bottom:.25rem;"><?php echo e($item['name']); ?></h6>
                        <?php if ($item['description']): ?>
                            <p class="text-muted small mb-2" style="line-height:1.5;"><?php echo e($item['description']); ?></p>
                        <?php endif; ?>
                        <div class="mt-auto">
                            <div class="fw-bold mb-2" style="color:#ff4f18;font-size:1.05rem;">Rs. <?php echo number_format($item['price'], 2); ?></div>
                            <form method="post" class="d-flex gap-2 align-items-center">
                                <input type="hidden" name="menu_item_id" value="<?php echo (int)$item['id']; ?>">
                                <input type="number" name="quantity" min="1" value="1" class="form-control form-control-sm" style="max-width:70px;">
                                <button class="btn btn-primary btn-sm flex-grow-1"><i class="bi bi-cart-plus me-1"></i>Add</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php include __DIR__ . '/partials/footer.php'; ?>
