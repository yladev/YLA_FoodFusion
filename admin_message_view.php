<?php
// admin_message_view.php
require_once 'db_connect.php';
require_once 'admin_menu.php';

$id = $_GET['id'] ?? 0;
if (!$id) {
    header("Location: admin_messages.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM messages WHERE id = ?");
$stmt->execute([$id]);
$msg = $stmt->fetch();

if (!$msg) {
    header("Location: admin_messages.php");
    exit;
}
?>

    <main class="admin-content">
        <header class="admin-header">
            <h2>View Message</h2>
        </header>

        <section class="admin-form-container" style="max-width: 800px; margin: 20px auto; background: var(--card-bg); padding: 30px; border-radius: var(--border-radius); box-shadow: var(--shadow);">
            <div style="margin-bottom: 20px;">
                <strong>From:</strong> <?php echo htmlspecialchars($msg['name']); ?> 
                (<a href="mailto:<?php echo htmlspecialchars($msg['email']); ?>"><?php echo htmlspecialchars($msg['email']); ?></a>)
            </div>
            <div style="margin-bottom: 20px;">
                <strong>Date Received:</strong> <?php echo $msg['created_at']; ?>
            </div>
            <div style="margin-bottom: 20px;">
                <strong>Message:</strong>
                <div style="margin-top: 10px; padding: 15px; color: black; background: var(--bg-color); border-radius: 5px;">
                    <?php echo htmlspecialchars($msg['message']); ?>
                </div>
            </div>
            
            <div style="margin-top: 30px;">
                <a href="admin_messages.php" class="btn"><i class="fas fa-arrow-left"></i> Back to Messages</a>
            </div>
        </section>
    </main>
</body>
</html>
