<?php
require_once __DIR__ . '/init.php';
$pdo = getPDO();

$errors = [];
$name = $email = $phone = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if ($name === '')                               $errors[] = 'Full name is required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'A valid email address is required.';
    if (strlen($password) < 6)                      $errors[] = 'Password must be at least 6 characters.';
    if ($password !== $confirm)                     $errors[] = 'Passwords do not match.';

    if (!$errors) {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = 'This email is already registered. Please log in instead.';
        } else {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare('INSERT INTO users (name, email, phone, password_hash, role, status) VALUES (?, ?, ?, ?, "customer", "active")');
            $stmt->execute([$name, $email, $phone, $hash]);
            $_SESSION['flash_success'] = 'Registration successful! Please log in.';
            header('Location: ' . BASE_URL . 'customer_login.php');
            exit;
        }
    }
}

include __DIR__ . '/partials/header.php';
?>

<div style="max-width:520px;margin:2rem auto;">
    <div class="card">
        <div class="card-body p-4">
            <div class="text-center mb-4">
                <div style="width:56px;height:56px;background:rgba(255,79,24,.1);border-radius:1rem;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;color:#ff4f18;font-size:1.5rem;">
                    <i class="bi bi-person-plus-fill"></i>
                </div>
                <h4 class="auth-title mb-0">Create Account</h4>
                <p class="text-muted" style="font-size:.875rem;">Join Eato and start ordering today.</p>
            </div>

            <?php if ($errors): ?>
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <ul class="mb-0 ps-3"><?php foreach ($errors as $err): ?><li><?php echo e($err); ?></li><?php endforeach; ?></ul>
                </div>
            <?php endif; ?>

            <form method="post" novalidate>
                <div class="mb-3">
                    <label class="form-label"><i class="bi bi-person me-1"></i>Full Name</label>
                    <input type="text" name="name" class="form-control" placeholder="Muhammad Ali" value="<?php echo e($name); ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label"><i class="bi bi-envelope me-1"></i>Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="you@example.com" value="<?php echo e($email); ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label"><i class="bi bi-telephone me-1"></i>Phone Number <span class="text-muted fw-normal">(optional)</span></label>
                    <input type="text" name="phone" class="form-control" placeholder="03XX-XXXXXXX" value="<?php echo e($phone); ?>">
                </div>
                <div class="row g-3 mb-4">
                    <div class="col-6">
                        <label class="form-label"><i class="bi bi-lock me-1"></i>Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Min. 6 characters" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label"><i class="bi bi-lock-fill me-1"></i>Confirm Password</label>
                        <input type="password" name="confirm_password" class="form-control" placeholder="Repeat password" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2">
                    <i class="bi bi-person-check me-2"></i>Register Now
                </button>
            </form>

            <hr class="my-3">
            <p class="text-center text-muted mb-0" style="font-size:.875rem;">
                Already have an account? <a href="customer_login.php" style="color:#ff4f18;font-weight:600;">Sign in</a>
            </p>
        </div>
    </div>
</div>

<?php include __DIR__ . '/partials/footer.php'; ?>
