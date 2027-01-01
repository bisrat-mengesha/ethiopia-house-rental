<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Help - Ethiopia House Rental</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.purged.min.css">
    <link rel="stylesheet" href="../assets/css/site.css">
    <link rel="stylesheet" href="../assets/css/components.css">
</head>
<body>
<?php $page = 'password-help'; require __DIR__ . '/../includes/header.php'; ?>

    <main class="py-5">
        <div class="container">
            <div class="form-panel">
                <h1 class="h3 fw-bold mb-2">Password Help</h1>
                <p class="muted-text mb-4">Reset a forgotten password or change the password on your signed-in tenant account.</p>

                <div class="password-tabs nav nav-pills nav-fill gap-2 mb-4" id="password-help-tabs" role="tablist" aria-label="Password help options">
                    <button class="nav-link active" id="reset-password-tab" data-bs-toggle="pill" data-bs-target="#reset-password" type="button" role="tab" aria-controls="reset-password" aria-selected="true">Forgot password?</button>
                    <button class="nav-link" id="change-password-tab" data-bs-toggle="pill" data-bs-target="#change-password" type="button" role="tab" aria-controls="change-password" aria-selected="false">Change password</button>
                </div>

                <div class="tab-content">
                    <section id="reset-password" class="tab-pane fade show active" role="tabpanel" aria-labelledby="reset-password-tab" tabindex="0">
                        <h2 class="h5 fw-bold mb-2">Forgot your password?</h2>
                        <p class="muted-text mb-4">Enter the phone number or email address connected to your account to get password reset instructions.</p>
                        <form method="post">
                            <div class="mb-3">
                                <label class="field-label" for="reset-contact">Phone number or email:</label>
                                <input id="reset-contact" class="form-control" type="text" name="contact" required placeholder="+251911223344 or name@example.com">
                            </div>
                            <div class="d-grid mb-3">
                                <button type="submit" class="btn primary-button">Continue</button>
                            </div>
                        </form>
                        <p class="mb-0"><a href="signin.php">Back to Sign In</a></p>
                    </section>

                    <section id="change-password" class="tab-pane fade" role="tabpanel" aria-labelledby="change-password-tab" tabindex="0">
                        <h2 class="h5 fw-bold mb-2">Change your password</h2>
                        <p class="muted-text mb-4">For a signed-in tenant account, enter your current password and choose a new one.</p>
                        <form action="../tenant/dashboard.php" method="post">
                            <div class="mb-3">
                                <label class="field-label" for="current-password">Current Password:</label>
                                <input class="form-control" type="password" id="current-password" name="current-password" required>
                            </div>
                            <div class="mb-3">
                                <label class="field-label" for="new-password">New Password:</label>
                                <input class="form-control" type="password" id="new-password" name="new-password" required>
                            </div>
                            <div class="mb-4">
                                <label class="field-label" for="confirm-password">Confirm New Password:</label>
                                <input class="form-control" type="password" id="confirm-password" name="confirm-password" required>
                            </div>
                            <div class="d-flex flex-wrap gap-2">
                                <button class="btn primary-button" type="submit">Change Password</button>
                                <a class="btn btn-light border" href="../tenant/dashboard.php">Back to tenant dashboard</a>
                            </div>
                        </form>
                    </section>
                </div>
            </div>
        </div>
    </main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
    <script src="../assets/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/password-help.js"></script>
</body>
</html>
