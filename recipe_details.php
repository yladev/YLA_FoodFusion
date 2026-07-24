<?php
// recipe_details.php
session_start();
require 'db_connect.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: recipes.php");
    exit;
}

$recipe_id = (int)$_GET['id'];

// Fetch recipe details
$query = "
    SELECT r.*, c.name as category_name, u.username as author_name, u.profile_pic as author_pic
    FROM recipes r
    LEFT JOIN categories c ON r.category_id = c.id
    LEFT JOIN users u ON r.user_id = u.id
    WHERE r.id = :recipe_id
";
$stmt = $pdo->prepare($query);
$stmt->execute([':recipe_id' => $recipe_id]);
$recipe = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$recipe) {
    echo "Recipe not found.";
    exit;
}

// Check if current user liked it
$isLiked = false;
if (isset($_SESSION['user_id'])) {
    $like_check = $pdo->prepare("SELECT id FROM recipe_likes WHERE user_id = :user_id AND recipe_id = :recipe_id");
    $like_check->execute([':user_id' => $_SESSION['user_id'], ':recipe_id' => $recipe_id]);
    $isLiked = $like_check->rowCount() > 0;
}

// Get like count
$like_count_stmt = $pdo->prepare("SELECT COUNT(*) FROM recipe_likes WHERE recipe_id = :recipe_id");
$like_count_stmt->execute([':recipe_id' => $recipe_id]);
$like_count = $like_count_stmt->fetchColumn();

// Fetch comments
$comments_query = "
    SELECT rc.*, u.username, u.profile_pic 
    FROM recipe_comments rc
    JOIN users u ON rc.user_id = u.id
    WHERE rc.recipe_id = :recipe_id
    ORDER BY rc.created_at DESC
";
$comments_stmt = $pdo->prepare($comments_query);
$comments_stmt->execute([':recipe_id' => $recipe_id]);
$comments = $comments_stmt->fetchAll(PDO::FETCH_ASSOC);

require 'navbar.php';
?>

<style>
    body {
        background: linear-gradient(rgba(14, 15, 11, 0.7), rgba(14, 15, 11, 0.7)), url('img/foodback.png') no-repeat center center fixed;
        background-size: cover;
    }
    .recipe-detail-wrapper {
        padding: 40px 0;
        min-height: 100vh;
    }
    .recipe-detail-container {
        max-width: 1000px;
        margin: 0 auto;
        padding: 40px;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 15px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        color: #fff;
    }
    .back-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #fff;
        text-decoration: none;
        margin-bottom: 20px;
        font-size: 1.1em;
        transition: color 0.3s;
        text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
    }
    .back-btn:hover {
        color: var(--primary-color);
    }
    .recipe-header {
        position: relative;
        margin-bottom: 30px;
    }
    .recipe-hero-image {
        width: 100%;
        height: 400px;
        object-fit: cover;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    }
    .recipe-title-box {
        margin-top: 20px;
        text-align: center;
    }
    .recipe-title-box h1 {
        font-size: 2.5em;
        color: #fff;
        margin-bottom: 10px;
        text-shadow: 1px 1px 3px rgba(0,0,0,0.5);
    }
    .recipe-meta-info {
        display: flex;
        justify-content: center;
        gap: 20px;
        color: #ddd;
        margin-bottom: 20px;
        font-size: 0.95em;
    }
    .recipe-meta-info i {
        color: var(--primary-color);
        margin-right: 5px;
    }
    .recipe-author-info {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 15px;
        margin-bottom: 20px;
        padding-bottom: 20px;
        border-bottom: 1px solid rgba(255,255,255,0.2);
    }
    .author-img {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid var(--primary-color);
    }
    .recipe-main-content {
        display: grid;
        grid-template-columns: 1fr 2fr;
        gap: 40px;
        margin-bottom: 40px;
    }
    @media (max-width: 768px) {
        .recipe-main-content {
            grid-template-columns: 1fr;
        }
    }
    .recipe-section {
        background: rgba(255, 255, 255, 0.05);
        padding: 25px;
        border-radius: 10px;
        border: 1px solid rgba(255,255,255,0.1);
    }
    .recipe-section h3 {
        color: var(--primary-color);
        margin-bottom: 15px;
        font-size: 1.4em;
        border-bottom: 2px solid var(--primary-color);
        padding-bottom: 10px;
        display: inline-block;
        text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
    }
    .ingredients-list, .instructions-list {
        list-style-position: inside;
        color: #eee;
        line-height: 1.8;
    }
    .ingredients-list li {
        margin-bottom: 10px;
        padding-left: 10px;
        border-left: 3px solid var(--primary-color);
        list-style-type: none;
    }
    .instructions-list {
        padding-left: 20px;
    }
    .instructions-list li {
        margin-bottom: 15px;
    }
    
    /* Like Button Details Page */
    .action-bar {
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 30px;
    }
    .like-btn-large {
        background: rgba(255,255,255,0.1);
        border: 1px solid rgba(255,255,255,0.3);
        padding: 10px 25px;
        border-radius: 30px;
        cursor: pointer;
        font-size: 1.2em;
        color: #eee;
        display: flex;
        align-items: center;
        gap: 10px;
        transition: all 0.3s;
        box-shadow: 0 3px 10px rgba(0,0,0,0.2);
        backdrop-filter: blur(5px);
    }
    .like-btn-large:hover {
        border-color: #e74c3c;
        color: #fff;
        background: rgba(231, 76, 60, 0.8);
    }
    .like-btn-large.liked {
        border-color: #e74c3c;
        color: #fff;
        background: rgba(231, 76, 60, 0.8);
    }
    
    /* Comments Section */
    .comments-section {
        margin-top: 50px;
        padding-top: 30px;
        border-top: 1px solid rgba(255,255,255,0.2);
    }
    .comments-header {
        font-size: 1.8em;
        margin-bottom: 20px;
        color: #fff;
        text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
    }
    .comment-form {
        margin-bottom: 40px;
    }
    .comment-form textarea {
        width: 100%;
        padding: 15px;
        background: rgba(255,255,255,0.1);
        border: 1px solid rgba(255,255,255,0.3);
        border-radius: 8px;
        resize: vertical;
        min-height: 100px;
        font-family: 'Inter', sans-serif;
        margin-bottom: 10px;
        color: #fff;
    }
    .comment-form textarea::placeholder {
        color: #ccc;
    }
    .comment-form textarea:focus {
        outline: none;
        border-color: var(--primary-color);
    }
    .comment-form button {
        background: var(--primary-color);
        color: white;
        border: none;
        padding: 10px 25px;
        border-radius: 5px;
        cursor: pointer;
        font-size: 1em;
        font-weight: 500;
        transition: background 0.3s;
    }
    .comment-form button:hover {
        background: #27ae60;
    }
    .comment-list {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }
    .comment-item {
        display: flex;
        gap: 15px;
        background: rgba(255, 255, 255, 0.08);
        padding: 20px;
        border-radius: 10px;
        border: 1px solid rgba(255,255,255,0.1);
    }
    .comment-user-img {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        object-fit: cover;
    }
    .comment-content {
        flex-grow: 1;
    }
    .comment-author {
        font-weight: 600;
        color: #fff;
        margin-bottom: 5px;
    }
    .comment-date {
        font-size: 0.8em;
        color: #bbb;
        margin-bottom: 10px;
    }
    .comment-text {
        color: #ddd;
        line-height: 1.5;
    }
