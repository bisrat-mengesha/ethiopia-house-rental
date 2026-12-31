<?php $current = basename($_SERVER['SCRIPT_NAME']); ?>
    <header>
        <nav class="navbar navbar-expand-lg site-navbar py-3">
            <div class="container">
                <a class="site-brand" href="../index.php">Ethiopia House Rental</a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#tenantNavbar" aria-controls="tenantNavbar" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="tenantNavbar">
                    <ul class="navbar-nav ms-auto gap-1 mt-2 mt-lg-0">
                        <li class="nav-item"><a class="nav-link" href="../index.php">Home</a></li>
                        <li class="nav-item"><a class="nav-link<?= $current === 'dashboard.php' ? ' active' : '' ?>" href="dashboard.php">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link<?= $current === 'requests.php' ? ' active' : '' ?>" href="requests.php">My Requests</a></li>
                        <li class="nav-item"><a class="nav-link" href="../signin.php">Sign Out</a></li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>
