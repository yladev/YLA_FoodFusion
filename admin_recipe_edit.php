<?php
// admin_recipe_edit.php
require_once 'db_connect.php';
require_once 'admin_menu.php';

$id = $_GET['id'] ?? 0;
$error = '';
$success = '';

if (!$id) {
    echo "<script>alert('Invalid Recipe ID.'); window.location.href='admin_recipes.php';</script>";
    exit;
}

// Fetch categories for the dropdown
$cat_stmt = $pdo->query("SELECT id, name FROM categories ORDER BY name ASC");
$categories = $cat_stmt->fetchAll();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $category_id = $_POST['category_id'] ?: null;
    $description = trim($_POST['description']);
    $dietary = trim($_POST['dietary_preferences']);
    $difficulty = $_POST['cooking_difficulty'];
    $country = trim($_POST['country']);
    $ingredients = trim($_POST['ingredients']);
    $instructions = trim($_POST['instructions']);
    $image_path = $_POST['current_image'];
    
    // Image Upload Handling
    if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
        $upload_dir = 'uploads/recipes/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $file_name = time() . '_' . basename($_FILES['image']['name']);
        $target_file = $upload_dir . $file_name;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (in_array($imageFileType, $allowed_types)) {
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                $image_path = $target_file;
            } else {
                $error = "Failed to upload image.";
            }
        } else {
            $error = "Only JPG, JPEG, PNG, GIF, and WEBP files are allowed.";
        }
    }
    
    if (empty($error)) {
        if (empty($title) || empty($description) || empty($difficulty) || empty($country) || empty($ingredients) || empty($instructions)) {
            $error = "Please fill in all required fields.";
        } else {
            try {
                $stmt = $pdo->prepare("UPDATE recipes SET category_id=?, title=?, description=?, dietary_preferences=?, cooking_difficulty=?, country=?, ingredients=?, instructions=?, image_path=? WHERE id=?");
                if($stmt->execute([$category_id, $title, $description, $dietary, $difficulty, $country, $ingredients, $instructions, $image_path, $id])) {
                    $success = "Recipe successfully updated!";
                } else {
                    $error = "Failed to update recipe in database.";
                }
            } catch(PDOException $e) {
                $error = "Database Error: " . $e->getMessage();
            }
        }
    }
}

// Fetch existing recipe data
$stmt = $pdo->prepare("SELECT * FROM recipes WHERE id=?");
$stmt->execute([$id]);
$recipe = $stmt->fetch();

