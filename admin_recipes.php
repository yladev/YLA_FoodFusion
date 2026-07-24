<?php
// admin_recipes.php
require_once 'db_connect.php';
require_once 'admin_menu.php';

// Search & Filter functionality
$search = $_GET['search'] ?? '';
$filter_difficulty = $_GET['difficulty'] ?? '';
$filter_dietary = $_GET['dietary'] ?? '';

$sql = "SELECT r.id, r.title, r.description, c.name AS category_name, r.cooking_difficulty, r.dietary_preferences, r.country, r.image_path, r.ingredients, r.instructions 
        FROM recipes r 
        LEFT JOIN categories c ON r.category_id = c.id 
        WHERE 1=1";
$params = [];

if ($search) {
    $sql .= " AND (r.title LIKE ? OR r.country LIKE ? OR c.name LIKE ?)";
    $search_param = "%$search%";
    array_push($params, $search_param, $search_param, $search_param);
}

if ($filter_difficulty) {
    $sql .= " AND r.cooking_difficulty = ?";
    $params[] = $filter_difficulty;
}

if ($filter_dietary) {
    $sql .= " AND r.dietary_preferences = ?";
    $params[] = $filter_dietary;
}

$sql .= " ORDER BY r.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$recipes = $stmt->fetchAll();

// Get unique dietary preferences for the filter dropdown
$diet_stmt = $pdo->query("SELECT DISTINCT dietary_preferences FROM recipes WHERE dietary_preferences IS NOT NULL AND dietary_preferences != '' ORDER BY dietary_preferences");
$dietary_options = $diet_stmt->fetchAll(PDO::FETCH_COLUMN);
?>

    <main class="admin-content">
        <header class="admin-header">
            <h2>Manage Recipes</h2>
            <a href="admin_recipe_add.php" class="btn-action btn-small" style="text-decoration: none; display: inline-block; padding: 0.5rem 1rem; border-radius: 4px; color: white;">+ Add New Recipe</a>
        </header>

        <!-- Search and Filter Form -->
        <section class="admin-table-container" style="margin-bottom: 2rem;">
            <form method="GET" action="admin_recipes.php" style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: center;">
                <div class="awesome-group" style="margin-bottom: 0; flex: 1; min-width: 200px;">
                    <input type="text" name="search" class="form-control" placeholder="Search by title, category, or country..." value="<?php echo htmlspecialchars($search); ?>">
                </div>
                
                <div class="awesome-group" style="margin-bottom: 0;">
                    <select name="difficulty" class="form-control">
                        <option value="">All Difficulties</option>
                        <option value="Easy" <?php echo ($filter_difficulty === 'Easy') ? 'selected' : ''; ?>>Easy</option>
                        <option value="Medium" <?php echo ($filter_difficulty === 'Medium') ? 'selected' : ''; ?>>Medium</option>
                        <option value="Hard" <?php echo ($filter_difficulty === 'Hard') ? 'selected' : ''; ?>>Hard</option>
                    </select>
                </div>
                
                <div class="awesome-group" style="margin-bottom: 0;">
                    <select name="dietary" class="form-control">
                        <option value="">All Dietary Preferences</option>
                        <?php foreach($dietary_options as $d): ?>
                            <option value="<?php echo htmlspecialchars($d); ?>" <?php echo ($filter_dietary === $d) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($d); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <button type="submit" class="btn-action" style="padding: 0.5rem 1rem; border: none; border-radius: 4px; color: white; cursor: pointer;">
                    <i class="fas fa-search"></i> Filter
                </button>
                <a href="admin_recipes.php" class="btn-small" style="background: #727E6E; text-decoration: none; padding: 0.5rem 1rem; display: inline-block;">Clear</a>
            </form>
        </section>

        <section class="admin-table-container">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Difficulty</th>
                        <th>Dietary</th>
                        <th>Country</th>
                        <th>Description</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($recipes) > 0): ?>
                        <?php foreach($recipes as $recipe): ?>
                        <tr>
                            <td>
                                <?php if($recipe['image_path']): ?>
                                    <img src="<?php echo htmlspecialchars($recipe['image_path']); ?>" alt="Recipe Image" style="width: 50px; height: 50px; border-radius: 4px; object-fit: cover;">
                                <?php else: ?>
                                    <div style="width: 50px; height: 50px; border-radius: 4px; background: #eee; display: flex; align-items: center; justify-content: center; color: #999;">
                                        <i class="fas fa-utensils"></i>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($recipe['title']); ?></td>
                            <td><?php echo htmlspecialchars($recipe['category_name'] ?? 'Uncategorized'); ?></td>
                            <td><?php echo htmlspecialchars($recipe['cooking_difficulty']); ?></td>
                            <td><?php echo htmlspecialchars($recipe['dietary_preferences']); ?></td>
                            <td><?php echo htmlspecialchars($recipe['country']); ?></td>
                            <td>
                                <?php 
                                    $desc = $recipe['description'];
                                    echo htmlspecialchars(strlen($desc) > 30 ? substr($desc, 0, 30) . '...' : $desc); 
                                ?>
                            </td>
                            <td>
                                <button type="button" class="btn-small" style="background: #17a2b8;" onclick='showRecipeModal(<?php echo htmlspecialchars(json_encode($recipe['title'])); ?>, <?php echo htmlspecialchars(json_encode($desc)); ?>, <?php echo htmlspecialchars(json_encode($recipe['ingredients'])); ?>, <?php echo htmlspecialchars(json_encode($recipe['instructions'])); ?>)'>
                                    <i class="fas fa-eye"></i>
                                </button>
                                <a href="admin_recipe_edit.php?id=<?php echo $recipe['id']; ?>" class="btn-small btn-edit" style="display: inline-block;"><i class="fas fa-edit"></i></a>
                                <a href="admin_recipe_delete.php?id=<?php echo $recipe['id']; ?>" class="btn-small btn-delete" style="display: inline-block;" onclick="return confirm('Are you sure you want to delete this recipe?');"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" style="text-align: center;">No recipes found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>
    </main>

    <!-- Recipe Details Modal -->
    <div id="recipeModal" class="modal-overlay" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
        <div class="modal-content" style="background: white; padding: 2rem; border-radius: 8px; max-width: 600px; width: 90%; position: relative; max-height: 90vh; overflow-y: auto;">
            <button onclick="closeRecipeModal()" style="position: absolute; top: 10px; right: 15px; background: none; border: none; font-size: 1.5rem; cursor: pointer; color: #333;">&times;</button>
            <h3 id="modalTitle" style="margin-top: 0; margin-bottom: 1rem; color: var(--text-color);">Recipe Title</h3>
            <div id="modalBody" style="color: #555; line-height: 1.6;"></div>
        </div>
    </div>

    <script>
    function showRecipeModal(title, description, ingredients, instructions) {
        document.getElementById('modalTitle').textContent = title;
        
        let content = `<strong>Description:</strong><p>${description}</p>`;
        content += `<strong>Ingredients:</strong><p style="white-space: pre-wrap;">${ingredients}</p>`;
        content += `<strong>Instructions:</strong><p style="white-space: pre-wrap;">${instructions}</p>`;
        
        document.getElementById('modalBody').innerHTML = content;
        document.getElementById('recipeModal').style.display = 'flex';
    }

    function closeRecipeModal() {
        document.getElementById('recipeModal').style.display = 'none';
    }

    // Close when clicking outside
    window.onclick = function(event) {
        var modal = document.getElementById('recipeModal');
        if (event.target == modal) {
            closeRecipeModal();
        }
    }
    </script>
</body>
</html>
