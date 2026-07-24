<?php
// register_event.php
session_start();
require_once 'db_connect.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please log in to register.']);
    exit;
}

$user_id = $_SESSION['user_id'];
$event_id = $_POST['event_id'] ?? null;

if (!$event_id) {
    echo json_encode(['success' => false, 'message' => 'Invalid event.']);
    exit;
}

try {
    // Check if already registered
    $stmt = $pdo->prepare("SELECT id FROM event_registrations WHERE event_id = ? AND user_id = ?");
    $stmt->execute([$event_id, $user_id]);
    
    if ($stmt->rowCount() > 0) {
        echo json_encode(['success' => false, 'message' => 'You are already registered for this event.']);
        exit;
    }

    // Insert registration
    $insert = $pdo->prepare("INSERT INTO event_registrations (event_id, user_id) VALUES (?, ?)");
    $insert->execute([$event_id, $user_id]);

    echo json_encode(['success' => true, 'message' => 'Registration successful']);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
