<?php
require_once __DIR__ . '/init.php';
require_login('restaurant', 'restaurant_login.php');
$pdo = getPDO();

$restaurant_id = $_SESSION['user']['restaurant_id'] ?? 0;
$errors        = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add' || $action === 'edit') {
        $id          = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        $name        = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $price       = (float)($_POST['price'] ?? 0);

        if ($name === '')   $errors[] = 'Item name is required.';
        if ($price <= 0)    $errors[] = 'Price must be greater than 0.';

        $image_path = null;
        if (!empty($_FILES['image']['name'])) {
            $upload_dir = 'uploads/';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
            $ext     = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg','jpeg','png','gif','webp'];
            if (in_array($ext, $allowed)) {
                $filename = 'menu_' . time() . '_' . mt_rand(1000,9999) . '.' . $ext;
                if (move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/' . $filename))
                    $image_path = 'uploads/' . $filename;
            }
        }

        if (!$errors) {
            if ($action === 'add') {
                $pdo->prepare('INSERT INTO menu_items (restaurant_id, name, description, price, image_path, is_active) VALUES (?, ?, ?, ?, ?, 1)')
                    ->execute([$restaurant_id, $name, $description, $price, $image_path]);
                $_SESSION['flash_success'] = '"' . $name . '" added to menu.';
            } else {
                if ($image_path) {
                    $pdo->prepare('UPDATE menu_items SET name=?, description=?, price=?, image_path=? WHERE id=? AND restaurant_id=?')
                        ->execute([$name, $description, $price, $image_path, $id, $restaurant_id]);
                } else {
                    $pdo->prepare('UPDATE menu_items SET name=?, description=?, price=? WHERE id=? AND restaurant_id=?')
                        ->execute([$name, $description, $price, $id, $restaurant_id]);
                }
                $_SESSION['flash_success'] = 'Menu item updated.';
            }
            header('Location: ' . BASE_URL . 'restaurant_menu_manage.php');
            exit;
        }

    } elseif ($action === 'toggle') {
        $id = (int)($_POST['id'] ?? 0);
        $pdo->prepare('UPDATE menu_items SET is_active = NOT is_active WHERE id = ? AND restaurant_id = ?')->execute([$id, $restaurant_id]);
        header('Location: ' . BASE_URL . 'restaurant_menu_manage.php');
        exit;

    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $pdo->prepare('DELETE FROM menu_items WHERE id = ? AND restaurant_id = ?')->execute([$id, $restaurant_id]);
        $_SESSION['flash_success'] = 'Menu item deleted.';
        header('Location: ' . BASE_URL . 'restaurant_menu_manage.php');
        exit;
    }
}

$editItem = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM menu_items WHERE id = ? AND restaurant_id = ?');
    $stmt->execute([(int)$_GET['edit'], $restaurant_id]);
    $editItem = $stmt->fetch();
}

$stmt = $pdo->prepare('SELECT * FROM menu_items WHERE restaurant_id = ? ORDER BY is_active DESC, created_at DESC');
$stmt->execute([$restaurant_id]);
$items = $stmt->fetchAll();

include __DIR__ . '/partials/header.php';
?>

<div class="page-header">
    <h3><i class="bi bi-menu-button-wide me-2" style="color:#ff4f18;"></i>Menu Management</h3>
    <a href="restaurant_dashboard.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Dashboard</a>
</div>

<?php if (isset($_SESSION['flash_success'])): ?>
    <div class="alert alert-success"><i class="bi bi-check-circle me-2"></i><?php echo e($_SESSION['flash_success']); unset($_SESSION['flash_success']); ?></div>
<?php endif; ?>
<?php if ($errors): ?>
    <div class="alert alert-danger"><i class="bi bi-exclamation-circle me-2"></i><?php foreach ($errors as $e) echo htmlspecialchars($e) . ' '; ?></div>
<?php endif; ?>

