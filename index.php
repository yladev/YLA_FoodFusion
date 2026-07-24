<?php
// index.php
session_start();
require_once 'db_connect.php';

// Handle "Join Us" Popup Submission
$join_success = false;
$join_error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['join_us'])) {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    if (!empty($first_name) && !empty($last_name) && !empty($email) && !empty($password)) {
        $username = strtolower($first_name) . rand(1000, 9999);
        
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->rowCount() > 0) {
            $join_error = "Email already registered.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (first_name, last_name, username, email, password, gender, country) VALUES (?, ?, ?, ?, ?, 'Other', 'Unknown')");
            try {
                $stmt->execute([$first_name, $last_name, $username, $email, $hashed_password]);
                $join_success = true;
                
                // Automatically log them in
                $_SESSION['user_id'] = $pdo->lastInsertId();
                $_SESSION['username'] = $username;
                $_SESSION['role'] = 'user';
                
            } catch(PDOException $e) {
                $join_error = "Error joining: " . $e->getMessage();
            }
        }
    } else {
        $join_error = "Please fill all fields.";
    }
}

// Fetch featured recipes
$recipes_stmt = $pdo->query("
    SELECT r.*, c.name as category_name, u.username as author_name 
    FROM recipes r
    LEFT JOIN categories c ON r.category_id = c.id
    LEFT JOIN users u ON r.user_id = u.id
    ORDER BY r.created_at DESC LIMIT 3
");
$featured_recipes = $recipes_stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch upcoming events
$events_stmt = $pdo->query("SELECT * FROM events ORDER BY event_date ASC LIMIT 3");
$upcoming_events = $events_stmt->fetchAll(PDO::FETCH_ASSOC);

require 'navbar.php';
?>

<style>
    .home-hero {
        position: relative;
        min-height: 80vh;
        background: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.7)), url('img/aboutus2.png') center/cover no-repeat fixed;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        color: white;
        padding: 0 20px;
    }
    .hero-content {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        padding: 50px;
        border-radius: 20px;
        max-width: 800px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        animation: fadeIn 1s ease-out;
    }
    .hero-content h1 {
        font-size: 3.5em;
        margin-bottom: 20px;
        color: #fff;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    }
    .hero-content h1 span {
        color: var(--primary-color);
    }
    .hero-content p {
        font-size: 1.2em;
        line-height: 1.6;
        margin-bottom: 30px;
        color: #ddd;
    }
    .btn-hero {
        background: var(--primary-color);
        color: white;
        padding: 15px 35px;
        border: none;
        border-radius: 30px;
        font-size: 1.2em;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
        box-shadow: 0 4px 15px rgba(254, 129, 60, 0.4);
    }
    .btn-hero:hover {
        background: #e66d2d;
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(254, 129, 60, 0.6);
    }

    .section-container {
        max-width: 1200px;
        margin: 80px auto;
        padding: 0 20px;
    }
    .section-header {
        text-align: center;
        margin-bottom: 50px;
    }
    .section-header h2 {
        font-size: 2.5em;
        color: #333;
        margin-bottom: 15px;
    }
    .section-header p {
        color: #666;
        font-size: 1.1em;
    }
    .section-header .divider {
        height: 4px;
        width: 60px;
        background: var(--primary-color);
        margin: 0 auto;
        border-radius: 2px;
    }

    /* Standard Cards matching Recipes page */
    .recipes-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 30px;
    }
    .recipe-card {
        background: white;
        border-radius: 10px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        display: flex;
        flex-direction: column;
    }
    .recipe-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    }
    .recipe-image {
        width: 100%;
        height: 220px;
        object-fit: cover;
    }
    .recipe-content {
        padding: 25px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }
    .recipe-category {
        color: var(--primary-color);
        font-size: 0.9em;
        font-weight: 700;
        text-transform: uppercase;
        margin-bottom: 10px;
    }
    .recipe-title {
        font-size: 1.4em;
        margin-bottom: 10px;
        color: #333;
        text-decoration: none;
        font-weight: 700;
    }
    .recipe-title:hover {
        color: var(--primary-color);
    }
    .recipe-desc {
        color: #666;
        line-height: 1.5;
        margin-bottom: 20px;
        flex-grow: 1;
    }
    .recipe-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-top: 1px solid #eee;
        padding-top: 15px;
        color: #888;
        font-size: 0.9em;
    }
    
    /* Trending Badge */
    .trending-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        background: #e74c3c;
        color: white;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.8em;
        font-weight: bold;
        z-index: 10;
        box-shadow: 0 4px 10px rgba(231, 76, 60, 0.4);
    }

    /* 3D Coverflow Events Carousel */
    .carousel-container {
        position: relative;
        width: 100vw;
        max-width: 100vw;
        margin: 0 calc(-50vw + 50%); /* Forces full width out of parent container */
        padding: 40px 0;
        height: 550px;
        perspective: 1000px;
        display: flex;
        justify-content: center;
        align-items: center;
        overflow: hidden;
    }
    .carousel-track {
        position: relative;
        width: 100%;
        height: 100%;
        display: flex;
        justify-content: center;
        align-items: center;
        transform-style: preserve-3d;
    }
    .carousel-slide {
        position: absolute;
        width: 70vw;
        max-width: 1200px;
        transition: transform 0.5s cubic-bezier(0.25, 0.8, 0.25, 1), opacity 0.5s ease, z-index 0.5s ease;
        opacity: 0;
        z-index: 0;
        transform: translateX(0) scale(0.7);
        pointer-events: none;
    }
    .carousel-slide.active {
        opacity: 1;
        z-index: 3;
        transform: translateX(0) scale(1);
        pointer-events: auto;
    }
    .carousel-slide.prev {
        opacity: 0.8;
        z-index: 2;
        transform: translateX(-80%) scale(0.85);
        pointer-events: auto;
        cursor: pointer;
    }
    .carousel-slide.next {
        opacity: 0.8;
        z-index: 2;
        transform: translateX(80%) scale(0.85);
        pointer-events: auto;
        cursor: pointer;
    }
    .event-card {
        background: #fff;
        border-radius: 12px;
        padding: 30px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        border-bottom: 5px solid var(--secondary-color);
        text-align: center;
        height: 100%;
        display: flex;
        flex-direction: column;
    }
    .event-date {
        color: var(--secondary-color);
        font-weight: 700;
        margin-bottom: 15px;
        font-size: 1.1em;
    }
    .event-title {
        font-size: 1.8em;
        color: #333;
        margin-bottom: 15px;
    }
    .event-location {
        color: #777;
        margin-bottom: 20px;
        font-size: 1.1em;
    }
    .event-desc {
        color: #555;
        line-height: 1.6;
        font-size: 1.1em;
    }
    .carousel-btn {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background: white;
        border: none;
        width: 45px;
        height: 45px;
        border-radius: 50%;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        cursor: pointer;
        font-size: 1.2em;
        color: var(--primary-color);
        z-index: 20;
        transition: background 0.3s, color 0.3s;
    }
    .carousel-btn:hover {
        background: var(--primary-color);
        color: white;
    }
    .carousel-prev { left: 0; }
    .carousel-next { right: 0; }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    /* Join Us Modal Styling */
    .modal-overlay {
        position: fixed;
        top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(0,0,0,0.7);
        backdrop-filter: blur(5px);
        display: none;
        justify-content: center;
        align-items: center;
        z-index: 9999;
    }
    .modal-content {
        background: white;
        padding: 40px;
        border-radius: 15px;
        width: 90%;
        max-width: 450px;
        position: relative;
        box-shadow: 0 10px 40px rgba(0,0,0,0.3);
        animation: scaleIn 0.3s ease-out;
    }
    @keyframes scaleIn {
        from { transform: scale(0.9); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }
    .close-modal {
        position: absolute;
        top: 15px; right: 20px;
        font-size: 1.5em;
        cursor: pointer;
        color: #999;
        transition: color 0.3s;
    }
    .close-modal:hover { color: #333; }
    .modal-content h2 {
        text-align: center;
        color: var(--primary-color);
        margin-bottom: 10px;
        font-size: 2em;
    }
    .modal-content > p {
        text-align: center;
        color: #666;
        margin-bottom: 25px;
    }
    .form-group label {
        display: block; margin-bottom: 5px; font-weight: 500; color: #444;
    }
    .form-group input {
        width: 100%; padding: 12px; margin-bottom: 15px;
        border: 1px solid #ddd; border-radius: 8px;
        font-family: inherit; transition: border-color 0.3s;
    }
    .form-group input:focus {
        border-color: var(--primary-color);
        outline: none;
    }
    .btn-submit {
        background: var(--primary-color);
        color: white; border: none; padding: 12px; border-radius: 8px;
        width: 100%; font-size: 1.1em; font-weight: 600; cursor: pointer;
        transition: background 0.3s; margin-top: 10px;
    }
    .btn-submit:hover { background: #e66d2d; }

</style>

<div class="home-hero">
    <div class="hero-content">
        <h1>Welcome to <span>FoodFusion</span></h1>
        <p>A culinary platform dedicated to promoting home cooking and creativity. Discover new trends, share your favorites, and join a vibrant community of food enthusiasts!</p>
        <?php if (!isset($_SESSION['user_id'])): ?>
            <button id="openPopupBtn" class="btn-hero">Join Us Today</button>
        <?php else: ?>
            <a href="cookbook.php" class="btn-hero">Explore Cookbook</a>
        <?php endif; ?>
    </div>
</div>

<div class="section-container">
    <div class="section-header">
        <h2>Culinary Trends & Featured Recipes</h2>
        <div class="divider"></div>
        <p style="margin-top:15px;">A live feed of hand-picked culinary delights and trending dishes</p>
    </div>
    
    <div class="recipes-grid">
        <?php if (count($featured_recipes) > 0): ?>
            <?php $i = 0; foreach($featured_recipes as $recipe): ?>
            <div class="recipe-card" style="position: relative;">
                <?php if ($i === 0): ?>
                    <span class="trending-badge"><i class="fas fa-fire"></i> Trending</span>
                <?php endif; ?>
                <a href="recipe_details.php?id=<?php echo $recipe['id']; ?>">
                    <?php if (!empty($recipe['image_path'])): ?>
                        <!-- Check if path already contains uploads/ -->
                        <?php $img = strpos($recipe['image_path'], 'uploads/') !== false ? $recipe['image_path'] : 'uploads/recipes/' . $recipe['image_path']; ?>
                        <img src="<?php echo htmlspecialchars($img); ?>" alt="Recipe Image" class="recipe-image" onerror="this.src='img/burger1.png'">
                    <?php else: ?>
                        <img src="img/burger1.png" alt="Default Recipe Image" class="recipe-image">
                    <?php endif; ?>
                </a>
                <div class="recipe-content">
                    <div class="recipe-category"><?php echo htmlspecialchars($recipe['category_name'] ?? 'General'); ?></div>
                    <a href="recipe_details.php?id=<?php echo $recipe['id']; ?>" class="recipe-title">
                        <?php echo htmlspecialchars($recipe['title']); ?>
                    </a>
                    <p class="recipe-desc">
                        <?php echo htmlspecialchars(substr($recipe['description'], 0, 100)) . '...'; ?>
                    </p>
                    <div class="recipe-meta">
                        <span><i class="fas fa-signal"></i> <?php echo htmlspecialchars($recipe['cooking_difficulty']); ?></span>
                        <span><i class="fas fa-globe"></i> <?php echo htmlspecialchars($recipe['country']); ?></span>
                    </div>
                </div>
            </div>
            <?php $i++; endforeach; ?>
        <?php else: ?>
            <div class="recipe-card">
                <img src="img/burger1.png" alt="Food" class="recipe-image">
                <div class="recipe-content">
                    <div class="recipe-category">American</div>
                    <a href="#" class="recipe-title">Classic Beef Burger</a>
                    <p class="recipe-desc">Juicy, flavorful beef patty with fresh lettuce and tomatoes.</p>
                </div>
            </div>
            <div class="recipe-card">
                <img src="img/chicken1.png" alt="Food" class="recipe-image">
                <div class="recipe-content">
                    <div class="recipe-category">Dinner</div>
                    <a href="#" class="recipe-title">Roasted Chicken</a>
                    <p class="recipe-desc">Perfectly roasted chicken with a blend of aromatic spices.</p>
                </div>
            </div>
            <div class="recipe-card">
                <img src="img/friedVeg.png" alt="Food" class="recipe-image">
                <div class="recipe-content">
                    <div class="recipe-category">Healthy</div>
                    <a href="#" class="recipe-title">Stir-Fried Vegetables</a>
                    <p class="recipe-desc">A quick and healthy mix of fresh vegetables.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="section-container">
    <div class="section-header">
        <h2>Upcoming Events</h2>
        <div class="divider"></div>
        <p style="margin-top:15px;">Join our live workshops, masterclasses, and festivals</p>
    </div>
    
    <div class="carousel-container">
        <button class="carousel-btn carousel-prev" id="cPrev"><i class="fas fa-chevron-left"></i></button>
        <button class="carousel-btn carousel-next" id="cNext"><i class="fas fa-chevron-right"></i></button>
        
        <div class="carousel-track" id="cTrack">
            <?php if (count($upcoming_events) > 0): ?>
                <?php foreach($upcoming_events as $event): ?>
                <div class="carousel-slide">
                    <div class="event-card">
                        <img src="img/aboutus.png" alt="Event" style="width:100%; height:180px; object-fit:cover; border-radius: 8px 8px 0 0; margin-bottom: 20px;">
                        <div class="event-date">
                            <i class="far fa-calendar-alt"></i> <?php echo date('F j, Y, g:i a', strtotime($event['event_date'])); ?>
                        </div>
                        <h3 class="event-title"><?php echo htmlspecialchars($event['title']); ?></h3>
                        <div class="event-location">
                            <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($event['location']); ?>
                        </div>
                        <p class="event-desc"><?php echo htmlspecialchars($event['description']); ?></p>
                        <div style="margin-top: 20px;">
                            <a href="events.php" class="btn-hero" style="font-size: 1em; padding: 10px 25px;">Register Now</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="carousel-slide">
                    <div class="event-card">
                        <img src="img/foodback.png" alt="Event" style="width:100%; height:180px; object-fit:cover; border-radius: 8px 8px 0 0; margin-bottom: 20px;">
                        <div class="event-date"><i class="far fa-calendar-alt"></i> August 15, 2026, 2:00 PM</div>
                        <h3 class="event-title">Mastering French Pastries</h3>
                        <div class="event-location"><i class="fas fa-map-marker-alt"></i> Online Workshop</div>
                        <p class="event-desc">Join Chef Pierre to learn the secrets of perfect croissants and macarons.</p>
                        <div style="margin-top: 20px;"><a href="events.php" class="btn-hero" style="font-size: 1em; padding: 10px 25px;">Register Now</a></div>
                    </div>
                </div>
                <div class="carousel-slide">
                    <div class="event-card">
                        <img src="img/backimg.png" alt="Event" style="width:100%; height:180px; object-fit:cover; border-radius: 8px 8px 0 0; margin-bottom: 20px;">
                        <div class="event-date"><i class="far fa-calendar-alt"></i> September 5, 2026, 10:00 AM</div>
                        <h3 class="event-title">Vegan Cooking Masterclass</h3>
                        <div class="event-location"><i class="fas fa-map-marker-alt"></i> FoodFusion Kitchen, NY</div>
                        <p class="event-desc">Discover delicious and nutritious plant-based meals.</p>
                        <div style="margin-top: 20px;"><a href="events.php" class="btn-hero" style="font-size: 1em; padding: 10px 25px;">Register Now</a></div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="section-container" style="text-align: center; background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); color: white; padding: 60px 20px; border-radius: 20px; margin-bottom: 80px; box-shadow: 0 10px 30px rgba(254, 129, 60, 0.3);">
    <h2 style="font-size: 2.5em; margin-bottom: 20px; color: white;">Be Part of Our Culinary Journey</h2>
    <p style="font-size: 1.2em; margin-bottom: 30px; opacity: 0.9; max-width: 600px; margin-left: auto; margin-right: auto;">Sign up today to start sharing your own recipes, saving your favorites, and interacting with a global community of food lovers.</p>
    <?php if (!isset($_SESSION['user_id'])): ?>
        <button id="openPopupBtn2" class="btn-hero" style="background: white; color: var(--primary-color);">Join FoodFusion Free</button>
    <?php else: ?>
        <a href="cookbook.php" class="btn-hero" style="background: white; color: var(--primary-color);">Go to Cookbook</a>
    <?php endif; ?>
</div>

<!-- Join Us Popup -->
<div id="joinPopup" class="modal-overlay" style="<?php echo ($join_error || $join_success) ? 'display: flex;' : ''; ?>">
    <div class="modal-content">
        <span class="close-modal" id="closePopupBtn">&times;</span>
        <h2>Join FoodFusion</h2>
        <p>Become a member to share recipes and join events!</p>
        
        <?php if($join_success): ?>
            <div style="background: #e8f5e9; color: green; padding: 15px; border-radius: 8px; text-align: center; margin-bottom: 20px;">
                Welcome! You have successfully joined and logged in. <br><br>
                <button onclick="window.location.reload();" class="btn-submit">Continue</button>
            </div>
        <?php else: ?>
            <?php if($join_error): ?>
                <div style="background: #fce4e4; color: red; padding: 15px; border-radius: 8px; text-align: center; margin-bottom: 20px;">
                    <?php echo $join_error; ?>
                </div>
            <?php endif; ?>
            
            <form action="index.php" method="POST">
                <input type="hidden" name="join_us" value="1">
                <div class="form-group">
                    <label>First Name *</label>
                    <input type="text" name="first_name" required>
                </div>
                <div class="form-group">
                    <label>Last Name *</label>
                    <input type="text" name="last_name" required>
                </div>
                <div class="form-group">
                    <label>Email *</label>
                    <input type="email" name="email" required>
                </div>
                <div class="form-group">
                    <label>Password *</label>
                    <input type="password" name="password" required>
                </div>
                <button type="submit" class="btn-submit">Join Now</button>
            </form>
        <?php endif; ?>
    </div>
</div>

<script>
    const popup = document.getElementById('joinPopup');
    const openBtn = document.getElementById('openPopupBtn');
    const openBtn2 = document.getElementById('openPopupBtn2');
    const closeBtn = document.getElementById('closePopupBtn');
    
    // As per user request: Automatically open popup on page load for guests (every refresh)
    <?php if (!isset($_SESSION['user_id']) && !$join_success && !$join_error): ?>
        window.addEventListener('DOMContentLoaded', () => {
            popup.style.display = 'flex';
        });
    <?php endif; ?>
    
    if (openBtn) {
        openBtn.addEventListener('click', () => { popup.style.display = 'flex'; });
    }
    if (openBtn2) {
        openBtn2.addEventListener('click', () => { popup.style.display = 'flex'; });
    }
    if (closeBtn) {
        closeBtn.addEventListener('click', () => { popup.style.display = 'none'; });
    }
    window.addEventListener('click', (e) => {
        if (e.target === popup) { popup.style.display = 'none'; }
    });
    
    // 3D Carousel Logic
    const track = document.getElementById('cTrack');
    const slides = Array.from(track.children);
    const nextBtn = document.getElementById('cNext');
    const prevBtn = document.getElementById('cPrev');
    let currentIndex = 0;

    function updateCarousel() {
        if(slides.length === 0) return;
        
        slides.forEach((slide, index) => {
            slide.className = 'carousel-slide'; // reset classes
            
            if (index === currentIndex) {
                slide.classList.add('active');
            } else if (slides.length > 1 && index === (currentIndex - 1 + slides.length) % slides.length) {
                slide.classList.add('prev');
            } else if (slides.length > 1 && index === (currentIndex + 1) % slides.length) {
                slide.classList.add('next');
            }
        });
    }

    if(slides.length > 0) {
        updateCarousel(); // init
        
        nextBtn.addEventListener('click', () => {
            currentIndex = (currentIndex + 1) % slides.length;
            updateCarousel();
        });
        prevBtn.addEventListener('click', () => {
            currentIndex = (currentIndex - 1 + slides.length) % slides.length;
            updateCarousel();
        });
        
        // Allow clicking on prev/next slides to jump to them
        slides.forEach((slide, index) => {
            slide.addEventListener('click', (e) => {
                if (slide.classList.contains('prev') || slide.classList.contains('next')) {
                    currentIndex = index;
                    updateCarousel();
                }
            });
        });
        
        // Auto play
        setInterval(() => {
            currentIndex = (currentIndex + 1) % slides.length;
            updateCarousel();
        }, 5000);
    }
</script>

<?php include 'footer.php'; ?>
