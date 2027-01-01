<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create an Account - Ethiopia House Rental</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.purged.min.css">
    <link rel="stylesheet" href="../assets/css/site.css">
    <link rel="stylesheet" href="../assets/css/components.css">
</head>
<body>
<?php $page = 'register'; require __DIR__ . '/../includes/header.php'; ?>

    <main class="py-5">
        <div class="container">
            <div class="form-panel wide-form-panel">
                <h1 class="h3 fw-bold mb-2">Create an Account</h1>
                <p class="muted-text mb-4">Please choose your account type to continue with registration:</p>

                <div class="row g-4 mb-4">
                    <div class="col-12 col-md-6">
                        <div class="summary-card d-flex flex-column justify-content-between">
                            <div>
                                <span class="badge rounded-pill text-bg-light border text-dark mb-2">Tenant</span>
                                <h2 class="h5 fw-bold">I want to rent a house</h2>
                                <p class="muted-text">
                                    For individuals and families looking for rooms,
                                    apartments, or houses across Ethiopia.
                                </p>
                                <ul class="mb-4">
                                    <li>Browse verified homes</li>
                                    <li>Contact landlords directly</li>
                                    <li>Arrange digital rental agreements</li>
                                </ul>
                            </div>
                            <div class="d-grid">
                                <a class="btn primary-button" href="tenant-registration.php">
                                    Continue to Tenant Registration
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <div class="summary-card d-flex flex-column justify-content-between">
                            <div>
                                <span class="badge rounded-pill text-bg-light border text-dark mb-2">House Owner or Real Estate</span>
                                <h2 class="h5 fw-bold">I want to rent out properties</h2>
                                <p class="muted-text">
                                    For individual landlords, family property owners,
                                    property management agencies, and real estate developers.
                                </p>
                                <ul class="mb-4">
                                    <li>List houses, rooms, or commercial buildings</li>
                                    <li>Register a real estate company or agency</li>
                                    <li>Manage tenants and agreements</li>
                                </ul>
                            </div>
                            <div class="d-grid">
                                <a class="btn primary-button" href="owner-registration.php">
                                    Continue to Owner Registration
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <p class="mb-0">
                    Already have an account?
                    <a href="signin.php">Sign in here</a>.
                </p>
            </div>
        </div>
    </main>

<?php require __DIR__ . '/../includes/footer.php'; ?>

    <script src="../assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
