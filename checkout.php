<?php
require_once __DIR__ . '/config.php';
$pageTitle = 'Checkout';
$cartData = getCartItems();

// Handle order submission
$orderPlaced = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    // Clear cart
    $_SESSION['cart'] = [];
    $orderPlaced = true;
    $orderId = 'LC-' . strtoupper(substr(md5(time()), 0, 8));
}

if (!$orderPlaced && empty($cartData['items'])) {
    header('Location: ' . BASE_URL . '/cart.php');
    exit;
}

include __DIR__ . '/includes/header.php';
?>

<div class="checkout-page page-enter">
    <div class="container">

        <?php if ($orderPlaced): ?>
        <!-- Order Success -->
        <div class="checkout-success animate-on-scroll">
            <div class="success-icon">✓</div>
            <h1>Order Confirmed! 🎉</h1>
            <p>Thank you for shopping with LuxeCart. Your order <strong><?= $orderId ?></strong> has been placed successfully.</p>
            <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: var(--space-xl);">A confirmation email will be sent to your inbox shortly.</p>
            <div style="display: flex; gap: var(--space-md); justify-content: center;">
                <a href="<?= BASE_URL ?>/" class="btn btn-primary btn-lg">
                    Back to Home
                </a>
                <a href="<?= BASE_URL ?>/shop.php" class="btn btn-outline btn-lg">
                    Continue Shopping
                </a>
            </div>
        </div>

        <!-- Confetti -->
        <div class="confetti-container" id="confettiContainer"></div>
        <script>
            (function() {
                const container = document.getElementById('confettiContainer');
                const colors = ['#7c3aed', '#06b6d4', '#ec4899', '#f59e0b', '#10b981', '#ef4444'];
                for (let i = 0; i < 60; i++) {
                    const piece = document.createElement('div');
                    piece.className = 'confetti-piece';
                    piece.style.left = Math.random() * 100 + '%';
                    piece.style.background = colors[Math.floor(Math.random() * colors.length)];
                    piece.style.width = (Math.random() * 10 + 5) + 'px';
                    piece.style.height = (Math.random() * 10 + 5) + 'px';
                    piece.style.borderRadius = Math.random() > 0.5 ? '50%' : '2px';
                    piece.style.animationDuration = (Math.random() * 2 + 2) + 's';
                    piece.style.animationDelay = (Math.random() * 1.5) + 's';
                    container.appendChild(piece);
                }
                setTimeout(() => container.remove(), 5000);
            })();
        </script>

        <?php else: ?>
        <!-- Checkout Steps -->
        <div class="checkout-steps animate-on-scroll">
            <div class="step completed">
                <div class="step-number">✓</div>
                <span class="step-label">Cart</span>
            </div>
            <div class="step active">
                <div class="step-number">2</div>
                <span class="step-label">Checkout</span>
            </div>
            <div class="step">
                <div class="step-number">3</div>
                <span class="step-label">Confirmation</span>
            </div>
        </div>

        <div class="checkout-layout">
            <!-- Checkout Form -->
            <form class="checkout-form animate-on-scroll animate-left" method="POST" action="">
                <h2>Shipping Information</h2>
                <div class="form-row">
                    <div class="form-group">
                        <label for="firstName">First Name</label>
                        <input type="text" id="firstName" name="first_name" placeholder="John" required>
                    </div>
                    <div class="form-group">
                        <label for="lastName">Last Name</label>
                        <input type="text" id="lastName" name="last_name" placeholder="Doe" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" placeholder="john@example.com" required>
                </div>
                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" placeholder="+1 (555) 000-0000">
                </div>
                <div class="form-group">
                    <label for="address">Street Address</label>
                    <input type="text" id="address" name="address" placeholder="123 Main Street" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="city">City</label>
                        <input type="text" id="city" name="city" placeholder="New York" required>
                    </div>
                    <div class="form-group">
                        <label for="zip">ZIP Code</label>
                        <input type="text" id="zip" name="zip" placeholder="10001" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="country">Country</label>
                    <select id="country" name="country" required>
                        <option value="">Select Country</option>
                        <option value="US" selected>United States</option>
                        <option value="UK">United Kingdom</option>
                        <option value="CA">Canada</option>
                        <option value="AU">Australia</option>
                        <option value="DE">Germany</option>
                        <option value="FR">France</option>
                        <option value="PK">Pakistan</option>
                        <option value="IN">India</option>
                    </select>
                </div>

                <h2 style="margin-top: var(--space-2xl);">Payment Details</h2>
                <div class="form-group">
                    <label for="cardName">Name on Card</label>
                    <input type="text" id="cardName" name="card_name" placeholder="John Doe" required>
                </div>
                <div class="form-group">
                    <label for="cardNumber">Card Number</label>
                    <input type="text" id="cardNumber" name="card_number" placeholder="4242 4242 4242 4242" maxlength="19" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="expiry">Expiry Date</label>
                        <input type="text" id="expiry" name="expiry" placeholder="MM/YY" maxlength="5" required>
                    </div>
                    <div class="form-group">
                        <label for="cvv">CVV</label>
                        <input type="text" id="cvv" name="cvv" placeholder="123" maxlength="4" required>
                    </div>
                </div>

                <button type="submit" name="place_order" class="btn btn-primary btn-lg ripple" style="width: 100%; margin-top: var(--space-lg);">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
                    Place Order — <?= formatPrice($cartData['total'] * 1.08) ?>
                </button>
            </form>

            <!-- Order Summary -->
            <div class="cart-summary animate-on-scroll animate-right">
                <h2>Your Order</h2>
                <?php foreach ($cartData['items'] as $item): 
                    $product = $item['product'];
                ?>
                <div style="display: flex; gap: var(--space-md); padding: var(--space-md) 0; border-bottom: 1px solid var(--border-subtle);">
                    <img src="<?= $product['image'] ?>" alt="<?= htmlspecialchars($product['name']) ?>" style="width: 60px; height: 60px; object-fit: cover; border-radius: var(--radius-sm);">
                    <div style="flex: 1;">
                        <div style="font-weight: 600; font-size: 0.9rem;"><?= htmlspecialchars($product['name']) ?></div>
                        <div style="color: var(--text-muted); font-size: 0.8rem;">Qty: <?= $item['quantity'] ?></div>
                    </div>
                    <div style="font-weight: 700; font-size: 0.9rem; white-space: nowrap;"><?= formatPrice($item['subtotal']) ?></div>
                </div>
                <?php endforeach; ?>

                <div class="cart-summary-row" style="margin-top: var(--space-lg);">
                    <span class="label">Subtotal</span>
                    <span><?= formatPrice($cartData['total']) ?></span>
                </div>
                <div class="cart-summary-row">
                    <span class="label">Shipping</span>
                    <span style="color: var(--accent-green);">Free</span>
                </div>
                <div class="cart-summary-row">
                    <span class="label">Tax (8%)</span>
                    <span><?= formatPrice($cartData['total'] * 0.08) ?></span>
                </div>
                <div class="cart-summary-row total">
                    <span>Total</span>
                    <span style="background: var(--gradient-primary); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                        <?= formatPrice($cartData['total'] * 1.08) ?>
                    </span>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
