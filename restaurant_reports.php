<?php
require_once __DIR__ . '/init.php';
require_login('restaurant', 'restaurant_login.php');
$pdo = getPDO();

$restaurant_id = $_SESSION['user']['restaurant_id'] ?? 0;

$from = $_GET['from'] ?? '';
$to   = $_GET['to']   ?? '';

$params = [$restaurant_id];
$where  = 'o.restaurant_id = ? AND o.status = "delivered"';

if ($from !== '') { $where .= ' AND DATE(o.created_at) >= ?'; $params[] = $from; }
if ($to   !== '') { $where .= ' AND DATE(o.created_at) <= ?'; $params[] = $to;   }

$sql = "SELECT
            DATE(o.created_at) AS order_date,
            COUNT(DISTINCT o.id) AS total_orders,
            SUM(oi.quantity * oi.price) AS total_amount
        FROM orders o
        JOIN order_items oi ON oi.order_id = o.id
        WHERE $where
        GROUP BY DATE(o.created_at)
        ORDER BY order_date DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

// Summary totals
$totalOrders  = array_sum(array_column($rows, 'total_orders'));
$totalRevenue = array_sum(array_column($rows, 'total_amount'));
$avgPerDay    = count($rows) > 0 ? $totalRevenue / count($rows) : 0;

// Top items in range
$topSql = "SELECT mi.name, SUM(oi.quantity) AS qty, SUM(oi.quantity * oi.price) AS revenue
           FROM orders o
           JOIN order_items oi ON oi.order_id = o.id
           JOIN menu_items mi ON mi.id = oi.menu_item_id
           WHERE $where
           GROUP BY mi.id ORDER BY qty DESC LIMIT 5";
$topStmt = $pdo->prepare($topSql);
$topStmt->execute($params);
$topItems = $topStmt->fetchAll();

include __DIR__ . '/partials/header.php';
?>

<div class="page-header">
    <h3><i class="bi bi-bar-chart-fill me-2" style="color:#ff4f18;"></i>Sales Reports</h3>
    <a href="restaurant_dashboard.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Dashboard</a>
</div>

<!-- Date Filter -->
<div class="card border-0 mb-4" style="background:linear-gradient(135deg,#0d1117,#1e293b);color:#fff;border-radius:1rem;">
    <div class="card-body p-4">
        <form method="get" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label text-white-50" style="font-size:.8rem;">FROM DATE</label>
                <input type="date" name="from" value="<?php echo e($from); ?>" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label text-white-50" style="font-size:.8rem;">TO DATE</label>
                <input type="date" name="to" value="<?php echo e($to); ?>" class="form-control">
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button class="btn btn-primary flex-grow-1"><i class="bi bi-graph-up me-1"></i>Generate</button>
                <?php if ($from || $to): ?>
                    <a href="restaurant_reports.php" class="btn btn-outline-light"><i class="bi bi-x"></i></a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<?php if ($rows): ?>
<!-- Summary Stats -->
<div class="row g-3 mb-4">
    <?php
    $summaryStats = [
        ['bi-calendar-check', count($rows),                    'Active Days',    '#6366f1', 'rgba(99,102,241,.12)'],
        ['bi-bag-check',      $totalOrders,                    'Total Orders',   '#10b981', 'rgba(16,185,129,.12)'],
        ['bi-cash-coin',      'Rs. ' . number_format($totalRevenue, 0), 'Total Revenue', '#ff4f18', 'rgba(255,79,24,.12)'],
        ['bi-graph-up-arrow', 'Rs. ' . number_format($avgPerDay, 0), 'Avg. Revenue/Day', '#f59e0b', 'rgba(245,158,11,.12)'],
    ];
    foreach ($summaryStats as [$icon, $value, $label, $color, $bg]):
    ?>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card">
            <div class="stat-icon" style="background:<?php echo $bg; ?>;color:<?php echo $color; ?>;">
                <i class="bi <?php echo $icon; ?>"></i>
            </div>
            <div>
                <div class="stat-value" style="font-size:1.4rem;"><?php echo $value; ?></div>
                <div class="stat-label"><?php echo $label; ?></div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div class="row g-4">
    <!-- Daily Report Table -->
    <div class="col-lg-8">
        <div class="card border-0">
            <div class="card-body p-0">
                <div class="p-3 pb-0">
                    <h6 style="font-family:'Syne',sans-serif;font-weight:700;margin:0;">Daily Breakdown</h6>
                </div>
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Orders</th>
                                <th>Revenue</th>
                                <th>Avg. Order</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($rows as $row): ?>
                            <tr>
                                <td>
                                    <div style="font-weight:600;"><?php echo date('d M Y', strtotime($row['order_date'])); ?></div>
                                    <div style="font-size:.75rem;color:#9ca3af;"><?php echo date('l', strtotime($row['order_date'])); ?></div>
                                </td>
                                <td>
                                    <span class="pill pill-delivered"><?php echo (int)$row['total_orders']; ?> orders</span>
                                </td>
                                <td style="font-weight:600;color:#ff4f18;">Rs. <?php echo number_format($row['total_amount'], 2); ?></td>
                                <td style="color:#6b7280;font-size:.875rem;">
                                    Rs. <?php echo number_format($row['total_amount'] / $row['total_orders'], 0); ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                        <tfoot style="background:#f8fafc;">
                            <tr>
                                <td style="font-weight:700;">Total</td>
                                <td style="font-weight:700;"><?php echo $totalOrders; ?> orders</td>
                                <td style="font-weight:700;color:#ff4f18;">Rs. <?php echo number_format($totalRevenue, 2); ?></td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Items -->
    <div class="col-lg-4">
        <div class="card border-0 h-100">
            <div class="card-body">
                <h6 style="font-family:'Syne',sans-serif;font-weight:700;margin-bottom:1rem;">
                    <i class="bi bi-fire me-1" style="color:#ff4f18;"></i>Top Items in Period
                </h6>
                <?php if (!$topItems): ?>
                    <p class="text-muted small">No items data.</p>
                <?php else: ?>
                    <?php foreach ($topItems as $i => $item): ?>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span style="font-size:.875rem;font-weight:600;"><?php echo e($item['name']); ?></span>
                                <span style="font-size:.78rem;color:#6b7280;"><?php echo $item['qty']; ?> sold</span>
                            </div>
                            <div style="height:6px;background:#f1f5f9;border-radius:999px;overflow:hidden;">
                                <div style="height:100%;width:<?php echo min(100, round($item['qty'] / ($topItems[0]['qty'] ?: 1) * 100)); ?>%;background:<?php echo $i===0?'#ff4f18':'#e5e7eb'; ?>;border-radius:999px;"></div>
                            </div>
                            <div style="font-size:.78rem;color:#9ca3af;margin-top:.2rem;">Rs. <?php echo number_format($item['revenue'], 0); ?> revenue</div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php else: ?>
    <div class="card border-0 text-center py-5">
        <div class="card-body">
            <div style="font-size:4rem;opacity:.3;margin-bottom:.75rem;">📊</div>
            <h5 style="font-family:'Syne',sans-serif;">No data found</h5>
            <p class="text-muted">No delivered orders found for the selected date range. Try adjusting the filters.</p>
        </div>
    </div>
<?php endif; ?>

<?php include __DIR__ . '/partials/footer.php'; ?>
