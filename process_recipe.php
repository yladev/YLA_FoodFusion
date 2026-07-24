<?php
// process_recipe.php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $title = trim($_POST['title']);
    $category_id = (int)$_POST['category_id'];
    $description = trim($_POST['description']);
    $dietary_preferences = trim($_POST['dietary_preferences']);
    $cooking_difficulty = $_POST['cooking_difficulty'];
    $country = trim($_POST['country']);
    $ingredients = trim($_POST['ingredients']);
    $instructions = trim($_POST['instructions']);
    
    // Basic validation
    if (empty($title) || empty($category_id) || empty($description) || empty($country) || empty($ingredients) || empty($instructions)) {
        header("Location: cookbook.php?error=" . urlencode("Please fill in all required fields."));
        exit;
    }

    // Handle Image Upload
    $image_path = 'default-recipe.jpg';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $filename = $_FILES['image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $new_filename = uniqid('recipe_') . "." . $ext;
            $upload_dir = 'uploads/recipes/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $new_filename)) {
                
                $image_path = 'uploads/recipes/' . $new_filename;
            }
        } else {
            header("Location: cookbook.php?error=" . urlencode("Invalid image format."));
            exit;
        }
    } else {
        header("Location: cookbook.php?error=" . urlencode("An image is required for your recipe."));
        exit;
    }

    // Insert into database
    try {
        $stmt = $pdo->prepare("INSERT INTO recipes (user_id, category_id, title, description, dietary_preferences, cooking_difficulty, country, ingredients, instructions, image_path) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        $stmt->execute([$user_id, $category_id, $title, $description, $dietary_preferences, $cooking_difficulty, $country, $ingredients, $instructions, $image_path]);
        
        header("Location: cookbook.php?msg=created");
        exit;
    } catch(PDOException $e) {
        header("Location: cookbook.php?error=" . urlencode("Database error: " . $e->getMessage()));
        exit;
    }
} else {
    header("Location: cookbook.php");
    exit;
}
?>
