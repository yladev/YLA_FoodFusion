<?php
// register.php
require_once 'db_connect.php';

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $gender = $_POST['gender'];
    $country = trim($_POST['country']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Basic Validation
    if (empty($first_name) || empty($last_name) || empty($username) || empty($email) || empty($password)) {
        $error = "Please fill in all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } elseif (strlen($password) < 8) {
        $error = "Password must be at least 8 characters long.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        // Check if username or email already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        if ($stmt->rowCount() > 0) {
            $error = "Username or Email already exists.";
        } else {
            // Handle Profile Image Upload
            $profile_pic = 'default.png';
            if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] == 0) {
                $allowed = ['jpg', 'jpeg', 'png', 'gif'];
                $filename = $_FILES['profile_pic']['name'];
                $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                if (in_array($ext, $allowed)) {
                    $new_filename = uniqid() . "." . $ext;
                    $upload_dir = 'uploads/profiles/';
                    if (!is_dir($upload_dir)) {
                        mkdir($upload_dir, 0777, true);
                    }
                    if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $upload_dir . $new_filename)) {
                        $profile_pic = $new_filename;
                    }
                } else {
                    $error = "Invalid image format. Allowed: jpg, jpeg, png, gif.";
                }
            }
            
            if (empty($error)) {
                // Hash Password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                // Insert User
                $stmt = $pdo->prepare("INSERT INTO users (first_name, last_name, username, email, phone, gender, country, profile_pic, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                
                try {
                    $stmt->execute([$first_name, $last_name, $username, $email, $phone, $gender, $country, $profile_pic, $hashed_password]);
                    $success = "Registration successful! You can now <a href='login.php'>login</a>.";
                } catch(PDOException $e) {
                    $error = "Registration failed: " . $e->getMessage();
                }
            }
        }
    }
}
?>

<?php include 'navbar.php'; ?>


<div class="register-page-bg">
    <div class="awesome-form-wrapper">
        <h2 class="awesome-form-header">Awesome Register Form</h2>
        
        <div class="glass-form">
            <?php if(!empty($error)): ?>
                <div class="alert alert-error" style="background: rgba(248, 215, 218, 0.9);"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if(!empty($success)): ?>
                <div class="alert alert-success" style="background: rgba(212, 237, 218, 0.9);"><?php echo $success; ?></div>
            <?php else: ?>
            
            <form action="register.php" method="POST" enctype="multipart/form-data" id="registerForm">
                <div class="form-grid">
                    <div class="awesome-group">
                        <input type="text" name="first_name" id="first_name" class="awesome-input" placeholder="First Name" required>
                    </div>
                    
                    <div class="awesome-group">
                        <input type="text" name="last_name" id="last_name" class="awesome-input" placeholder="Last Name" required>
                    </div>
                    
                    <div class="awesome-group">
                        <input type="text" name="username" id="username" class="awesome-input" placeholder="Username" required>
                    </div>
                    
                    <div class="awesome-group">
                        <input type="email" name="email" id="email" class="awesome-input" placeholder="Email" required>
                    </div>
                    
                    <div class="awesome-group">
                        <input type="text" name="phone" id="phone" class="awesome-input" placeholder="Phone">
                    </div>
                    
                    <div class="awesome-group">
                        <select name="gender" id="gender" class="awesome-input" required>
                            <option value="" disabled selected hidden>Gender</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    
                    <div class="awesome-group">
                        <input type="text" name="country" id="country" class="awesome-input" placeholder="Country" required>
                    </div>
                    
                    <div class="awesome-group">
                        <input type="file" name="profile_pic" id="profile_pic" class="awesome-input awesome-file-input" accept="image/*" title="Profile Picture">
                    </div>
                    
                    <div class="awesome-group">
                        <input type="password" name="password" id="password" class="awesome-input" placeholder="Password (Min 8 chars)" required>
                    </div>
                    
                    <div class="awesome-group">
                        <input type="password" name="confirm_password" id="confirm_password" class="awesome-input" placeholder="Confirm Password" required>
                        <div id="passwordError" class="error-message" style="color: #ffb3b3;">Passwords do not match or are too short.</div>
                    </div>
                    
                    <div class="terms-group">
                        <input type="checkbox" id="terms" required>
                        <label for="terms">I Agree To The Terms & Conditions</label>
                    </div>
                    
                    <button type="submit" class="btn-awesome">Register</button>
                </div>
            </form>
            
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
// Client-side validation
document.getElementById('registerForm').addEventListener('submit', function(e) {
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirm_password').value;
    const errorDiv = document.getElementById('passwordError');
    
    if (password.length < 8 || password !== confirmPassword) {
        e.preventDefault(); // Prevent form submission
        errorDiv.style.display = 'block';
    } else {
        errorDiv.style.display = 'none';
    }
});
</script>

<?php include 'footer.php'; ?>
