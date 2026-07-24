<?php
// about.php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - FoodFusion</title>
    <link rel="stylesheet" href="css/style.css?<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .about-hero {
            background: linear-gradient(rgba(14, 15, 11, 0.7), rgba(14, 15, 11, 0.7)), url('img/aboutus.png') no-repeat center center;
            background-size: cover;
            padding: 8rem 2rem;
            text-align: center;
            color: var(--bg-color);
        }
        
        .about-hero h1 {
            font-size: 3.5rem;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }
        
        .about-hero p {
            font-size: 1.25rem;
            max-width: 800px;
            margin: 0 auto;
            line-height: 1.6;
        }

        .about-section {
            padding: 4rem 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .about-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
        }

        .about-image {
            width: 100%;
            border-radius: 8px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            object-fit: cover;
        }

        .about-content h2 {
            font-size: 2.5rem;
            color: var(--primary-color);
            margin-bottom: 1.5rem;
        }

        .about-content p {
            font-size: 1.1rem;
            line-height: 1.8;
            margin-bottom: 1.5rem;
            color: #555;
        }

        .team-section {
            background-color: #f9f9f9;
            padding: 4rem 2rem;
        }

        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .team-card {
            background: var(--bg-color);
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            text-align: center;
            transition: transform 0.3s ease;
        }

        .team-card:hover {
            transform: translateY(-10px);
        }

        .team-image {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }

        .team-info {
            padding: 1.5rem;
        }

        .team-info h4 {
            color: var(--text-color);
            font-size: 1.25rem;
            margin-bottom: 0.5rem;
        }

        .team-info p {
            color: var(--accent-color);
            font-weight: 500;
        }

        @media (max-width: 768px) {
            .about-grid {
                grid-template-columns: 1fr;
                gap: 2rem;
            }
            .about-hero h1 {
                font-size: 2.5rem;
            }
        }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<!-- Hero Section -->
<section class="about-hero">
    <h1>Our Culinary Journey</h1>
    <p>At FoodFusion, we believe that cooking is more than just preparing a meal—it's an art form, a way to connect cultures, and a passion that brings people together around the table.</p>
</section>

<!-- Our Mission -->
<section class="about-section">
    <div class="about-grid">
        <div class="about-content">
            <h2>Our Mission</h2>
            <p>Founded by passionate food enthusiasts, FoodFusion was created to bridge the gap between amateur home cooks and professional culinary techniques. We provide a platform where creativity meets tradition.</p>
            <p>Whether you're looking to master the perfect Classic Italian Carbonara or explore exotic spices, our curated recipes and educational resources are designed to elevate your cooking experience.</p>
            <a href="recipes.php" class="btn-primary" style="display: inline-block; margin-top: 1rem;">Explore Recipes</a>
        </div>
        <div>
            <img src="img/aboutus1.png" alt="Cooking Mission" class="about-image">
        </div>
    </div>
</section>

<!-- What We Do -->
<section class="about-section" style="background-color: #fff;">
    <div class="about-grid">
        <div style="order: -1;">
            <img src="img/aboutus2.png" alt="Culinary Resources" class="about-image">
        </div>
        <div class="about-content">
            <h2>What We Do</h2>
            <p>We are a community-driven platform. We don't just share recipes; we host exclusive culinary events, workshops, and provide comprehensive educational resources.</p>
            <p>Our members can register for upcoming cooking classes, download culinary guides, and interact with professional chefs to master techniques that transform everyday ingredients into extraordinary dishes.</p>
            <a href="resources.php" class="btn-primary" style="display: inline-block; margin-top: 1rem;">View Resources</a>
        </div>
    </div>
</section>

<!-- Meet the Team -->
<section class="team-section">
    <div style="text-align: center; margin-bottom: 3rem;">
        <h2 style="font-size: 2.5rem; color: var(--primary-color);">Meet Our Chefs</h2>
        <p style="color: #666; max-width: 600px; margin: 0 auto;">The culinary minds behind FoodFusion's most popular recipes and workshops.</p>
    </div>
    
    <div class="team-grid">
        <div class="team-card">
            <img src="img/chef1.png" alt="Chef Gordon" class="team-image">
            <div class="team-info">
                <h4>Chef Gordon</h4>
                <p>Executive Culinary Director</p>
            </div>
        </div>
        
        <div class="team-card">
            <img src="img/chef2.png" alt="Chef Maria" class="team-image">
            <div class="team-info">
                <h4>Chef Maria</h4>
                <p>Pastry Specialist</p>
            </div>
        </div>
        
        <div class="team-card">
            <img src="img/chef3.png" alt="Chef James" class="team-image">
            <div class="team-info">
                <h4>Chef James</h4>
                <p>International Cuisine Expert</p>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
</body>
</html>
