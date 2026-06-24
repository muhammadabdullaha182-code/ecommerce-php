<?php
session_start();

// Site Configuration
define('SITE_NAME', 'LuxeCart');
define('SITE_TAGLINE', 'Premium Shopping Experience');
define('SITE_CURRENCY', '$');
define('BASE_URL', '/E-commerce');

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

/**
 * Get all products from JSON data file
 */
function getProducts() {
    $jsonPath = __DIR__ . '/data/products.json';
    if (!file_exists($jsonPath)) return [];
    $data = json_decode(file_get_contents($jsonPath), true);
    return $data['products'] ?? [];
}

/**
 * Get a single product by ID
 */
function getProductById($id) {
    $products = getProducts();
    foreach ($products as $product) {
        if ($product['id'] == $id) return $product;
    }
    return null;
}

/**
 * Get products by category
 */
function getProductsByCategory($category) {
    $products = getProducts();
    if ($category === 'all') return $products;
    return array_filter($products, function($p) use ($category) {
        return strtolower($p['category']) === strtolower($category);
    });
}

/**
 * Get unique categories
 */
function getCategories() {
    $products = getProducts();
    $categories = array_unique(array_column($products, 'category'));
    return array_values($categories);
}

/**
 * Get cart items with product details
 */
function getCartItems() {
    $items = [];
    $total = 0;
    foreach ($_SESSION['cart'] as $productId => $quantity) {
        $product = getProductById($productId);
        if ($product) {
            $price = $product['sale_price'] ?? $product['price'];
            $subtotal = $price * $quantity;
            $total += $subtotal;
            $items[] = [
                'product' => $product,
                'quantity' => $quantity,
                'subtotal' => $subtotal
            ];
        }
    }
    return ['items' => $items, 'total' => $total, 'count' => array_sum($_SESSION['cart'])];
}

/**
 * Format price with currency
 */
function formatPrice($price) {
    return SITE_CURRENCY . number_format($price, 2);
}
?>
