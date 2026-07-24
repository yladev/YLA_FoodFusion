<?php
// admin_event_add.php
require_once 'db_connect.php';
require_once 'admin_menu.php';

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $event_date = $_POST['event_date'];
    $location = trim($_POST['location']);
    $created_by = $_SESSION['user_id'];
    $event_img = null;
    
    if (isset($_FILES['event_img']) && $_FILES['event_img']['error'] == UPLOAD_ERR_OK) {
        $upload_dir = 'uploads/events/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
        
        $file_name = time() . '_' . basename($_FILES['event_img']['name']);
        $target_file = $upload_dir . $file_name;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (in_array($imageFileType, $allowed_types)) {
            if (move_uploaded_file($_FILES['event_img']['tmp_name'], $target_file)) {
                $event_img = $target_file;
            } else {
                $error = "Failed to upload image.";
            }
        } else {
            $error = "Only JPG, JPEG, PNG, GIF, and WEBP files are allowed.";
        }
    }
    
    if (empty($error)) {
        if (empty($title) || empty($event_date) || empty($location)) {
            $error = "Title, date, and location are required.";
        } else {
            try {
                $stmt = $pdo->prepare("INSERT INTO events (title, description, event_date, location, created_by, event_img) VALUES (?, ?, ?, ?, ?, ?)");
                if($stmt->execute([$title, $description, $event_date, $location, $created_by, $event_img])) {
                    $success = "Event successfully created!";
                } else {
                    $error = "Failed to create event.";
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
            <h2>Create New Event</h2>
            <a href="admin_events.php" class="btn-small" style="background: #666; text-decoration: none; padding: 0.5rem 1rem; color: white;">&larr; Back to Events</a>
        </header>

        <section class="admin-table-container" style="max-width: 600px; margin: 0 auto;">
            <?php if($error): ?>
                <div class="alert alert-error" style="background: rgba(255,0,0,0.2); border: 1px solid red; padding: 10px; margin-bottom: 15px; color: white;"><?php echo $error; ?></div>
            <?php endif; ?>
            <?php if($success): ?>
                <div class="alert alert-success" style="background: rgba(0,255,0,0.2); border: 1px solid green; padding: 10px; margin-bottom: 15px; color: white;"><?php echo $success; ?></div>
            <?php endif; ?>

            <form method="POST" action="" enctype="multipart/form-data">
                <div class="form-group" style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--bg-color);">Event Title <span style="color: red;">*</span></label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="form-group" style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--bg-color);">Event Image</label>
                    <input type="file" name="event_img" class="form-control" style="color: var(--bg-color);">
                </div>
                <div class="form-group" style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--bg-color);">Event Date & Time <span style="color: red;">*</span></label>
                    <input type="datetime-local" name="event_date" class="form-control" required>
                </div>
                <div class="form-group" style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--bg-color);">Location <span style="color: red;">*</span></label>
                    <input type="text" name="location" class="form-control" required>
                </div>
                <div class="form-group" style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--bg-color);">Description</label>
                    <textarea name="description" class="form-control" rows="4"></textarea>
                </div>
                <button type="submit" class="btn-action" style="padding: 0.75rem 1.5rem; border: none; border-radius: 4px; color: white; font-size: 1rem; cursor: pointer; width: 100%;">Create Event</button>
            </form>
        </section>
    </main>
</body>
</html>
