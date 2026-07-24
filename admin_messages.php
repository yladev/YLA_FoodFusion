<?php
// admin_messages.php
require_once 'db_connect.php';
require_once 'admin_menu.php';

// Fetch messages
$stmt = $pdo->query("SELECT * FROM messages ORDER BY created_at DESC");
$messages = $stmt->fetchAll();
?>

    <main class="admin-content">
        <header class="admin-header">
            <h2>Contact Messages</h2>
        </header>

        <section class="admin-table-container">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Message</th>
                        <th>Date Received</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($messages as $msg): ?>
                    <tr>
                        <td><?php echo $msg['id']; ?></td>
                        <td><?php echo htmlspecialchars($msg['name']); ?></td>
                        <td><a href="mailto:<?php echo htmlspecialchars($msg['email']); ?>"><?php echo htmlspecialchars($msg['email']); ?></a></td>
                        <td><?php echo htmlspecialchars(substr($msg['message'], 0, 50)) . '...'; ?></td>
                        <td><?php echo $msg['created_at']; ?></td>
                        <td>
                            <a href="admin_message_view.php?id=<?php echo $msg['id']; ?>" class="btn-small btn-action"><i class="fas fa-eye"></i> View</a>
                            <a href="admin_message_delete.php?id=<?php echo $msg['id']; ?>" class="btn-small btn-delete" onclick="return confirm('Are you sure you want to delete this message?');"><i class="fas fa-trash"></i> Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>