if (!$recipe) {
    echo "<script>alert('Recipe not found.'); window.location.href='admin_recipes.php';</script>";
    exit;
}
?>

    <main class="admin-content">
        <header class="admin-header">
            <h2>Edit Recipe</h2>
            <a href="admin_recipes.php" class="btn-small" style="background: #666; text-decoration: none; padding: 0.5rem 1rem; color: white;">&larr; Back to Recipes</a>
        </header>

        <div class="admin-table-container" style="max-width: 800px; margin: 0 auto;">
            <?php if(!empty($error)): ?>
                <div class="alert alert-error" style="background: rgba(255,0,0,0.2); border: 1px solid red; padding: 10px; margin-bottom: 15px; color: white;"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if(!empty($success)): ?>
                <div class="alert alert-success" style="background: rgba(0,255,0,0.2); border: 1px solid green; padding: 10px; margin-bottom: 15px; color: white;"><?php echo $success; ?></div>
            <?php endif; ?>

            <form action="" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="current_image" value="<?php echo htmlspecialchars($recipe['image_path']); ?>">
                <div class="form-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    
                    <!-- Title -->
                    <div class="form-group" style="grid-column: 1 / -1; margin-bottom: 1rem;">
                        <label style="font-weight: 500; display: block; margin-bottom: 5px; color: var(--bg-color);">Recipe Title <span style="color: red;">*</span></label>
                        <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($recipe['title']); ?>" required>
                    </div>

                    <!-- Category -->
                    <div class="form-group" style="margin-bottom: 1rem;">
                        <label style="font-weight: 500; display: block; margin-bottom: 5px; color: var(--bg-color);">Category</label>
                        <select name="category_id" class="form-control">
                            <option value="">No Category</option>
                            <?php foreach($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>" <?php echo ($recipe['category_id'] == $cat['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Cooking Difficulty -->
                    <div class="form-group" style="margin-bottom: 1rem;">
                        <label style="font-weight: 500; display: block; margin-bottom: 5px; color: var(--bg-color);">Cooking Difficulty <span style="color: red;">*</span></label>
                        <select name="cooking_difficulty" class="form-control" required>
                            <option value="Easy" <?php echo ($recipe['cooking_difficulty'] == 'Easy') ? 'selected' : ''; ?>>Easy</option>
                            <option value="Medium" <?php echo ($recipe['cooking_difficulty'] == 'Medium') ? 'selected' : ''; ?>>Medium</option>
                            <option value="Hard" <?php echo ($recipe['cooking_difficulty'] == 'Hard') ? 'selected' : ''; ?>>Hard</option>
                        </select>
                    </div>

                    <!-- Dietary Preferences -->
                    <div class="form-group" style="margin-bottom: 1rem;">
                        <label style="font-weight: 500; display: block; margin-bottom: 5px; color: var(--bg-color);">Dietary Preferences</label>
                        <input type="text" name="dietary_preferences" class="form-control" placeholder="e.g., Vegan, Gluten-Free" value="<?php echo htmlspecialchars($recipe['dietary_preferences']); ?>">
                    </div>

                    <!-- Country -->
                    <div class="form-group" style="margin-bottom: 1rem;">
                        <label style="font-weight: 500; display: block; margin-bottom: 5px; color: var(--bg-color);">Country/Cuisine <span style="color: red;">*</span></label>
                        <input type="text" name="country" class="form-control" value="<?php echo htmlspecialchars($recipe['country']); ?>" required>
                    </div>

                    <!-- Image -->
                    <div class="form-group" style="grid-column: 1 / -1; margin-bottom: 1rem;">
                        <label style="font-weight: 500; display: block; margin-bottom: 5px; color: var(--bg-color);">Change Recipe Image</label>
                        <?php if($recipe['image_path']): ?>
                            <div style="margin-bottom: 10px;">
                                <img src="<?php echo htmlspecialchars($recipe['image_path']); ?>" alt="Current Image" style="width: 100px; height: 100px; object-fit: cover; border-radius: 4px;">
                            </div>
                        <?php endif; ?>
                        <input type="file" name="image" class="form-control" style="color: var(--bg-color);">
                    </div>

                    <!-- Description -->
                    <div class="form-group" style="grid-column: 1 / -1; margin-bottom: 1rem;">
                        <label style="font-weight: 500; display: block; margin-bottom: 5px; color: var(--bg-color);">Description <span style="color: red;">*</span></label>
                        <textarea name="description" class="form-control" rows="3" required><?php echo htmlspecialchars($recipe['description']); ?></textarea>
                    </div>

                    <!-- Ingredients -->
                    <div class="form-group" style="grid-column: 1 / -1; margin-bottom: 1rem;">
                        <label style="font-weight: 500; display: block; margin-bottom: 5px; color: var(--bg-color);">Ingredients (one per line) <span style="color: red;">*</span></label>
                        <textarea name="ingredients" class="form-control" rows="5" required><?php echo htmlspecialchars($recipe['ingredients']); ?></textarea>
                    </div>

                    <!-- Instructions -->
                    <div class="form-group" style="grid-column: 1 / -1; margin-bottom: 1rem;">
                        <label style="font-weight: 500; display: block; margin-bottom: 5px; color: var(--bg-color);">Instructions <span style="color: red;">*</span></label>
                        <textarea name="instructions" class="form-control" rows="6" required><?php echo htmlspecialchars($recipe['instructions']); ?></textarea>
                    </div>

                    <!-- Submit -->
                    <div class="form-group" style="grid-column: 1 / -1; margin-top: 1rem;">
                        <button type="submit" class="btn-action" style="padding: 1rem 2rem; border: none; border-radius: 4px; color: white; font-size: 1.1rem; cursor: pointer; width: 100%;">Update Recipe</button>
                    </div>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
