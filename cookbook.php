<?php
// cookbook.php
session_start();
require 'db_connect.php';

// Authentication Check
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Handle Search and Filter
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category_filter = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$difficulty_filter = isset($_GET['difficulty']) ? trim($_GET['difficulty']) : '';
$country_filter = isset($_GET['country']) ? trim($_GET['country']) : '';

// Fetch recipes with category and author (Only User role)
$query = "
    SELECT r.*, c.name as category_name, u.username as author_name 
    FROM recipes r
    LEFT JOIN categories c ON r.category_id = c.id
    LEFT JOIN users u ON r.user_id = u.id
    WHERE u.role = 'user'
";
$params = [];

if ($search !== '') {
    $query .= " AND (r.title LIKE :search OR r.description LIKE :search)";
    $params[':search'] = "%$search%";
}
if ($category_filter > 0) {
    $query .= " AND r.category_id = :category";
    $params[':category'] = $category_filter;
}
if ($difficulty_filter !== '') {
    $query .= " AND r.cooking_difficulty = :difficulty";
    $params[':difficulty'] = $difficulty_filter;
}
if ($country_filter !== '') {
    $query .= " AND r.country = :country";
    $params[':country'] = $country_filter;
}

$query .= " ORDER BY r.created_at DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$recipes = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch all categories for the filter dropdown
$cat_stmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
$all_categories = $cat_stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch distinct countries from user recipes
$country_stmt = $pdo->query("SELECT DISTINCT r.country FROM recipes r JOIN users u ON r.user_id = u.id WHERE r.country != '' AND u.role = 'user' ORDER BY r.country ASC");
$countries = $country_stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch user liked recipes
$user_likes = [];
$like_query = "SELECT recipe_id FROM recipe_likes WHERE user_id = :user_id";
$like_stmt = $pdo->prepare($like_query);
$like_stmt->execute([':user_id' => $_SESSION['user_id']]);
$user_likes = $like_stmt->fetchAll(PDO::FETCH_COLUMN);

// Function to check if user liked a recipe
function hasLiked($recipe_id, $user_likes) {
    return in_array($recipe_id, $user_likes);
}

// Fetch like counts for all recipes
$count_query = "SELECT recipe_id, COUNT(*) as like_count FROM recipe_likes GROUP BY recipe_id";
$count_stmt = $pdo->prepare($count_query);
$count_stmt->execute();
$like_counts_data = $count_stmt->fetchAll(PDO::FETCH_ASSOC);
$like_counts = [];
foreach ($like_counts_data as $row) {
    $like_counts[$row['recipe_id']] = $row['like_count'];
}

require 'navbar.php';
?>

