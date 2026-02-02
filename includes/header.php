<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? escape_output($page_title) : 'Restaurant Menu System'; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">
                <a href="index.php">Restaurant Menu</a>
            </div>
            <ul class="nav-menu">
                <?php if (is_admin()): ?>
                    <li><a href="admin_dashboard.php">Dashboard</a></li>
                    <li><a href="manage_categories.php">Categories</a></li>
                    <li><a href="manage_menu.php">Menu Items</a></li>
                    <li><a href="manage_orders.php">Orders</a></li>
                    <li><a href="logout.php">Logout (<?php echo escape_output($_SESSION['username']); ?>)</a></li>
                <?php else: ?>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="search.php">Search</a></li>
                    <?php if (is_logged_in()): ?>
                        <li><a href="cart.php">Cart <span id="cart-count" class="badge"><?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?></span></a></li>
                        <li><a href="orders.php">My Orders</a></li>
                        <li><a href="logout.php">Logout (<?php echo escape_output($_SESSION['username']); ?>)</a></li>
                    <?php else: ?>
                        <li><a href="login.php">Login</a></li>
                        <li><a href="register.php">Register</a></li>
                    <?php endif; ?>
                <?php endif; ?>
            </ul>
        </div>
    </nav>
    <div class="container main-content">