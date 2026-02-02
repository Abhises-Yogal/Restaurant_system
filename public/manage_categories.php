<?php
$page_title = 'Manage Categories - Restaurant';
include '../includes/header.php';

if (!is_admin()) {
    redirect('index.php');
}

$errors = [];

// Add category
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_category'])) {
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
        $stmt = $conn->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
        if ($stmt->execute([$name, $description])) {
            $_SESSION['success'] = "Category added successfully";
            redirect('manage_categories.php');
        } else {
            $errors[] = "Failed to add category";
        }
    }
}

// Delete category
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    
    // Check if category has menu items
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM menu_items WHERE category_id = ?");
    $stmt->execute([$id]);
    $count = $stmt->fetch()['count'];
    
    if ($count > 0) {
        $_SESSION['error'] = "Cannot delete category with menu items";
    } else {
        $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
        if ($stmt->execute([$id])) {
            $_SESSION['success'] = "Category deleted successfully";
        }
    }
    redirect('manage_categories.php');
}

$categories = get_categories($conn);
?>

<h1>Manage Categories</h1>

<div class="admin-nav">
    <a href="admin_dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
</div>

<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success"><?php echo escape_output($_SESSION['success']); unset($_SESSION['success']); ?></div>
<?php endif; ?>

<?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-danger"><?php echo escape_output($_SESSION['error']); unset($_SESSION['error']); ?></div>
<?php endif; ?>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?php echo escape_output($error); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="admin-section">
    <h2>Add New Category</h2>
    <form method="POST" action="manage_categories.php" class="admin-form">
        <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
        
        <div class="form-group">
            <label for="name">Category Name:</label>
            <input type="text" id="name" name="name" class="form-control">
        </div>
        
        <div class="form-group">
            <label for="description">Description:</label>
            <textarea id="description" name="description" class="form-control" rows="3"></textarea>
        </div>
        
        <button type="submit" name="add_category" class="btn btn-primary">Add Category</button>
    </form>
</div>

<div class="admin-section">
    <h2>Existing Categories</h2>
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($categories as $category): ?>
                <tr>
                    <td><?php echo $category['id']; ?></td>
                    <td><?php echo escape_output($category['name']); ?></td>
                    <td><?php echo escape_output($category['description']); ?></td>
                    <td>
                        <a href="edit_category.php?id=<?php echo $category['id']; ?>" class="btn btn-sm btn-info">Edit</a>
                        <a href="manage_categories.php?delete=<?php echo $category['id']; ?>" 
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('Are you sure you want to delete this category?')">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>