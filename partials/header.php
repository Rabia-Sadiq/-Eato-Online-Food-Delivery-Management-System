<?php require_once __DIR__ . '/../init.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Eato – Food Delivery</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary:    #ff4f18;
            --primary-dk: #d93d0c;
            --primary-lt: rgba(255,79,24,.12);
            --dark:       #0d1117;
            --card-bg:    rgba(255,255,255,.97);
            --muted:      #6b7280;
            --border:     rgba(0,0,0,.09);
            --shadow:     0 8px 32px rgba(0,0,0,.10);
            --radius:     1rem;
        }
        *, *::before, *::after { box-sizing: border-box; }
        body { font-family: 'DM Sans', sans-serif; background: #f5f4f0; color: #1a1a1a; min-height: 100vh; }

        .navbar { background: var(--dark); padding: .75rem 0; position: sticky; top: 0; z-index: 1030; box-shadow: 0 2px 20px rgba(0,0,0,.35); }
        .navbar-brand { font-family: 'Syne', sans-serif; font-weight: 800; font-size: 1.6rem; color: #fff !important; letter-spacing: -.02em; }
        .navbar-brand span { color: var(--primary); }
        .nav-link { font-weight: 500; color: rgba(255,255,255,.75) !important; padding: .4rem .75rem !important; border-radius: .5rem; transition: color .18s, background .18s; }
        .nav-link:hover { color: #fff !important; background: rgba(255,255,255,.08); }
        .nav-badge { background: var(--primary); color: #fff; font-size: .65rem; padding: .15rem .45rem; border-radius: 999px; margin-left: .3rem; vertical-align: middle; }

        main.container { padding-top: 2rem; padding-bottom: 3rem; }

        .card { border: 1px solid var(--border); border-radius: var(--radius); background: var(--card-bg); box-shadow: var(--shadow); }
        .card-img-top { height: 180px; object-fit: cover; border-radius: var(--radius) var(--radius) 0 0; }

        .btn-primary { background: var(--primary); border-color: var(--primary); font-weight: 600; border-radius: .6rem; }
        .btn-primary:hover, .btn-primary:focus { background: var(--primary-dk); border-color: var(--primary-dk); }
        .btn-outline-primary { color: var(--primary); border-color: var(--primary); font-weight: 600; border-radius: .6rem; }
        .btn-outline-primary:hover { background: var(--primary); border-color: var(--primary); color: #fff; }
        .btn-outline-secondary, .btn-success, .btn-warning, .btn-outline-danger { border-radius: .6rem; font-weight: 600; }

        .form-control, .form-select { border-radius: .6rem; border: 1.5px solid #e0e0e0; font-size: .95rem; padding: .55rem .85rem; }
        .form-control:focus, .form-select:focus { border-color: var(--primary); box-shadow: 0 0 0 .2rem rgba(255,79,24,.18); }
        .form-label { font-weight: 600; font-size: .875rem; margin-bottom: .35rem; }
        .input-group-text { border-radius: .6rem 0 0 .6rem; }

        .table thead th { background: var(--dark); color: #fff; font-weight: 600; font-size: .85rem; letter-spacing: .02em; padding: .8rem 1rem; border: none; }
        .table thead th:first-child { border-radius: .5rem 0 0 0; }
        .table thead th:last-child  { border-radius: 0 .5rem 0 0; }
        .table tbody tr:hover { background: rgba(255,79,24,.04); }
        .table td { padding: .75rem 1rem; vertical-align: middle; border-color: #f0f0f0; }
        .table tfoot td { padding: .75rem 1rem; border-top: 2px solid #e5e7eb; font-weight: 700; }

        .pill { display: inline-flex; align-items: center; gap: .3rem; padding: .25rem .75rem; border-radius: 999px; font-size: .75rem; font-weight: 600; }
        .pill-pending           { background: #fef9c3; color: #92400e; }
        .pill-accepted          { background: #dcfce7; color: #166534; }
        .pill-delivered         { background: #d1fae5; color: #065f46; }
        .pill-rejected          { background: #fee2e2; color: #991b1b; }
        .pill-cancelled         { background: #f1f5f9; color: #475569; }
        .pill-active            { background: #dcfce7; color: #166534; }
        .pill-inactive          { background: #f1f5f9; color: #64748b; }
        .pill-pending-approval  { background: #fef3c7; color: #92400e; }
        .pill-approved          { background: #dcfce7; color: #166534; }

        .page-header { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: .75rem; margin-bottom: 1.75rem; }
        .page-header h3 { font-family: 'Syne', sans-serif; font-weight: 700; font-size: 1.6rem; margin: 0; }

        .stat-card { border-radius: var(--radius); padding: 1.25rem; background: var(--card-bg); box-shadow: var(--shadow); border: 1px solid var(--border); display: flex; align-items: center; gap: 1rem; }
        .stat-icon { width: 52px; height: 52px; border-radius: .75rem; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; flex-shrink: 0; }
        .stat-value { font-family: 'Syne', sans-serif; font-size: 1.8rem; font-weight: 700; line-height: 1; }
        .stat-label { font-size: .82rem; color: var(--muted); font-weight: 500; margin-top: .2rem; }

        .auth-card { max-width: 440px; margin: 2.5rem auto; }
        .auth-card .card-body { padding: 2.25rem; }
        .auth-title { font-family: 'Syne', sans-serif; font-weight: 700; font-size: 1.5rem; margin-bottom: 1.5rem; }

        .alert { border-radius: .75rem; font-weight: 500; font-size: .9rem; border: none; }
        .alert-success { background: #d1fae5; color: #065f46; }
        .alert-danger  { background: #fee2e2; color: #991b1b; }
        .alert-info    { background: #e0f2fe; color: #0c4a6e; }
        .alert-warning { background: #fef9c3; color: #78350f; }

        .restaurant-card { transition: transform .2s, box-shadow .2s; }
        .restaurant-card:hover { transform: translateY(-4px); box-shadow: 0 16px 40px rgba(0,0,0,.13); }
        .restaurant-placeholder { height: 180px; background: linear-gradient(135deg, #ff4f18 0%, #ff8c42 100%); display: flex; align-items: center; justify-content: center; font-size: 3rem; border-radius: var(--radius) var(--radius) 0 0; }
        .menu-card { transition: transform .2s, box-shadow .2s; }
        .menu-card:hover { transform: translateY(-3px); box-shadow: 0 14px 36px rgba(0,0,0,.12); }
        .menu-placeholder { height: 160px; background: linear-gradient(135deg, #fde68a 0%, #fbbf24 100%); display: flex; align-items: center; justify-content: center; font-size: 2.5rem; border-radius: var(--radius) var(--radius) 0 0; }

        .star-rating { display: flex; flex-direction: row-reverse; gap: .25rem; }
        .star-rating input { display: none; }
        .star-rating label { font-size: 2rem; cursor: pointer; color: #d1d5db; transition: color .15s; }
        .star-rating input:checked ~ label,
        .star-rating label:hover,
        .star-rating label:hover ~ label { color: #f59e0b; }

        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #ccc; border-radius: 3px; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="<?php echo BASE_URL; ?>index.php">
            <i class="bi bi-fire me-1"></i>E<span>ato</span>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <i class="bi bi-list text-white fs-4"></i>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 gap-1">
                <?php if (!isset($_SESSION['user'])): ?>
                    <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>customer_login.php"><i class="bi bi-person me-1"></i>Customer Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>restaurant_login.php"><i class="bi bi-shop me-1"></i>Restaurant Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>admin_login.php"><i class="bi bi-shield-lock me-1"></i>Admin</a></li>
                <?php else: ?>
                    <?php if ($_SESSION['user']['role'] === 'customer'): ?>
                        <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>customer_dashboard.php"><i class="bi bi-grid me-1"></i>Browse</a></li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo BASE_URL; ?>cart.php">
                                <i class="bi bi-cart3 me-1"></i>Cart
                                <?php $cartCount = array_sum(array_column($_SESSION['cart'] ?? [], 'quantity')); if ($cartCount > 0): ?><span class="nav-badge"><?php echo $cartCount; ?></span><?php endif; ?>
                            </a>
                        </li>
                        <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>customer_orders.php"><i class="bi bi-receipt me-1"></i>Orders</a></li>
                    <?php elseif ($_SESSION['user']['role'] === 'restaurant'): ?>
                        <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>restaurant_dashboard.php"><i class="bi bi-speedometer2 me-1"></i>Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>restaurant_menu_manage.php"><i class="bi bi-menu-button-wide me-1"></i>Menu</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>restaurant_reports.php"><i class="bi bi-bar-chart me-1"></i>Reports</a></li>
                    <?php elseif ($_SESSION['user']['role'] === 'admin'): ?>
                        <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>admin_dashboard.php"><i class="bi bi-speedometer2 me-1"></i>Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>admin_restaurants.php"><i class="bi bi-shop me-1"></i>Restaurants</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>admin_customers.php"><i class="bi bi-people me-1"></i>Customers</a></li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <span class="nav-link disabled" style="color:rgba(255,255,255,.45)!important;font-size:.85rem;">
                            <i class="bi bi-person-circle me-1"></i><?php echo htmlspecialchars($_SESSION['user']['name']); ?>
                        </span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo BASE_URL; ?>logout.php" style="color:#f87171!important;">
                            <i class="bi bi-box-arrow-right me-1"></i>Logout
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<main class="container">
