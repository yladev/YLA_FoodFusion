<?php
// admin_categories.php
require_once 'db_connect.php';
require_once 'admin_menu.php';

// Search functionality
$search = $_GET['search'] ?? '';

$sql = "SELECT * FROM categories";
$params = [];

if ($search) {
    $sql .= " WHERE name LIKE ? OR description LIKE ?";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$sql .= " ORDER BY name ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$categories = $stmt->fetchAll();
?>

    <main class="admin-content">
        <header class="admin-header">
            <h2>Manage Categories</h2>
            <a href="admin_category_add.php" class="btn-action btn-small" style="text-decoration: none; display: inline-block; padding: 0.5rem 1rem; border-radius: 4px; color: white;">+ Add Category</a>
        </header>

        <!-- Search Form -->
        <section class="admin-table-container" style="margin-bottom: 2rem;">
            <form method="GET" action="admin_categories.php" style="display: flex; gap: 1rem; align-items: center;">
                <div class="awesome-group" style="margin-bottom: 0; flex: 1;">
                    <input type="text" name="search" class="form-control admin-input" placeholder="Search categories by name or description..." value="<?php echo htmlspecialchars($search); ?>">
                </div>
                
                <button type="submit" class="btn-action" style="padding: 0.5rem 1rem; border: none; border-radius: 4px; color: white; cursor: pointer;">
                    <i class="fas fa-search"></i> Search
                </button>
                <a href="admin_categories.php" class="btn-small" style="background: #727E6E; text-decoration: none; padding: 0.5rem 1rem; display: inline-block;">Clear</a>
            </form>
        </section>

        <section class="admin-table-container">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Category Name</th>
                        <th>Description</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($categories) > 0): ?>
                        <?php foreach($categories as $category): ?>
                        <tr>
                            <td><?php echo $category['id']; ?></td>
                            <td><?php echo htmlspecialchars($category['name']); ?></td>
                            <td><?php echo htmlspecialchars($category['description']); ?></td>
                            <td><?php echo $category['created_at']; ?></td>
                            <td>
                                <a href="admin_category_edit.php?id=<?php echo $category['id']; ?>" class="btn-small btn-edit" style="display: inline-block;"><i class="fas fa-edit"></i></a>
                                <a href="admin_category_delete.php?id=<?php echo $category['id']; ?>" class="btn-small btn-delete" style="display: inline-block;" onclick="return confirm('Are you sure you want to delete this category?');"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align: center;">No categories found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>
