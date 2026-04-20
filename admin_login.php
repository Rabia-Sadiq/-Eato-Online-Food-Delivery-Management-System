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
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? AND role = "admin" LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && $user['status'] === 'active' && password_verify($password, $user['password_hash'])) {
            $_SESSION['user'] = ['id' => $user['id'], 'name' => $user['name'], 'role' => $user['role']];
            header('Location: ' . BASE_URL . 'admin_dashboard.php');
            exit;
        } else {
            $errors[] = 'Invalid credentials. Please try again.';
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
                    <i class="bi bi-shield-lock-fill"></i>
                </div>
                <h4 class="auth-title mb-0">Admin Login</h4>
                <p class="text-muted" style="font-size:.875rem;">Restricted access — authorised personnel only.</p>
            </div>

            <?php if ($errors): ?>
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-circle me-2"></i>
                    <?php foreach ($errors as $err): ?><div><?php echo e($err); ?></div><?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="post" novalidate>
                <div class="mb-3">
                    <label class="form-label"><i class="bi bi-envelope me-1"></i>Admin Email</label>
                    <input type="email" name="email" class="form-control" placeholder="admin@eato.com" value="<?php echo e($email); ?>" required>
                </div>
                <div class="mb-4">
                    <label class="form-label"><i class="bi bi-lock me-1"></i>Password</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2">
                    <i class="bi bi-shield-check me-2"></i>Login to Admin Panel
                </button>
            </form>

            <hr class="my-3">
            <p class="text-center text-muted mb-0" style="font-size:.82rem;">
                <a href="index.php" style="color:#6b7280;"><i class="bi bi-arrow-left me-1"></i>Back to Home</a>
            </p>
        </div>
    </div>
</div>

<?php include __DIR__ . '/partials/footer.php'; ?>
