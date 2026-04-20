<?php
require_once __DIR__ . '/init.php';
require_login('customer', 'customer_login.php');
$pdo = getPDO();

if (isset($_GET['cancel_id'])) {
    $order_id = (int)$_GET['cancel_id'];
    $stmt = $pdo->prepare('SELECT * FROM orders WHERE id = ? AND customer_id = ?');
    $stmt->execute([$order_id, $_SESSION['user']['id']]);
    $order = $stmt->fetch();

    if ($order && $order['status'] === 'pending') {
        $upd = $pdo->prepare('UPDATE orders SET status = "cancelled" WHERE id = ?');
        $upd->execute([$order_id]);
        $_SESSION['flash_success'] = 'Order #' . $order_id . ' has been cancelled.';
    }
    header('Location: ' . BASE_URL . 'customer_orders.php');
    exit;
}

$stmt = $pdo->prepare('SELECT o.*, r.name AS restaurant_name FROM orders o JOIN restaurants r ON o.restaurant_id = r.id WHERE o.customer_id = ? ORDER BY o.created_at DESC');
$stmt->execute([$_SESSION['user']['id']]);
$orders = $stmt->fetchAll();

function statusPill($status) {
    $map = [
        'pending'   => ['pill-pending',   'bi-clock',         'Pending'],
        'accepted'  => ['pill-accepted',  'bi-check-circle',  'Accepted'],
        'delivered' => ['pill-delivered', 'bi-bag-check',     'Delivered'],
        'rejected'  => ['pill-rejected',  'bi-x-circle',      'Rejected'],
        'cancelled' => ['pill-cancelled', 'bi-dash-circle',   'Cancelled'],
    ];
    [$cls, $icon, $label] = $map[$status] ?? ['pill-cancelled', 'bi-question', ucfirst($status)];
    return "<span class='pill $cls'><i class='bi $icon'></i> $label</span>";
}

include __DIR__ . '/partials/header.php';
?>

<div class="page-header">
    <h3><i class="bi bi-receipt me-2" style="color:#ff4f18;"></i>My Orders</h3>
    <a href="customer_dashboard.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-shop me-1"></i>Browse Restaurants</a>
</div>

<?php if (isset($_SESSION['flash_success'])): ?>
    <div class="alert alert-success"><i class="bi bi-check-circle me-2"></i><?php echo e($_SESSION['flash_success']); unset($_SESSION['flash_success']); ?></div>
<?php endif; ?>

<?php if (!$orders): ?>
    <div class="card border-0 text-center py-5">
        <div class="card-body">
            <div style="font-size:4rem;margin-bottom:1rem;opacity:.3;">📦</div>
            <h5 style="font-family:'Syne',sans-serif;">No orders yet</h5>
            <p class="text-muted">You haven't placed any orders. Start by browsing restaurants!</p>
            <a href="customer_dashboard.php" class="btn btn-primary px-4">Browse Restaurants</a>
        </div>
    </div>
<?php else: ?>
    <div class="card border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Date & Time</th>
                            <th>Restaurant</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td><strong>#<?php echo (int)$order['id']; ?></strong></td>
                            <td style="font-size:.875rem;color:#6b7280;"><?php echo e($order['created_at']); ?></td>
                            <td>
                                <div style="font-weight:600;"><?php echo e($order['restaurant_name']); ?></div>
                                <?php if ($order['delivery_address']): ?>
                                    <div style="font-size:.78rem;color:#9ca3af;"><i class="bi bi-geo-alt me-1"></i><?php echo e(substr($order['delivery_address'], 0, 40)); ?>...</div>
                                <?php endif; ?>
                            </td>
                            <td><?php echo statusPill($order['status']); ?></td>
                            <td>
                                <?php if ($order['status'] === 'pending'): ?>
                                    <a href="customer_orders.php?cancel_id=<?php echo (int)$order['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Cancel this order?');">
                                        <i class="bi bi-x-circle me-1"></i>Cancel
                                    </a>
                                <?php endif; ?>
                                <?php if ($order['status'] === 'delivered'): ?>
                                    <a href="customer_review.php?order_id=<?php echo (int)$order['id']; ?>" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-star me-1"></i>Write Review
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php include __DIR__ . '/partials/footer.php'; ?>
