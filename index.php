<?php
require_once __DIR__ . '/config.php';
$pageTitle = 'Home';
$products = getProducts();
$featuredProducts = array_filter($products, fn($p) => $p['featured'] ?? false);
$categories = getCategories();

include __DIR__ . '/includes/header.php';
?>

<!-- Hero Section -->
<section class="hero" id="hero">
    <div class="container">
        <div class="hero-content">
            <div class="hero-tag">
                <span class="dot"></span>
                New Collection 2026
            </div>
            <h1>
                Discover<br>
                <em>Premium</em><br>
                Lifestyle
            </h1>
            <p class="hero-desc">
                Curated selection of the finest electronics, fashion, and lifestyle products. Elevate your everyday with LuxeCart.
            </p>
            <div class="hero-actions">
                <a href="<?= BASE_URL ?>/shop.php" class="btn btn-primary btn-lg ripple">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                    Shop Now
                </a>
                <a href="#categories" class="btn btn-outline btn-lg">
                    Explore
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </a>
            </div>
            <div class="hero-stats">
                <div class="hero-stat">
                    <h3>12K+</h3>
                    <p>Happy Customers</p>
                </div>
                <div class="hero-stat">
                    <h3>500+</h3>
                    <p>Premium Products</p>
                </div>
                <div class="hero-stat">
                    <h3>4.9★</h3>
                    <p>Average Rating</p>
                </div>
            </div>
        </div>

        <div class="hero-visual">
            <div class="hero-glow hero-glow-1"></div>
            <div class="hero-glow hero-glow-2"></div>
            <div class="hero-image-wrapper">
                <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=600&q=80" alt="Premium Headphones" class="hero-main-image">
                
                <div class="floating-card card-1">
                    <div class="card-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                    </div>
                    <div class="card-info">
                        <h4>Trending Now</h4>
                        <p>Curated this week</p>
                    </div>
                </div>
                
                <div class="floating-card card-2">
                    <div class="card-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                    </div>
                    <div class="card-info">
                        <h4>Exclusive Rare</h4>
                        <p>Limited quantities</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="section" id="categories">
    <div class="container">
        <div class="section-header animate-on-scroll">
            <h2>Shop by Category</h2>
            <p>Explore our curated collections designed for every lifestyle</p>
        </div>

        <div class="categories-grid stagger-children">
            <?php
            $categoryImages = [
                'Electronics' => 'https://images.unsplash.com/photo-1468495244123-6c6c332eeece?w=600&q=80',
                'Fashion' => 'https://images.unsplash.com/photo-1445205170230-053b83016050?w=600&q=80',
                'Home & Living' => 'https://images.unsplash.com/photo-1556228453-efd6c1ff04f6?w=600&q=80',
                'Accessories' => 'https://images.unsplash.com/photo-1523170335258-f5ed11844a49?w=600&q=80',
            ];
            $categoryCounts = [];
            foreach ($products as $p) {
                $cat = $p['category'];
                $categoryCounts[$cat] = ($categoryCounts[$cat] ?? 0) + 1;
            }
            foreach ($categories as $cat):
                $img = $categoryImages[$cat] ?? 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=600&q=80';
                $count = $categoryCounts[$cat] ?? 0;
            ?>
            <a href="<?= BASE_URL ?>/shop.php?category=<?= urlencode($cat) ?>" class="category-card animate-on-scroll">
                <div class="category-card-bg" style="background-image: url('<?= $img ?>')"></div>
                <div class="category-card-overlay">
                    <h3><?= htmlspecialchars($cat) ?></h3>
                    <p><?= $count ?> Products</p>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Featured Products Section -->
<section class="section" style="background: var(--bg-secondary); border-top: 1px solid var(--border-subtle); border-bottom: 1px solid var(--border-subtle);">
    <div class="container">
        <div class="section-header animate-on-scroll">
            <h2>Featured Products</h2>
            <p>Handpicked items our customers love</p>
        </div>

        <div class="products-grid stagger-children">
            <?php foreach ($featuredProducts as $product): ?>
            <div class="product-card animate-on-scroll" data-product-id="<?= $product['id'] ?>">
                <div class="product-card-image">
                    <a href="<?= BASE_URL ?>/product.php?id=<?= $product['id'] ?>">
                        <img src="<?= $product['image'] ?>" alt="<?= htmlspecialchars($product['name']) ?>" loading="lazy">
                    </a>
                    <div class="product-card-badges">
                        <?php if ($product['sale_price']): ?>
                            <span class="badge badge-sale">Sale</span>
                        <?php endif; ?>
                        <?php if ($product['featured']): ?>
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

        <div style="text-align: center; margin-top: var(--space-3xl);" class="animate-on-scroll">
            <a href="<?= BASE_URL ?>/shop.php" class="btn btn-outline btn-lg">
                View All Products
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </a>
        </div>
    </div>
</section>

<!-- All Products Preview -->
<section class="section">
    <div class="container">
        <div class="section-header animate-on-scroll">
            <h2>New Arrivals</h2>
            <p>The latest additions to our collection</p>
        </div>

        <div class="products-grid stagger-children">
            <?php 
            $nonFeatured = array_filter($products, fn($p) => !($p['featured'] ?? false));
            foreach (array_slice($nonFeatured, 0, 4) as $product): 
            ?>
            <div class="product-card animate-on-scroll" data-product-id="<?= $product['id'] ?>">
                <div class="product-card-image">
                    <a href="<?= BASE_URL ?>/product.php?id=<?= $product['id'] ?>">
                        <img src="<?= $product['image'] ?>" alt="<?= htmlspecialchars($product['name']) ?>" loading="lazy">
                    </a>
                    <div class="product-card-badges">
                        <?php if ($product['sale_price']): ?>
                            <span class="badge badge-sale">Sale</span>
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
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
