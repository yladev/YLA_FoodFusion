<?php
// admin_dashboard.php
require_once 'db_connect.php';
require_once 'admin_menu.php';

// Fetch statistics
$user_count = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$recipe_count = $pdo->query("SELECT COUNT(*) FROM recipes")->fetchColumn();
$message_count = $pdo->query("SELECT COUNT(*) FROM messages")->fetchColumn();
$event_count = $pdo->query("SELECT COUNT(*) FROM events")->fetchColumn();
?>

    <!-- Main Content -->
    <main class="admin-content">
        <header class="admin-header">
            <h2>Dashboard Overview</h2>
            <div>
                Welcome, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>
            </div>
        </header>

        <section class="admin-cards">
            <div class="admin-card">
                <div class="admin-card-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="admin-card-info">
                    <h4>Total Users</h4>
                    <p><?php echo $user_count; ?></p>
                </div>
            </div>
            
            <div class="admin-card">
                <div class="admin-card-icon">
                    <i class="fas fa-book-open"></i>
                </div>
                <div class="admin-card-info">
                    <h4>Total Recipes</h4>
                    <p><?php echo $recipe_count; ?></p>
                </div>
            </div>
            
            <div class="admin-card">
                <div class="admin-card-icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div class="admin-card-info">
                    <h4>Upcoming Events</h4>
                    <p><?php echo $event_count; ?></p>
                </div>
            </div>
            
            <div class="admin-card">
                <div class="admin-card-icon">
                    <i class="fas fa-envelope"></i>
                </div>
                <div class="admin-card-info">
                    <h4>Messages</h4>
                    <p><?php echo $message_count; ?></p>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
