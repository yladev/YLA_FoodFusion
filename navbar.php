<?php
// navbar.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodFusion</title>
    <link rel="stylesheet" href="css/style.css?<?php echo time() ?>">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<nav class="navbar">
    <a href="index.php" class="logo">
        <img src="img/icon/logo.png" alt="FoodFusion Logo">
        <span>YLA FoodFusion</span>
    </a>
    
    <div class="menu-toggle" id="mobile-menu">
        <i class="fas fa-bars"></i>
    </div>
    
    <ul class="nav-links" id="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="about.php">About</a></li>
        <li><a href="recipes.php">Recipes</a></li>
        <li><a href="cookbook.php">Cookbook</a></li>
        <li class="dropdown">
            <a href="resources.php">Resources <i class="fas fa-caret-down"></i></a>
            <div class="dropdown-content">
                <a href="resources.php?type=Culinary">Culinary Resources</a>
                <a href="resources.php?type=Educational">Educational Resources</a>
            </div>
        </li>
        <li><a href="events.php">Events</a></li>
        <li><a href="contact.php">Contact Us</a></li>
        
        <?php if(isset($_SESSION['user_id'])): ?>
            <li class="dropdown" style="display: flex; align-items: center; cursor: pointer;">
                <div style="display: flex; align-items: center; gap: 8px; color: var(--bg-color); font-weight: 500;">
                    <?php if(isset($_SESSION['profile_pic']) && $_SESSION['profile_pic']): ?>
                        <img src="uploads/profiles/<?php echo htmlspecialchars($_SESSION['profile_pic']); ?>" alt="Profile" style="width: 30px; height: 30px; border-radius: 50%; object-fit: cover; border: 1px solid var(--primary-color);">
                    <?php else: ?>
                        <div style="width: 30px; height: 30px; border-radius: 50%; background: var(--primary-color); display: flex; align-items: center; justify-content: center; color: white;">
                            <i class="fas fa-user"></i>
                        </div>
                    <?php endif; ?>
                    <span><?php echo htmlspecialchars($_SESSION['username'] ?? 'User'); ?></span>
                    <i class="fas fa-caret-down"></i>
                </div>
                <div class="dropdown-content" style="right: 0; left: 0px;">
                    <?php if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                        <a href="admin_dashboard.php">Dashboard</a>
                    <?php endif; ?>
                    <a href="profile.php">Profile</a>
                    <a href="logout.php">Logout</a>
                </div>
            </li>
        <?php else: ?>
            <li><a href="login.php" class="btn-login">Login</a></li>
            <li><a href="register.php" class="btn-register">Sign Up</a></li>
        <?php endif; ?>
    </ul>
</nav>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const mobileMenu = document.getElementById('mobile-menu');
    const navLinks = document.getElementById('nav-links');

    if(mobileMenu) {
        mobileMenu.addEventListener('click', function() {
            navLinks.classList.toggle('active');
        });
    }
});
</script>
