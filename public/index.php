<?php
$page_title = 'Home - Restaurant Menu';
include '../includes/header.php';

// Redirect admin to dashboard
if (is_admin()) {
    redirect('admin_dashboard.php');
}

// Get all categories
$categories = get_categories($conn);

// Get selected category if any
$selected_category = isset($_GET['category']) ? (int)$_GET['category'] : null;

// Get menu items
$menu_items = get_menu_items($conn, $selected_category);
?>

<h1>Our Menu</h1>

<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success"><?php echo escape_output($_SESSION['success']); unset($_SESSION['success']); ?></div>
<?php endif; ?>

<div class="category-filter">
    <a href="index.php" class="btn <?php echo !$selected_category ? 'btn-primary' : 'btn-secondary'; ?>">All Items</a>
    <?php foreach ($categories as $category): ?>
        <a href="index.php?category=<?php echo $category['id']; ?>" 
           class="btn <?php echo $selected_category == $category['id'] ? 'btn-primary' : 'btn-secondary'; ?>">
            <?php echo escape_output($category['name']); ?>
        </a>
    <?php endforeach; ?>
</div>

<div class="menu-grid">
    <?php if (empty($menu_items)): ?>
        <p>No menu items available.</p>
    <?php else: ?>
        <?php foreach ($menu_items as $item): ?>
            <div class="menu-card">
                <div class="menu-card-header">
                    <h3><?php echo escape_output($item['name']); ?></h3>
                    <span class="badge badge-info"><?php echo escape_output($item['category_name']); ?></span>
                </div>
                <p class="menu-description"><?php echo escape_output($item['description']); ?></p>
                <div class="menu-card-footer">
                    <span class="price"><?php echo format_price($item['price']); ?></span>
                    <?php if ($item['available']): ?>
                        <span class="badge badge-success">Available</span>
                        <?php if (is_logged_in() && !is_admin()): ?>
                            <button class="btn btn-sm btn-primary add-to-cart" 
                                    data-id="<?php echo $item['id']; ?>"
                                    data-name="<?php echo escape_output($item['name']); ?>"
                                    data-price="<?php echo $item['price']; ?>">
                                Add to Cart
                            </button>
                        <?php endif; ?>
                    <?php else: ?>
                        <span class="badge badge-danger">Not Available</span>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>