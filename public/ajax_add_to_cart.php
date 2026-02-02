<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

if (!is_logged_in()) {
    echo json_encode(['success' => false, 'message' => 'Please login to add items to cart']);
    exit;
}

if (is_admin()) {
    echo json_encode(['success' => false, 'message' => 'Admins cannot add items to cart']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $item_id = isset($_POST['item_id']) ? (int)$_POST['item_id'] : 0;
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
    
    if ($item_id <= 0 || $quantity <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid item or quantity']);
        exit;
    }
    
    // Verify item exists and is available
    $stmt = $conn->prepare("SELECT * FROM menu_items WHERE id = ? AND available = 1");
    $stmt->execute([$item_id]);
    $item = $stmt->fetch();
    
    if (!$item) {
        echo json_encode(['success' => false, 'message' => 'Item not available']);
        exit;
    }
    
    // Initialize cart if needed
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    // Add or update item in cart
    if (isset($_SESSION['cart'][$item_id])) {
        $_SESSION['cart'][$item_id]['quantity'] += $quantity;
    } else {
        $_SESSION['cart'][$item_id] = [
            'id' => $item['id'],
            'name' => $item['name'],
            'price' => $item['price'],
            'quantity' => $quantity
        ];
    }
    
    // Calculate cart count and total
    $cart_count = count($_SESSION['cart']);
    $cart_total = 0;
    foreach ($_SESSION['cart'] as $cart_item) {
        $cart_total += $cart_item['price'] * $cart_item['quantity'];
    }
    
    echo json_encode([
        'success' => true,
        'message' => 'Item added to cart successfully',
        'cart_count' => $cart_count,
        'cart_total' => number_format($cart_total, 2)
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>