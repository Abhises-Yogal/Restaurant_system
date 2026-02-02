<?php
$page_title = 'Checkout - Restaurant';
include '../includes/header.php';

if (!is_logged_in()) {
    redirect('login.php');
}

// Redirect admin to dashboard
if (is_admin()) {
    redirect('admin_dashboard.php');
}

if (empty($_SESSION['cart'])) {
    redirect('cart.php');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'])) {
        $errors[] = "Invalid security token";
    }
    
    $delivery_address = sanitize_input($_POST['delivery_address']);
    $phone = sanitize_input($_POST['phone']);
    $notes = sanitize_input($_POST['notes']);
    
    if (empty($delivery_address)) {
        $errors[] = "Delivery address is required";
    }
    
    if (empty($phone)) {
        $errors[] = "Phone number is required";
    }
    
    if (empty($errors)) {
        // Calculate total
        $total = 0;
        foreach ($_SESSION['cart'] as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        
        // Create order
        $stmt = $conn->prepare("INSERT INTO orders (user_id, total_amount, delivery_address, phone, notes, status) VALUES (?, ?, ?, ?, ?, 'pending')");
        $stmt->execute([$_SESSION['user_id'], $total, $delivery_address, $phone, $notes]);
        $order_id = $conn->lastInsertId();
        
        // Create order items
        $stmt = $conn->prepare("INSERT INTO order_items (order_id, menu_item_id, quantity, price) VALUES (?, ?, ?, ?)");
        
        foreach ($_SESSION['cart'] as $item_id => $item) {
            $stmt->execute([$order_id, $item_id, $item['quantity'], $item['price']]);
        }
        
        // Clear cart
        $_SESSION['cart'] = [];
        $_SESSION['success'] = "Order placed successfully! Order ID: #$order_id";
        redirect('orders.php');
    }
}

// Calculate total
$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['quantity'];
}
?>

<h1>Checkout</h1>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?php echo escape_output($error); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="checkout-container">
    <div class="order-summary">
        <h2>Order Summary</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Quantity</th>
                    <th>Price</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($_SESSION['cart'] as $item): ?>
                    <tr>
                        <td><?php echo escape_output($item['name']); ?></td>
                        <td><?php echo $item['quantity']; ?></td>
                        <td><?php echo format_price($item['price'] * $item['quantity']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="2"><strong>Total:</strong></td>
                    <td><strong><?php echo format_price($total); ?></strong></td>
                </tr>
            </tfoot>
        </table>
    </div>
    
    <div class="checkout-form">
        <h2>Delivery Information</h2>
        <form method="POST" action="checkout.php">
            <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
            
            <div class="form-group">
                <label for="delivery_address">Delivery Address:</label>
                <textarea id="delivery_address" name="delivery_address" class="form-control" rows="3"><?php echo isset($_POST['delivery_address']) ? escape_output($_POST['delivery_address']) : ''; ?></textarea>
            </div>
            
            <div class="form-group">
                <label for="phone">Phone Number:</label>
                <input type="tel" id="phone" name="phone" class="form-control"
                       value="<?php echo isset($_POST['phone']) ? escape_output($_POST['phone']) : ''; ?>">
            </div>
            
            <div class="form-group">
                <label for="notes">Special Instructions (Optional):</label>
                <textarea id="notes" name="notes" class="form-control" rows="2"><?php echo isset($_POST['notes']) ? escape_output($_POST['notes']) : ''; ?></textarea>
            </div>
            
            <div class="form-actions">
                <a href="cart.php" class="btn btn-secondary">Back to Cart</a>
                <button type="submit" class="btn btn-primary">Place Order</button>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>