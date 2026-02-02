<?php
$page_title = 'Admin Dashboard - Restaurant';
include '../includes/header.php';

if (!is_admin()) {
    redirect('index.php');
}

// Get statistics
$stmt = $conn->query("SELECT COUNT(*) as total FROM menu_items");
$total_items = $stmt->fetch()['total'];

$stmt = $conn->query("SELECT COUNT(*) as total FROM categories");
$total_categories = $stmt->fetch()['total'];

$stmt = $conn->query("SELECT COUNT(*) as total FROM orders");
$total_orders = $stmt->fetch()['total'];

$stmt = $conn->query("SELECT COUNT(*) as total FROM orders WHERE status = 'pending'");
$pending_orders = $stmt->fetch()['total'];

// Search functionality
$search_results = [];
$search_performed = false;

if (isset($_GET['search']) && !empty($_GET['keyword'])) {
    $search_performed = true;
    $keyword = sanitize_input($_GET['keyword']);
    
    $stmt = $conn->prepare("SELECT m.*, c.name as category_name FROM menu_items m 
                           JOIN categories c ON m.category_id = c.id 
                           WHERE m.name LIKE ? OR m.description LIKE ? 
                           ORDER BY m.name ASC");
    $search_term = "%$keyword%";
    $stmt->execute([$search_term, $search_term]);
    $search_results = $stmt->fetchAll();
}
?>

<h1>Admin Dashboard</h1>

<div class="dashboard-stats">
    <div class="stat-card">
        <h3><?php echo $total_items; ?></h3>
        <p>Total Menu Items</p>
    </div>
    <div class="stat-card">
        <h3><?php echo $total_categories; ?></h3>
        <p>Categories</p>
    </div>
    <div class="stat-card">
        <h3><?php echo $total_orders; ?></h3>
        <p>Total Orders</p>
    </div>
    <div class="stat-card">
        <h3><?php echo $pending_orders; ?></h3>
        <p>Pending Orders</p>
    </div>
</div>

<div class="admin-section">
    <h2>Quick Search Menu Items</h2>
    <form method="GET" action="admin_dashboard.php" class="search-form">
        <div class="form-row">
            <div class="form-group">
                <input type="text" id="keyword" name="keyword" class="form-control" 
                       placeholder="Search menu items by name or description..."
                       value="<?php echo isset($_GET['keyword']) ? escape_output($_GET['keyword']) : ''; ?>">
            </div>
            <div class="form-group">
                <button type="submit" name="search" class="btn btn-primary">Search</button>
                <a href="admin_dashboard.php" class="btn btn-secondary">Clear</a>
            </div>
        </div>
    </form>
    
    <?php if ($search_performed): ?>
        <div class="search-results" style="margin-top: 2rem;">
            <h3>Search Results (<?php echo count($search_results); ?> items found)</h3>
            
            <?php if (empty($search_results)): ?>
                <p>No items found matching your search.</p>
            <?php else: ?>
                <table class="table" style="margin-top: 1rem;">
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
                        <?php foreach ($search_results as $item): ?>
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
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<div class="admin-actions">
    <h2>Quick Actions</h2>
    <div class="action-buttons">
        <a href="manage_categories.php" class="btn btn-primary">Manage Categories</a>
        <a href="manage_menu.php" class="btn btn-primary">Manage Menu Items</a>
        <a href="manage_orders.php" class="btn btn-primary">Manage Orders</a>
    </div>
</div>

<?php include '../includes/footer.php'; ?>