<?php
require_once __DIR__ . '/init.php';
require_login('admin', 'admin_login.php');
$pdo = getPDO();

$totalCustomers    = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role = 'customer'")->fetchColumn();
$activeRestaurants = (int)$pdo->query("SELECT COUNT(*) FROM restaurants WHERE status = 'approved'")->fetchColumn();
$totalOrders       = (int)$pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$pendingApprovals  = (int)$pdo->query("SELECT COUNT(*) FROM restaurants WHERE status = 'pending'")->fetchColumn();

$topItems = $pdo->query("SELECT mi.name, SUM(oi.quantity) AS qty FROM order_items oi JOIN menu_items mi ON mi.id = oi.menu_item_id GROUP BY mi.id ORDER BY qty DESC LIMIT 5")->fetchAll();

$recentOrders = $pdo->query("SELECT o.id, o.status, o.created_at, u.name AS customer, r.name AS restaurant FROM orders o JOIN users u ON u.id = o.customer_id JOIN restaurants r ON r.id = o.restaurant_id ORDER BY o.created_at DESC LIMIT 8")->fetchAll();

include __DIR__ . '/partials/header.php';
?>

<div class="page-header">
    <h3><i class="bi bi-speedometer2 me-2" style="color:#ff4f18;"></i>Admin Dashboard</h3>
    <div class="d-flex gap-2">
        <a href="admin_restaurants.php" class="btn btn-outline-primary btn-sm"><i class="bi bi-shop me-1"></i>Restaurants</a>
        <a href="admin_customers.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-people me-1"></i>Customers</a>
    </div>
</div>

<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <?php
    $stats = [
        ['bi-people-fill',   $totalCustomers,    'Total Customers',    '#3b82f6', 'rgba(59,130,246,.12)'],
        ['bi-shop-window',   $activeRestaurants, 'Active Restaurants', '#10b981', 'rgba(16,185,129,.12)'],
        ['bi-bag-check',     $totalOrders,       'Total Orders',       '#ff4f18', 'rgba(255,79,24,.12)'],
        ['bi-hourglass-split', $pendingApprovals,'Pending Approvals',  '#f59e0b', 'rgba(245,158,11,.12)'],
    ];
    foreach ($stats as [$icon, $value, $label, $color, $bg]):
    ?>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card">
            <div class="stat-icon" style="background:<?php echo $bg; ?>;color:<?php echo $color; ?>;">
                <i class="bi <?php echo $icon; ?>"></i>
            </div>
            <div>
                <div class="stat-value"><?php echo number_format($value); ?></div>
                <div class="stat-label"><?php echo $label; ?></div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div class="row g-4">
    <!-- Recent Orders -->
    <div class="col-lg-8">
        <div class="card border-0">
            <div class="card-body p-0">
                <div class="p-3 pb-0 d-flex justify-content-between align-items-center">
                    <h6 style="font-family:'Syne',sans-serif;font-weight:700;margin:0;">Recent Orders</h6>
                </div>
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Customer</th>
                                <th>Restaurant</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($recentOrders as $o): ?>
                            <?php
                            $pills = [
                                'pending'   => 'pill-pending',
                                'accepted'  => 'pill-accepted',
                                'delivered' => 'pill-delivered',
                                'rejected'  => 'pill-rejected',
                                'cancelled' => 'pill-cancelled',
                            ];
                            $cls = $pills[$o['status']] ?? 'pill-cancelled';
                            ?>
                            <tr>
                                <td><strong>#<?php echo $o['id']; ?></strong></td>
                                <td style="font-size:.875rem;"><?php echo e($o['customer']); ?></td>
                                <td style="font-size:.875rem;"><?php echo e($o['restaurant']); ?></td>
                                <td><span class="pill <?php echo $cls; ?>"><?php echo ucfirst($o['status']); ?></span></td>
                                <td style="font-size:.78rem;color:#9ca3af;"><?php echo e($o['created_at']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (!$recentOrders): ?>
                            <tr><td colspan="5" class="text-center text-muted py-4">No orders yet.</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Selling Items -->
    <div class="col-lg-4">
        <div class="card border-0 h-100">
            <div class="card-body">
                <h6 style="font-family:'Syne',sans-serif;font-weight:700;margin-bottom:1rem;"><i class="bi bi-fire me-1" style="color:#ff4f18;"></i>Top Selling Items</h6>
                <?php if (!$topItems): ?>
                    <p class="text-muted small">No sales data yet.</p>
                <?php else: ?>
                    <?php foreach ($topItems as $i => $row): ?>
                        <div class="d-flex align-items-center gap-2 mb-2 p-2 rounded-2" style="background:#f8fafc;">
                            <div style="width:28px;height:28px;background:<?php echo $i===0?'#ff4f18':'#e5e7eb'; ?>;color:<?php echo $i===0?'#fff':'#374151'; ?>;border-radius:.4rem;display:flex;align-items:center;justify-content:center;font-size:.75rem;font-weight:700;flex-shrink:0;"><?php echo $i+1; ?></div>
                            <div class="flex-grow-1" style="font-size:.875rem;font-weight:500;"><?php echo e($row['name']); ?></div>
                            <div style="font-size:.8rem;font-weight:700;color:#6b7280;"><?php echo $row['qty']; ?> sold</div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>

                <?php if ($pendingApprovals > 0): ?>
                    <div class="alert alert-warning mt-3 p-2" style="font-size:.83rem;">
                        <i class="bi bi-bell me-1"></i>
                        <strong><?php echo $pendingApprovals; ?> restaurant(s)</strong> awaiting approval.
                        <a href="admin_restaurants.php?status=pending" style="color:inherit;font-weight:600;"> Review →</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/partials/footer.php'; ?>
