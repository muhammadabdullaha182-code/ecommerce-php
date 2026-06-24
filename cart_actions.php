<?php
require_once __DIR__ . '/config.php';

header('Content-Type: application/json');

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$productId = intval($_POST['product_id'] ?? $_GET['product_id'] ?? 0);
$quantity = intval($_POST['quantity'] ?? $_GET['quantity'] ?? 1);

$response = ['success' => false, 'message' => 'Invalid action'];

switch ($action) {
    case 'add':
        if ($productId > 0 && getProductById($productId)) {
            if (isset($_SESSION['cart'][$productId])) {
                $_SESSION['cart'][$productId] += $quantity;
            } else {
                $_SESSION['cart'][$productId] = $quantity;
            }
            $cartData = getCartItems();
            $response = [
                'success' => true,
                'message' => 'Added to cart!',
                'cart_count' => $cartData['count'],
                'cart_total' => $cartData['total']
            ];
        } else {
            $response = ['success' => false, 'message' => 'Product not found'];
        }
        break;

    case 'update':
        if ($productId > 0 && isset($_SESSION['cart'][$productId])) {
            $newQty = $_SESSION['cart'][$productId] + $quantity;
            if ($newQty <= 0) {
                unset($_SESSION['cart'][$productId]);
            } else {
                $_SESSION['cart'][$productId] = $newQty;
            }
            $cartData = getCartItems();
            $response = [
                'success' => true,
                'message' => 'Cart updated',
                'cart_count' => $cartData['count'],
                'cart_total' => $cartData['total'],
                'item_quantity' => $_SESSION['cart'][$productId] ?? 0,
                'item_subtotal' => 0
            ];
            // Recalculate item subtotal
            foreach ($cartData['items'] as $item) {
                if ($item['product']['id'] == $productId) {
                    $response['item_subtotal'] = $item['subtotal'];
                    break;
                }
            }
        }
        break;

    case 'remove':
        if ($productId > 0 && isset($_SESSION['cart'][$productId])) {
            unset($_SESSION['cart'][$productId]);
            $cartData = getCartItems();
            $response = [
                'success' => true,
                'message' => 'Item removed',
                'cart_count' => $cartData['count'],
                'cart_total' => $cartData['total']
            ];
        }
        break;

    case 'get':
        $cartData = getCartItems();
        $response = [
            'success' => true,
            'cart_count' => $cartData['count'],
            'cart_total' => $cartData['total'],
            'items' => $cartData['items']
        ];
        break;
}

echo json_encode($response);
