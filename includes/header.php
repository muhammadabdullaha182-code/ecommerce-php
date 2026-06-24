<?php $cartData = getCartItems(); $currentPage = basename($_SERVER['PHP_SELF'], '.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="LuxeCart — Premium Shopping Experience. Discover curated electronics, fashion, home essentials and accessories.">
    <title><?= isset($pageTitle) ? $pageTitle . ' — ' . SITE_NAME : SITE_NAME . ' — ' . SITE_TAGLINE ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/animations.css">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='20' fill='%230e0e0e' stroke='%23c8956b' stroke-width='8'/><text x='50%' y='68%' font-family='Georgia, serif' font-size='65' font-weight='bold' fill='%23c8956b' text-anchor='middle'>L</text></svg>">
</head>
<body>

<!-- Header -->
<header class="header" id="header">
    <div class="container">
        <a href="<?= BASE_URL ?>/" class="logo">
            <div class="logo-mark">L</div>
            <span><?= SITE_NAME ?></span>
        </a>

        <nav class="nav-links">
            <a href="<?= BASE_URL ?>/" class="<?= $currentPage === 'index' ? 'active' : '' ?>">Home</a>
            <a href="<?= BASE_URL ?>/shop.php" class="<?= $currentPage === 'shop' ? 'active' : '' ?>">Shop</a>
            <a href="<?= BASE_URL ?>/shop.php?category=Electronics" class="<?= isset($_GET['category']) && $_GET['category'] === 'Electronics' ? 'active' : '' ?>">Electronics</a>
            <a href="<?= BASE_URL ?>/shop.php?category=Fashion" class="<?= isset($_GET['category']) && $_GET['category'] === 'Fashion' ? 'active' : '' ?>">Fashion</a>
        </nav>

        <div class="nav-actions">
            <div class="nav-search">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" id="searchInput" placeholder="Search products..." autocomplete="off">
            </div>

            <a href="<?= BASE_URL ?>/cart.php" class="cart-btn" id="cartBtn">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                <?php if ($cartData['count'] > 0): ?>
                    <span class="cart-badge" id="cartBadge"><?= $cartData['count'] ?></span>
                <?php else: ?>
                    <span class="cart-badge" id="cartBadge" style="display:none;">0</span>
                <?php endif; ?>
            </a>

            <div class="mobile-menu-btn" id="mobileMenuBtn" onclick="toggleMobileMenu()">
                <span></span><span></span><span></span>
            </div>
        </div>
    </div>
</header>

<!-- Mobile Navigation -->
<div class="mobile-nav" id="mobileNav">
    <div class="mobile-nav-close" onclick="toggleMobileMenu()">✕</div>
    <a href="<?= BASE_URL ?>/" onclick="toggleMobileMenu()">Home</a>
    <a href="<?= BASE_URL ?>/shop.php" onclick="toggleMobileMenu()">Shop</a>
    <a href="<?= BASE_URL ?>/shop.php?category=Electronics" onclick="toggleMobileMenu()">Electronics</a>
    <a href="<?= BASE_URL ?>/shop.php?category=Fashion" onclick="toggleMobileMenu()">Fashion</a>
    <a href="<?= BASE_URL ?>/cart.php" onclick="toggleMobileMenu()">Cart (<?= $cartData['count'] ?>)</a>
</div>
