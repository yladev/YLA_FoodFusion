<?php
// admin_users.php
require_once 'db_connect.php';
require_once 'admin_menu.php';

$success_msg = '';

// Handle Password Reset
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reset_user_id'])) {
    $reset_id = $_POST['reset_user_id'];
    $new_password = password_hash('User123!@#', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
    if ($stmt->execute([$new_password, $reset_id])) {
        $success_msg = "Password for User ID $reset_id has been reset";
    }
}

// Search & Filter functionality
$search = $_GET['search'] ?? '';
$filter_gender = $_GET['gender'] ?? '';
$filter_country = $_GET['country'] ?? '';

$sql = "SELECT * FROM users WHERE 1=1";
$params = [];

if ($search) {
    $sql .= " AND (username LIKE ? OR first_name LIKE ? OR last_name LIKE ? OR email LIKE ?)";
    $search_param = "%$search%";
    array_push($params, $search_param, $search_param, $search_param, $search_param);
}

if ($filter_gender) {
    $sql .= " AND gender = ?";
    $params[] = $filter_gender;
}

if ($filter_country) {
    $sql .= " AND country = ?";
    $params[] = $filter_country;
}

$sql .= " ORDER BY created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$users = $stmt->fetchAll();

// Get unique countries for the filter dropdown
$country_stmt = $pdo->query("SELECT DISTINCT country FROM users WHERE country IS NOT NULL AND country != '' ORDER BY country");
$countries = $country_stmt->fetchAll(PDO::FETCH_COLUMN);
?>

    <main class="admin-content">
        <header class="admin-header">
            <h2>Manage Users</h2>
        </header>

        <?php if($success_msg): ?>
            <div class="alert alert-success"><?php echo $success_msg; ?></div>
        <?php endif; ?>

        <!-- Search and Filter Form -->
        <section class="admin-table-container" style="margin-bottom: 2rem;">
            <form method="GET" action="admin_users.php" style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: center;">
                <div class="awesome-group" style="margin-bottom: 0; flex: 1; min-width: 200px;">
                    <input type="text" name="search" class="form-control" placeholder="Search by name, username or email..." value="<?php echo htmlspecialchars($search); ?>">
                </div>
                
                <div class="awesome-group" style="margin-bottom: 0;">
                    <select name="gender" class="form-control">
                        <option value="">All Genders</option>
                        <option value="Male" <?php echo ($filter_gender === 'Male') ? 'selected' : ''; ?>>Male</option>
                        <option value="Female" <?php echo ($filter_gender === 'Female') ? 'selected' : ''; ?>>Female</option>
                        <option value="Other" <?php echo ($filter_gender === 'Other') ? 'selected' : ''; ?>>Other</option>
                    </select>
                </div>
                
                <div class="awesome-group" style="margin-bottom: 0;">
                    <select name="country" class="form-control">
                        <option value="">All Countries</option>
                        <?php foreach($countries as $c): ?>
                            <option value="<?php echo htmlspecialchars($c); ?>" <?php echo ($filter_country === $c) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($c); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <button type="submit" class="btn-action" style="padding: 0.5rem 1rem; border: none; border-radius: 4px; color: white; cursor: pointer;">
                    <i class="fas fa-search"></i> Filter
                </button>
                <a href="admin_users.php" class="btn-small" style="background: #727E6E; text-decoration: none; padding: 0.5rem 1rem; display: inline-block;">Clear</a>
            </form>
        </section>

        <section class="admin-table-container">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Profile</th>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Gender</th>
                        <th>Country</th>
                        <th>Role</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($users) > 0): ?>
                        <?php foreach($users as $user): ?>
                        <tr>
                            <td>
                                <?php if($user['profile_pic']): ?>
                                    <img src="uploads/profiles/<?php echo htmlspecialchars($user['profile_pic']); ?>" alt="Profile" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                                <?php else: ?>
                                    <div style="width: 40px; height: 40px; border-radius: 50%; background: #ccc; display: flex; align-items: center; justify-content: center; color: white;">
                                        <i class="fas fa-user"></i>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td><?php echo $user['id']; ?></td>
                            <td><?php echo !empty(trim($user['first_name'] . ' ' . $user['last_name'])) ? htmlspecialchars(trim($user['first_name'] . ' ' . $user['last_name'])) : 'null'; ?></td>
                            <td><?php echo !empty($user['username']) ? htmlspecialchars($user['username']) : 'null'; ?></td>
                            <td><?php echo !empty($user['email']) ? htmlspecialchars($user['email']) : 'null'; ?></td>
                            <td><?php echo !empty($user['phone']) ? htmlspecialchars($user['phone']) : 'null'; ?></td>
                            <td><?php echo !empty($user['gender']) ? htmlspecialchars($user['gender']) : 'null'; ?></td>
                            <td><?php echo !empty($user['country']) ? htmlspecialchars($user['country']) : 'null'; ?></td>
                            <td><?php echo !empty($user['role']) ? htmlspecialchars($user['role']) : 'null'; ?></td>
                            <td style="display: flex; gap: 5px;">
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to reset the password for this user');">
                                    <input type="hidden" name="reset_user_id" value="<?php echo $user['id']; ?>">
                                    <button type="submit" class="btn-small btn-edit" style="background-color: #f0ad4e;"><i class="fa-solid fa-arrow-rotate-left"></i></button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="10" style="text-align: center;">No users found matching your criteria.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>
