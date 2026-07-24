<?php
// admin_category_add.php
require_once 'db_connect.php';
require_once 'admin_menu.php';

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    
    if (empty($name)) {
        $error = "Category name is required.";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
            if($stmt->execute([$name, $description])) {
                $success = "Category successfully added!";
                // clear fields for new entry
                $name = '';
                $description = '';
            } else {
                $error = "Failed to save category.";
            }
        } catch(PDOException $e) {
            if($e->getCode() == 23000) {
                $error = "A category with that name already exists.";
            } else {
                $error = "Database Error: " . $e->getMessage();
            }
        }
    }
}
?>

    <main class="admin-content">
        <header class="admin-header">
            <h2>Add New Category</h2>
            <a href="admin_categories.php" class="btn-small" style="background: #666; text-decoration: none;">&larr; Back to Categories</a>
        </header>

        <div class="admin-table-container" style="max-width: 600px; margin: 0 auto;">
            <?php if(!empty($error)): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if(!empty($success)): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>

            <form action="admin_category_add.php" method="POST">
                <div class="form-grid">
                    <!-- Category Name -->
                    <div class="awesome-group" style="grid-column: 1 / -1;">
                        <label style="font-weight: 500; display: block; margin-bottom: 5px;">Category Name *</label>
                        <input type="text" name="name" class="form-control admin-input" value="<?php echo htmlspecialchars($name ?? ''); ?>" required>
                    </div>

                    <!-- Description -->
                    <div class="awesome-group" style="grid-column: 1 / -1;">
                        <label style="font-weight: 500; display: block; margin-bottom: 5px;">Description</label>
                        <textarea name="description" rows="4" class="form-control admin-input"><?php echo htmlspecialchars($description ?? ''); ?></textarea>
                    </div>

                    <!-- Submit Button -->
                    <div class="awesome-group" style="grid-column: 1 / -1; margin-top: 1rem;">
                        <button type="submit" class="btn-action" style="padding: 1rem 2rem; width: 100%; font-size: 1.1rem; border: none; border-radius: 4px; color: white; cursor: pointer; text-transform: uppercase;">
                            Save Category
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
