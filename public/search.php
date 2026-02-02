<?php
$page_title = 'Search Menu - Restaurant';
include '../includes/header.php';

// Redirect admin to dashboard
if (is_admin()) {
    redirect('admin_dashboard.php');
}

$search_results = [];
$search_performed = false;

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['search'])) {
    $search_performed = true;
    
    $keyword = isset($_GET['keyword']) ? sanitize_input($_GET['keyword']) : '';
    $category_id = isset($_GET['category']) && $_GET['category'] !== '' ? (int)$_GET['category'] : null;
    $min_price = isset($_GET['min_price']) && $_GET['min_price'] !== '' ? (float)$_GET['min_price'] : null;
    $max_price = isset($_GET['max_price']) && $_GET['max_price'] !== '' ? (float)$_GET['max_price'] : null;
    $availability = isset($_GET['availability']) ? $_GET['availability'] : '';
    
    // Build query
    $query = "SELECT m.*, c.name as category_name FROM menu_items m 
              JOIN categories c ON m.category_id = c.id WHERE 1=1";
    $params = [];
    
    if (!empty($keyword)) {
        $query .= " AND (m.name LIKE ? OR m.description LIKE ?)";
        $params[] = "%$keyword%";
        $params[] = "%$keyword%";
    }
    
    if ($category_id) {
        $query .= " AND m.category_id = ?";
        $params[] = $category_id;
    }
    
    if ($min_price !== null) {
        $query .= " AND m.price >= ?";
        $params[] = $min_price;
    }
    
    if ($max_price !== null) {
        $query .= " AND m.price <= ?";
        $params[] = $max_price;
    }
    
    if ($availability === 'available') {
        $query .= " AND m.available = 1";
    } elseif ($availability === 'unavailable') {
        $query .= " AND m.available = 0";
    }
    
    $query .= " ORDER BY m.name ASC";
    
    $stmt = $conn->prepare($query);
    $stmt->execute($params);
    $search_results = $stmt->fetchAll();
}

$categories = get_categories($conn);
?>

<h1>Search Menu</h1>

<div class="search-form-container">
    <form method="GET" action="search.php" class="search-form">
        <div class="form-row">
            <div class="form-group">
                <label for="keyword">Keyword:</label>
                <input type="text" id="keyword" name="keyword" class="form-control" 
                       value="<?php echo isset($_GET['keyword']) ? escape_output($_GET['keyword']) : ''; ?>"
                       placeholder="Search by name or description">
            </div>
            
            <div class="form-group">
                <label for="category">Category:</label>
                <select name="category" id="category" class="form-control">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?php echo $category['id']; ?>" 
                                <?php echo (isset($_GET['category']) && $_GET['category'] == $category['id']) ? 'selected' : ''; ?>>
                            <?php echo escape_output($category['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="min_price">Min Price(NPR):</label>
                <input type="number" id="min_price" name="min_price" class="form-control" step="1" min="0" value="<?php echo isset($_GET['min_price']) ? escape_output($_GET['min_price']) : ''; ?>" placeholder="0.00">
            </div>
            
            <div class="form-group">
                <label for="max_price">Max Price(NPR):</label>
                <input type="number" id="max_price" name="max_price" class="form-control" 
                       step="1" min="0"
                       value="<?php echo isset($_GET['max_price']) ? escape_output($_GET['max_price']) : ''; ?>"
                       placeholder="10,000.00">
            </div>
            
            <div class="form-group">
                <label for="availability">Availability:</label>
                <select name="availability" id="availability" class="form-control">
                    <option value="">All</option>
                    <option value="available" <?php echo (isset($_GET['availability']) && $_GET['availability'] === 'available') ? 'selected' : ''; ?>>Available</option>
                    <option value="unavailable" <?php echo (isset($_GET['availability']) && $_GET['availability'] === 'unavailable') ? 'selected' : ''; ?>>Not Available</option>
                </select>
            </div>
        </div>
        
        <div class="form-actions">
            <button type="submit" name="search" class="btn btn-primary">Search</button>
            <a href="search.php" class="btn btn-secondary">Clear</a>
        </div>
    </form>
</div>

<?php if ($search_performed): ?>
    <div class="search-results">
        <h2>Search Results (<?php echo count($search_results); ?> items found)</h2>
        
        <?php if (empty($search_results)): ?>
            <p>No items found matching your search criteria.</p>
        <?php else: ?>
            <div class="menu-grid">
                <?php foreach ($search_results as $item): ?>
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
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>