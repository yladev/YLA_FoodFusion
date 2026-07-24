<?php
// admin_recipe_add.php
require_once 'db_connect.php';
require_once 'admin_menu.php';

$error = '';
$success = '';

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
    $user_id = $_SESSION['user_id'];
    
    // Image Upload Handling
    $image_path = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
        $upload_dir = 'uploads/recipes/';
        // Ensure directory exists
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $file_name = time() . '_' . basename($_FILES['image']['name']);
        $target_file = $upload_dir . $file_name;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        
        // Basic validation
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
                $stmt = $pdo->prepare("INSERT INTO recipes (user_id, category_id, title, description, dietary_preferences, cooking_difficulty, country, ingredients, instructions, image_path) 
                                       VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                if($stmt->execute([$user_id, $category_id, $title, $description, $dietary, $difficulty, $country, $ingredients, $instructions, $image_path])) {
                    $success = "Recipe successfully added!";
                    // Optional: redirect to admin_recipes.php
                    // header("Location: admin_recipes.php");
                    // exit;
                } else {
                    $error = "Failed to save recipe to database.";
                }
            } catch(PDOException $e) {
                $error = "Database Error: " . $e->getMessage();
            }
        }
    }
}
?>

    <main class="admin-content">
        <header class="admin-header">
            <h2>Add New Recipe</h2>
            <a href="admin_recipes.php" class="btn-small" style="background: #666; text-decoration: none;">&larr; Back to Recipes</a>
        </header>

        <div class="admin-table-container" style="max-width: 800px; margin: 0 auto;">
            <?php if(!empty($error)): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if(!empty($success)): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>

            <form action="admin_recipe_add.php" method="POST" enctype="multipart/form-data">
                <div class="form-grid">
                    <!-- Title -->
                    <div class="awesome-group" style="grid-column: 1 / -1;">
                        <label style="font-weight: 500; display: block; margin-bottom: 5px;">Recipe Title *</label>
                        <input type="text" name="title" class="form-control admin-input" required>
                    </div>

                    <!-- Category -->
                    <div class="awesome-group">
                        <label style="font-weight: 500; display: block; margin-bottom: 5px;">Category</label>
                        <select name="category_id" class="form-control admin-input">
                            <option value="">No Category</option>
                            <?php foreach($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Difficulty -->
                    <div class="awesome-group">
                        <label style="font-weight: 500; display: block; margin-bottom: 5px;">Cooking Difficulty *</label>
                        <select name="cooking_difficulty" class="form-control admin-input" required>
                            <option value="Easy">Easy</option>
                            <option value="Medium">Medium</option>
                            <option value="Hard">Hard</option>
                        </select>
                    </div>

                    <!-- Dietary Preferences -->
                    <div class="awesome-group">
                        <label style="font-weight: 500; display: block; margin-bottom: 5px;">Dietary Preferences</label>
                        <input type="text" name="dietary_preferences" class="form-control admin-input" placeholder="e.g. Vegan, Gluten-Free">
                    </div>

                    <!-- Country/Cuisine Origin -->
                    <div class="awesome-group">
                        <label style="font-weight: 500; display: block; margin-bottom: 5px;">Country of Origin *</label>
                        <input type="text" name="country" class="form-control admin-input" placeholder="e.g. Italy, Mexico" required>
                    </div>

                    <!-- Image Upload -->
                    <div class="awesome-group" style="grid-column: 1 / -1;">
                        <label style="font-weight: 500; display: block; margin-bottom: 5px;">Recipe Image</label>
                        <input type="file" name="image" accept="image/*" class="form-control admin-input" style="color: inherit;">
                    </div>

                    <!-- Description -->
                    <div class="awesome-group" style="grid-column: 1 / -1;">
                        <label style="font-weight: 500; display: block; margin-bottom: 5px;">Short Description *</label>
                        <textarea name="description" rows="3" class="form-control admin-input" required></textarea>
                    </div>

                    <!-- Ingredients -->
                    <div class="awesome-group" style="grid-column: 1 / -1;">
                        <label style="font-weight: 500; display: block; margin-bottom: 5px;">Ingredients *</label>
                        <textarea name="ingredients" rows="5" class="form-control admin-input" placeholder="1 cup of flour...&#10;2 eggs..." required></textarea>
                    </div>

                    <!-- Instructions -->
                    <div class="awesome-group" style="grid-column: 1 / -1;">
                        <label style="font-weight: 500; display: block; margin-bottom: 5px;">Instructions *</label>
                        <textarea name="instructions" rows="6" class="form-control admin-input" placeholder="Step 1...&#10;Step 2..." required></textarea>
                    </div>

                    <!-- Submit Button -->
                    <div class="awesome-group" style="grid-column: 1 / -1; margin-top: 1rem;">
                        <button type="submit" class="btn-action" style="padding: 1rem 2rem; width: 100%; font-size: 1.1rem; border: none; border-radius: 4px; color: white; cursor: pointer; text-transform: uppercase;">
                            Save Recipe
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
