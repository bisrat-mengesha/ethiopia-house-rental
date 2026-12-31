<?php require_once __DIR__ . '/../includes/paths.php'; ?>
<?php $current = basename($_SERVER['SCRIPT_NAME']); ?>
    <header>
        <nav class="navbar navbar-expand-lg site-navbar py-3">
            <div class="container">
                <a class="site-brand" href="<?= site_url('index.php') ?>">Ethiopia House Rental</a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="mainNavbar">
                    <div class="d-flex align-items-center gap-2 ms-auto mt-2 mt-lg-0">
                        <a class="nav-link" href="<?= site_url('index.php') ?>">Home</a>
                        <a class="nav-register-button" href="<?= site_url('auth/register.html') ?>">Register</a>
                        <div class="dropdown">
                            <button class="nav-menu-toggle dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Menu
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="<?= site_url('auth/signin.php') ?>">Log In</a></li>
                                <li><a class="dropdown-item" href="<?= site_url('pages/help-contact.php#contact') ?>">Help &amp; Contact</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </nav>
    </header>
