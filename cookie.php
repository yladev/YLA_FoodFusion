<?php
// cookie.php
session_start();

// Handle setting the cookie if the user clicks accept from this page directly
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['accept_cookies'])) {
    setcookie('foodfusion_cookie_consent', 'accepted', time() + (86400 * 365), "/"); // 1 year
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit;
}
?>

    <style>
        .cookie-wrapper {
            position: relative;
            min-height: calc(100vh - 72px); /* adjust for navbar */
            background: linear-gradient(135deg, rgba(254,129,60,0.05) 0%, rgba(188,101,106,0.05) 100%);
            padding: 4rem 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        /* Decorative background elements */
        .cookie-wrapper::before,
        .cookie-wrapper::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            z-index: 0;
            opacity: 0.5;
            animation: float 10s infinite alternate ease-in-out;
        }

        .cookie-wrapper::before {
            width: 400px;
            height: 400px;
            background: rgba(254, 129, 60, 0.15); /* Primary */
            top: -100px;
            left: -100px;
        }

        .cookie-wrapper::after {
            width: 300px;
            height: 300px;
            background: rgba(114, 126, 110, 0.15); /* Accent */
            bottom: -50px;
            right: -50px;
            animation-delay: -5s;
        }

        @keyframes float {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(30px, 50px) scale(1.1); }
        }

        .cookie-page-container {
            position: relative;
            z-index: 1;
            max-width: 850px;
            width: 100%;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.08), inset 0 1px 0 rgba(255,255,255,0.6);
            border: 1px solid rgba(255, 255, 255, 0.5);
            padding: 4rem;
            animation: slideUpFade 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            opacity: 0;
            transform: translateY(30px);
        }

        @keyframes slideUpFade {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .cookie-header {
            text-align: center;
            margin-bottom: 3.5rem;
            position: relative;
        }
        
        .cookie-header .icon-wrapper {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            border-radius: 50%;
            font-size: 2rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 10px 20px rgba(254, 129, 60, 0.3);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(254, 129, 60, 0.4); }
            70% { box-shadow: 0 0 0 15px rgba(254, 129, 60, 0); }
            100% { box-shadow: 0 0 0 0 rgba(254, 129, 60, 0); }
        }

        .cookie-header h1 {
            font-size: 3rem;
            font-weight: 700;
            letter-spacing: -1px;
            margin-bottom: 1rem;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .cookie-header p {
            color: #64748b;
            font-size: 1.15rem;
            max-width: 500px;
            margin: 0 auto;
            line-height: 1.6;
        }

        .cookie-content {
            display: flex;
            flex-direction: column;
            gap: 2.5rem;
            width: 100%;
        }

        .cookie-section {
            background: #ffffff;
            padding: 2.5rem;
            border-radius: 16px;
            border: 1px solid rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
        }

        .cookie-section:hover {
            transform: translateY(-5px);
            background: #ffffff;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            border-color: rgba(254, 129, 60, 0.3);
        }

        .cookie-section h2 {
            color: #0f172a;
            font-size: 1.5rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            margin-bottom: 1.25rem;
        }

        .cookie-section h2 i {
            color: var(--primary-color);
            margin-right: 12px;
            font-size: 1.3rem;
            width: 24px;
            text-align: center;
        }

        .cookie-section p {
            font-size: 1.1rem;
            line-height: 1.7;
            color: #1e293b;
            margin-bottom: 1rem;
        }
        
        .cookie-section p:last-child {
            margin-bottom: 0;
        }

        .cookie-section ul {
            list-style: none;
            padding-left: 0;
            margin-top: 1rem;
        }

        .cookie-section li {
            position: relative;
            padding-left: 32px;
            margin-bottom: 1rem;
            font-size: 1.1rem;
            color: #1e293b;
            line-height: 1.6;
        }

        .cookie-section li::before {
            content: '\f058'; /* fa-check-circle */
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            position: absolute;
            left: 0;
            top: 2px;
            color: var(--accent-color);
        }

        .cookie-section li strong {
            color: #0f172a;
            font-weight: 700;
        }

        .accept-btn-container {
            margin-top: 1rem;
            text-align: center;
            padding: 3rem;
            background: linear-gradient(to right, rgba(254,129,60,0.03), rgba(188,101,106,0.03));
            border-radius: 20px;
            border: 1px dashed rgba(254, 129, 60, 0.3);
        }

        .accept-btn-container p {
            font-size: 1.15rem;
            color: #1e293b;
            margin-bottom: 1.5rem;
        }

        .btn-modern-accept {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 1rem 2.5rem;
            font-size: 1.15rem;
            font-weight: 600;
            color: white;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border: none;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 8px 15px rgba(254, 129, 60, 0.25);
            overflow: hidden;
            position: relative;
            z-index: 1;
        }

        .btn-modern-accept::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, var(--secondary-color), var(--primary-color));
            opacity: 0;
            z-index: -1;
            transition: opacity 0.4s ease;
        }
        
        .btn-modern-accept i {
            margin-left: 10px;
            font-size: 1rem;
            transition: transform 0.3s ease;
        }

        .btn-modern-accept:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 15px 25px rgba(254, 129, 60, 0.35);
        }

        .btn-modern-accept:hover::before {
            opacity: 1;
        }
        
        .btn-modern-accept:hover i {
            transform: translateX(4px);
        }

        .accepted-msg {
            display: inline-flex;
            align-items: center;
            padding: 1rem 2rem;
            background: rgba(114, 126, 110, 0.1);
            color: var(--accent-color);
            border-radius: 50px;
            font-weight: 600;
            font-size: 1.1rem;
        }
        
        .accepted-msg i {
            margin-right: 10px;
            font-size: 1.3rem;
        }

        @media (max-width: 768px) {
            .cookie-page-container {
                padding: 2.5rem 1.5rem;
                border-radius: 16px;
            }
            .cookie-header h1 {
                font-size: 2.2rem;
            }
            .cookie-section {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="cookie-wrapper">
    <div class="cookie-page-container">
        <div class="cookie-header">
            <div class="icon-wrapper">
                <i class="fa-solid fa-cookie-bite"></i>
            </div>
            <h1>Cookie Policy</h1>
            <p>Transparency is our priority. Learn how and why we use cookies to improve your FoodFusion experience.</p>
        </div>

        <div class="cookie-content">
            <div class="cookie-section">
                <h2><i class="fa-solid fa-circle-question"></i> 1. What Are Cookies?</h2>
                <p>Cookies are small text files that are securely stored on your computer or mobile device when you visit a website. They allow the website to recognize your device, ensuring a seamless and personalized experience each time you return.</p>
            </div>

            <div class="cookie-section">
                <h2><i class="fa-solid fa-gear"></i> 2. How We Use Cookies</h2>
                <p>FoodFusion employs cookies carefully and purposefully. Our main uses include:</p>
                <ul>
                    <li><strong>Essential Cookies:</strong> The vital ingredients for our website. These allow you to securely log in, navigate pages, and use core features smoothly.</li>
                    <li><strong>Session Cookies:</strong> These act as short-term memory, maintaining your active session and keeping you logged in as you explore different recipes.</li>
                    <li><strong>Preference Cookies:</strong> These remember your unique tastes, such as language choices or regional settings, to serve you better content.</li>
                </ul>
            </div>

            <div class="cookie-section">
                <h2><i class="fa-solid fa-shield-halved"></i> 3. Third-Party Cookies</h2>
                <p>Your privacy matters. We do <strong>not</strong> currently use invasive third-party tracking or advertising cookies. Our entire focus is on functional cookies strictly required to provide you with the best possible FoodFusion platform experience.</p>
            </div>

            <div class="cookie-section">
                <h2><i class="fa-solid fa-sliders"></i> 4. Managing Your Choices</h2>
                <p>You always have the right to decide whether to accept or reject cookies. You can set or amend your web browser controls to accept or refuse them at any time.</p>
                <p><em>Note: If you choose to reject cookies, you may still browse our website, though access to certain functionalities (like saving recipes or logging in) will be restricted.</em></p>
            </div>

            <?php if(!isset($_COOKIE['foodfusion_cookie_consent'])): ?>
                <div class="accept-btn-container">
                    <p><strong>By continuing to use our site, you agree to our mindful use of cookies.</strong></p>
                    <form method="POST" action="cookie.php">
                        <button type="submit" name="accept_cookies" class="btn-modern-accept">
                            I Accept Cookies <i class="fa-solid fa-arrow-right"></i>
                        </button>
                    </form>
                </div>
            <?php else: ?>
                <div class="accept-btn-container" style="background: none; border: none; padding: 2rem 0 0 0;">
                    <div class="accepted-msg">
                        <i class="fa-solid fa-check-circle"></i> You have accepted our cookie policy
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

