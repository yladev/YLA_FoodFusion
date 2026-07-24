<footer>
    <div class="footer-container">
        <div class="footer-about">
            <h3>FoodFusion</h3>
            <p>Promoting home cooking and culinary creativity among food enthusiasts.</p>
        </div>
        <div class="footer-links">
            <h3>Quick Links</h3>
            <ul>
                <li><a href="privacy.php">Privacy Policy</a></li>
                <li><a href="cookie.php">Cookie Policy</a></li>
                <li><a href="contact.php">Contact Us</a></li>
            </ul>
        </div>
        <div class="footer-social">
            <h3>Follow Us</h3>
            <div class="social-icons">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-youtube"></i></a>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; <?php echo date("Y"); ?> FoodFusion. All rights reserved.</p>
    </div>
</footer>

<style>
    .cookie-consent {
        position: fixed;
        bottom: 30px;
        left: 30px;
        background: #1a1a1a;
        color: #fff;
        padding: 20px 25px;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        z-index: 10000;
        display: none;
        max-width: 400px;
        align-items: center;
        gap: 20px;
        border-left: 4px solid var(--primary-color);
        animation: slideUp 0.5s ease-out;
    }
    @keyframes slideUp {
        from { transform: translateY(100px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }
    .cookie-content p {
        margin: 0 0 10px 0;
        font-size: 0.9em;
        line-height: 1.5;
        color: #ccc;
    }
    .cookie-content a {
        color: var(--primary-color);
        text-decoration: none;
        font-weight: 600;
    }
    .cookie-content a:hover {
        text-decoration: underline;
    }
    .btn-accept-cookie {
        background: var(--primary-color);
        color: white;
        border: none;
        padding: 8px 20px;
        border-radius: 5px;
        cursor: pointer;
        font-weight: 600;
        transition: background 0.3s;
        width: 100%;
    }
    .btn-accept-cookie:hover {
        background: #e66d2d;
    }
    @media (max-width: 768px) {
        .cookie-consent {
            bottom: 0; left: 0; right: 0;
            max-width: 100%;
            border-radius: 20px 20px 0 0;
            border-left: none;
            border-top: 4px solid var(--primary-color);
        }
    }
</style>

<!-- Cookie Consent Banner -->
<div id="cookieConsent" class="cookie-consent">
    <div class="cookie-content">
        <p>We use cookies to ensure you get the best experience on our website. <a href="cookie.php">Learn more</a></p>
        <button id="acceptCookies" class="btn-accept-cookie">Got it!</button>
    </div>
</div>

<script>
    // Cookie Consent Logic
    document.addEventListener("DOMContentLoaded", function() {
        if (!localStorage.getItem("cookiesAccepted")) {
            document.getElementById("cookieConsent").style.display = "flex";
        }

        document.getElementById("acceptCookies").addEventListener("click", function() {
            localStorage.setItem("cookiesAccepted", "true");
            document.getElementById("cookieConsent").style.display = "none";
        });
    });
</script>

</body>
</html>
