<?php
$page_title = 'Edit Menu Item - Restaurant';
include '../includes/header.php';

if (!is_admin()) {
    redirect('index.php');
}

if (!isset($_GET['id'])) {
    redirect('manage_menu.php');
}

$id = (int)$_GET['id'];
$errors = [];
$categories = get_categories($conn);

// Get menu item
$stmt = $conn->prepare("SELECT * FROM menu_items WHERE id = ?");
$stmt->execute([$id]);
$item = $stmt->fetch();

if (!$item) {
    redirect('manage_menu.php');
}

// Update item
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'])) {
        $errors[] = "Invalid security token";
    }
    
    $name = sanitize_input($_POST['name']);
    $description = sanitize_input($_POST['description']);
    $price = (float)$_POST['price'];
    $category_id = (int)$_POST['category_id'];
    $available = isset($_POST['available']) ? 1 : 0;
    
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
        $stmt = $conn->prepare("UPDATE menu_items SET name = ?, description = ?, price = ?, 
                               category_id = ?, available = ? WHERE id = ?");
        if ($stmt->execute([$name, $description, $price, $category_id, $available, $id])) {
            $_SESSION['success'] = "Menu item updated successfully";
            redirect('manage_menu.php');
        } else {
            $errors[] = "Failed to update menu item";
        }
    }
}
?>

<h1>Edit Menu Item</h1>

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

<form method="POST" action="edit_menu_item.php?id=<?php echo $id; ?>" class="admin-form">
    <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
    
    <div class="form-group">
        <label for="name">Item Name:</label>
        <input type="text" id="name" name="name" class="form-control" value="<?php echo escape_output($item['name']); ?>">
    </div>
    
    <div class="form-group">
        <label for="description">Description:</label>
        <textarea id="description" name="description" class="form-control" rows="4">
            <?php echo escape_output($item['description']); ?>
        </textarea>
    </div>
    
    <div class="form-group">
        <label for="price">Price(NPR):</label>
        <input type="number" id="price" name="price" class="form-control" 
               step="1" min="0" value="<?php echo $item['price']; ?>">
    </div>
    
    <div class="form-group">
        <label for="category_id">Category:</label>
        <select id="category_id" name="category_id" class="form-control">
            <option value="">Select Category</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?php echo $category['id']; ?>"
                        <?php echo ($item['category_id'] == $category['id']) ? 'selected' : ''; ?>>
                    <?php echo escape_output($category['name']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    
    <div class="form-group">
        <label>
            <input type="checkbox" name="available" value="1" 
                   <?php echo $item['available'] ? 'checked' : ''; ?>>
            Available
        </label>
    </div>
    
    <button type="submit" class="btn btn-primary">Update Menu Item</button>
</form>

<?php include '../includes/footer.php'; ?>