<?php
/**
 * Shared page footer: site footer, JavaScript files and closing tags.
 * A page can set $pageScripts = ['home'] to load assets/js/home.js as well,
 * and $showSiteFooter = false to hide the footer (login/register pages).
 */
$pageScripts    = $pageScripts ?? [];
$showSiteFooter = $showSiteFooter ?? true;
?>
    <?php if ($showSiteFooter): ?>
    <footer class="site-footer" id="contact">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <a class="logo logo--on-dark" href="<?= e(url('index.php')) ?>" aria-label="Book Easy home">
                        <span class="logo__mark"><?= icon('logo') ?></span>
                        <span>Book<span class="logo__accent">Easy</span></span>
                    </a>
                    <p>Plan, customise and book your perfect journey across Nepal, all in one place.</p>
                    <!-- TODO: replace # with the real social media pages when they exist -->
                    <ul class="footer-social" aria-label="Social media">
                        <li><a href="#" aria-label="Facebook">f</a></li>
                        <li><a href="#" aria-label="LinkedIn">in</a></li>
                        <li><a href="#" aria-label="Instagram">ig</a></li>
                        <li><a href="#" aria-label="YouTube">yt</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h2 class="footer-title">Quick Links</h2>
                    <ul>
                        <li><a href="<?= e(url('index.php')) ?>">Home</a></li>
                        <li><a href="<?= e(url('pages/packages.php')) ?>">Tour Packages</a></li>
                        <li><a href="<?= e(url('index.php#destinations')) ?>">Destinations</a></li>
                        <li><a href="<?= e(url('index.php#why-us')) ?>">About Us</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h2 class="footer-title">Support</h2>
                    <!-- TODO: these pages are not part of the current plan yet -->
                    <ul>
                        <li><a href="#">Help Centre</a></li>
                        <li><a href="#">Cancellation Policy</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">Terms &amp; Conditions</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h2 class="footer-title">Contact Us</h2>
                    <ul class="footer-contact">
                        <li><?= icon('map-pin') ?><span>Thamel, Kathmandu, Nepal</span></li>
                        <li><?= icon('phone') ?><span>+977 1 4XX XXXX</span></li>
                        <li><?= icon('mail') ?><a href="mailto:hello@bookeasy.com.np">hello@bookeasy.com.np</a></li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; <?= date('Y') ?> Book Easy. All rights reserved.</p>
                <p>Secure payments &middot; Khalti &middot; eSewa &middot; Visa</p>
            </div>
        </div>
    </footer>
    <?php endif; ?>

    <!-- main.js runs on every page (mobile menu etc.). Page scripts load after it. -->
    <script src="<?= e(asset('js/main.js')) ?>"></script>
    <?php foreach ($pageScripts as $script): ?>
        <script src="<?= e(asset('js/' . $script . '.js')) ?>"></script>
    <?php endforeach; ?>
</body>
</html>
