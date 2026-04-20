<?php
require_once __DIR__ . '/init.php';
require_login('customer', 'customer_login.php');
$pdo = getPDO();

$cart = $_SESSION['cart'] ?? [];
if (!$cart) {
    header('Location: ' . BASE_URL . 'customer_dashboard.php');
    exit;
}

$delivery_address = trim($_POST['delivery_address'] ?? '');
$notes            = trim($_POST['notes'] ?? '');
$errors           = [];
$restaurant_id    = reset($cart)['restaurant_id'] ?? null;

$total = 0;
foreach ($cart as $item) $total += $item['price'] * $item['quantity'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($delivery_address === '') $errors[] = 'Delivery address is required.';

    if (!$errors) {
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare('INSERT INTO orders (customer_id, restaurant_id, delivery_address, notes, payment_method, status) VALUES (?, ?, ?, ?, "cod", "pending")');
            $stmt->execute([$_SESSION['user']['id'], $restaurant_id, $delivery_address, $notes]);
            $order_id = (int)$pdo->lastInsertId();

            $itemStmt = $pdo->prepare('INSERT INTO order_items (order_id, menu_item_id, quantity, price) VALUES (?, ?, ?, ?)');
            foreach ($cart as $item) {
                $itemStmt->execute([$order_id, $item['id'], $item['quantity'], $item['price']]);
            }

            $pdo->commit();
            $_SESSION['cart'] = [];
            $_SESSION['flash_success'] = 'Order placed successfully! Your Order ID is #' . $order_id;
            header('Location: ' . BASE_URL . 'customer_orders.php');
            exit;
        } catch (Exception $e) {
            $pdo->rollBack();
            $errors[] = 'Something went wrong. Please try again.';
        }
    }
}

include __DIR__ . '/partials/header.php';
?>

<div class="page-header">
    <h3><i class="bi bi-bag-check me-2" style="color:#ff4f18;"></i>Checkout</h3>
    <a href="cart.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Back to Cart</a>
</div>

<?php if ($errors): ?>
    <div class="alert alert-danger"><i class="bi bi-exclamation-circle me-2"></i><?php foreach ($errors as $err) echo e($err); ?></div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card border-0">
            <div class="card-body p-4">
                <h5 style="font-family:'Syne',sans-serif;font-weight:700;margin-bottom:1.25rem;">Delivery Details</h5>
                <form method="post" novalidate>
                    <div class="mb-3">
                        <label class="form-label"><i class="bi bi-geo-alt me-1"></i>Delivery Address <span class="text-danger">*</span></label>
                        <textarea name="delivery_address" class="form-control" rows="3" placeholder="House/Flat No., Street, Area, City" required><?php echo e($delivery_address); ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><i class="bi bi-chat-text me-1"></i>Special Instructions <span class="text-muted fw-normal">(optional)</span></label>
                        <textarea name="notes" class="form-control" rows="2" placeholder="E.g. No spicy, ring doorbell..."><?php echo e($notes); ?></textarea>
                    </div>
                    <div class="mb-4 p-3 rounded-3" style="background:#f8fafc;border:1.5px dashed #e2e8f0;">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-cash-coin text-success fs-5"></i>
                            <div>
                                <div style="font-weight:600;">Cash on Delivery</div>
                                <div style="font-size:.8rem;color:#6b7280;">Pay when your order arrives</div>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-2">
                        <i class="bi bi-check-circle me-2"></i>Place Order
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card border-0">
            <div class="card-body p-4">
                <h5 style="font-family:'Syne',sans-serif;font-weight:700;margin-bottom:1rem;">Order Summary</h5>
                <?php foreach ($cart as $item): ?>
                    <div class="d-flex justify-content-between mb-2" style="font-size:.9rem;">
                        <span><?php echo e($item['name']); ?> × <?php echo $item['quantity']; ?></span>
                        <span>Rs. <?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
                    </div>
                <?php endforeach; ?>
                <hr>
                <div class="d-flex justify-content-between">
                    <strong>Total</strong>
                    <strong style="color:#ff4f18;font-size:1.1rem;">Rs. <?php echo number_format($total, 2); ?></strong>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/partials/footer.php'; ?>
