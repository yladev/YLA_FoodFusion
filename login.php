<?php
// login.php
require_once 'db_connect.php';
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$error = '';

// reCAPTCHA Test Keys (Always Pass for testing)
// In production, replace with your actual keys
$recaptcha_site_key = '6LdRz1wtAAAAALXrvzAzBlbmncFShhvaAE-SmUJD';
$recaptcha_secret = '6LdRz1wtAAAAAMCPav9nzwZx68l9EncjXl_kwXsU';
    
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $identifier = trim($_POST['identifier']); // Can be email or username
    $password = $_POST['password'];
    $recaptcha_response = $_POST['g-recaptcha-response'];
    
    // Verify reCAPTCHA
    $verify_response = file_get_contents('https://www.google.com/recaptcha/api/siteverify?secret=' . $recaptcha_secret . '&response=' . $recaptcha_response);
    $response_data = json_decode($verify_response);
    
    if (!$response_data->success) {
        $error = "reCAPTCHA verification failed. Please try again.";
    } else {
        // Find user by email or username
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? OR username = ?");
        $stmt->execute([$identifier, $identifier]);
        $user = $stmt->fetch();
        
        if ($user) {
            $lockout_time = 3 * 60; // 3 minutes in seconds
            $current_time = time();
            
            // Check for lockout
            if ($user['failed_attempts'] >= 3) {
                $last_failed_time = strtotime($user['last_failed_attempt']);
                $time_passed = $current_time - $last_failed_time;
                
                if ($time_passed < $lockout_time) {
                    $remaining = ceil(($lockout_time - $time_passed) / 60);
                    $error = "Account is locked due to multiple failed login attempts. Please try again in $remaining minute(s).";
                } else {
                    // Lockout period expired, reset attempts
                    $reset_stmt = $pdo->prepare("UPDATE users SET failed_attempts = 0, last_failed_attempt = NULL WHERE id = ?");
                    $reset_stmt->execute([$user['id']]);
                    $user['failed_attempts'] = 0; // Update local variable
                }
            }
            
            if (empty($error)) {
                if (password_verify($password, $user['password'])) {
                    // Successful login
                    // Reset failed attempts
                    $reset_stmt = $pdo->prepare("UPDATE users SET failed_attempts = 0, last_failed_attempt = NULL WHERE id = ?");
                    $reset_stmt->execute([$user['id']]);
                    
                    // Set session variables
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['role'] = $user['role'];
                    $_SESSION['profile_pic'] = $user['profile_pic'] ?? null;
                    
                    if ($user['role'] === 'admin') {
                        header("Location: admin_dashboard.php");
                    } else {
                        header("Location: index.php");
                    }
                    exit;
                } else {
                    // Failed login
                    $new_attempts = $user['failed_attempts'] + 1;
                    $current_mysql_time = date('Y-m-d H:i:s');
                    
                    $update_stmt = $pdo->prepare("UPDATE users SET failed_attempts = ?, last_failed_attempt = ? WHERE id = ?");
                    $update_stmt->execute([$new_attempts, $current_mysql_time, $user['id']]);
                    
                    if ($new_attempts >= 3) {
                        $error = "Account is locked due to multiple failed login attempts. Please try again in 3 minutes.";
                    } else {
                        $error = "Invalid username/email or password.";
                    }
                }
            }
        } else {
            $error = "Invalid username/email or password.";
        }
    }
}
?>

<?php include 'navbar.php'; ?>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>

<div class="register-page-bg">
    <div class="awesome-form-wrapper" style="max-width: 500px;">
        <h2 class="awesome-form-header">Login to FoodFusion</h2>
        
        <div class="glass-form">
            <?php if(!empty($error)): ?>
                <div class="alert alert-error" style="background: rgba(248, 215, 218, 0.9); border: none;"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form action="login.php" method="POST">
                <div class="awesome-group">
                    <input type="text" name="identifier" id="identifier" class="awesome-input" placeholder="Username or Email *" required>
                </div>
                
                <div class="awesome-group">
                    <input type="password" name="password" id="password" class="awesome-input" placeholder="Password *" required>
                </div>
                
                <!-- reCAPTCHA widget -->
                <div class="awesome-group" style="display:flex; justify-content:center; margin-top:20px;">
                    <div class="g-recaptcha" data-sitekey="<?php echo $recaptcha_site_key; ?>"></div>
                </div>
                
                <button type="submit" class="btn-awesome" style="margin-top: 1rem; width: 100%;">Login</button>
            </form>
            
            <p style="text-align: center; margin-top: 2rem; color: var(--bg-color);">
                Don't have an account? <a href="register.php" style="color: var(--primary-color); font-weight: bold;">Sign Up</a>
            </p>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
