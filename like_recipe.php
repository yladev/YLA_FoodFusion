<?php
// like_recipe.php
session_start();
require 'db_connect.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'User not logged in.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['recipe_id'])) {
    $user_id = $_SESSION['user_id'];
    $recipe_id = (int)$_POST['recipe_id'];

    try {
        // Check if recipe exists
        $check_recipe = $pdo->prepare("SELECT id FROM recipes WHERE id = :recipe_id");
        $check_recipe->execute([':recipe_id' => $recipe_id]);
        if ($check_recipe->rowCount() === 0) {
            echo json_encode(['status' => 'error', 'message' => 'Recipe not found.']);
            exit;
        }

        // Check if like already exists
        $check_like = $pdo->prepare("SELECT id FROM recipe_likes WHERE user_id = :user_id AND recipe_id = :recipe_id");
        $check_like->execute([':user_id' => $user_id, ':recipe_id' => $recipe_id]);

        if ($check_like->rowCount() > 0) {
            // Unlike
            $delete_like = $pdo->prepare("DELETE FROM recipe_likes WHERE user_id = :user_id AND recipe_id = :recipe_id");
            $delete_like->execute([':user_id' => $user_id, ':recipe_id' => $recipe_id]);
            echo json_encode(['status' => 'success', 'action' => 'unliked']);
        } else {
            // Like
            $insert_like = $pdo->prepare("INSERT INTO recipe_likes (user_id, recipe_id) VALUES (:user_id, :recipe_id)");
            $insert_like->execute([':user_id' => $user_id, ':recipe_id' => $recipe_id]);
            echo json_encode(['status' => 'success', 'action' => 'liked']);
        }
    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request.']);
}
?>
