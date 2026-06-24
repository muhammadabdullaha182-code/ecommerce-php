<?php
require_once __DIR__ . '/config.php';

$productId = intval($_GET['id'] ?? 0);
$product = getProductById($productId);

if (!$product) {
    header('Location: ' . BASE_URL . '/shop.php');
    exit;
}

$pageTitle = $product['name'];

// Get related products (same category, excluding current)
$relatedProducts = array_filter(getProductsByCategory($product['category']), fn($p) => $p['id'] !== $product['id']);
$relatedProducts = array_slice(array_values($relatedProducts), 0, 4);

$discount = $product['sale_price'] ? round((1 - $product['sale_price'] / $product['price']) * 100) : 0;

include __DIR__ . '/includes/header.php';
?>

<!-- Product Detail -->
<div class="product-detail page-enter">
    <div class="container">
        <!-- Breadcrumb -->
        <div class="breadcrumb" style="margin-bottom: var(--space-2xl); justify-content: flex-start;">
            <a href="<?= BASE_URL ?>/">Home</a>
            <span>/</span>
            <a href="<?= BASE_URL ?>/shop.php">Shop</a>
            <span>/</span>
            <a href="<?= BASE_URL ?>/shop.php?category=<?= urlencode($product['category']) ?>"><?= htmlspecialchars($product['category']) ?></a>
            <span>/</span>
            <span style="color: var(--text-primary)"><?= htmlspecialchars($product['name']) ?></span>
        </div>

        <div class="product-detail-grid">
            <!-- Gallery -->
            <div class="product-gallery animate-on-scroll animate-left">
                <div class="product-gallery-main" id="mainImage">
                    <img src="<?= $product['images'][0] ?>" alt="<?= htmlspecialchars($product['name']) ?>" id="galleryMainImg">
                </div>
                <?php if (count($product['images']) > 1): ?>
                <div class="product-gallery-thumbs">
                    <?php foreach ($product['images'] as $idx => $img): ?>
                    <img src="<?= $img ?>" alt="Thumbnail <?= $idx + 1 ?>" class="<?= $idx === 0 ? 'active' : '' ?>" onclick="changeMainImage(this, '<?= $img ?>')">
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>

            <!-- Product Info -->
            <div class="product-info animate-on-scroll animate-right">
                <div class="product-category-tag"><?= htmlspecialchars($product['category']) ?></div>
                <h1><?= htmlspecialchars($product['name']) ?></h1>

                <div class="product-rating-full">
                    <div class="stars">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <?= $i <= round($product['rating']) ? '★' : '☆' ?>
                        <?php endfor; ?>
                    </div>
                    <span class="rating-text"><?= $product['rating'] ?> out of 5 · <?= $product['reviews_count'] ?> reviews</span>
                </div>

                <div class="product-price-large">
                    <span class="price-current"><?= formatPrice($product['sale_price'] ?? $product['price']) ?></span>
                    <?php if ($product['sale_price']): ?>
                        <span class="price-original"><?= formatPrice($product['price']) ?></span>
                        <span class="discount-badge">-<?= $discount ?>% OFF</span>
                    <?php endif; ?>
                </div>

                <p class="product-description"><?= htmlspecialchars($product['description']) ?></p>

                <div class="product-quantity">
                    <label>Quantity:</label>
                    <div class="quantity-control">
                        <button onclick="changeQuantity(-1)" aria-label="Decrease quantity">−</button>
                        <input type="number" id="quantityInput" value="1" min="1" max="99" readonly>
                        <button onclick="changeQuantity(1)" aria-label="Increase quantity">+</button>
                    </div>
                </div>

                <div class="product-add-actions">
                    <button class="btn btn-primary btn-lg ripple" onclick="addToCart(<?= $product['id'] ?>, getQuantity())" style="flex: 1;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                        Add to Cart
                    </button>
                    <button class="btn btn-outline btn-lg btn-icon" aria-label="Wishlist">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                    </button>
                </div>

                <!-- Specs -->
                <?php if (!empty($product['specs'])): ?>
                <div class="product-specs">
                    <h3>Specifications</h3>
                    <div class="specs-grid">
                        <?php foreach ($product['specs'] as $label => $value): ?>
                        <div class="spec-item">
                            <span class="spec-label"><?= htmlspecialchars($label) ?></span>
                            <span class="spec-value"><?= htmlspecialchars($value) ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Related Products -->
        <?php if (!empty($relatedProducts)): ?>
        <section class="section" style="padding-bottom: 0;">
            <div class="section-header animate-on-scroll">
                <h2>You May Also Like</h2>
                <p>More from <?= htmlspecialchars($product['category']) ?></p>
            </div>
            <div class="products-grid stagger-children">
                <?php foreach ($relatedProducts as $related): ?>
                <div class="product-card animate-on-scroll" data-product-id="<?= $related['id'] ?>">
                    <div class="product-card-image">
                        <a href="<?= BASE_URL ?>/product.php?id=<?= $related['id'] ?>">
                            <img src="<?= $related['image'] ?>" alt="<?= htmlspecialchars($related['name']) ?>" loading="lazy">
                        </a>
                        <div class="product-card-badges">
                            <?php if ($related['sale_price']): ?>
                                <span class="badge badge-sale">Sale</span>
                            <?php endif; ?>
                        </div>
                        <div class="product-card-actions">
                            <button aria-label="Quick view" onclick="window.location.href='<?= BASE_URL ?>/product.php?id=<?= $related['id'] ?>'">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                    </div>
                    <div class="product-card-body">
                        <div class="product-card-category"><?= htmlspecialchars($related['category']) ?></div>
                        <h3 class="product-card-name">
                            <a href="<?= BASE_URL ?>/product.php?id=<?= $related['id'] ?>"><?= htmlspecialchars($related['name']) ?></a>
                        </h3>
                        <div class="product-card-rating">
                            <div class="stars">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <?= $i <= round($related['rating']) ? '★' : '☆' ?>
                                <?php endfor; ?>
                            </div>
                            <span class="rating-count">(<?= $related['reviews_count'] ?>)</span>
                        </div>
                        <div class="product-card-footer">
                            <div class="product-price">
                                <span class="price-current"><?= formatPrice($related['sale_price'] ?? $related['price']) ?></span>
                                <?php if ($related['sale_price']): ?>
                                    <span class="price-original"><?= formatPrice($related['price']) ?></span>
                                <?php endif; ?>
                            </div>
                            <button class="add-cart-btn ripple" onclick="addToCart(<?= $related['id'] ?>)" aria-label="Add to cart">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                            </button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>
    </div>
</div>

<script>
function changeMainImage(thumb, src) {
    document.getElementById('galleryMainImg').src = src;
    document.querySelectorAll('.product-gallery-thumbs img').forEach(img => img.classList.remove('active'));
    thumb.classList.add('active');
}

function changeQuantity(delta) {
    const input = document.getElementById('quantityInput');
    let val = parseInt(input.value) + delta;
    if (val < 1) val = 1;
    if (val > 99) val = 99;
    input.value = val;
}

function getQuantity() {
    return parseInt(document.getElementById('quantityInput').value) || 1;
}
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