<div class="row g-4">
    <!-- Add / Edit Form -->
    <div class="col-lg-4">
        <div class="card border-0" style="position:sticky;top:90px;">
            <div class="card-body p-4">
                <h6 style="font-family:'Syne',sans-serif;font-weight:700;margin-bottom:1.25rem;">
                    <?php if ($editItem): ?>
                        <i class="bi bi-pencil-fill me-2" style="color:#ff4f18;"></i>Edit Item
                    <?php else: ?>
                        <i class="bi bi-plus-circle-fill me-2" style="color:#ff4f18;"></i>Add New Item
                    <?php endif; ?>
                </h6>
                <form method="post" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="<?php echo $editItem ? 'edit' : 'add'; ?>">
                    <?php if ($editItem): ?>
                        <input type="hidden" name="id" value="<?php echo (int)$editItem['id']; ?>">
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label">Item Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. Chicken Biryani" value="<?php echo e($editItem['name'] ?? ''); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="2" placeholder="Brief description of the item..."><?php echo e($editItem['description'] ?? ''); ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Price (Rs.) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">Rs.</span>
                            <input type="number" step="0.01" min="1" name="price" class="form-control" placeholder="0.00" value="<?php echo e($editItem['price'] ?? ''); ?>" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Item Image <span class="text-muted fw-normal">(optional)</span></label>
                        <?php if (!empty($editItem['image_path'])): ?>
                            <div class="mb-2">
                                <img src="<?php echo e($editItem['image_path']); ?>" style="height:80px;border-radius:.5rem;object-fit:cover;" alt="">
                                <div class="text-muted small mt-1">Upload new image to replace</div>
                            </div>
                        <?php endif; ?>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1">
                            <?php echo $editItem ? '<i class="bi bi-save me-1"></i>Save Changes' : '<i class="bi bi-plus-lg me-1"></i>Add Item'; ?>
                        </button>
                        <?php if ($editItem): ?>
                            <a href="restaurant_menu_manage.php" class="btn btn-outline-secondary"><i class="bi bi-x"></i></a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Items List -->
    <div class="col-lg-8">
        <div class="card border-0">
            <div class="card-body p-0">
                <div class="p-3 pb-0 d-flex justify-content-between align-items-center">
                    <h6 style="font-family:'Syne',sans-serif;font-weight:700;margin:0;">
                        Menu Items
                        <span class="badge ms-1" style="background:#ff4f18;color:#fff;"><?php echo count($items); ?></span>
                    </h6>
                </div>

                <?php if (!$items): ?>
                    <div class="p-5 text-center text-muted">
                        <div style="font-size:3rem;opacity:.3;margin-bottom:.75rem;">🍛</div>
                        <strong>No menu items yet.</strong>
                        <div>Use the form on the left to add your first item.</div>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>Price</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($items as $item): ?>
                                <tr style="<?php echo !$item['is_active'] ? 'opacity:.55;' : ''; ?>">
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <?php if ($item['image_path']): ?>
                                                <img src="<?php echo e($item['image_path']); ?>" style="width:40px;height:40px;border-radius:.5rem;object-fit:cover;" alt="">
                                            <?php else: ?>
                                                <div style="width:40px;height:40px;background:#fde68a;border-radius:.5rem;display:flex;align-items:center;justify-content:center;font-size:1.1rem;">🍛</div>
                                            <?php endif; ?>
                                            <div>
                                                <div style="font-weight:600;font-size:.9rem;"><?php echo e($item['name']); ?></div>
                                                <?php if ($item['description']): ?>
                                                    <div style="font-size:.75rem;color:#9ca3af;"><?php echo e(substr($item['description'], 0, 40)); ?><?php if(strlen($item['description'])>40) echo '...'; ?></div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="font-weight:600;color:#ff4f18;">Rs. <?php echo number_format($item['price'], 2); ?></td>
                                    <td>
                                        <span class="pill <?php echo $item['is_active'] ? 'pill-active' : 'pill-inactive'; ?>">
                                            <i class="bi <?php echo $item['is_active'] ? 'bi-eye' : 'bi-eye-slash'; ?>"></i>
                                            <?php echo $item['is_active'] ? 'Active' : 'Hidden'; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1 flex-wrap">
                                            <a href="restaurant_menu_manage.php?edit=<?php echo (int)$item['id']; ?>" class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form method="post" class="d-inline">
                                                <input type="hidden" name="action" value="toggle">
                                                <input type="hidden" name="id" value="<?php echo (int)$item['id']; ?>">
                                                <button class="btn btn-sm <?php echo $item['is_active'] ? 'btn-outline-warning' : 'btn-outline-success'; ?>" title="<?php echo $item['is_active'] ? 'Hide item' : 'Show item'; ?>">
                                                    <i class="bi <?php echo $item['is_active'] ? 'bi-eye-slash' : 'bi-eye'; ?>"></i>
                                                </button>
                                            </form>
                                            <form method="post" class="d-inline" onsubmit="return confirm('Delete this item permanently?');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?php echo (int)$item['id']; ?>">
                                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/partials/footer.php'; ?>
