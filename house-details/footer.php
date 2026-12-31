<?php require_once __DIR__ . '/../includes/paths.php'; ?>
    <footer class="site-footer">
        <div class="container">
            <div class="row g-4 pb-4 border-bottom">
                <div class="col-12 col-md-4">
                    <h3 class="site-footer-heading">Support</h3>
                    <ul class="footer-link-list">
                        <li><a href="<?= site_url('pages/help-contact.php') ?>">Help &amp; Contact</a></li>
                        <li><a href="<?= site_url('pages/terms-of-use.html') ?>">Terms of Use</a></li>
                    </ul>
                </div>

                <div class="col-12 col-md-4">
                    <h3 class="site-footer-heading">For Owners</h3>
                    <ul class="footer-link-list">
                        <li><a href="<?= site_url('auth/owner-registration.php') ?>">Owner Registration</a></li>
                    </ul>
                </div>

                <div class="col-12 col-md-4">
                    <h3 class="site-footer-heading">For Tenants</h3>
                    <ul class="footer-link-list">
                        <li><a href="<?= site_url('index.php') ?>">Browse Houses</a></li>
                        <li><a href="<?= site_url('auth/tenant-registration.php') ?>">Tenant Registration</a></li>
                    </ul>
                </div>
            </div>

            <div class="pt-3 text-center text-sm-start">
                <p class="mb-0">&copy; 2026 Ethiopia House Rental</p>
            </div>
        </div>
    </footer>
