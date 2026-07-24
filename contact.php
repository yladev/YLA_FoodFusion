<?php
// contact.php
require_once 'db_connect.php';
session_start();

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);
    $user_id = $_SESSION['user_id'] ?? null;
    
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $error = "Please fill in all fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO messages (user_id, name, email, subject, message) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$user_id, $name, $email, $subject, $message]);
            $success = "Thank you for reaching out! Your message has been sent successfully.";
        } catch(PDOException $e) {
            $error = "Failed to send message. Please try again later.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - FoodFusion</title>
    <link rel="stylesheet" href="css/style.css?<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .contact-layout {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            max-width: 1000px;
            margin: 0 auto;
            align-items: center;
        }
        
        .contact-info {
            color: var(--bg-color);
            background: rgba(14, 15, 11, 0.6);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            padding: 2.5rem;
            border-radius: 8px;
            border: 1px solid rgba(255,255,255,0.2);
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        }
        
        .contact-info h3 {
            font-size: 2rem;
            margin-bottom: 1rem;
            color: var(--primary-color);
        }
        
        .contact-info p {
            margin-bottom: 1.5rem;
            font-size: 1.1rem;
            line-height: 1.6;
        }
        
        .contact-method {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
            font-size: 1.1rem;
        }
        
        .contact-method i {
            color: var(--primary-color);
            font-size: 1.5rem;
            width: 30px;
            text-align: center;
        }

        @media (max-width: 768px) {
            .contact-layout {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="register-page-bg">
    <div style="padding: 4rem 2rem; width: 100%;">
        <div class="contact-layout">
            
            <!-- Left Side: Contact Info -->
            <div class="contact-info">
                <h3>Get in Touch</h3>
                <p>Have a question about a recipe? Want to collaborate? Or maybe you just want to say hi? We'd love to hear from you. Drop us a message and our team will get back to you as soon as possible.</p>
                
                <div class="contact-method">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>123 Culinary Avenue, Foodie City, FC 90210</span>
                </div>
                <div class="contact-method">
                    <i class="fas fa-envelope"></i>
                    <span>hello@foodfusion.com</span>
                </div>
                <div class="contact-method">
                    <i class="fas fa-phone-alt"></i>
                    <span>+1 (555) 123-4567</span>
                </div>
                
                <div style="margin-top: 2rem;">
                    <h4>Follow Us</h4>
                    <div style="display: flex; gap: 1rem; margin-top: 0.5rem; font-size: 1.5rem;">
                        <a href="#" style="color: var(--primary-color);"><i class="fab fa-facebook"></i></a>
                        <a href="#" style="color: var(--primary-color);"><i class="fab fa-instagram"></i></a>
                        <a href="#" style="color: var(--primary-color);"><i class="fab fa-twitter"></i></a>
                        <a href="#" style="color: var(--primary-color);"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>

            <!-- Right Side: Contact Form -->
            <div class="glass-form" style="width: 100%; max-width: none; margin: 0;">
                <h2 style="color: var(--primary-color); margin-bottom: 1.5rem; text-align: center;">Send a Message</h2>
                
                <?php if(!empty($error)): ?>
                    <div class="alert alert-error" style="background: rgba(248, 215, 218, 0.9);"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <?php if(!empty($success)): ?>
                    <div class="alert alert-success" style="background: rgba(212, 237, 218, 0.9);"><?php echo $success; ?></div>
                <?php else: ?>
                
                <form action="contact.php" method="POST">
                    <div class="awesome-group">
                        <input type="text" name="name" class="awesome-input" placeholder="Your Name" value="<?php echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : ''; ?>" required>
                    </div>
                    
                    <div class="awesome-group">
                        <input type="email" name="email" class="awesome-input" placeholder="Your Email" required>
                    </div>
                    
                    <div class="awesome-group">
                        <input type="text" name="subject" class="awesome-input" placeholder="Subject" required>
                    </div>
                    
                    <div class="awesome-group">
                        <textarea name="message" class="awesome-input" placeholder="Your Message" rows="5" required style="resize: vertical;"></textarea>
                    </div>
                    
                    <button type="submit" class="btn-awesome">Send Message</button>
                </form>
                
                <?php endif; ?>
            </div>
            
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
</body>
</html>
