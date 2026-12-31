<?php require_once __DIR__ . '/../includes/paths.php'; ?>
<?php $current = basename($_SERVER['SCRIPT_NAME']); ?>
    <header>
        <nav class="navbar navbar-expand-lg site-navbar py-3">
            <div class="container">
                <a class="site-brand" href="<?= site_url('index.php') ?>">Ethiopia House Rental</a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#tenantNavbar" aria-controls="tenantNavbar" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="tenantNavbar">
                    <ul class="navbar-nav ms-auto gap-1 mt-2 mt-lg-0">
                        <li class="nav-item"><a class="nav-link" href="<?= site_url('index.php') ?>">Home</a></li>
                        <li class="nav-item"><a class="nav-link<?= $current === 'dashboard.php' ? ' active' : '' ?>" href="<?= site_url('tenant/dashboard.php') ?>">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link<?= $current === 'requests.php' ? ' active' : '' ?>" href="<?= site_url('tenant/requests.php') ?>">My Requests</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= site_url('auth/signin.php') ?>">Sign Out</a></li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>