<style>
    .recipes-header {
        text-align: center;
        padding: 60px 20px;
        background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('img/foodback.png') center/cover;
        color: white;
    }
    .recipes-header h1 {
        font-size: 3em;
        margin-bottom: 10px;
    }
    .recipes-container {
        max-width: 1200px;
        margin: 40px auto;
        padding: 0 20px;
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 30px;
    }
    .search-filter-container {
        max-width: 1200px;
        margin: -30px auto 30px;
        padding: 0 20px;
        display: flex;
        justify-content: center;
        position: relative;
        z-index: 10;
    }
    .search-form {
        display: flex;
        gap: 10px;
        width: 100%;
        max-width: 1100px;
        background: #fff;
        padding: 15px;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        flex-wrap: wrap;
    }
    .search-form input[type="text"], .search-form select {
        padding: 12px 15px;
        border: 1px solid #ddd;
        border-radius: 5px;
        outline: none;
        font-family: inherit;
        font-size: 1em;
    }
    .search-form input[type="text"] {
        flex: 3;
        min-width: 250px;
    }
    .search-form select {
        flex: 1;
        min-width: 150px;
        cursor: pointer;
    }
    .search-form button {
        background: var(--primary-color);
        color: white;
        border: none;
        padding: 12px 25px;
        border-radius: 5px;
        cursor: pointer;
        font-size: 1em;
        font-weight: 500;
        transition: background 0.3s;
    }
    .search-form button:hover {
        background: #27ae60;
    }
    @media (max-width: 768px) {
        .search-form {
            flex-direction: column;
        }
    }
    .recipe-card {
        background: white;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        overflow: hidden;
        transition: transform 0.3s ease;
        display: flex;
        flex-direction: column;
    }
    .recipe-card:hover {
        transform: translateY(-5px);
    }
    .recipe-image {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }
    .recipe-content {
        padding: 20px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }
    .recipe-category {
        color: var(--primary-color);
        font-size: 0.9em;
        font-weight: 600;
        margin-bottom: 5px;
        text-transform: uppercase;
    }
    .recipe-title {
        font-size: 1.25em;
        margin-bottom: 10px;
        color: #333;
        text-decoration: none;
    }
    .recipe-title:hover {
        color: var(--primary-color);
    }
    .recipe-meta {
        display: flex;
        gap: 15px;
        font-size: 0.85em;
        color: #666;
        margin-bottom: 15px;
    }
    .recipe-meta i {
        margin-right: 5px;
        color: var(--primary-color);
    }
    .recipe-desc {
        color: #555;
        font-size: 0.95em;
        line-height: 1.5;
        margin-bottom: 20px;
        flex-grow: 1;
    }
    .recipe-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-top: 1px solid #eee;
        padding-top: 15px;
        margin-top: auto;
    }
    .recipe-author {
        font-size: 0.9em;
        color: #777;
    }
    .like-btn {
        background: none;
        border: none;
        cursor: pointer;
        font-size: 1.2em;
        color: #ccc;
        transition: color 0.2s;
        display: flex;
        align-items: center;
        gap: 5px;
    }
    .like-btn.liked {
        color: #e74c3c;
    }
    .like-btn:hover {
        color: #e74c3c;
    }
    .like-count {
        font-size: 0.85em;
        color: #666;
    }
    
    /* Popup Modal Styles */
    .modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.6);
        display: none;
        justify-content: center;
        align-items: center;
        z-index: 10000;
    }
    .modal-content {
        background: white;
        padding: 30px;
        border-radius: 10px;
        width: 90%;
        max-width: 600px;
        max-height: 90vh;
        overflow-y: auto;
        position: relative;
    }
    .close-modal {
        position: absolute;
        top: 15px;
        right: 20px;
        font-size: 1.5em;
        cursor: pointer;
        color: #999;
    }
    .close-modal:hover {
        color: #333;
    }
    .modal-content h2 {
        margin-bottom: 20px;
        color: var(--primary-color);
    }
    .form-group {
        margin-bottom: 15px;
    }
    .form-group label {
        display: block;
        margin-bottom: 5px;
        font-weight: 500;
    }
    .form-group input[type="text"],
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 5px;
        font-family: inherit;
    }
    .form-group textarea {
        resize: vertical;
        min-height: 80px;
    }
    .btn-create {
        background: var(--primary-color);
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 5px;
        cursor: pointer;
        font-size: 1.1em;
        display: block;
        width: 100%;
        margin-top: 20px;
    }
    .btn-create:hover {
        background: #27ae60;
    }
</style>

<div class="recipes-header">
    <h1 style=" color: var(--primary-color);">Community Cookbook</h1>
    <p>Discover and share amazing recipes with the FoodFusion community.</p>
    <button onclick="document.getElementById('recipeModal').style.display='flex'" style="margin-top: 15px; background: var(--primary-color); color: white; border: none; padding: 10px 25px; border-radius: 30px; font-size: 1.1em; cursor: pointer; box-shadow: 0 4px 10px rgba(0,0,0,0.2);">
        <i class="fas fa-plus"></i> Share a Recipe
    </button>
</div>

<div class="search-filter-container">
    <form action="cookbook.php" method="GET" class="search-form">
        <input type="text" name="search" placeholder="Search recipes by title or description..." value="<?php echo htmlspecialchars($search); ?>">
        
        <select name="category">
            <option value="">All Categories</option>
            <?php foreach ($all_categories as $cat): ?>
                <option value="<?php echo $cat['id']; ?>" <?php echo $category_filter == $cat['id'] ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($cat['name']); ?>
                </option>
            <?php endforeach; ?>
        </select>
        
        <select name="difficulty">
            <option value="">All Difficulties</option>
            <option value="Easy" <?php echo $difficulty_filter === 'Easy' ? 'selected' : ''; ?>>Easy</option>
            <option value="Medium" <?php echo $difficulty_filter === 'Medium' ? 'selected' : ''; ?>>Medium</option>
            <option value="Hard" <?php echo $difficulty_filter === 'Hard' ? 'selected' : ''; ?>>Hard</option>
        </select>

        <select name="country">
            <option value="">All Countries</option>
            <?php foreach ($countries as $c): ?>
                <option value="<?php echo $c['country']; ?>" <?php echo $country_filter === $c['country'] ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($c['country']); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit" style="flex: 1; min-width: 120px;"><i class="fas fa-search"></i> Search</button>
    </form>
</div>

