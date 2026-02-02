<?php
// --- SESSION & USER INFO ---
$cartCount = 0;
if (!empty($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cartCount += (int) $item['quantity'];
    }
}

$username = $_SESSION['name'] ?? 'Account';
$email    = $_SESSION['email'] ?? null;
$role     = $_SESSION['role'] ?? 'guest';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Feshua Bukka – African Kitchen</title>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Playball&display=swap" rel="stylesheet">

<!-- Icons -->
<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css"/>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

<!-- Custom Styles -->
<link href="https://feshuabukka.com/css/style.css" rel="stylesheet">
<link href="https://feshuabukka.com/lib/animate/animate.min.css" rel="stylesheet">
<link href="https://feshuabukka.com/lib/lightbox/css/lightbox.min.css" rel="stylesheet">
<link href="https://feshuabukka.com/lib/owlcarousel/owl.carousel.min.css" rel="stylesheet">
<link href="https://feshuabukka.com/css/bootstrap.min.css" rel="stylesheet">

<!-- <link href="<?= BASE_URL ?>assets/css/style.css" rel="stylesheet">-->
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-light navbar-expand-lg py-4 shadow-sm">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="https://feshuabukka.com/index.html">
            <img src="https://feshuabukka.com/images/logo.jpg" alt="Feshua Bukka" width="248" height="81" class="me-2">
            <span class="fw-bold text-primary"></span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">

                <!-- MENU -->
                <li class="nav-item">
                    <a class="nav-link" href="<?= BASE_URL ?>index.php?page=menu">
                        <i class="fas fa-utensils"></i> Menu
                    </a>
                </li>

                <!-- CART (VISIBLE TO ALL USERS) -->
                <li class="nav-item ms-2">
                    <a class="nav-link position-relative" href="<?= BASE_URL ?>index.php?page=cart">
                        <i class="fas fa-shopping-cart fs-5"></i>
                        <?php if ($cartCount > 0): ?>
                            <span class="badge bg-danger rounded-pill position-absolute top-0 start-100 translate-middle">
                                <?= $cartCount ?>
                            </span>
                        <?php endif; ?>
                    </a>
                </li>

                <?php if (isset($_SESSION['user_id'])): ?>

                    <!-- Admin / Manager -->
                    <?php if (in_array($role, ['admin','manager'])): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle text-warning" href="#" data-bs-toggle="dropdown">
                                <i class="fas fa-tools"></i> Admin
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="<?= BASE_URL ?>index.php?page=admin_dashboard"><i class="fas fa-chart-line"></i> Dashboard</a></li>
                                <li><a class="dropdown-item" href="<?= BASE_URL ?>index.php?page=admin_categories"><i class="fas fa-tags"></i> Categories</a></li>
                                <li><a class="dropdown-item" href="<?= BASE_URL ?>index.php?page=admin_foods"><i class="fas fa-hamburger"></i> Foods</a></li>
                                <li><a class="dropdown-item" href="<?= BASE_URL ?>index.php?page=admin_users"><i class="fas fa-users"></i> Users</a></li>
                                <li><a class="dropdown-item" href="<?= BASE_URL ?>index.php?page=admin_orders"><i class="fas fa-receipt"></i> Orders</a></li>
                            </ul>
                        </li>
                    <?php endif; ?>

                    <!-- User Dropdown -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <i class="fas fa-user"></i> <?= htmlspecialchars($username) ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="<?= BASE_URL ?>index.php?page=dashboard">
                                    <i class="fas fa-user-circle"></i> My Account
                                </a>
                            </li>
                            <?php if ($email): ?>
                                <li>
                                    <span class="dropdown-item text-muted"><i class="fas fa-envelope"></i> <?= htmlspecialchars($email) ?></span>
                                </li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item text-danger" href="<?= BASE_URL ?>index.php?page=logout">
                                    <i class="fas fa-sign-out-alt"></i> Logout
                                </a>
                            </li>
                        </ul>
                    </li>

                <?php else: ?>
                    <!-- Guest -->
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>index.php?page=login">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>index.php?page=register">Register</a>
                    </li>
                <?php endif; ?>

            </ul>
        </div>
    </div>
</nav>

<!-- ALERTS -->
<div class="container mt-3">
    <?php if (!empty($_SESSION['success'])): ?>
        <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <?php if (!empty($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>
</div>
