<?php
// Extracts filename if not already done in the header
if (!isset($current_page)) {
    $current_page = basename($_SERVER['SCRIPT_NAME']);
}
?>
<footer class="pt-5 pb-3" id="custom-footer">
    <div class="container">
        <div class="row g-4">
            
            <!-- Branding Column -->
        <div class="col-lg-4 col-md-6">
            <!-- Logo -->
            <a class="text-decoration-none d-flex flex-column mb-4" href="../public/index.php" id="footer-logo">
                <span>PETERSON</span>
                <span class="ms-3">GAMEFARM</span>
            </a>
            
            <!-- Contact Section -->
            <div class="contact-section">
                <h5 class="mb-3 contact-title">Contact Us</h5>
                <ul class="list-unstyled d-flex flex-column gap-3 contact-list">
                    <li class="d-flex align-items-start gap-2">
                        <i class="bi bi-geo-alt-fill text-white mt-0.5"></i>
                        <span>Sitio Bulalacao Boot, 91, Tanauan City, 4232 Batangas</span>
                    </li>
                    <li class="d-flex align-items-center gap-2">
                        <i class="bi bi-telephone-fill text-white"></i>
                        <a href="tel:+639124957547">(+63) 912 495 7547</a>
                    </li>
                    <li class="d-flex align-items-center gap-2">
                        <i class="bi bi-envelope-fill text-white"></i>
                        <a href="mailto:zunigarichar@rocketmail.com" class="text-break">zunigarichar@rocketmail.com</a>
                    </li>
                </ul>
            </div>
        </div>

            <!-- Quick Links Column -->
            <div class="col-lg-4 col-md-6">
                <h5 class="text-uppercase mb-3 footer-heading">Quick Links</h5>
                <ul class="list-unstyled d-flex flex-column gap-2">
                    <li><a href="../public/about.php" class="footer-link <?php echo ($current_page == 'about.php') ? 'active' : ''; ?>">About</a></li>
                    <li><a href="../public/bloodlines.php" class="footer-link <?php echo ($current_page == 'bloodlines.php') ? 'active' : ''; ?>">Breeders</a></li>
                    <li><a href="../public/videos.php" class="footer-link <?php echo ($current_page == 'videos.php') ? 'active' : ''; ?>">Shipping Information</a></li>

                </ul>
            </div>

            <!-- Action Column -->
            <div class="col-lg-4 col-md-12 text-md-start text-lg-end">
                <h5 class="text-uppercase mb-3 footer-heading">Have Questions?</h5>
                <p class="footer-text small">Get in touch with us today for more details.</p>
                <a href="https://facebook.com/peterson.gf.2025" target="_blank" rel="noopener" class="btn" id="footer-inqr-btn">Inquire Now</a>
            </div>

        </div>

        <hr class="footer-divider my-4">
        
        <!-- Copyright Row -->
        <div class="row footer-text small">
            <div class="text-center">
                <p class="mb-0">&copy; <?php echo date('Y'); ?> Peterson Gamefarm. All rights reserved.</p>
            </div>
        </div>
    </div>
</footer>

<!-- Bootstrap Bundle with Popper -->
<script src="https://jsdelivr.net"></script>
</body>
</html>
