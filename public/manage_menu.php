<?php
$page_title = 'Manage Menu Items - Restaurant';
include '../includes/header.php';

if (!is_admin()) {
    redirect('index.php');
}

// Delete item
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM menu_items WHERE id = ?");
    if ($stmt->execute([$id])) {
        $_SESSION['success'] = "Menu item deleted successfully";
    }
    redirect('manage_menu.php');
}

$menu_items = get_menu_items($conn);
?>

<h1>Manage Menu Items</h1>

<div class="admin-nav">
    <a href="admin_dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
    <a href="add_menu_item.php" class="btn btn-primary">Add New Item</a>
</div>

<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success"><?php echo escape_output($_SESSION['success']); unset($_SESSION['success']); ?></div>
<?php endif; ?>

<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Category</th>
            <th>Price</th>
            <th>Available</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($menu_items as $item): ?>
            <tr>
                <td><?php echo $item['id']; ?></td>
                <td><?php echo escape_output($item['name']); ?></td>
                <td><?php echo escape_output($item['category_name']); ?></td>
                <td><?php echo format_price($item['price']); ?></td>
                <td>
                    <span class="badge <?php echo $item['available'] ? 'badge-success' : 'badge-danger'; ?>">
                        <?php echo $item['available'] ? 'Yes' : 'No'; ?>
                    </span>
                </td>
                <td>
                    <a href="edit_menu_item.php?id=<?php echo $item['id']; ?>" class="btn btn-sm btn-info">Edit</a>
                    <a href="manage_menu.php?delete=<?php echo $item['id']; ?>" 
                       class="btn btn-sm btn-danger"
                       onclick="return confirm('Are you sure you want to delete this item?')">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include '../includes/footer.php'; ?>