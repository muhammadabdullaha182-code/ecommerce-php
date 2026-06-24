/**
 * LuxeCart — Cart JavaScript
 * Handles all cart AJAX operations
 */

/**
 * Add product to cart via AJAX
 */
function addToCart(productId, quantity = 1) {
    const formData = new FormData();
    formData.append('action', 'add');
    formData.append('product_id', productId);
    formData.append('quantity', quantity);

    fetch(BASE_URL + '/cart_actions.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            updateCartBadge(data.cart_count);
            showToast('Item added to cart');
            animateAddToCart(productId);
        } else {
            showToast('Failed to add item');
        }
    })
    .catch(() => {
        showToast('Something went wrong');
    });
}

/**
 * Update cart item quantity
 */
function updateCartQuantity(productId, delta) {
    const formData = new FormData();
    formData.append('action', 'update');
    formData.append('product_id', productId);
    formData.append('quantity', delta);

    fetch(BASE_URL + '/cart_actions.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            updateCartBadge(data.cart_count);

            if (data.item_quantity <= 0) {
                // Item removed — animate out
                const item = document.getElementById('cartItem-' + productId);
                if (item) {
                    item.classList.add('removing');
                    setTimeout(() => {
                        item.remove();
                        if (data.cart_count === 0) {
                            location.reload();
                        }
                    }, 400);
                }
            } else {
                // Update quantity display
                const qtyInput = document.getElementById('qty-' + productId);
                if (qtyInput) qtyInput.value = data.item_quantity;

                // Update subtotal
                const subtotal = document.getElementById('subtotal-' + productId);
                if (subtotal) subtotal.textContent = '$' + data.item_subtotal.toFixed(2);
            }

            // Update summary totals
            updateSummaryTotals(data.cart_total);
        }
    })
    .catch(() => showToast('Something went wrong'));
}

/**
 * Remove item from cart
 */
function removeFromCart(productId) {
    const item = document.getElementById('cartItem-' + productId);
    if (item) {
        item.classList.add('removing');
    }

    const formData = new FormData();
    formData.append('action', 'remove');
    formData.append('product_id', productId);

    fetch(BASE_URL + '/cart_actions.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            updateCartBadge(data.cart_count);
            showToast('Item removed');

            setTimeout(() => {
                if (item) item.remove();
                if (data.cart_count === 0) {
                    location.reload();
                } else {
                    updateSummaryTotals(data.cart_total);
                }
            }, 400);
        }
    })
    .catch(() => showToast('Something went wrong'));
}

/**
 * Update the cart badge count
 */
function updateCartBadge(count) {
    const badge = document.getElementById('cartBadge');
    if (!badge) return;

    if (count > 0) {
        badge.textContent = count;
        badge.style.display = 'flex';
        // Bounce animation
        badge.style.animation = 'none';
        badge.offsetHeight; // Force reflow
        badge.style.animation = 'bounceIn 0.4s cubic-bezier(0.34, 1.56, 0.64, 1)';
    } else {
        badge.style.display = 'none';
    }
}

/**
 * Update cart summary totals
 */
function updateSummaryTotals(subtotal) {
    const tax = subtotal * 0.08;
    const total = subtotal + tax;

    const subtotalEl = document.getElementById('summarySubtotal');
    const taxEl = document.getElementById('summaryTax');
    const totalEl = document.getElementById('summaryTotal');

    if (subtotalEl) subtotalEl.textContent = '$' + subtotal.toFixed(2);
    if (taxEl) taxEl.textContent = '$' + tax.toFixed(2);
    if (totalEl) totalEl.textContent = '$' + total.toFixed(2);
}

/**
 * Animate the add-to-cart button
 */
function animateAddToCart(productId) {
    const card = document.querySelector(`[data-product-id="${productId}"]`);
    if (!card) return;

    const btn = card.querySelector('.add-cart-btn');
    if (!btn) return;

    // Quick scale animation
    btn.style.transform = 'scale(1.3) rotate(-10deg)';
    setTimeout(() => {
        btn.style.transform = '';
    }, 300);

    // Flash the card border
    card.style.borderColor = 'rgba(200, 149, 107, 0.5)';
    card.style.boxShadow = '0 0 30px rgba(200, 149, 107, 0.2)';
    setTimeout(() => {
        card.style.borderColor = '';
        card.style.boxShadow = '';
    }, 800);
}
