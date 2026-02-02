<?php
$page_title = 'Add Menu Item - Restaurant';
include '../includes/header.php';

if (!is_admin()) {
    redirect('index.php');
}

$errors = [];
$categories = get_categories($conn);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'])) {
        $errors[] = "Invalid security token";
    }
    
    $name = sanitize_input($_POST['name']);
    $description = sanitize_input($_POST['description']);
    $price = (float)$_POST['price'];
    $category_id = (int)$_POST['category_id'];
    $available = isset($_POST['available']) ? 1 : 0;
    
    // Validation
    if (empty($name)) {
        $errors[] = "Item name is required";
    }
    
    if (empty($description)) {
        $errors[] = "Description is required";
    }
    
    if ($price <= 0) {
        $errors[] = "Price must be greater than 0";
    }
    
    if ($category_id <= 0) {
        $errors[] = "Please select a category";
    }
    
    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO menu_items (name, description, price, category_id, available) VALUES (?, ?, ?, ?, ?)");
        if ($stmt->execute([$name, $description, $price, $category_id, $available])) {
            $_SESSION['success'] = "Menu item added successfully";
            redirect('manage_menu.php');
        } else {
            $errors[] = "Failed to add menu item";
        }
    }
}
?>

<h1>Add Menu Item</h1>

<div class="admin-nav">
    <a href="manage_menu.php" class="btn btn-secondary">Back to Menu Items</a>
</div>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?php echo escape_output($error); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="POST" action="add_menu_item.php" class="admin-form">
    <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
    
    <div class="form-group">
        <label for="name">Item Name:</label>
        <input type="text" id="name" name="name" class="form-control" value="<?php echo isset($_POST['name']) ? escape_output($_POST['name']) : ''; ?>">
    </div>
    
    <div class="form-group">
        <label for="description">Description:</label>
        <textarea id="description" name="description" class="form-control" rows="4"><?php echo isset($_POST['description']) ? escape_output($_POST['description']) : ''; ?></textarea>
    </div>
    
    <div class="form-group">
        <label for="price">Price(NPR):</label>
        <input type="number" id="price" name="price" class="form-control" step="1" min="0" value="<?php echo isset($_POST['price']) ? escape_output($_POST['price']) : ''; ?>">
    </div>
    
    <div class="form-group">
        <label for="category_id">Category:</label>
        <select id="category_id" name="category_id" class="form-control">
            <option value="">Select Category</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?php echo $category['id']; ?>"
                        <?php echo (isset($_POST['category_id']) && $_POST['category_id'] == $category['id']) ? 'selected' : ''; ?>>
                    <?php echo escape_output($category['name']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    
    <div class="form-group">
        <label>
            <input type="checkbox" name="available" value="1" 
                <?php echo (!isset($_POST['available']) || $_POST['available']) ? 'checked' : ''; ?>>
            Available
        </label>
    </div>
    
    <button type="submit" class="btn btn-primary">Add Menu Item</button>
</form>

<?php include '../includes/footer.php'; ?>