<div class="recipes-container">
    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'created'): ?>
        <p style="text-align:center; grid-column: 1 / -1; color: green; font-weight: bold; background: #e8f5e9; padding: 15px; border-radius: 5px;">Recipe shared successfully!</p>
    <?php endif; ?>
    <?php if (isset($_GET['error'])): ?>
        <p style="text-align:center; grid-column: 1 / -1; color: red; font-weight: bold; background: #fce4e4; padding: 15px; border-radius: 5px;"><?php echo htmlspecialchars($_GET['error']); ?></p>
    <?php endif; ?>

    <?php if (empty($recipes)): ?>
        <p style="text-align:center; grid-column: 1 / -1; font-size: 1.2em; color: #666;">No recipes found. Be the first to share one!</p>
    <?php else: ?>
        <?php foreach ($recipes as $recipe): ?>
            <?php 
                $isLiked = hasLiked($recipe['id'], $user_likes);
                $likes = isset($like_counts[$recipe['id']]) ? $like_counts[$recipe['id']] : 0;
            ?>
            <div class="recipe-card">
                <a href="recipe_details.php?id=<?php echo $recipe['id']; ?>">
                    <?php if (!empty($recipe['image_path'])): ?>
                        <img src="<?php echo htmlspecialchars($recipe['image_path']); ?>" alt="<?php echo htmlspecialchars($recipe['title']); ?>" class="recipe-image">
                    <?php else: ?>
                        <img src="img/default-recipe.jpg" alt="Default Recipe Image" class="recipe-image">
                    <?php endif; ?>
                </a>
                <div class="recipe-content">
                    <div class="recipe-category"><?php echo htmlspecialchars($recipe['category_name'] ?? 'Uncategorized'); ?></div>
                    <a href="recipe_details.php?id=<?php echo $recipe['id']; ?>" class="recipe-title">
                        <h3><?php echo htmlspecialchars($recipe['title']); ?></h3>
                    </a>
                    
                    <div class="recipe-meta">
                        <span><i class="fas fa-signal"></i> <?php echo htmlspecialchars($recipe['cooking_difficulty']); ?></span>
                        <span><i class="fas fa-globe"></i> <?php echo htmlspecialchars($recipe['country']); ?></span>
                    </div>
                    
                    <p class="recipe-desc">
                        <?php echo htmlspecialchars(substr($recipe['description'], 0, 100)) . (strlen($recipe['description']) > 100 ? '...' : ''); ?>
                    </p>
                    
                    <div class="recipe-footer">
                        <span class="recipe-author"><i class="fas fa-user-edit"></i> <?php echo htmlspecialchars($recipe['author_name']); ?></span>
                        
                        <div style="display: flex; gap: 10px; align-items: center;">
                            <button class="like-btn <?php echo $isLiked ? 'liked' : ''; ?>" data-id="<?php echo $recipe['id']; ?>" onclick="toggleLike(this, <?php echo $recipe['id']; ?>)">
                                <i class="<?php echo $isLiked ? 'fas' : 'far'; ?> fa-heart"></i>
                                <span class="like-count"><?php echo $likes; ?></span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Recipe Creation Modal -->
<div class="modal-overlay" id="recipeModal">
    <div class="modal-content">
        <span class="close-modal" onclick="document.getElementById('recipeModal').style.display='none'">&times;</span>
        <h2>Share a Recipe</h2>
        <form action="process_recipe.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Title *</label>
                <input type="text" name="title" required>
            </div>
            <div class="form-group">
                <label>Category *</label>
                <select name="category_id" required>
                    <option value="">Select Category</option>
                    <?php foreach ($all_categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Description *</label>
                <textarea name="description" required></textarea>
            </div>
            <div class="form-group">
                <label>Dietary Preferences</label>
                <input type="text" name="dietary_preferences" placeholder="e.g., Vegan, Gluten-Free">
            </div>
            <div class="form-group" style="display: flex; gap: 15px;">
                <div style="flex: 1;">
                    <label>Difficulty *</label>
                    <select name="cooking_difficulty" required>
                        <option value="Easy">Easy</option>
                        <option value="Medium">Medium</option>
                        <option value="Hard">Hard</option>
                    </select>
                </div>
                <div style="flex: 1;">
                    <label>Country *</label>
                    <input type="text" name="country" required placeholder="e.g., Italy">
                </div>
            </div>
            <div class="form-group">
                <label>Ingredients (one per line) *</label>
                <textarea name="ingredients" required></textarea>
            </div>
            <div class="form-group">
                <label>Instructions (one step per line) *</label>
                <textarea name="instructions" required></textarea>
            </div>
            <div class="form-group">
                <label>Recipe Image *</label>
                <input type="file" name="image" accept="image/*" required>
            </div>
            <button type="submit" class="btn-create">Submit Recipe</button>
        </form>
    </div>
</div>

<script>
function toggleLike(btn, recipeId) {
    fetch('like_recipe.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'recipe_id=' + recipeId
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            const icon = btn.querySelector('i');
            const countSpan = btn.querySelector('.like-count');
            let count = parseInt(countSpan.textContent);

            if (data.action === 'liked') {
                btn.classList.add('liked');
                icon.classList.remove('far');
                icon.classList.add('fas');
                countSpan.textContent = count + 1;
            } else {
                btn.classList.remove('liked');
                icon.classList.remove('fas');
                icon.classList.add('far');
                countSpan.textContent = count - 1;
            }
        } else {
            alert(data.message || 'An error occurred.');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while processing your request.');
    });
}
</script>

<?php require 'footer.php'; ?>
