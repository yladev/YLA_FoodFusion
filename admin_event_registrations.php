<?php
// admin_event_registrations.php
require_once 'db_connect.php';
require_once 'admin_menu.php';

$event_id = $_GET['id'] ?? 0;

if (!$event_id) {
    echo "<script>alert('Invalid Event ID.'); window.location.href='admin_events.php';</script>";
    exit;
}

// Fetch event details
$stmt_event = $pdo->prepare("SELECT title FROM events WHERE id = ?");
$stmt_event->execute([$event_id]);
$event = $stmt_event->fetch();

if (!$event) {
    echo "<script>alert('Event not found.'); window.location.href='admin_events.php';</script>";
    exit;
}

// Fetch registered users
$sql = "SELECT u.id, u.first_name, u.last_name, u.email, er.registered_at 
        FROM event_registrations er
        JOIN users u ON er.user_id = u.id
        WHERE er.event_id = ?
        ORDER BY er.registered_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute([$event_id]);
$registrations = $stmt->fetchAll();
?>

    <main class="admin-content">
        <header class="admin-header">
            <h2>Registrations for <?php echo htmlspecialchars($event['title']); ?> Event</h2>
            <a href="admin_events.php" class="btn-action btn-small" style="text-decoration: none; display: inline-block; padding: 0.5rem 1rem; border-radius: 4px; color: white;"><i class="fas fa-arrow-left"></i> Back to Events</a>
        </header>

        <section class="admin-table-container">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>User ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Registered At</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($registrations) > 0): ?>
                        <?php foreach($registrations as $reg): ?>
                        <tr>
                            <td><?php echo $reg['id']; ?></td>
                            <td><?php echo htmlspecialchars($reg['first_name'] . ' ' . $reg['last_name']); ?></td>
                            <td><?php echo htmlspecialchars($reg['email']); ?></td>
                            <td><?php echo $reg['registered_at']; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" style="text-align: center;">No users registered for this event yet.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>
