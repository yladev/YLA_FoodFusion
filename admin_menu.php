<?php
// admin_menu.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Redirect non-admins to the homepage
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodFusion - Admin Dashboard</title>
    <link rel="stylesheet" href="css/style.css?<?php echo time(); ?>">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="admin-body">

    <!-- Mobile Header (Visible only on small screens) -->
    <div class="admin-mobile-header">
        <a href="admin_dashboard.php" class="logo" style="text-decoration: none; display: flex; align-items: center; color: var(--bg-color);">
            <img src="img/icon/logo.png" alt="FoodFusion Logo" style="height: 35px; margin-right: 10px;">
            <span style="font-size: 1.25rem;">FoodFusion</span>
        </a>
        <div class="admin-menu-toggle" id="admin-mobile-menu">
            <i class="fas fa-bars"></i>
        </div>
    </div>

    <!-- Sidebar -->
    <aside class="admin-sidebar" id="admin-sidebar">
        <a href="admin_dashboard.php" class="logo" style="text-decoration: none; display: flex; align-items: center; justify-content: center; color: var(--bg-color);">
            <img src="img/icon/logo.png" alt="FoodFusion Logo" style="height: 40px; margin-right: 10px;">
            <span style="font-size: 1.25rem;">FoodFusion</span>
        </a>
        <ul>
            <li>
                <a href="admin_dashboard.php" class="<?php echo ($current_page == 'admin_dashboard.php') ? 'active' : ''; ?>">
                    Dashboard
                </a>
            </li>
            <li>
                <a href="admin_users.php" class="<?php echo ($current_page == 'admin_users.php') ? 'active' : ''; ?>">
                    Manage Users
                </a>
            </li>
            <li>
                <a href="admin_recipes.php" class="<?php echo ($current_page == 'admin_recipes.php') ? 'active' : ''; ?>">
                    Manage Recipes
                </a>
            </li>
            <li>
                <a href="admin_categories.php" class="<?php echo ($current_page == 'admin_categories.php') ? 'active' : ''; ?>">
                    Manage Categories
                </a>
            </li>
            <li>
                <a href="admin_events.php" class="<?php echo ($current_page == 'admin_events.php') ? 'active' : ''; ?>">
                    Manage Events
                </a>
            </li>
            <li>
                <a href="admin_resources.php" class="<?php echo ($current_page == 'admin_resources.php') ? 'active' : ''; ?>">
                    Manage Resources
                </a>
            </li>
            <li>
                <a href="admin_messages.php" class="<?php echo ($current_page == 'admin_messages.php') ? 'active' : ''; ?>">
                    Manage Messages
                </a>
            </li>
        </ul>
        <div style="padding: 1.5rem; text-align: center;">
            <a href="logout.php" class="btn-primary" style="display: block; width: 100%; text-align: center;">Logout</a>
            <a href="index.php" style="display: block; margin-top: 10px; color: #ccc; text-decoration: underline;">Back to Site</a>
        </div>
    </aside>

    <script>
    document.addEventListener("DOMContentLoaded", function() {
        const adminMobileMenu = document.getElementById('admin-mobile-menu');
        const adminSidebar = document.getElementById('admin-sidebar');

        if(adminMobileMenu && adminSidebar) {
            adminMobileMenu.addEventListener('click', function() {
                adminSidebar.classList.toggle('active');
            });
        }
    });
    </script>
