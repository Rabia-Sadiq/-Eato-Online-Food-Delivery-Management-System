<?php
require_once __DIR__ . '/init.php';
$pdo = getPDO();

$errors = [];
$email  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
    if ($password === '')                            $errors[] = 'Password is required.';

    if (!$errors) {
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? AND role = "restaurant" LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && $user['status'] === 'active' && password_verify($password, $user['password_hash'])) {
            $rStmt = $pdo->prepare('SELECT * FROM restaurants WHERE user_id = ? LIMIT 1');
            $rStmt->execute([$user['id']]);
            $restaurant = $rStmt->fetch();

            if ($restaurant && $restaurant['status'] === 'approved') {
                $_SESSION['user'] = [
                    'id'            => $user['id'],
                    'name'          => $user['name'],
                    'role'          => $user['role'],
                    'restaurant_id' => $restaurant['id'],
                ];
                header('Location: ' . BASE_URL . 'restaurant_dashboard.php');
                exit;
            } elseif ($restaurant && $restaurant['status'] === 'pending') {
                $errors[] = 'Your restaurant is still pending admin approval. Please wait.';
            } else {
                $errors[] = 'Your restaurant account is not approved. Please contact admin.';
            }
        } else {
            $errors[] = 'Invalid email or password. Please try again.';
        }
    }
}

include __DIR__ . '/partials/header.php';
?>

<div class="auth-card">
    <div class="card">
        <div class="card-body">
            <div class="text-center mb-4">
                <div style="width:56px;height:56px;background:rgba(255,79,24,.1);border-radius:1rem;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;color:#ff4f18;font-size:1.5rem;">
                    <i class="bi bi-shop-window-fill"></i>
                </div>
                <h4 class="auth-title mb-0">Restaurant Login</h4>
                <p class="text-muted" style="font-size:.875rem;">Manage your menu, orders & sales.</p>
            </div>

            <?php if (isset($_SESSION['flash_success'])): ?>
                <div class="alert alert-success"><i class="bi bi-check-circle me-2"></i><?php echo e($_SESSION['flash_success']); unset($_SESSION['flash_success']); ?></div>
            <?php endif; ?>

            <?php if ($errors): ?>
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-circle me-2"></i>
                    <?php foreach ($errors as $err): ?><div><?php echo e($err); ?></div><?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="post" novalidate>
                <div class="mb-3">
                    <label class="form-label"><i class="bi bi-envelope me-1"></i>Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="owner@restaurant.com" value="<?php echo e($email); ?>" required>
                </div>
                <div class="mb-4">
                    <label class="form-label"><i class="bi bi-lock me-1"></i>Password</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
                </button>
            </form>

            <hr class="my-3">
            <p class="text-center text-muted mb-0" style="font-size:.875rem;">
                New restaurant? <a href="restaurant_register.php" style="color:#ff4f18;font-weight:600;">Register here</a>
            </p>
        </div>
    </div>
</div>

<?php include __DIR__ . '/partials/footer.php'; ?>
