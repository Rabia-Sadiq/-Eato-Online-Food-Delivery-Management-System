<?php
require_once __DIR__ . '/init.php';
require_login('admin', 'admin_login.php');
$pdo = getPDO();

if (isset($_GET['action'], $_GET['id'])) {
    $id        = (int)$_GET['id'];
    $action    = $_GET['action'];
    $newStatus = null;

    if ($action === 'approve')     $newStatus = 'approved';
    elseif ($action === 'reject')  $newStatus = 'rejected';
    elseif ($action === 'deactivate') $newStatus = 'inactive';
    elseif ($action === 'activate')   $newStatus = 'approved';

    if ($newStatus) {
        $pdo->prepare('UPDATE restaurants SET status = ? WHERE id = ?')->execute([$newStatus, $id]);
        $_SESSION['flash_success'] = 'Restaurant status updated to ' . ucfirst($newStatus) . '.';
    }
    header('Location: ' . BASE_URL . 'admin_restaurants.php' . (isset($_GET['status']) ? '?status=' . $_GET['status'] : ''));
    exit;
}

$filter = $_GET['status'] ?? 'all';
$where  = '1=1';
$params = [];
if (in_array($filter, ['pending', 'approved', 'rejected', 'inactive'], true)) {
    $where    = 'r.status = ?';
    $params[] = $filter;
}

$sql  = "SELECT r.*, u.name AS owner_name, u.email FROM restaurants r JOIN users u ON r.user_id = u.id WHERE $where ORDER BY r.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

// Counts per status for badges
$counts = [];
foreach (['all','pending','approved','rejected','inactive'] as $s) {
    $q = $s === 'all'
        ? $pdo->query("SELECT COUNT(*) FROM restaurants")
        : $pdo->prepare("SELECT COUNT(*) FROM restaurants WHERE status = ?");
    if ($s !== 'all') $q->execute([$s]);
    $counts[$s] = (int)$q->fetchColumn();
}

include __DIR__ . '/partials/header.php';
?>

<div class="page-header">
    <h3><i class="bi bi-shop me-2" style="color:#ff4f18;"></i>Restaurant Management</h3>
    <a href="admin_dashboard.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Dashboard</a>
</div>

<?php if (isset($_SESSION['flash_success'])): ?>
    <div class="alert alert-success"><i class="bi bi-check-circle me-2"></i><?php echo e($_SESSION['flash_success']); unset($_SESSION['flash_success']); ?></div>
<?php endif; ?>

<!-- Filter Tabs -->
<div class="d-flex gap-2 mb-3 flex-wrap">
    <?php
    $tabs = ['all' => 'All', 'pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected', 'inactive' => 'Inactive'];
    foreach ($tabs as $val => $label):
    ?>
    <a href="?status=<?php echo $val; ?>" class="btn btn-sm <?php echo $filter === $val ? 'btn-primary' : 'btn-outline-secondary'; ?>">
        <?php echo $label; ?>
        <?php if ($counts[$val] > 0): ?>
            <span class="badge ms-1 <?php echo $filter === $val ? 'bg-white text-dark' : 'bg-secondary'; ?>"><?php echo $counts[$val]; ?></span>
        <?php endif; ?>
    </a>
    <?php endforeach; ?>
</div>

<?php if (!$rows): ?>
    <div class="alert alert-info"><i class="bi bi-info-circle me-2"></i>No restaurants found for this filter.</div>
<?php else: ?>
    <div class="card border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Restaurant</th>
                            <th>Owner</th>
                            <th>City</th>
                            <th>Registered</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($rows as $r): ?>
                        <?php
                        $pillMap = [
                            'pending'  => ['pill-pending-approval', 'bi-hourglass-split', 'Pending'],
                            'approved' => ['pill-approved',         'bi-check-circle',    'Approved'],
                            'rejected' => ['pill-rejected',         'bi-x-circle',        'Rejected'],
                            'inactive' => ['pill-inactive',         'bi-slash-circle',    'Inactive'],
                        ];
                        [$cls, $icon, $label] = $pillMap[$r['status']] ?? ['pill-inactive','bi-question','Unknown'];
                        ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <?php if ($r['logo_path']): ?>
                                        <img src="<?php echo e($r['logo_path']); ?>" style="width:36px;height:36px;border-radius:.5rem;object-fit:cover;" alt="">
                                    <?php else: ?>
                                        <div style="width:36px;height:36px;background:rgba(255,79,24,.1);border-radius:.5rem;display:flex;align-items:center;justify-content:center;font-size:1rem;">🍽️</div>
                                    <?php endif; ?>
                                    <div>
                                        <div style="font-weight:600;"><?php echo e($r['name']); ?></div>
                                        <?php if ($r['contact_phone']): ?>
                                            <div style="font-size:.75rem;color:#9ca3af;"><?php echo e($r['contact_phone']); ?></div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div style="font-size:.875rem;"><?php echo e($r['owner_name']); ?></div>
                                <div style="font-size:.75rem;color:#9ca3af;"><?php echo e($r['email']); ?></div>
                            </td>
                            <td style="font-size:.875rem;"><?php echo e($r['city']); ?></td>
                            <td style="font-size:.78rem;color:#9ca3af;"><?php echo e(substr($r['created_at'], 0, 10)); ?></td>
                            <td><span class="pill <?php echo $cls; ?>"><i class="bi <?php echo $icon; ?>"></i> <?php echo $label; ?></span></td>
                            <td>
                                <div class="d-flex gap-1 flex-wrap">
                                <?php if ($r['status'] === 'pending'): ?>
                                    <a href="?action=approve&id=<?php echo (int)$r['id']; ?>&status=<?php echo $filter; ?>" class="btn btn-sm btn-success">
                                        <i class="bi bi-check-lg me-1"></i>Approve
                                    </a>
                                    <a href="?action=reject&id=<?php echo (int)$r['id']; ?>&status=<?php echo $filter; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Reject this restaurant?');">
                                        <i class="bi bi-x-lg me-1"></i>Reject
                                    </a>
                                <?php elseif ($r['status'] === 'approved'): ?>
                                    <a href="?action=deactivate&id=<?php echo (int)$r['id']; ?>&status=<?php echo $filter; ?>" class="btn btn-sm btn-warning" onclick="return confirm('Deactivate this restaurant?');">
                                        <i class="bi bi-slash-circle me-1"></i>Deactivate
                                    </a>
                                <?php elseif (in_array($r['status'], ['rejected','inactive'])): ?>
                                    <a href="?action=activate&id=<?php echo (int)$r['id']; ?>&status=<?php echo $filter; ?>" class="btn btn-sm btn-success">
                                        <i class="bi bi-check-circle me-1"></i>Re-Activate
                                    </a>
                                <?php endif; ?>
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

<?php include __DIR__ . '/partials/footer.php'; ?>