</style>

<div class="recipe-detail-wrapper">
<div class="recipe-detail-container">
    <a href="javascript:history.back()" class="back-btn"><i class="fas fa-arrow-left"></i> Back</a>

    <div class="recipe-header">
        <?php if (!empty($recipe['image_path'])): ?>
            <img src="<?php echo htmlspecialchars($recipe['image_path']); ?>" alt="<?php echo htmlspecialchars($recipe['title']); ?>" class="recipe-hero-image">
        <?php else: ?>
            <img src="img/default-recipe-large.jpg" alt="Default Recipe Image" class="recipe-hero-image">
        <?php endif; ?>
        
        <div class="recipe-title-box">
            <h1><?php echo htmlspecialchars($recipe['title']); ?></h1>
            <div class="recipe-meta-info">
                <span><i class="fas fa-folder"></i> <?php echo htmlspecialchars($recipe['category_name'] ?? 'Uncategorized'); ?></span>
                <span><i class="fas fa-signal"></i> <?php echo htmlspecialchars($recipe['cooking_difficulty']); ?></span>
                <span><i class="fas fa-globe"></i> <?php echo htmlspecialchars($recipe['country']); ?></span>
                <?php if(!empty($recipe['dietary_preferences'])): ?>
                    <span><i class="fas fa-leaf"></i> <?php echo htmlspecialchars($recipe['dietary_preferences']); ?></span>
                <?php endif; ?>
            </div>
            <p style="color: #eee; max-width: 800px; margin: 0 auto; line-height: 1.6; font-size: 1.1em; text-shadow: 1px 1px 2px rgba(0,0,0,0.5);">
                <?php echo nl2br(htmlspecialchars($recipe['description'])); ?>
            </p>
        </div>
    </div>

    <div class="recipe-author-info">
        <?php if (!empty($recipe['author_pic'])): ?>
            <img src="uploads/profiles/<?php echo htmlspecialchars($recipe['author_pic']); ?>" alt="Author" class="author-img">
        <?php else: ?>
            <div class="author-img" style="background: var(--primary-color); display: flex; align-items: center; justify-content: center; color: white;">
                <i class="fas fa-user fa-lg"></i>
            </div>
        <?php endif; ?>
        <div>
            <div style="font-weight: 600; color: #fff; text-shadow: 1px 1px 2px rgba(0,0,0,0.5);">Recipe by <?php echo htmlspecialchars($recipe['author_name']); ?></div>
            <div style="font-size: 0.85em; color: #ccc;">Published on <?php echo date('M d, Y', strtotime($recipe['created_at'])); ?></div>
        </div>
    </div>
    
    <div class="action-bar">
        <button class="like-btn-large <?php echo $isLiked ? 'liked' : ''; ?>" id="likeBtnLarge" onclick="toggleDetailLike(<?php echo $recipe['id']; ?>)">
            <i class="<?php echo $isLiked ? 'fas' : 'far'; ?> fa-heart"></i>
            <span id="detailLikeCount"><?php echo $like_count; ?> Likes</span>
        </button>
    </div>

    <div class="recipe-main-content">
        <div class="recipe-section">
            <h3>Ingredients</h3>
            <ul class="ingredients-list">
                <?php 
                $ingredients = explode("\n", $recipe['ingredients']);
                foreach ($ingredients as $ingredient) {
                    if (trim($ingredient) !== '') {
                        echo "<li>" . htmlspecialchars(trim($ingredient)) . "</li>";
                    }
                }
                ?>
            </ul>
        </div>
        
        <div class="recipe-section">
            <h3>Instructions</h3>
            <ol class="instructions-list">
                <?php 
                // Assuming instructions might be separated by newlines or numbers
                $instructions = explode("\n", $recipe['instructions']);
                foreach ($instructions as $instruction) {
                    if (trim($instruction) !== '') {
                        echo "<li>" . htmlspecialchars(trim($instruction)) . "</li>";
                    }
                }
                ?>
            </ol>
        </div>
    </div>

    <!-- Comments Section -->
    <div class="comments-section" id="comments">
        <h2 class="comments-header">Comments (<span id="commentCount"><?php echo count($comments); ?></span>)</h2>
        
        <?php if (isset($_SESSION['user_id'])): ?>
            <form class="comment-form" action="add_comment.php" method="POST">
                <input type="hidden" name="recipe_id" value="<?php echo $recipe['id']; ?>">
                <textarea name="comment" placeholder="Leave a comment..." required></textarea>
                <button type="submit"><i class="fas fa-paper-plane"></i> Post Comment</button>
                <?php if (isset($_GET['error']) && $_GET['error'] == 'empty_comment'): ?>
                    <p style="color: red; margin-top: 10px;">Comment cannot be empty.</p>
                <?php endif; ?>
            </form>
        <?php else: ?>
            <div style="background: #f0f0f0; padding: 20px; border-radius: 8px; text-align: center; margin-bottom: 30px;">
                <p style="color: black;">Please <a href="login.php" style="color: var(--primary-color); font-weight: bold;">log in</a> to leave a comment.</p>
            </div>
        <?php endif; ?>

        <div class="comment-list">
            <?php if (empty($comments)): ?>
                <p style="color: #ccc; font-style: italic;">No comments yet. Be the first to share your thoughts!</p>
            <?php else: ?>
                <?php foreach ($comments as $comment): ?>
                    <div class="comment-item">
                        <?php if (!empty($comment['profile_pic'])): ?>
                            <img src="uploads/profiles/<?php echo htmlspecialchars($comment['profile_pic']); ?>" alt="User" class="comment-user-img">
                        <?php else: ?>
                            <div class="comment-user-img" style="background: rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; color: white;">
                                <i class="fas fa-user"></i>
                            </div>
                        <?php endif; ?>
                        
                        <div class="comment-content">
                            <div class="comment-author"><?php echo htmlspecialchars($comment['username']); ?></div>
                            <div class="comment-date"><?php echo date('M d, Y h:i A', strtotime($comment['created_at'])); ?></div>
                            <div class="comment-text">
                                <?php echo nl2br(htmlspecialchars($comment['comment'])); ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>
</div>

<script>
function toggleDetailLike(recipeId) {
    <?php if (!isset($_SESSION['user_id'])): ?>
        alert('Please login to like recipes.');
        window.location.href = 'login.php';
        return;
    <?php endif; ?>

    const btn = document.getElementById('likeBtnLarge');
    const icon = btn.querySelector('i');
    const countSpan = document.getElementById('detailLikeCount');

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
            // Parse current count, removing the " Likes" string part
            let countText = countSpan.textContent;
            let count = parseInt(countText.split(' ')[0]);

            if (data.action === 'liked') {
                btn.classList.add('liked');
                icon.classList.remove('far');
                icon.classList.add('fas');
                countSpan.textContent = (count + 1) + ' Likes';
            } else {
                btn.classList.remove('liked');
                icon.classList.remove('fas');
                icon.classList.add('far');
                countSpan.textContent = (count - 1) + ' Likes';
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
