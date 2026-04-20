<?php
require_once __DIR__ . '/init.php';
require_login('restaurant', 'restaurant_login.php');
$pdo = getPDO();

$restaurant_id = $_SESSION['user']['restaurant_id'] ?? 0;

// Handle order status changes
if (isset($_GET['action'], $_GET['order_id'])) {
    $order_id = (int)$_GET['order_id'];
    $action   = $_GET['action'];

    $stmt = $pdo->prepare('SELECT * FROM orders WHERE id = ? AND restaurant_id = ?');
    $stmt->execute([$order_id, $restaurant_id]);
    $order = $stmt->fetch();

    if ($order) {
        $newStatus = null;
        if ($action === 'accept'    && $order['status'] === 'pending')                          $newStatus = 'accepted';
        if ($action === 'reject'    && $order['status'] === 'pending')                          $newStatus = 'rejected';
        if ($action === 'delivered' && in_array($order['status'], ['accepted','out_for_delivery'], true)) $newStatus = 'delivered';

        if ($newStatus) {
            $pdo->prepare('UPDATE orders SET status = ? WHERE id = ?')->execute([$newStatus, $order_id]);
            $_SESSION['flash_success'] = 'Order #' . $order_id . ' updated to ' . ucfirst($newStatus) . '.';
        }
    }
    header('Location: ' . BASE_URL . 'restaurant_dashboard.php');
    exit;
}

// Stats
$totalOrders    = (int)$pdo->prepare('SELECT COUNT(*) FROM orders WHERE restaurant_id = ?')->execute([$restaurant_id]) ? $pdo->prepare('SELECT COUNT(*) FROM orders WHERE restaurant_id = ?') : 0;
$statsStmt      = $pdo->prepare('SELECT COUNT(*) AS cnt, status FROM orders WHERE restaurant_id = ? GROUP BY status');
$statsStmt->execute([$restaurant_id]);
$statusCounts   = [];
foreach ($statsStmt->fetchAll() as $row) $statusCounts[$row['status']] = $row['cnt'];

$pendingCount   = $statusCounts['pending']   ?? 0;
$deliveredCount = $statusCounts['delivered'] ?? 0;
$totalOrdersAll = array_sum($statusCounts);

// Revenue from delivered orders
$revStmt = $pdo->prepare('SELECT SUM(oi.quantity * oi.price) AS rev FROM orders o JOIN order_items oi ON oi.order_id = o.id WHERE o.restaurant_id = ? AND o.status = "delivered"');
$revStmt->execute([$restaurant_id]);
$revenue = (float)($revStmt->fetchColumn() ?? 0);

// Pending orders
$pendingStmt = $pdo->prepare('SELECT o.*, u.name AS customer_name FROM orders o JOIN users u ON o.customer_id = u.id WHERE o.restaurant_id = ? AND o.status = "pending" ORDER BY o.created_at DESC');
$pendingStmt->execute([$restaurant_id]);
$pendingOrders = $pendingStmt->fetchAll();

// All recent orders
$allStmt = $pdo->prepare('SELECT o.*, u.name AS customer_name FROM orders o JOIN users u ON o.customer_id = u.id WHERE o.restaurant_id = ? ORDER BY o.created_at DESC LIMIT 20');
$allStmt->execute([$restaurant_id]);
$allOrders = $allStmt->fetchAll();

function orderPill($status) {
    $map = [
        'pending'   => ['pill-pending',   'bi-clock',        'Pending'],
        'accepted'  => ['pill-accepted',  'bi-check-circle', 'Accepted'],
        'delivered' => ['pill-delivered', 'bi-bag-check',    'Delivered'],
        'rejected'  => ['pill-rejected',  'bi-x-circle',     'Rejected'],
        'cancelled' => ['pill-cancelled', 'bi-dash-circle',  'Cancelled'],
    ];
    [$cls,$icon,$label] = $map[$status] ?? ['pill-cancelled','bi-question',ucfirst($status)];
    return "<span class='pill $cls'><i class='bi $icon'></i> $label</span>";
}

include __DIR__ . '/partials/header.php';
?>

<div class="page-header">
    <h3><i class="bi bi-speedometer2 me-2" style="color:#ff4f18;"></i>Restaurant Dashboard</h3>
    <div class="d-flex gap-2">
        <a href="restaurant_menu_manage.php" class="btn btn-outline-primary btn-sm"><i class="bi bi-menu-button-wide me-1"></i>Manage Menu</a>
        <a href="restaurant_reports.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-bar-chart me-1"></i>Reports</a>
    </div>
</div>

