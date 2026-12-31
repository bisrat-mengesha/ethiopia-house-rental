<?php require_once __DIR__ . '/paths.php'; ?>
    <header>
        <nav class="navbar navbar-expand-lg site-navbar py-3">
            <div class="container">
                <a class="site-brand" href="<?= site_url('index.php') ?>">Ethiopia House Rental</a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="mainNavbar">
<?php $page = $page ?? ''; ?>
<?php if ($page === 'index'): ?>
                    <ul class="nav category-tabs mx-lg-auto my-2 my-lg-0">
                        <li class="nav-item">
                            <button type="button" class="nav-link active" data-category="All" aria-pressed="true">All</button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link" data-category="Apartment" aria-pressed="false">Apartment</button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link" data-category="Room" aria-pressed="false">Room</button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link" data-category="House" aria-pressed="false">House</button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link" data-category="Villa" aria-pressed="false">Villa</button>
                        </li>
                    </ul>

                    <div class="d-flex align-items-center gap-2 mt-2 mt-lg-0">
<?php else: ?>
                    <div class="d-flex align-items-center gap-2 ms-auto mt-2 mt-lg-0">
                        <a class="nav-link" href="<?= site_url('index.php') ?>">Home</a>
<?php endif; ?>
                        <a class="nav-register-button" href="<?= site_url('auth/register.html') ?>">Register</a>
                        <div class="dropdown">
                            <button class="nav-menu-toggle dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Menu
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item<?= $page === 'signin' ? ' active' : '' ?>" href="<?= site_url('auth/signin.php') ?>">Log In</a></li>
                                <li><a class="dropdown-item<?= $page === 'help-contact' ? ' active' : '' ?>" href="<?= site_url('pages/help-contact.php#contact') ?>">Help &amp; Contact</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </nav>
    </header>
