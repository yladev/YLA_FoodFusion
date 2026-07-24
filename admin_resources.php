<?php
// admin_resources.php
require_once 'db_connect.php';
require_once 'admin_menu.php';

// Search & Filter functionality
$search = $_GET['search'] ?? '';
$filter_type = $_GET['type'] ?? '';

$sql = "SELECT id, title, resource_type, file_path, created_at FROM resources WHERE 1=1";
$params = [];

if ($search) {
    $sql .= " AND title LIKE ?";
    $params[] = "%$search%";
}

if ($filter_type) {
    $sql .= " AND resource_type = ?";
    $params[] = $filter_type;
}

$sql .= " ORDER BY created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$resources = $stmt->fetchAll();
?>

    <main class="admin-content">
        <header class="admin-header">
            <h2>Manage Resources</h2>
            <a href="admin_resource_add.php" class="btn-action btn-small" style="text-decoration: none; display: inline-block; padding: 0.5rem 1rem; border-radius: 4px; color: white;">+ Add Resource</a>
        </header>

        <section class="admin-table-container" style="margin-bottom: 2rem;">
            <form method="GET" action="admin_resources.php" style="display: flex; gap: 1rem; align-items: center; flex-wrap: wrap;">
                <div class="awesome-group" style="margin-bottom: 0; flex: 1; min-width: 200px;">
                    <input type="text" name="search" class="form-control" placeholder="Search by title..." value="<?php echo htmlspecialchars($search); ?>">
                </div>
                <div class="awesome-group" style="margin-bottom: 0;">
                    <select name="type" class="form-control">
                        <option value="">All Types</option>
                        <option value="Culinary" <?php echo ($filter_type === 'Culinary') ? 'selected' : ''; ?>>Culinary</option>
                        <option value="Educational" <?php echo ($filter_type === 'Educational') ? 'selected' : ''; ?>>Educational</option>
                    </select>
                </div>
                <button type="submit" class="btn-action" style="padding: 0.5rem 1rem; border: none; border-radius: 4px; color: white; cursor: pointer;">
                    <i class="fas fa-search"></i> Filter
                </button>
                <a href="admin_resources.php" class="btn-small" style="background: #727E6E; text-decoration: none; padding: 0.5rem 1rem; display: inline-block;">Clear</a>
            </form>
        </section>

        <section class="admin-table-container">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Type</th>
                        <th>File/URL</th>
                        <th>Uploaded At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($resources) > 0): ?>
                        <?php foreach($resources as $resource): ?>
                        <tr>
                            <td><?php echo $resource['id']; ?></td>
                            <td><?php echo htmlspecialchars($resource['title']); ?></td>
                            <td><?php echo htmlspecialchars($resource['resource_type']); ?></td>
                            <td><a href="<?php echo htmlspecialchars($resource['file_path']); ?>" target="_blank">View Resource</a></td>
                            <td><?php echo $resource['created_at']; ?></td>
                            <td>
                                <a href="admin_resource_edit.php?id=<?php echo $resource['id']; ?>" class="btn-small btn-edit" style="display: inline-block; text-decoration: none;"><i class="fas fa-edit"></i></a>
                                <a href="admin_resource_delete.php?id=<?php echo $resource['id']; ?>" class="btn-small btn-delete" style="display: inline-block; text-decoration: none;" onclick="return confirm('Are you sure you want to delete this resource?');"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align: center;">No resources found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>