<?php if (isset($_SESSION['flash_success'])): ?>
    <div class="alert alert-success"><i class="bi bi-check-circle me-2"></i><?php echo e($_SESSION['flash_success']); unset($_SESSION['flash_success']); ?></div>
<?php endif; ?>

<!-- Stats Row -->
<div class="row g-3 mb-4">
    <?php
    $stats = [
        ['bi-bag',         $totalOrdersAll,  'Total Orders',     '#ff4f18', 'rgba(255,79,24,.12)'],
        ['bi-clock',       $pendingCount,    'Pending Orders',   '#f59e0b', 'rgba(245,158,11,.12)'],
        ['bi-bag-check',   $deliveredCount,  'Delivered',        '#10b981', 'rgba(16,185,129,.12)'],
        ['bi-cash-coin',   'Rs. ' . number_format($revenue, 0), 'Total Revenue', '#6366f1', 'rgba(99,102,241,.12)'],
    ];
    foreach ($stats as [$icon, $value, $label, $color, $bg]):
    ?>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card">
            <div class="stat-icon" style="background:<?php echo $bg; ?>;color:<?php echo $color; ?>;">
                <i class="bi <?php echo $icon; ?>"></i>
            </div>
            <div>
                <div class="stat-value" style="font-size:1.5rem;"><?php echo $value; ?></div>
                <div class="stat-label"><?php echo $label; ?></div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Pending Orders -->
<?php if ($pendingOrders): ?>
<div class="card border-0 mb-4" style="border-left:4px solid #f59e0b !important;">
    <div class="card-body p-0">
        <div class="p-3 pb-0 d-flex align-items-center gap-2">
            <i class="bi bi-bell-fill text-warning"></i>
            <h6 style="font-family:'Syne',sans-serif;font-weight:700;margin:0;">
                New Pending Orders
                <span class="badge ms-1" style="background:#f59e0b;color:#fff;"><?php echo count($pendingOrders); ?></span>
            </h6>
        </div>
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Delivery Address</th>
                        <th>Notes</th>
                        <th>Time</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($pendingOrders as $order): ?>
                    <tr>
                        <td><strong>#<?php echo (int)$order['id']; ?></strong></td>
                        <td>
                            <div style="font-weight:600;"><?php echo e($order['customer_name']); ?></div>
                        </td>
                        <td style="font-size:.85rem;max-width:200px;"><?php echo e($order['delivery_address']); ?></td>
                        <td style="font-size:.82rem;color:#6b7280;"><?php echo $order['notes'] ? e($order['notes']) : '—'; ?></td>
                        <td style="font-size:.78rem;color:#9ca3af;"><?php echo e($order['created_at']); ?></td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="restaurant_dashboard.php?action=accept&order_id=<?php echo (int)$order['id']; ?>" class="btn btn-sm btn-success">
                                    <i class="bi bi-check-lg"></i> Accept
                                </a>
                                <a href="restaurant_dashboard.php?action=reject&order_id=<?php echo (int)$order['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Reject this order?');">
                                    <i class="bi bi-x-lg"></i> Reject
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- All Recent Orders -->
<div class="card border-0">
    <div class="card-body p-0">
        <div class="p-3 pb-0">
            <h6 style="font-family:'Syne',sans-serif;font-weight:700;margin:0;">Recent Orders</h6>
        </div>
        <?php if (!$allOrders): ?>
            <div class="p-4 text-center text-muted">No orders yet. Share your restaurant link to get started!</div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Customer</th>
                        <th>Delivery Address</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($allOrders as $order): ?>
                    <tr>
                        <td><strong>#<?php echo (int)$order['id']; ?></strong></td>
                        <td style="font-size:.875rem;"><?php echo e($order['customer_name']); ?></td>
                        <td style="font-size:.82rem;color:#6b7280;max-width:200px;"><?php echo e(substr($order['delivery_address'], 0, 50)); ?><?php if(strlen($order['delivery_address'])>50) echo '...'; ?></td>
                        <td><?php echo orderPill($order['status']); ?></td>
                        <td style="font-size:.78rem;color:#9ca3af;"><?php echo e($order['created_at']); ?></td>
                        <td>
                            <?php if (in_array($order['status'], ['accepted','out_for_delivery'], true)): ?>
                                <a href="restaurant_dashboard.php?action=delivered&order_id=<?php echo (int)$order['id']; ?>" class="btn btn-sm btn-primary" onclick="return confirm('Mark as delivered?');">
                                    <i class="bi bi-bag-check me-1"></i>Delivered
                                </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/partials/footer.php'; ?>
