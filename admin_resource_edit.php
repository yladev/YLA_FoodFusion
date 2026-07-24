<?php
// admin_resource_edit.php
require_once 'db_connect.php';
require_once 'admin_menu.php';

$id = $_GET['id'] ?? 0;
$error = '';
$success = '';

if (!$id) {
    echo "<script>alert('Invalid Resource ID.'); window.location.href='admin_resources.php';</script>";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $resource_type = $_POST['resource_type'];
    $description = trim($_POST['description']);
    $file_path = $_POST['current_file'];
    
    if (empty($title) || empty($resource_type)) {
        $error = "Title and type are required.";
    } else {
        if (isset($_FILES['resource_file']) && $_FILES['resource_file']['error'] == 0) {
            $filename = $_FILES['resource_file']['name'];
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            $new_filename = uniqid() . '.' . $ext;
            $upload_dir = 'uploads/resources/';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
            if (move_uploaded_file($_FILES['resource_file']['tmp_name'], $upload_dir . $new_filename)) {
                $file_path = $upload_dir . $new_filename;
            } else {
                $error = "Failed to upload file.";
            }
        } elseif (!empty($_POST['resource_url'])) {
            $file_path = trim($_POST['resource_url']);
        }

        if (!$error) {
            try {
                $stmt = $pdo->prepare("UPDATE resources SET title=?, resource_type=?, description=?, file_path=? WHERE id=?");
                if($stmt->execute([$title, $resource_type, $description, $file_path, $id])) {
                    $success = "Resource successfully updated!";
                } else {
                    $error = "Failed to update resource.";
                }
            } catch(PDOException $e) {
                $error = "Database Error: " . $e->getMessage();
            }
        }
    }
}

$stmt = $pdo->prepare("SELECT * FROM resources WHERE id=?");
$stmt->execute([$id]);
$resource = $stmt->fetch();

if (!$resource) {
    echo "<script>alert('Resource not found.'); window.location.href='admin_resources.php';</script>";
    exit;
}
?>

    <main class="admin-content">
        <header class="admin-header">
            <h2>Edit Resource</h2>
            <a href="admin_resources.php" class="btn-small" style="background: #666; text-decoration: none; padding: 0.5rem 1rem; color: white;">&larr; Back to Resources</a>
        </header>

        <section class="admin-table-container" style="max-width: 600px; margin: 0 auto;">
            <?php if($error): ?>
                <div class="alert alert-error" style="background: rgba(255,0,0,0.2); border: 1px solid red; padding: 10px; margin-bottom: 15px; color: white;"><?php echo $error; ?></div>
            <?php endif; ?>
            <?php if($success): ?>
                <div class="alert alert-success" style="background: rgba(0,255,0,0.2); border: 1px solid green; padding: 10px; margin-bottom: 15px; color: white;"><?php echo $success; ?></div>
            <?php endif; ?>

            <form method="POST" action="" enctype="multipart/form-data">
                <input type="hidden" name="current_file" value="<?php echo htmlspecialchars($resource['file_path']); ?>">
                
                <div class="form-group" style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--bg-color);">Resource Title <span style="color: red;">*</span></label>
                    <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($resource['title']); ?>" required>
                </div>
                <div class="form-group" style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--bg-color);">Resource Type <span style="color: red;">*</span></label>
                    <select name="resource_type" class="form-control" required>
                        <option value="Culinary" <?php echo ($resource['resource_type'] == 'Culinary') ? 'selected' : ''; ?>>Culinary</option>
                        <option value="Educational" <?php echo ($resource['resource_type'] == 'Educational') ? 'selected' : ''; ?>>Educational</option>
                    </select>
                </div>
                <div class="form-group" style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--bg-color);">Current File/URL</label>
                    <a href="<?php echo htmlspecialchars($resource['file_path']); ?>" target="_blank" style="color: #4CAF50;"><?php echo htmlspecialchars($resource['file_path']); ?></a>
                </div>
                <div class="form-group" style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--bg-color);">Upload New File (Optional)</label>
                    <input type="file" name="resource_file" class="form-control" style="color: var(--bg-color);">
                </div>
                <div class="form-group" style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--bg-color);">Or Change URL</label>
                    <input type="url" name="resource_url" class="form-control" placeholder="https://...">
                </div>
                <div class="form-group" style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--bg-color);">Description</label>
                    <textarea name="description" class="form-control" rows="4"><?php echo htmlspecialchars($resource['description']); ?></textarea>
                </div>
                <button type="submit" class="btn-action" style="padding: 0.75rem 1.5rem; border: none; border-radius: 4px; color: white; font-size: 1rem; cursor: pointer; width: 100%;">Update Resource</button>
            </form>
        </section>
    </main>
</body>
</html>
