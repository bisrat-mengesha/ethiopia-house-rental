<?php require_once __DIR__ . '/../includes/paths.php'; ?>
<?php $current = basename($_SERVER['SCRIPT_NAME']); ?>
    <header>
        <nav class="navbar navbar-expand-lg site-navbar py-3">
            <div class="container">
                <a class="site-brand" href="<?= site_url('index.php') ?>">Ethiopia House Rental</a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#ownerNavbar" aria-controls="ownerNavbar" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="ownerNavbar">
                    <ul class="navbar-nav ms-auto gap-1 mt-2 mt-lg-0">
                        <li class="nav-item"><a class="nav-link<?= $current === 'dashboard.php' ? ' active' : '' ?>" href="<?= site_url('owner/dashboard.php') ?>">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link<?= $current === 'manage-listings.php' ? ' active' : '' ?>" href="<?= site_url('owner/manage-listings.php') ?>">Manage Listings</a></li>
                        <li class="nav-item"><a class="nav-link<?= $current === 'rental-requests.php' ? ' active' : '' ?>" href="<?= site_url('owner/rental-requests.php') ?>">Rental Requests</a></li>
                        <li class="nav-item"><a class="nav-link<?= $current === 'my-tenants.php' ? ' active' : '' ?>" href="<?= site_url('owner/my-tenants.php') ?>">My Tenants</a></li>
                        <li class="nav-item dropdown">
                            <button class="nav-link dropdown-toggle<?= $current === 'report-user.php' ? ' active' : '' ?>" type="button" data-bs-toggle="dropdown" aria-expanded="false">More</button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item<?= $current === 'report-user.php' ? ' active' : '' ?>" href="<?= site_url('owner/report-user.php') ?>">Report User</a></li>
                                <li><a class="dropdown-item" href="<?= site_url('pages/help-contact.php#faq') ?>">FAQ</a></li>
                                <li><a class="dropdown-item" href="<?= site_url('pages/terms-of-use.html') ?>">Terms of Use</a></li>
                                <li><a class="dropdown-item" href="<?= site_url('pages/help-contact.php#contact') ?>">Help &amp; Contact</a></li>
                            </ul>
                        </li>
                        <li class="nav-item"><a class="nav-link" href="<?= site_url('auth/signin.php') ?>">Sign Out</a></li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>
