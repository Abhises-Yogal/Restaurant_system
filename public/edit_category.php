<?php
$page_title = 'Edit Category - Restaurant';
include '../includes/header.php';

if (!is_admin()) {
    redirect('index.php');
}

if (!isset($_GET['id'])) {
    redirect('manage_categories.php');
}

$id = (int)$_GET['id'];
$errors = [];

// Get category
$stmt = $conn->prepare("SELECT * FROM categories WHERE id = ?");
$stmt->execute([$id]);
$category = $stmt->fetch();

if (!$category) {
    redirect('manage_categories.php');
}

// Update category
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'])) {
        $errors[] = "Invalid security token";
    }
    
    $name = sanitize_input($_POST['name']);
    $description = sanitize_input($_POST['description']);
    
    if (empty($name)) {
        $errors[] = "Category name is required";
    }
    
    if (empty($description)) {
        $errors[] = "Category description is required";
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("UPDATE categories SET name = ?, description = ? WHERE id = ?");
        if ($stmt->execute([$name, $description, $id])) {
            $_SESSION['success'] = "Category updated successfully";
            redirect('manage_categories.php');
        } else {
            $errors[] = "Failed to update category";
        }
    }
}
?>

<h1>Edit Category</h1>

<div class="admin-nav">
    <a href="manage_categories.php" class="btn btn-secondary">Back to Categories</a>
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

<form method="POST" action="edit_category.php?id=<?php echo $id; ?>" class="admin-form">
    <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
    
    <div class="form-group">
        <label for="name">Category Name:</label>
        <input type="text" id="name" name="name" class="form-control" value="<?php echo escape_output($category['name']); ?>">
    </div>
    
    <div class="form-group">
        <label for="description">Description:</label>
        <textarea id="description" name="description" class="form-control" rows="3"><?php echo escape_output($category['description']); ?></textarea>
    </div>
    
    <button type="submit" class="btn btn-primary">Update Category</button>
</form>

<?php include '../includes/footer.php'; ?>