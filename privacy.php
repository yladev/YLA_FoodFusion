<?php
// privacy.php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Privacy Policy - FoodFusion</title>
    <link rel="stylesheet" href="css/style.css?<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .policy-container {
            max-width: 800px;
            margin: 4rem auto;
            padding: 3rem;
            background: var(--bg-color);
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            border: 1px solid rgba(0,0,0,0.05);
        }

        .policy-header {
            text-align: center;
            margin-bottom: 3rem;
            padding-bottom: 1.5rem;
            border-bottom: 2px solid var(--primary-color);
        }

        .policy-header h1 {
            color: var(--primary-color);
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }

        .policy-header p {
            color: #666;
            font-size: 1rem;
        }

        .policy-content h2 {
            color: var(--text-color);
            font-size: 1.5rem;
            margin-top: 2rem;
            margin-bottom: 1rem;
        }

        .policy-content p, .policy-content ul {
            font-size: 1.05rem;
            line-height: 1.8;
            color: #444;
            margin-bottom: 1.25rem;
        }

        .policy-content ul {
            padding-left: 1.5rem;
        }

        .policy-content li {
            margin-bottom: 0.5rem;
        }

        @media (max-width: 768px) {
            .policy-container {
                margin: 2rem 1rem;
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="policy-container">
    <div class="policy-header">
        <h1>Privacy Policy</h1>
        <p>Last Updated: October 25, 2023</p>
    </div>

    <div class="policy-content">
        <h2>1. Information We Collect</h2>
        <p>At FoodFusion, we collect information to provide better services to all our users. The types of personal information we collect include:</p>
        <ul>
            <li><strong>Account Information:</strong> Name, username, email address, phone number, and gender when you register for an account.</li>
            <li><strong>Profile Content:</strong> Profile pictures, country, and dietary preferences.</li>
            <li><strong>Interaction Data:</strong> Comments, recipe likes, event registrations, and direct messages sent through our contact form.</li>
        </ul>

        <h2>2. How We Use Your Information</h2>
        <p>We use the information we collect for the following purposes:</p>
        <ul>
            <li>To provide, maintain, and improve our services (such as personalized recipe recommendations).</li>
            <li>To communicate with you, including responding to inquiries, sending event updates, and password resets.</li>
            <li>To ensure the security and integrity of our platform (e.g., monitoring failed login attempts to prevent unauthorized access).</li>
        </ul>

        <h2>3. Information Sharing and Disclosure</h2>
        <p>FoodFusion does not sell, trade, or rent your personal identification information to others. We may share generic aggregated demographic information not linked to any personal identification information regarding visitors and users with our business partners.</p>

        <h2>4. Data Security</h2>
        <p>We adopt appropriate data collection, storage, and processing practices and security measures to protect against unauthorized access, alteration, disclosure, or destruction of your personal information, username, password, transaction information, and data stored on our Site.</p>

        <h2>5. Your Rights</h2>
        <p>You have the right to access, update, or delete your personal information at any time through your Profile Dashboard. If you wish to completely remove your account and all associated data, please contact our support team.</p>

        <h2>6. Changes to This Privacy Policy</h2>
        <p>FoodFusion has the discretion to update this privacy policy at any time. When we do, we will revise the updated date at the top of this page. We encourage users to frequently check this page for any changes to stay informed about how we are helping to protect the personal information we collect.</p>

        <h2>7. Contacting Us</h2>
        <p>If you have any questions about this Privacy Policy, the practices of this site, or your dealings with this site, please contact us at:</p>
        <p><strong>Email:</strong> privacy@foodfusion.com<br>
        <strong>Address:</strong> 123 Culinary Avenue, Foodie City, FC 90210</p>
    </div>
</div>

<?php include 'footer.php'; ?>
</body>
</html>
