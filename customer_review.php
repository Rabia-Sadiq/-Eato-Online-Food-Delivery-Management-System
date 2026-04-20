<?php
require_once __DIR__ . '/init.php';
require_login('customer', 'customer_login.php');
$pdo = getPDO();

$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;

$stmt = $pdo->prepare('SELECT o.*, r.name AS restaurant_name FROM orders o JOIN restaurants r ON o.restaurant_id = r.id WHERE o.id = ? AND o.customer_id = ?');
$stmt->execute([$order_id, $_SESSION['user']['id']]);
$order = $stmt->fetch();

if (!$order || $order['status'] !== 'delivered') {
    header('Location: ' . BASE_URL . 'customer_orders.php');
    exit;
}

// Check if already reviewed
$already = $pdo->prepare('SELECT id FROM reviews WHERE order_id = ?');
$already->execute([$order_id]);
if ($already->fetch()) {
    $_SESSION['flash_success'] = 'You have already submitted a review for this order.';
    header('Location: ' . BASE_URL . 'customer_orders.php');
    exit;
}

$errors  = [];
$rating  = (int)($_POST['rating'] ?? 0);
$comment = trim($_POST['comment'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($rating < 1 || $rating > 5) $errors[] = 'Please select a rating between 1 and 5 stars.';

    if (!$errors) {
        $stmt = $pdo->prepare('INSERT INTO reviews (order_id, customer_id, restaurant_id, rating, comment) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$order_id, $_SESSION['user']['id'], $order['restaurant_id'], $rating, $comment]);
        $_SESSION['flash_success'] = 'Thank you! Your review has been submitted.';
        header('Location: ' . BASE_URL . 'customer_orders.php');
        exit;
    }
}

include __DIR__ . '/partials/header.php';
?>

<div style="max-width:540px;margin:0 auto;">
    <div class="page-header">
        <h3><i class="bi bi-star-fill me-2" style="color:#f59e0b;"></i>Write a Review</h3>
        <a href="customer_orders.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Back</a>
    </div>

    <!-- Order Info Banner -->
    <div class="card border-0 mb-4" style="background:linear-gradient(135deg,#fef9c3,#fde68a);border-radius:1rem;">
        <div class="card-body p-3 d-flex gap-3 align-items-center">
            <div style="font-size:2rem;">🍽️</div>
            <div>
                <div style="font-weight:700;font-family:'Syne',sans-serif;"><?php echo e($order['restaurant_name']); ?></div>
                <div style="font-size:.82rem;color:#78350f;">Order #<?php echo (int)$order['id']; ?> &nbsp;·&nbsp; <?php echo e($order['created_at']); ?></div>
            </div>
        </div>
    </div>

    <div class="card border-0">
        <div class="card-body p-4">

            <?php if ($errors): ?>
                <div class="alert alert-danger"><i class="bi bi-exclamation-circle me-2"></i><?php foreach ($errors as $err) echo e($err); ?></div>
            <?php endif; ?>

            <form method="post" novalidate>
                <!-- Star Rating -->
                <div class="mb-4">
                    <label class="form-label d-block"><i class="bi bi-star me-1"></i>Your Rating <span class="text-danger">*</span></label>
                    <div class="star-rating" id="starRating">
                        <?php for ($i = 5; $i >= 1; $i--): ?>
                            <input type="radio" id="star<?php echo $i; ?>" name="rating" value="<?php echo $i; ?>" <?php if ($rating === $i) echo 'checked'; ?>>
                            <label for="star<?php echo $i; ?>" title="<?php echo $i; ?> star<?php echo $i > 1 ? 's' : ''; ?>">★</label>
                        <?php endfor; ?>
                    </div>
                    <div id="ratingText" class="mt-2 text-muted small"></div>
                </div>

                <div class="mb-4">
                    <label class="form-label"><i class="bi bi-chat-quote me-1"></i>Your Comment <span class="text-muted fw-normal">(optional)</span></label>
                    <textarea name="comment" class="form-control" rows="4" placeholder="Tell others about your experience with this restaurant..."><?php echo e($comment); ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2">
                    <i class="bi bi-send me-2"></i>Submit Review
                </button>
            </form>
        </div>
    </div>
</div>

<script>
const labels = {1:'Poor 😞', 2:'Fair 😐', 3:'Good 🙂', 4:'Very Good 😊', 5:'Excellent 🌟'};
document.querySelectorAll('#starRating input').forEach(radio => {
    radio.addEventListener('change', function() {
        document.getElementById('ratingText').textContent = labels[this.value] || '';
    });
});
</script>

<?php include __DIR__ . '/partials/footer.php'; ?>
