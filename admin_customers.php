<?php
require_once __DIR__ . '/init.php';
require_login('admin', 'admin_login.php');
$pdo = getPDO();

if (isset($_GET['action'], $_GET['id'])) {
    $id     = (int)$_GET['id'];
    $action = $_GET['action'];

    if ($action === 'deactivate') {
        $pdo->prepare("UPDATE users SET status = 'inactive' WHERE id = ? AND role = 'customer'")->execute([$id]);
        $_SESSION['flash_success'] = 'Customer account deactivated.';
    } elseif ($action === 'activate') {
        $pdo->prepare("UPDATE users SET status = 'active' WHERE id = ? AND role = 'customer'")->execute([$id]);
        $_SESSION['flash_success'] = 'Customer account activated.';
    }
    header('Location: ' . BASE_URL . 'admin_customers.php');
    exit;
}

$filter    = $_GET['status'] ?? 'all';
$where     = "role = 'customer'";
$params    = [];
if (in_array($filter, ['active', 'inactive'], true)) {
    $where   .= ' AND status = ?';
    $params[] = $filter;
}

$customers = $pdo->prepare("SELECT * FROM users WHERE $where ORDER BY created_at DESC");
$customers->execute($params);
$customers = $customers->fetchAll();

include __DIR__ . '/partials/header.php';
?>

<div class="page-header">
    <h3><i class="bi bi-people me-2" style="color:#ff4f18;"></i>Customer Management</h3>
    <a href="admin_dashboard.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Dashboard</a>
</div>

<?php if (isset($_SESSION['flash_success'])): ?>
    <div class="alert alert-success"><i class="bi bi-check-circle me-2"></i><?php echo e($_SESSION['flash_success']); unset($_SESSION['flash_success']); ?></div>
<?php endif; ?>

<!-- Filter -->
<div class="d-flex gap-2 mb-3 flex-wrap">
    <?php foreach (['all' => 'All', 'active' => 'Active', 'inactive' => 'Inactive'] as $val => $label): ?>
        <a href="?status=<?php echo $val; ?>" class="btn btn-sm <?php echo $filter === $val ? 'btn-primary' : 'btn-outline-secondary'; ?>">
            <?php echo $label; ?>
        </a>
    <?php endforeach; ?>
</div>

<?php if (!$customers): ?>
    <div class="alert alert-info"><i class="bi bi-info-circle me-2"></i>No customers found.</div>
<?php else: ?>
    <div class="card border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Registered</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($customers as $i => $c): ?>
                        <tr>
                            <td class="text-muted small"><?php echo $i + 1; ?></td>
                            <td>
                                <div style="font-weight:600;"><?php echo e($c['name']); ?></div>
                            </td>
                            <td style="font-size:.875rem;"><?php echo e($c['email']); ?></td>
                            <td style="font-size:.875rem;color:#6b7280;"><?php echo e($c['phone'] ?: '—'); ?></td>
                            <td style="font-size:.78rem;color:#9ca3af;"><?php echo e(substr($c['created_at'], 0, 10)); ?></td>
                            <td>
                                <span class="pill <?php echo $c['status'] === 'active' ? 'pill-active' : 'pill-inactive'; ?>">
                                    <i class="bi <?php echo $c['status'] === 'active' ? 'bi-check-circle' : 'bi-slash-circle'; ?>"></i>
                                    <?php echo ucfirst($c['status']); ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($c['status'] === 'active'): ?>
                                    <a href="admin_customers.php?action=deactivate&id=<?php echo (int)$c['id']; ?>" class="btn btn-sm btn-warning" onclick="return confirm('Deactivate this customer?');">
                                        <i class="bi bi-slash-circle me-1"></i>Deactivate
                                    </a>
                                <?php else: ?>
                                    <a href="admin_customers.php?action=activate&id=<?php echo (int)$c['id']; ?>" class="btn btn-sm btn-success">
                                        <i class="bi bi-check-circle me-1"></i>Activate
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
