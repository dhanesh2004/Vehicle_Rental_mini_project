    </main>
    <footer class="site-footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <h5 class="footer-brand"><i class="bi bi-car-front-fill me-2"></i><?= APP_NAME ?></h5>
                    <p class="footer-desc">Your trusted partner for vehicle rentals. Quality vehicles, affordable prices, and exceptional service.</p>
                    <div class="social-links">
                        <a href="#"><i class="bi bi-facebook"></i></a>
                        <a href="#"><i class="bi bi-twitter-x"></i></a>
                        <a href="#"><i class="bi bi-instagram"></i></a>
                        <a href="#"><i class="bi bi-linkedin"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4">
                    <h6>Quick Links</h6>
                    <ul class="footer-links">
                        <li><a href="<?= APP_URL ?>">Home</a></li>
                        <li><a href="<?= APP_URL ?>/vehicles.php">Vehicles</a></li>
                        <li><a href="<?= APP_URL ?>/about.php">About Us</a></li>
                        <li><a href="<?= APP_URL ?>/contact.php">Contact</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-4">
                    <h6>Categories</h6>
                    <ul class="footer-links">
                        <li><a href="<?= APP_URL ?>/vehicles.php?category=Bike">Bikes</a></li>
                        <li><a href="<?= APP_URL ?>/vehicles.php?category=Sedan">Sedans</a></li>
                        <li><a href="<?= APP_URL ?>/vehicles.php?category=SUV">SUVs</a></li>
                        <li><a href="<?= APP_URL ?>/vehicles.php?category=Luxury+Car">Luxury Cars</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 col-md-4">
                    <h6>Contact Info</h6>
                    <ul class="footer-contact">
                        <li><i class="bi bi-geo-alt"></i> 123 Rental Street, Mumbai, India</li>
                        <li><i class="bi bi-telephone"></i> +91 98765 43210</li>
                        <li><i class="bi bi-envelope"></i> support@driveease.com</li>
                        <li><i class="bi bi-clock"></i> Mon - Sat: 8:00 AM - 8:00 PM</li>
                    </ul>
                </div>
            </div>
            <hr class="footer-divider">
            <div class="text-center footer-bottom">
                <p>&copy; <?= date('Y') ?> <?= APP_NAME ?>. All rights reserved. | Academic Project - MCA/BCA</p>
            </div>
        </div>
    </footer>

    <script>const APP_URL = '<?= APP_URL ?>';</script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script src="<?= APP_URL ?>/assets/js/main.js"></script>
    <?php if (isset($extraScripts)): foreach ($extraScripts as $script): ?>
        <script src="<?= APP_URL ?>/assets/js/<?= $script ?>"></script>
    <?php endforeach; endif; ?>
</body>
</html>
