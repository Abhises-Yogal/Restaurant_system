<?php
$page_title = 'Manage Orders - Restaurant';
include '../includes/header.php';

if (!is_admin()) {
    redirect('index.php');
}

// Update order status
if (isset($_GET['update_status'])) {
    $order_id = (int)$_GET['order_id'];
    $status = $_GET['status'];
    
    $allowed_statuses = ['pending', 'preparing', 'ready', 'completed', 'cancelled'];
    if (in_array($status, $allowed_statuses)) {
        $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
        if ($stmt->execute([$status, $order_id])) {
            $_SESSION['success'] = "Order status updated successfully";
        }
    }
    redirect('manage_orders.php');
}

// Get all orders
$stmt = $conn->query("SELECT o.*, u.username FROM orders o 
                     JOIN users u ON o.user_id = u.id 
                     ORDER BY o.created_at DESC");
$orders = $stmt->fetchAll();
?>

<h1>Manage Orders</h1>

<div class="admin-nav">
    <a href="admin_dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
</div>

<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success"><?php echo escape_output($_SESSION['success']); unset($_SESSION['success']); ?></div>
<?php endif; ?>

<?php if (empty($orders)): ?>
    <p>No orders found.</p>
<?php else: ?>
    <div class="orders-list">
        <?php foreach ($orders as $order): ?>
            <div class="order-card admin-order">
                <div class="order-header">
                    <h3>Order #<?php echo $order['id']; ?></h3>
                    <span class="badge <?php echo get_status_class($order['status']); ?>">
                        <?php echo escape_output(ucfirst($order['status'])); ?>
                    </span>
                </div>
                
                <div class="order-details">
                    <p><strong>Customer:</strong> <?php echo escape_output($order['username']); ?></p>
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
                
                <div class="order-actions">
                    <strong>Update Status:</strong>
                    <a href="manage_orders.php?update_status=1&order_id=<?php echo $order['id']; ?>&status=pending" 
                       class="btn btn-sm btn-warning">Pending</a>
                    <a href="manage_orders.php?update_status=1&order_id=<?php echo $order['id']; ?>&status=preparing" 
                       class="btn btn-sm btn-info">Preparing</a>
                    <a href="manage_orders.php?update_status=1&order_id=<?php echo $order['id']; ?>&status=ready" 
                       class="btn btn-sm btn-primary">Ready</a>
                    <a href="manage_orders.php?update_status=1&order_id=<?php echo $order['id']; ?>&status=completed" 
                       class="btn btn-sm btn-success">Completed</a>
                    <a href="manage_orders.php?update_status=1&order_id=<?php echo $order['id']; ?>&status=cancelled" 
                       class="btn btn-sm btn-danger"
                       onclick="return confirm('Cancel this order?')">Cancel</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>