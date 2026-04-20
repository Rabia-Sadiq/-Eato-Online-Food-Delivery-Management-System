<?php
require_once __DIR__ . '/init.php';
require_login('customer', 'customer_login.php');

if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update']) && isset($_POST['qty']) && is_array($_POST['qty'])) {
        foreach ($_POST['qty'] as $id => $qty) {
            $id  = (int)$id;
            $qty = max(0, (int)$qty);
            if ($qty === 0)                       unset($_SESSION['cart'][$id]);
            elseif (isset($_SESSION['cart'][$id])) $_SESSION['cart'][$id]['quantity'] = $qty;
        }
        $_SESSION['flash_success'] = 'Cart updated.';
    } elseif (isset($_POST['remove'], $_POST['id'])) {
        unset($_SESSION['cart'][(int)$_POST['id']]);
        $_SESSION['flash_success'] = 'Item removed from cart.';
    }
    header('Location: ' . BASE_URL . 'cart.php');
    exit;
}

$cart  = $_SESSION['cart'];
$total = 0;
foreach ($cart as $item) $total += $item['price'] * $item['quantity'];

include __DIR__ . '/partials/header.php';
?>

<div class="page-header">
    <h3><i class="bi bi-cart3 me-2" style="color:#ff4f18;"></i>My Cart</h3>
    <a href="customer_dashboard.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Continue Shopping</a>
</div>

<?php if (isset($_SESSION['flash_success'])): ?>
    <div class="alert alert-success"><i class="bi bi-check-circle me-2"></i><?php echo e($_SESSION['flash_success']); unset($_SESSION['flash_success']); ?></div>
<?php endif; ?>

<?php if (!$cart): ?>
    <div class="card border-0 text-center py-5">
        <div class="card-body">
            <div style="font-size:4rem;margin-bottom:1rem;opacity:.3;">🛒</div>
            <h5 style="font-family:'Syne',sans-serif;">Your cart is empty</h5>
            <p class="text-muted">Browse restaurants and add some items!</p>
            <a href="customer_dashboard.php" class="btn btn-primary px-4">Browse Restaurants</a>
        </div>
    </div>
<?php else: ?>
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0">
                <div class="card-body p-0">
                    <form method="post" id="cartForm">
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead>
                                    <tr>
                                        <th>Item</th>
                                        <th style="width:130px;">Quantity</th>
                                        <th>Price</th>
                                        <th>Subtotal</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php foreach ($cart as $id => $item): ?>
                                    <tr>
                                        <td>
                                            <div style="font-weight:600;"><?php echo e($item['name']); ?></div>
                                            <div style="font-size:.78rem;color:#6b7280;">Unit: Rs. <?php echo number_format($item['price'], 2); ?></div>
                                        </td>
                                        <td>
                                            <input type="number" name="qty[<?php echo (int)$id; ?>]" min="0" value="<?php echo (int)$item['quantity']; ?>" class="form-control form-control-sm">
                                        </td>
                                        <td>Rs. <?php echo number_format($item['price'], 2); ?></td>
                                        <td><strong>Rs. <?php echo number_format($item['price'] * $item['quantity'], 2); ?></strong></td>
                                        <td>
                                            <button type="submit" name="remove" value="1" class="btn btn-sm btn-outline-danger" onclick="document.getElementById('removeId').value='<?php echo (int)$id; ?>'">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <input type="hidden" name="id" id="removeId" value="">
                        <div class="p-3 d-flex justify-content-end">
                            <button type="submit" name="update" value="1" class="btn btn-outline-secondary btn-sm">
                                <i class="bi bi-arrow-clockwise me-1"></i>Update Cart
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0" style="position:sticky;top:90px;">
                <div class="card-body p-4">
                    <h5 style="font-family:'Syne',sans-serif;font-weight:700;margin-bottom:1rem;">Order Summary</h5>
                    <div class="d-flex justify-content-between mb-2 text-muted small">
                        <span>Items (<?php echo array_sum(array_column($cart,'quantity')); ?>)</span>
                        <span>Rs. <?php echo number_format($total, 2); ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2 text-muted small">
                        <span>Delivery</span>
                        <span class="text-success">Free</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2 text-muted small">
                        <span>Payment</span>
                        <span>Cash on Delivery</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-3">
                        <strong style="font-size:1.05rem;">Total</strong>
                        <strong style="font-size:1.2rem;color:#ff4f18;">Rs. <?php echo number_format($total, 2); ?></strong>
                    </div>
                    <a href="checkout.php" class="btn btn-primary w-100 py-2">
                        <i class="bi bi-credit-card me-2"></i>Proceed to Checkout
                    </a>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php include __DIR__ . '/partials/footer.php'; ?>
