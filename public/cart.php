<?php
$page_title = 'Shopping Cart - Restaurant';
include '../includes/header.php';

if (!is_logged_in()) {
    redirect('login.php');
}

// Redirect admin to dashboard
if (is_admin()) {
    redirect('admin_dashboard.php');
}

// Initialize cart
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Remove item from cart
if (isset($_GET['remove'])) {
    $item_id = (int)$_GET['remove'];
    unset($_SESSION['cart'][$item_id]);
    $_SESSION['success'] = "Item removed from cart";
    redirect('cart.php');
}

// Update quantity
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
    foreach ($_POST['quantity'] as $item_id => $quantity) {
        $quantity = (int)$quantity;
        if ($quantity > 0) {
            $_SESSION['cart'][$item_id]['quantity'] = $quantity;
        } else {
            unset($_SESSION['cart'][$item_id]);
        }
    }
    $_SESSION['success'] = "Cart updated";
    redirect('cart.php');
}

// Calculate total
$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['quantity'];
}
?>

<h1>Shopping Cart</h1>

<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success"><?php echo escape_output($_SESSION['success']); unset($_SESSION['success']); ?></div>
<?php endif; ?>

<?php if (empty($_SESSION['cart'])): ?>
    <div class="empty-cart">
        <p>Your cart is empty.</p>
        <a href="index.php" class="btn btn-primary">Browse Menu</a>
    </div>
<?php else: ?>
    <form method="POST" action="cart.php">
        <table class="table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($_SESSION['cart'] as $item_id => $item): ?>
                    <tr>
                        <td><?php echo escape_output($item['name']); ?></td>
                        <td><?php echo format_price($item['price']); ?></td>
                        <td>
                            <input type="number" name="quantity[<?php echo $item_id; ?>]" 
                                   value="<?php echo $item['quantity']; ?>" 
                                   min="1" max="99" class="quantity-input">
                        </td>
                        <td><?php echo format_price($item['price'] * $item['quantity']); ?></td>
                        <td>
                            <a href="cart.php?remove=<?php echo $item_id; ?>" 
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Remove this item from cart?')">Remove</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" class="text-right"><strong>Total:</strong></td>
                    <td colspan="2"><strong><?php echo format_price($total); ?></strong></td>
                </tr>
            </tfoot>
        </table>
        
        <div class="cart-actions">
            <button type="submit" name="update_cart" class="btn btn-secondary">Update Cart</button>
            <a href="index.php" class="btn btn-secondary">Continue Shopping</a>
            <a href="checkout.php" class="btn btn-primary">Proceed to Checkout</a>
        </div>
    </form>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>