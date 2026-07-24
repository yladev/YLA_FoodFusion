<?php
// add_comment.php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['recipe_id'], $_POST['comment'])) {
    $recipe_id = (int)$_POST['recipe_id'];
    $comment = trim($_POST['comment']);
    $user_id = $_SESSION['user_id'];

    if (!empty($comment)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO recipe_comments (recipe_id, user_id, comment) VALUES (:recipe_id, :user_id, :comment)");
            $stmt->execute([
                ':recipe_id' => $recipe_id,
                ':user_id' => $user_id,
                ':comment' => $comment
            ]);
            // Redirect back to recipe details page
            header("Location: recipe_details.php?id=" . $recipe_id . "#comments");
            exit;
        } catch (PDOException $e) {
            die("Error adding comment: " . $e->getMessage());
        }
    } else {
        // Empty comment
        header("Location: recipe_details.php?id=" . $recipe_id . "&error=empty_comment#comments");
        exit;
    }
} else {
    header("Location: recipes.php");
    exit;
}
?>
