<?php
// admin_events.php
require_once 'db_connect.php';
require_once 'admin_menu.php';

// Search & Filter functionality
$search = $_GET['search'] ?? '';
$filter_date = $_GET['date'] ?? '';

$sql = "SELECT id, title, event_date, location, event_img, created_at FROM events WHERE 1=1";
$params = [];

if ($search) {
    $sql .= " AND (title LIKE ? OR location LIKE ?)";
    $search_param = "%$search%";
    array_push($params, $search_param, $search_param);
}

if ($filter_date) {
    $sql .= " AND DATE(event_date) = ?";
    $params[] = $filter_date;
}

$sql .= " ORDER BY event_date ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$events = $stmt->fetchAll();
?>

    <main class="admin-content">
        <header class="admin-header">
            <h2>Manage Events</h2>
            <a href="admin_event_add.php" class="btn-action btn-small" style="text-decoration: none; display: inline-block; padding: 0.5rem 1rem; border-radius: 4px; color: white;">+ Create Event</a>
        </header>

        <section class="admin-table-container" style="margin-bottom: 2rem;">
            <form method="GET" action="admin_events.php" style="display: flex; gap: 1rem; align-items: center; flex-wrap: wrap;">
                <div class="awesome-group" style="margin-bottom: 0; flex: 1; min-width: 200px;">
                    <input type="text" name="search" class="form-control" placeholder="Search by title or location..." value="<?php echo htmlspecialchars($search); ?>">
                </div>
                <div class="awesome-group" style="margin-bottom: 0;">
                    <input type="date" name="date" class="form-control" value="<?php echo htmlspecialchars($filter_date); ?>">
                </div>
                <button type="submit" class="btn-action" style="padding: 0.5rem 1rem; border: none; border-radius: 4px; color: white; cursor: pointer;">
                    <i class="fas fa-search"></i> Filter
                </button>
                <a href="admin_events.php" class="btn-small" style="background: #727E6E; text-decoration: none; padding: 0.5rem 1rem; display: inline-block;">Clear</a>
            </form>
        </section>

        <section class="admin-table-container">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Event Name</th>
                        <th>Date</th>
                        <th>Location</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($events) > 0): ?>
                        <?php foreach($events as $event): ?>
                        <tr>
                            <td><?php echo $event['id']; ?></td>
                            <td>
                                <?php if(!empty($event['event_img'])): ?>
                                    <img src="<?php echo htmlspecialchars($event['event_img']); ?>" alt="Event Image" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                                <?php else: ?>
                                    <div style="width: 50px; height: 50px; border-radius: 4px; background: #eee; display: flex; align-items: center; justify-content: center; color: #999;"><i class="fas fa-calendar"></i></div>
                                <?php endif; ?>
                            </td>
                            <td><a href="admin_event_registrations.php?id=<?php echo $event['id']; ?>" style="text-decoration: underline;"><?php echo htmlspecialchars($event['title']); ?></a></td>
                            <td><?php echo htmlspecialchars($event['event_date']); ?></td>
                            <td><?php echo htmlspecialchars($event['location']); ?></td>
                            <td>
                                <a href="admin_event_edit.php?id=<?php echo $event['id']; ?>" class="btn-small btn-edit" style="display: inline-block; text-decoration: none;"><i class="fas fa-edit"></i></a>
                                <a href="admin_event_delete.php?id=<?php echo $event['id']; ?>" class="btn-small btn-delete" style="display: inline-block; text-decoration: none;" onclick="return confirm('Are you sure you want to delete this event?');"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" style="text-align: center;">No events found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>
