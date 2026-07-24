<?php
// admin_category_edit.php
require_once 'db_connect.php';
require_once 'admin_menu.php';

$id = $_GET['id'] ?? 0;
$error = '';
$success = '';

if (!$id) {
    echo "<script>alert('Invalid Category ID.'); window.location.href='admin_categories.php';</script>";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    
    if (empty($name)) {
        $error = "Category name is required.";
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE categories SET name=?, description=? WHERE id=?");
            if($stmt->execute([$name, $description, $id])) {
                $success = "Category successfully updated!";
            } else {
                $error = "Failed to update category.";
            }
        } catch(PDOException $e) {
            $error = "Database Error: " . $e->getMessage();
        }
    }
}

$stmt = $pdo->prepare("SELECT * FROM categories WHERE id=?");
$stmt->execute([$id]);
$category = $stmt->fetch();

if (!$category) {
    echo "<script>alert('Category not found.'); window.location.href='admin_categories.php';</script>";
    exit;
}
?>

    <main class="admin-content">
        <header class="admin-header">
            <h2>Edit Category</h2>
            <a href="admin_categories.php" class="btn-small" style="background: #666; text-decoration: none; padding: 0.5rem 1rem; color: white;">&larr; Back to Categories</a>
        </header>

        <section class="admin-table-container" style="max-width: 600px; margin: 0 auto;">
            <?php if($error): ?>
                <div class="alert alert-error" style="background: rgba(255,0,0,0.2); border: 1px solid red; padding: 10px; margin-bottom: 15px; color: white;"><?php echo $error; ?></div>
            <?php endif; ?>
            <?php if($success): ?>
                <div class="alert alert-success" style="background: rgba(0,255,0,0.2); border: 1px solid green; padding: 10px; margin-bottom: 15px; color: white;"><?php echo $success; ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group" style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--bg-color);">Category Name <span style="color: red;">*</span></label>
                    <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($category['name']); ?>" required>
                </div>
                <div class="form-group" style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--bg-color);">Description</label>
                    <textarea name="description" class="form-control" rows="4"><?php echo htmlspecialchars($category['description']); ?></textarea>
                </div>
                <button type="submit" class="btn-action" style="padding: 0.75rem 1.5rem; border: none; border-radius: 4px; color: white; font-size: 1rem; cursor: pointer; width: 100%;">Update Category</button>
            </form>
        </section>
    </main>
</body>
</html>
