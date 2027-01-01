<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - Ethiopia House Rental</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.purged.min.css">
    <link rel="stylesheet" href="../assets/css/site.css">
    <link rel="stylesheet" href="../assets/css/components.css">
</head>
<body>
<?php $page = 'signin'; require __DIR__ . '/../includes/header.php'; ?>

    <main class="py-5">
        <div class="container">
            <div class="form-panel">
                <p class="mb-3"><a href="../index.php">&larr; Back to home</a></p>
                <h1 class="h3 fw-bold mb-2">Sign In</h1>
                <p class="muted-text mb-4">Enter your phone number or email address and password.</p>

                <form method="post">
                    <div class="mb-3">
                        <label class="field-label" for="signin-user">Phone number or email:</label>
                        <input id="signin-user" class="form-control" type="text" name="user" required
                               placeholder="+251911223344 or name@example.com">
                    </div>

                    <div class="mb-3">
                        <label class="field-label" for="signin-password">Password:</label>
                        <input id="signin-password" class="form-control" type="password" name="password" required>
                    </div>

                    <div class="d-grid mb-3">
                        <button type="submit" class="btn primary-button">Sign In</button>
                    </div>
                </form>

                <p class="mb-2">
                    Don't have an account?
                    <a href="register.php">Create an account</a>.
                </p>
                <p class="mb-4"><a href="password-help.php#reset-password">Forgot your password?</a></p>

                <div class="border-top pt-3">
                    <p class="muted-text small fw-semibold mb-2">Demo only:</p>
                    <div class="d-flex flex-wrap gap-2">
                        <a class="btn outline-button btn-sm" href="../tenant/dashboard.php">Tenant Dashboard</a>
                        <a class="btn outline-button btn-sm" href="../owner/dashboard.php">Owner Dashboard</a>
                        <a class="btn outline-button btn-sm" href="../admin/admin-dashboard.php">Admin Dashboard</a>
                    </div>
                </div>
            </div>
        </div>
    </main>

<?php require __DIR__ . '/../includes/footer.php'; ?>

    <script src="../assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
