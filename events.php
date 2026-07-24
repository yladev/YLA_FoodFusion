<?php
// events.php
session_start();
require_once 'db_connect.php';

$user_id = $_SESSION['user_id'] ?? null;

// Fetch all events
$stmt = $pdo->query("SELECT * FROM events ORDER BY event_date ASC");
$events = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch user's registered events if logged in
$registered_events = [];
if ($user_id) {
    $reg_stmt = $pdo->prepare("SELECT event_id FROM event_registrations WHERE user_id = ?");
    $reg_stmt->execute([$user_id]);
    $registered_events = $reg_stmt->fetchAll(PDO::FETCH_COLUMN);
}

require 'navbar.php';
?>

<style>
    .events-hero {
        padding: 60px 20px;
        background: linear-gradient(135deg, rgba(254, 129, 60, 0.1), rgba(254, 129, 60, 0.05));
        text-align: center;
        border-bottom: 1px solid rgba(0,0,0,0.05);
    }
    .events-hero h1 {
        font-size: 2.8em;
        color: #333;
        margin-bottom: 15px;
    }
    .events-hero p {
        font-size: 1.1em;
        color: #666;
        max-width: 600px;
        margin: 0 auto;
    }
    .events-container {
        max-width: 1200px;
        margin: 50px auto;
        padding: 0 20px;
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 30px;
    }
    .event-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        overflow: hidden;
        border: 1px solid rgba(0,0,0,0.05);
        transition: transform 0.3s, box-shadow 0.3s;
        display: flex;
        flex-direction: column;
    }
    .event-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    .event-header {
        background: var(--secondary-color);
        padding: 20px;
        color: white;
        text-align: center;
    }
    .event-month {
        font-size: 1.2em;
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: 2px;
    }
    .event-day {
        font-size: 3em;
        font-weight: 700;
        line-height: 1;
        margin: 10px 0;
    }
    .event-body {
        padding: 30px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }
    .event-title {
        font-size: 1.5em;
        color: #333;
        margin-bottom: 15px;
        font-weight: 700;
    }
    .event-meta {
        color: #777;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.95em;
    }
    .event-desc {
        color: #555;
        line-height: 1.6;
        margin-bottom: 25px;
        flex-grow: 1;
    }
    .btn-register {
        background: var(--primary-color);
        color: white;
        border: none;
        padding: 12px;
        border-radius: 8px;
        width: 100%;
        font-size: 1.1em;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.3s;
        text-align: center;
        text-decoration: none;
        display: inline-block;
    }
    .btn-register:hover {
        background: #e66d2d;
    }
    .btn-registered {
        background: #2ecc71;
        color: white;
        cursor: default;
    }
    .btn-registered:hover {
        background: #2ecc71;
    }
    .btn-login {
        background: #555;
    }
    .btn-login:hover {
        background: #333;
    }
    
    /* Notification Toast */
    #toast {
        position: fixed;
        bottom: -100px;
        left: 50%;
        transform: translateX(-50%);
        background: #333;
        color: white;
        padding: 15px 30px;
        border-radius: 30px;
        font-weight: 600;
        transition: bottom 0.4s ease;
        z-index: 9999;
        box-shadow: 0 5px 20px rgba(0,0,0,0.2);
    }
    #toast.show {
        bottom: 30px;
    }
</style>

<div class="events-hero">
    <h1>Upcoming Culinary Events</h1>
    <p>Join our exclusive workshops, masterclasses, and festivals. Learn from the best chefs and connect with fellow food enthusiasts!</p>
</div>

    <style>
    /* ... existing styles ... */
    .event-image {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }
    </style>

<div class="events-container">
    <?php if(count($events) > 0): ?>
        <?php 
        $placeholders = ['img/aboutus.png', 'img/foodback.png', 'img/backimg.png', 'img/burger1.png', 'img/chicken1.png'];
        $i = 0;
        foreach($events as $event): 
            $timestamp = strtotime($event['event_date']);
            $is_registered = in_array($event['id'], $registered_events);
            $img_src = $placeholders[$i % count($placeholders)];
        ?>
            <div class="event-card">
                <img src="<?php echo htmlspecialchars($img_src); ?>" alt="Event Image" class="event-image">
                <div class="event-header">
                    <div class="event-month"><?php echo date('M', $timestamp); ?></div>
                    <div class="event-day"><?php echo date('d', $timestamp); ?></div>
                    <div><?php echo date('Y - g:i A', $timestamp); ?></div>
                </div>
                <div class="event-body">
                    <h3 class="event-title"><?php echo htmlspecialchars($event['title']); ?></h3>
                    <div class="event-meta">
                        <i class="fas fa-map-marker-alt" style="color: var(--secondary-color);"></i> <?php echo htmlspecialchars($event['location']); ?>
                    </div>
                    <p class="event-desc"><?php echo nl2br(htmlspecialchars($event['description'])); ?></p>
                    
                    <?php if ($user_id): ?>
                        <?php if ($is_registered): ?>
                            <button class="btn-register btn-registered"><i class="fas fa-check-circle"></i> Registered</button>
                        <?php else: ?>
                            <button class="btn-register register-btn" data-id="<?php echo $event['id']; ?>">Register Now</button>
                        <?php endif; ?>
                    <?php else: ?>
                        <a href="login.php" class="btn-register btn-login">Log In to Register</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php $i++; endforeach; ?>
    <?php else: ?>
        <p style="text-align: center; width: 100%; color: #888; font-size: 1.2em; grid-column: 1 / -1; margin-top: 50px;">
            No upcoming events at the moment. Please check back later!
        </p>
    <?php endif; ?>
</div>

<div id="toast"></div>

<script>
    document.querySelectorAll('.register-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const eventId = this.getAttribute('data-id');
            const button = this;
            
            // Show loading state
            button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
            button.style.opacity = '0.7';
            button.style.pointerEvents = 'none';

            fetch('register_event.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'event_id=' + eventId
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    showToast('Successfully registered for the event! ✅');
                    button.classList.remove('register-btn');
                    button.classList.add('btn-registered');
                    button.innerHTML = '<i class="fas fa-check-circle"></i> Registered';
                    button.style.opacity = '1';
                } else {
                    showToast(data.message || 'Error occurred. Please try again.');
                    button.innerHTML = 'Register Now';
                    button.style.opacity = '1';
                    button.style.pointerEvents = 'auto';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('An error occurred. Please try again.');
                button.innerHTML = 'Register Now';
                button.style.opacity = '1';
                button.style.pointerEvents = 'auto';
            });
        });
    });
    
    function showToast(message) {
        const toast = document.getElementById('toast');
        toast.textContent = message;
        toast.classList.add('show');
        setTimeout(() => {
            toast.classList.remove('show');
        }, 3000);
    }
</script>

<?php include 'footer.php'; ?>
