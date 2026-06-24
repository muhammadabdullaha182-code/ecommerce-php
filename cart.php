<?php
require_once __DIR__ . '/config.php';
$pageTitle = 'Shopping Cart';
$cartData = getCartItems();

include __DIR__ . '/includes/header.php';
?>

<div class="cart-page page-enter">
    <div class="container">
        <h1 style="font-family: var(--font-heading); font-size: 2rem; font-weight: 900; margin-bottom: var(--space-2xl);">
            Shopping Cart
            <?php if ($cartData['count'] > 0): ?>
                <span style="color: var(--text-muted); font-size: 1rem; font-weight: 400;">(<?= $cartData['count'] ?> items)</span>
            <?php endif; ?>
        </h1>

        <?php if (empty($cartData['items'])): ?>
        <!-- Empty Cart -->
        <div class="cart-empty animate-on-scroll">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
            <h2>Your cart is empty</h2>
            <p>Looks like you haven't added any products yet. Start exploring our collection!</p>
            <a href="<?= BASE_URL ?>/shop.php" class="btn btn-primary btn-lg">
                Start Shopping
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </a>
        </div>
        <?php else: ?>
        <!-- Cart Content -->
        <div class="cart-layout">
            <div class="cart-items" id="cartItemsList">
                <?php foreach ($cartData['items'] as $index => $item): 
                    $product = $item['product'];
                    $price = $product['sale_price'] ?? $product['price'];
                ?>
                <div class="cart-item animate-on-scroll" id="cartItem-<?= $product['id'] ?>" style="animation-delay: <?= $index * 100 ?>ms;">
                    <div class="cart-item-image">
                        <a href="<?= BASE_URL ?>/product.php?id=<?= $product['id'] ?>">
                            <img src="<?= $product['image'] ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                        </a>
                    </div>
                    <div class="cart-item-details">
                        <div>
                            <h3><a href="<?= BASE_URL ?>/product.php?id=<?= $product['id'] ?>"><?= htmlspecialchars($product['name']) ?></a></h3>
                            <span class="cart-item-cat"><?= htmlspecialchars($product['category']) ?></span>
                        </div>
                        <div class="cart-item-bottom">
                            <div style="display: flex; align-items: center; gap: var(--space-md);">
                                <div class="quantity-control">
                                    <button onclick="updateCartQuantity(<?= $product['id'] ?>, -1)">−</button>
                                    <input type="number" value="<?= $item['quantity'] ?>" readonly id="qty-<?= $product['id'] ?>">
                                    <button onclick="updateCartQuantity(<?= $product['id'] ?>, 1)">+</button>
                                </div>
                                <span class="cart-item-price" id="subtotal-<?= $product['id'] ?>"><?= formatPrice($item['subtotal']) ?></span>
                            </div>
                            <button class="cart-item-remove" onclick="removeFromCart(<?= $product['id'] ?>)">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                Remove
                            </button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Cart Summary -->
            <div class="cart-summary animate-on-scroll animate-right">
                <h2>Order Summary</h2>
                <div class="cart-summary-row">
                    <span class="label">Subtotal</span>
                    <span id="summarySubtotal"><?= formatPrice($cartData['total']) ?></span>
                </div>
                <div class="cart-summary-row">
                    <span class="label">Shipping</span>
                    <span style="color: var(--accent-green);">Free</span>
                </div>
                <div class="cart-summary-row">
                    <span class="label">Tax (est.)</span>
                    <span id="summaryTax"><?= formatPrice($cartData['total'] * 0.08) ?></span>
                </div>
                <div class="cart-summary-row total">
                    <span>Total</span>
                    <span id="summaryTotal" style="background: var(--gradient-primary); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                        <?= formatPrice($cartData['total'] * 1.08) ?>
                    </span>
                </div>
                <a href="<?= BASE_URL ?>/checkout.php" class="btn btn-primary btn-lg ripple">
                    Proceed to Checkout
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </a>
                <a href="<?= BASE_URL ?>/shop.php" class="btn btn-outline" style="width: 100%; margin-top: var(--space-sm);">
                    Continue Shopping
                </a>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
