<?php include __DIR__ . '/partials/header.php'; ?>

<!-- Hero Section -->
<section class="py-5">
    <div class="row align-items-center g-5">
        <div class="col-lg-6">
            <span class="badge rounded-pill px-3 py-2 mb-3" style="background:rgba(255,79,24,.12);color:#ff4f18;font-weight:600;font-size:.8rem;">
                <i class="bi bi-lightning-fill me-1"></i>Food Delivery Platform
            </span>
            <h1 style="font-family:'Syne',sans-serif;font-weight:800;font-size:2.8rem;line-height:1.15;letter-spacing:-.03em;" class="mb-3">
                Order fresh food<br>from <span style="color:#ff4f18;">local restaurants.</span>
            </h1>
            <p class="text-muted mb-4" style="font-size:1.05rem;line-height:1.7;">
                Eato connects you with the best restaurants in your area. Browse menus, add to cart, and place Cash on Delivery orders in minutes.
            </p>
            <div class="d-flex flex-wrap gap-3">
                <a href="customer_register.php" class="btn btn-primary btn-lg px-4">
                    <i class="bi bi-person-plus me-2"></i>I'm a Customer
                </a>
                <a href="restaurant_register.php" class="btn btn-outline-primary btn-lg px-4">
                    <i class="bi bi-shop me-2"></i>I'm a Restaurant
                </a>
            </div>
            <div class="d-flex flex-wrap gap-4 mt-4">
                <div class="d-flex align-items-center gap-2 text-muted" style="font-size:.88rem;">
                    <div style="width:36px;height:36px;background:rgba(255,79,24,.1);border-radius:.5rem;display:flex;align-items:center;justify-content:center;color:#ff4f18;">
                        <i class="bi bi-clock"></i>
                    </div>
                    <div><strong class="d-block text-dark">Quick Setup</strong>Register in minutes</div>
                </div>
                <div class="d-flex align-items-center gap-2 text-muted" style="font-size:.88rem;">
                    <div style="width:36px;height:36px;background:rgba(255,79,24,.1);border-radius:.5rem;display:flex;align-items:center;justify-content:center;color:#ff4f18;">
                        <i class="bi bi-cash-coin"></i>
                    </div>
                    <div><strong class="d-block text-dark">COD Supported</strong>No card needed</div>
                </div>
                <div class="d-flex align-items-center gap-2 text-muted" style="font-size:.88rem;">
                    <div style="width:36px;height:36px;background:rgba(255,79,24,.1);border-radius:.5rem;display:flex;align-items:center;justify-content:center;color:#ff4f18;">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <div><strong class="d-block text-dark">Verified Restaurants</strong>Admin approved only</div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0" style="border-radius:1.25rem;overflow:hidden;box-shadow:0 20px 60px rgba(0,0,0,.12);">
                <div style="background:linear-gradient(135deg,#ff4f18,#ff8c42);padding:1.5rem 1.5rem .5rem;color:#fff;">
                    <h5 style="font-family:'Syne',sans-serif;font-weight:700;margin-bottom:.25rem;">Quick Access</h5>
                    <p style="font-size:.85rem;opacity:.85;margin:0;">Jump directly to your panel</p>
                </div>
                <div class="card-body p-0">
                    <a href="customer_login.php" class="d-flex align-items-center gap-3 p-3 text-decoration-none border-bottom" style="color:inherit;transition:background .15s;" onmouseover="this.style.background='#fff8f6'" onmouseout="this.style.background=''">
                        <div style="width:42px;height:42px;background:#fff0eb;border-radius:.65rem;display:flex;align-items:center;justify-content:center;color:#ff4f18;font-size:1.2rem;flex-shrink:0;">
                            <i class="bi bi-person"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div style="font-weight:600;font-size:.95rem;">Customer Panel</div>
                            <div style="font-size:.8rem;color:#6b7280;">Browse restaurants & place orders</div>
                        </div>
                        <i class="bi bi-chevron-right text-muted"></i>
                    </a>
                    <a href="restaurant_login.php" class="d-flex align-items-center gap-3 p-3 text-decoration-none border-bottom" style="color:inherit;transition:background .15s;" onmouseover="this.style.background='#fff8f6'" onmouseout="this.style.background=''">
                        <div style="width:42px;height:42px;background:#fff0eb;border-radius:.65rem;display:flex;align-items:center;justify-content:center;color:#ff4f18;font-size:1.2rem;flex-shrink:0;">
                            <i class="bi bi-shop"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div style="font-weight:600;font-size:.95rem;">Restaurant Panel</div>
                            <div style="font-size:.8rem;color:#6b7280;">Manage menu, orders & reports</div>
                        </div>
                        <i class="bi bi-chevron-right text-muted"></i>
                    </a>
                    <a href="admin_login.php" class="d-flex align-items-center gap-3 p-3 text-decoration-none" style="color:inherit;transition:background .15s;" onmouseover="this.style.background='#fff8f6'" onmouseout="this.style.background=''">
                        <div style="width:42px;height:42px;background:#fff0eb;border-radius:.65rem;display:flex;align-items:center;justify-content:center;color:#ff4f18;font-size:1.2rem;flex-shrink:0;">
                            <i class="bi bi-shield-lock"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div style="font-weight:600;font-size:.95rem;">Admin Panel</div>
                            <div style="font-size:.8rem;color:#6b7280;">Monitor metrics & approve restaurants</div>
                        </div>
                        <i class="bi bi-chevron-right text-muted"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Feature Strip -->
<section class="py-4 mb-2">
    <div class="row g-3">
        <?php
        $features = [
            ['bi bi-search','Browse Restaurants','Filter by city or area to find local eateries near you.'],
            ['bi bi-cart3','Easy Ordering','Add items to cart and checkout with Cash on Delivery.'],
            ['bi bi-receipt','Track Orders','See real-time status updates from pending to delivered.'],
            ['bi bi-star','Rate & Review','Share feedback after every delivered order.'],
        ];
        foreach ($features as [$icon, $title, $desc]):
        ?>
        <div class="col-md-3 col-sm-6">
            <div class="card h-100 border-0" style="border-radius:1rem;box-shadow:0 4px 18px rgba(0,0,0,.07);">
                <div class="card-body p-3">
                    <div style="width:42px;height:42px;background:rgba(255,79,24,.1);border-radius:.65rem;display:flex;align-items:center;justify-content:center;color:#ff4f18;font-size:1.25rem;margin-bottom:.85rem;">
                        <i class="<?php echo $icon; ?>"></i>
                    </div>
                    <h6 style="font-family:'Syne',sans-serif;font-weight:700;font-size:.95rem;margin-bottom:.35rem;"><?php echo $title; ?></h6>
                    <p class="text-muted mb-0" style="font-size:.82rem;line-height:1.55;"><?php echo $desc; ?></p>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<?php include __DIR__ . '/partials/footer.php'; ?>
