<?php
require_once __DIR__ . '/init.php';
$pdo = getPDO();

$errors = [];
$name = $email = $phone = '';
$rest_name = $address = $city = $rest_phone = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name       = trim($_POST['name'] ?? '');
    $email      = trim($_POST['email'] ?? '');
    $phone      = trim($_POST['phone'] ?? '');
    $password   = $_POST['password'] ?? '';
    $confirm    = $_POST['confirm_password'] ?? '';
    $rest_name  = trim($_POST['restaurant_name'] ?? '');
    $address    = trim($_POST['address'] ?? '');
    $city       = trim($_POST['city'] ?? '');
    $rest_phone = trim($_POST['restaurant_phone'] ?? '');

    if ($name === '' || $rest_name === '' || $address === '' || $city === '')
        $errors[] = 'Please fill in all required fields.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL))
        $errors[] = 'A valid email address is required.';
    if (strlen($password) < 6)
        $errors[] = 'Password must be at least 6 characters.';
    if ($password !== $confirm)
        $errors[] = 'Passwords do not match.';

    $logo_path = null;
    if (!empty($_FILES['logo']['name'])) {
        $upload_dir = 'uploads/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
        $ext      = strtolower(pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION));
        $allowed  = ['jpg','jpeg','png','gif','webp'];
        if (in_array($ext, $allowed)) {
            $filename = 'logo_' . time() . '_' . mt_rand(1000,9999) . '.' . $ext;
            $target   = $upload_dir . $filename;
            if (move_uploaded_file($_FILES['logo']['tmp_name'], $target)) {
                $logo_path = $target;
            }
        } else {
            $errors[] = 'Logo must be a JPG, PNG, GIF, or WEBP image.';
        }
    }

    if (!$errors) {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = 'This email is already registered. Please log in instead.';
        } else {
            $pdo->beginTransaction();
            try {
                $hash = password_hash($password, PASSWORD_BCRYPT);
                $stmt = $pdo->prepare('INSERT INTO users (name, email, phone, password_hash, role, status) VALUES (?, ?, ?, ?, "restaurant", "active")');
                $stmt->execute([$name, $email, $phone, $hash]);
                $user_id = (int)$pdo->lastInsertId();

                $stmt = $pdo->prepare('INSERT INTO restaurants (user_id, name, address, city, contact_phone, logo_path, status) VALUES (?, ?, ?, ?, ?, ?, "pending")');
                $stmt->execute([$user_id, $rest_name, $address, $city, $rest_phone, $logo_path]);

                $pdo->commit();
                $_SESSION['flash_success'] = 'Registration submitted! Your restaurant is pending admin approval.';
                header('Location: ' . BASE_URL . 'restaurant_login.php');
                exit;
            } catch (Exception $e) {
                $pdo->rollBack();
                $errors[] = 'An error occurred. Please try again.';
            }
        }
    }
}

include __DIR__ . '/partials/header.php';
?>

<div style="max-width:760px;margin:1.5rem auto;">
    <div class="text-center mb-4">
        <div style="width:56px;height:56px;background:rgba(255,79,24,.1);border-radius:1rem;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;color:#ff4f18;font-size:1.5rem;">
            <i class="bi bi-shop-window-fill"></i>
        </div>
        <h3 style="font-family:'Syne',sans-serif;font-weight:800;">Register Your Restaurant</h3>
        <p class="text-muted" style="font-size:.9rem;">Complete the form below. Your restaurant will be reviewed and approved by admin before going live.</p>
    </div>

    <?php if ($errors): ?>
        <div class="alert alert-danger">
            <i class="bi bi-exclamation-triangle me-2"></i>
            <ul class="mb-0 ps-3"><?php foreach ($errors as $err): ?><li><?php echo e($err); ?></li><?php endforeach; ?></ul>
        </div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data" novalidate>
        <!-- Owner Details -->
        <div class="card border-0 mb-3">
            <div class="card-body p-4">
                <h6 class="mb-3" style="font-family:'Syne',sans-serif;font-weight:700;color:#ff4f18;">
                    <i class="bi bi-person-fill me-2"></i>Owner Information
                </h6>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Full Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="Muhammad Ali" value="<?php echo e($name); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email Address <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" placeholder="owner@example.com" value="<?php echo e($email); ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Phone Number</label>
                        <input type="text" name="phone" class="form-control" placeholder="03XX-XXXXXXX" value="<?php echo e($phone); ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Password <span class="text-danger">*</span></label>
                        <input type="password" name="password" class="form-control" placeholder="Min. 6 characters" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Confirm Password <span class="text-danger">*</span></label>
                        <input type="password" name="confirm_password" class="form-control" placeholder="Repeat password" required>
                    </div>
                </div>
            </div>
        </div>

        <!-- Restaurant Details -->
        <div class="card border-0 mb-4">
            <div class="card-body p-4">
                <h6 class="mb-3" style="font-family:'Syne',sans-serif;font-weight:700;color:#ff4f18;">
                    <i class="bi bi-shop me-2"></i>Restaurant Details
                </h6>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Restaurant Name <span class="text-danger">*</span></label>
                        <input type="text" name="restaurant_name" class="form-control" placeholder="e.g. Lahori Desi Khana" value="<?php echo e($rest_name); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">City <span class="text-danger">*</span></label>
                        <input type="text" name="city" class="form-control" placeholder="e.g. Lahore" value="<?php echo e($city); ?>" required>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label">Full Address <span class="text-danger">*</span></label>
                        <textarea name="address" class="form-control" rows="2" placeholder="Street, Area, City" required><?php echo e($address); ?></textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Restaurant Phone</label>
                        <input type="text" name="restaurant_phone" class="form-control" placeholder="042-XXXXXXX" value="<?php echo e($rest_phone); ?>">
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Restaurant Logo <span class="text-muted fw-normal">(optional, JPG/PNG)</span></label>
                        <input type="file" name="logo" class="form-control" accept="image/*">
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex gap-3 align-items-center">
            <button type="submit" class="btn btn-primary px-5 py-2">
                <i class="bi bi-send me-2"></i>Submit Registration
            </button>
            <span class="text-muted small">Already registered? <a href="restaurant_login.php" style="color:#ff4f18;font-weight:600;">Sign in</a></span>
        </div>
    </form>
</div>

<?php include __DIR__ . '/partials/footer.php'; ?>
