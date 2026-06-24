<?php
require_once __DIR__ . '/config.php';
$pageTitle = 'Shop';

$selectedCategory = $_GET['category'] ?? 'all';
$sortBy = $_GET['sort'] ?? 'default';

$products = ($selectedCategory === 'all') ? getProducts() : array_values(getProductsByCategory($selectedCategory));
$categories = getCategories();

// Sort
switch ($sortBy) {
    case 'price_low':
        usort($products, fn($a, $b) => ($a['sale_price'] ?? $a['price']) <=> ($b['sale_price'] ?? $b['price']));
        break;
    case 'price_high':
        usort($products, fn($a, $b) => ($b['sale_price'] ?? $b['price']) <=> ($a['sale_price'] ?? $a['price']));
        break;
    case 'rating':
        usort($products, fn($a, $b) => $b['rating'] <=> $a['rating']);
        break;
    case 'name':
        usort($products, fn($a, $b) => strcmp($a['name'], $b['name']));
        break;
}

include __DIR__ . '/includes/header.php';
?>

<!-- Page Header -->
<div class="page-header">
    <div class="container">
        <h1 class="animate-on-scroll"><?= $selectedCategory !== 'all' ? htmlspecialchars($selectedCategory) : 'All Products' ?></h1>
        <div class="breadcrumb animate-on-scroll">
            <a href="<?= BASE_URL ?>/">Home</a>
            <span>/</span>
            <span>Shop</span>
            <?php if ($selectedCategory !== 'all'): ?>
                <span>/</span>
                <span><?= htmlspecialchars($selectedCategory) ?></span>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Shop Content -->
<div class="container">
    <div class="shop-layout">
        <!-- Sidebar Filters -->
        <aside class="shop-sidebar animate-on-scroll animate-left">
            <div class="filter-group">
                <h3>
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg>
                    Categories
                </h3>
                <label>
                    <input type="checkbox" <?= $selectedCategory === 'all' ? 'checked' : '' ?> onchange="window.location.href='<?= BASE_URL ?>/shop.php'">
                    All Products
                </label>
                <?php foreach ($categories as $cat): ?>
                <label>
                    <input type="checkbox" <?= $selectedCategory === $cat ? 'checked' : '' ?> onchange="window.location.href='<?= BASE_URL ?>/shop.php?category=<?= urlencode($cat) ?>'">
                    <?= htmlspecialchars($cat) ?>
                </label>
                <?php endforeach; ?>
            </div>

            <div class="filter-group">
                <h3>
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                    Price Range
                </h3>
                <input type="range" min="0" max="500" value="500" id="priceRange" oninput="document.getElementById('priceVal').textContent = '$' + this.value">
                <div class="price-range-display">
                    <span>$0</span>
                    <span id="priceVal">$500</span>
                </div>
            </div>

            <div class="filter-group">
                <h3>
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                    Rating
                </h3>
                <label><input type="checkbox"> ★★★★★ (5.0)</label>
                <label><input type="checkbox"> ★★★★☆ & Up</label>
                <label><input type="checkbox"> ★★★☆☆ & Up</label>
            </div>
        </aside>

        <!-- Products Grid -->
        <div class="shop-main">
            <div class="shop-toolbar animate-on-scroll">
                <span class="results-count">Showing <strong><?= count($products) ?></strong> products</span>
                <select class="sort-select" onchange="window.location.href='<?= BASE_URL ?>/shop.php?category=<?= urlencode($selectedCategory) ?>&sort=' + this.value">
                    <option value="default" <?= $sortBy === 'default' ? 'selected' : '' ?>>Default Sorting</option>
                    <option value="price_low" <?= $sortBy === 'price_low' ? 'selected' : '' ?>>Price: Low to High</option>
                    <option value="price_high" <?= $sortBy === 'price_high' ? 'selected' : '' ?>>Price: High to Low</option>
                    <option value="rating" <?= $sortBy === 'rating' ? 'selected' : '' ?>>Top Rated</option>
                    <option value="name" <?= $sortBy === 'name' ? 'selected' : '' ?>>Name: A-Z</option>
                </select>
            </div>

            <div class="products-grid stagger-children">
                <?php foreach ($products as $product): ?>
                <div class="product-card animate-on-scroll" data-product-id="<?= $product['id'] ?>">
                    <div class="product-card-image">
                        <a href="<?= BASE_URL ?>/product.php?id=<?= $product['id'] ?>">
                            <img src="<?= $product['image'] ?>" alt="<?= htmlspecialchars($product['name']) ?>" loading="lazy">
                        </a>
                        <div class="product-card-badges">
                            <?php if ($product['sale_price']): ?>
                                <span class="badge badge-sale">Sale</span>
                            <?php endif; ?>
                            <?php if ($product['featured'] ?? false): ?>
                                <span class="badge badge-featured">Featured</span>
                            <?php endif; ?>
                        </div>
                        <div class="product-card-actions">
                            <button aria-label="Quick view" onclick="window.location.href='<?= BASE_URL ?>/product.php?id=<?= $product['id'] ?>'">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                            <button aria-label="Wishlist">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                            </button>
                        </div>
                    </div>
                    <div class="product-card-body">
                        <div class="product-card-category"><?= htmlspecialchars($product['category']) ?></div>
                        <h3 class="product-card-name">
                            <a href="<?= BASE_URL ?>/product.php?id=<?= $product['id'] ?>"><?= htmlspecialchars($product['name']) ?></a>
                        </h3>
                        <div class="product-card-rating">
                            <div class="stars">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <?= $i <= round($product['rating']) ? '★' : '☆' ?>
                                <?php endfor; ?>
                            </div>
                            <span class="rating-count">(<?= $product['reviews_count'] ?>)</span>
                        </div>
                        <div class="product-card-footer">
                            <div class="product-price">
                                <span class="price-current"><?= formatPrice($product['sale_price'] ?? $product['price']) ?></span>
                                <?php if ($product['sale_price']): ?>
                                    <span class="price-original"><?= formatPrice($product['price']) ?></span>
                                <?php endif; ?>
                            </div>
                            <button class="add-cart-btn ripple" onclick="addToCart(<?= $product['id'] ?>)" aria-label="Add to cart">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                            </button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
