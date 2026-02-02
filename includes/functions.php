<?php
// Security functions
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    return $data;
}

function escape_output($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

// Generate CSRF token
function generate_csrf_token() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Verify CSRF token
function verify_csrf_token($token) {
    if (!isset($_SESSION['csrf_token']) || $token !== $_SESSION['csrf_token']) {
        return false;
    }
    return true;
}

// Check if user is admin
function is_admin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

// Check if user is logged in
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

// Redirect function
function redirect($url) {
    header("Location: $url");
    exit();
}

// Get all categories
function get_categories($conn) {
    $stmt = $conn->prepare("SELECT * FROM categories ORDER BY name ASC");
    $stmt->execute();
    return $stmt->fetchAll();
}

// Get all menu items
function get_menu_items($conn, $category_id = null) {
    if ($category_id) {
        $stmt = $conn->prepare("SELECT m.*, c.name as category_name FROM menu_items m 
                               JOIN categories c ON m.category_id = c.id 
                               WHERE m.category_id = ? ORDER BY m.name ASC");
        $stmt->execute([$category_id]);
    } else {
        $stmt = $conn->prepare("SELECT m.*, c.name as category_name FROM menu_items m 
                               JOIN categories c ON m.category_id = c.id 
                               ORDER BY m.name ASC");
        $stmt->execute();
    }
    return $stmt->fetchAll();
}

// Format price
function format_price($price) {
    return 'NPR ' . number_format($price, 2);
}

// Get order status badge class
function get_status_class($status) {
    $classes = [
        'pending' => 'badge-warning',
        'preparing' => 'badge-info',
        'ready' => 'badge-primary',
        'completed' => 'badge-success',
        'cancelled' => 'badge-danger'
    ];
    return $classes[$status] ?? 'badge-secondary';
}
?>