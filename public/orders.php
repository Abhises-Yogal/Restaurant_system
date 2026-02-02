<?php
$page_title = 'My Orders - Restaurant';
include '../includes/header.php';

if (!is_logged_in()) {
    redirect('login.php');
}

// Redirect admin to dashboard  
if (is_admin()) {
    redirect('admin_dashboard.php');
}

// Get user orders
$stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll();
?>

<h1>My Orders</h1>

<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success"><?php echo escape_output($_SESSION['success']); unset($_SESSION['success']); ?></div>
<?php endif; ?>

<?php if (empty($orders)): ?>
    <div class="empty-state">
        <p>You haven't placed any orders yet.</p>
        <a href="index.php" class="btn btn-primary">Browse Menu</a>
    </div>
<?php else: ?>
    <div class="orders-list">
        <?php foreach ($orders as $order): ?>
            <div class="order-card">
                <div class="order-header">
                    <h3>Order #<?php echo $order['id']; ?></h3>
                    <span class="badge <?php echo get_status_class($order['status']); ?>">
                        <?php echo escape_output(ucfirst($order['status'])); ?>
                    </span>
                </div>
                
                <div class="order-details">
                    <p><strong>Date:</strong> <?php echo date('F j, Y g:i A', strtotime($order['created_at'])); ?></p>
                    <p><strong>Total:</strong> <?php echo format_price($order['total_amount']); ?></p>
                    <p><strong>Delivery Address:</strong> <?php echo escape_output($order['delivery_address']); ?></p>
                    <p><strong>Phone:</strong> <?php echo escape_output($order['phone']); ?></p>
                    <?php if (!empty($order['notes'])): ?>
                        <p><strong>Notes:</strong> <?php echo escape_output($order['notes']); ?></p>
                    <?php endif; ?>
                </div>
                
                <div class="order-items">
                    <h4>Items:</h4>
                    <?php
                    $stmt = $conn->prepare("SELECT oi.*, mi.name FROM order_items oi 
                                           JOIN menu_items mi ON oi.menu_item_id = mi.id 
                                           WHERE oi.order_id = ?");
                    $stmt->execute([$order['id']]);
                    $items = $stmt->fetchAll();
                    ?>
                    <ul>
                        <?php foreach ($items as $item): ?>
                            <li>
                                <?php echo escape_output($item['name']); ?> 
                                x <?php echo $item['quantity']; ?> 
                                - <?php echo format_price($item['price'] * $item['quantity']); ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>