<?php
$reports = require __DIR__ . '/../includes/report-data.php';
$pendingComplaints = count(array_filter($reports['users'], function ($report) {
    return $report[6] !== 'Resolved';
})) + count(array_filter($reports['houses'], function ($report) {
    return $report[5] !== 'Resolved';
}));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Ethiopia House Rental</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.purged.min.css">
    <link rel="stylesheet" href="../assets/css/site.css">
    <link rel="stylesheet" href="../assets/css/components.css">
</head>
<body>
<?php require __DIR__ . '/header.php'; ?>

    <main class="py-4 py-md-5">
        <div class="container">
            <div class="mb-4">
                <h1 class="h3 fw-bold mb-1">Admin Dashboard</h1>
                <p class="muted-text mb-0">Welcome, Administrator — Monitor and manage the activities of the House Rental Management System.</p>
            </div>

            <section class="mb-5">
                <h2 class="h5 fw-bold mb-3">System Summary</h2>
                <div class="row g-3">
                    <div class="col-6 col-md-4 col-lg-2">
                        <div class="summary-card text-center">
                            <p class="muted-text small mb-1">Total Users</p>
                            <p class="h4 fw-bold mb-0">4</p>
                        </div>
                    </div>
                    <div class="col-6 col-md-4 col-lg-2">
                        <div class="summary-card text-center">
                            <p class="muted-text small mb-1">Total House Listings</p>
                            <p class="h4 fw-bold mb-0">6</p>
                        </div>
                    </div>
                    <div class="col-6 col-md-4 col-lg-2">
                        <div class="summary-card text-center">
                            <p class="muted-text small mb-1">Pending Listings</p>
                            <p class="h4 fw-bold mb-0">0</p>
                        </div>
                    </div>
                    <div class="col-6 col-md-4 col-lg-2">
                        <div class="summary-card text-center">
                            <p class="muted-text small mb-1">Suspended Users</p>
                            <p class="h4 fw-bold mb-0">1</p>
                        </div>
                    </div>
                    <div class="col-6 col-md-4 col-lg-2">
                        <div class="summary-card text-center">
                            <p class="muted-text small mb-1">Reported Houses</p>
                            <p class="h4 fw-bold mb-0">2</p>
                        </div>
                    </div>
                    <div class="col-6 col-md-4 col-lg-2">
                        <div class="summary-card text-center">
                            <p class="muted-text small mb-1">Pending Complaints</p>
                            <p class="h4 fw-bold mb-0"><?= htmlspecialchars((string) $pendingComplaints, ENT_QUOTES, 'UTF-8') ?></p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="mb-5">
                <h2 class="h5 fw-bold mb-3">Quick Links</h2>
                <div class="row g-3">
                    <div class="col-12 col-md-4">
                        <a class="summary-card d-block h-100 text-decoration-none" href="manage-users.php">
                            <h3 class="h6 fw-bold">User Management</h3>
                            <p class="muted-text mb-0">View and manage tenant and owner accounts.</p>
                        </a>
                    </div>
                    <div class="col-12 col-md-4">
                        <a class="summary-card d-block h-100 text-decoration-none" href="verify-listings.php">
                            <h3 class="h6 fw-bold">Listing Verification</h3>
                            <p class="muted-text mb-0">Review submitted houses and verify listing details.</p>
                        </a>
                    </div>
                    <div class="col-12 col-md-4">
                        <a class="summary-card d-block h-100 text-decoration-none" href="view-reports.php">
                            <h3 class="h6 fw-bold">System Reports</h3>
                            <p class="muted-text mb-0">Review users, listings, rental requests, and complaints.</p>
                        </a>
                    </div>
                </div>
            </section>

            <div class="row g-4">
                <div class="col-12 col-lg-4">
                    <div class="summary-card">
                        <h2 class="h5 fw-bold mb-3">Recent Activities</h2>
                        <ul class="mb-0 d-grid gap-2">
                            <li>A new user registered.</li>
                            <li>A new house listing was submitted.</li>
                            <li>A house listing was approved.</li>
                            <li>A user account was suspended.</li>
                            <li>A house was reported by a user.</li>
                        </ul>
                    </div>
                </div>

                <div class="col-12 col-lg-4">
                    <div class="summary-card">
                        <h2 class="h5 fw-bold mb-3">Admin Tasks</h2>
                        <ul class="mb-0 d-grid gap-2">
                            <li><a href="manage-users.php">Manage Tenant and House Owner Accounts</a></li>
                            <li><a href="verify-listings.php">Review and Verify House Listings</a></li>
                            <li><a href="view-reports.php">View System Reports</a></li>
                        </ul>
                    </div>
                </div>

                <div class="col-12 col-lg-4">
                    <div class="summary-card">
                        <h2 class="h5 fw-bold mb-3">Important Responsibilities</h2>
                        <ul class="mb-0 d-grid gap-2">
                            <li>Monitor registered users.</li>
                            <li>Review submitted house listings.</li>
                            <li>Identify suspicious or fake listings.</li>
                            <li>Review reported houses and complaints.</li>
                            <li>Monitor overall system activities.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </main>

<?php require __DIR__ . '/footer.php'; ?>

    <script src="../assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
