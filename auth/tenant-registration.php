<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tenant Registration - Ethiopia House Rental</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.purged.min.css">
    <link rel="stylesheet" href="../assets/css/site.css">
    <link rel="stylesheet" href="../assets/css/components.css">
</head>
<body>
<?php $page = 'tenant-registration'; require __DIR__ . '/../includes/header.php'; ?>

    <main class="py-5">
        <div class="container">
            <div class="form-panel wide-form-panel">
                <p class="mb-3"><a href="register.php">&larr; Back to account selection</a></p>

                <h1 class="h3 fw-bold mb-2">Register as a Tenant</h1>
                <p class="muted-text mb-4">
                    Create an account to contact landlords and arrange house viewings
                    across Ethiopia.
                </p>

                <form method="post" enctype="multipart/form-data">
                    <fieldset class="mb-4">
                        <legend class="h5 fw-bold border-bottom pb-2 mb-3">Personal Details</legend>

                        <div class="mb-3">
                            <label class="field-label" for="tenant-fullname">Full legal name:</label>
                            <input id="tenant-fullname" class="form-control" type="text" name="fullname" required
                                   placeholder="Abebe Kebede">
                        </div>

                        <div class="mb-3">
                            <label class="field-label" for="tenant-phone">Phone number:</label>
                            <input id="tenant-phone" class="form-control" type="tel" name="phone" required
                                   pattern="^(\+251|0)[79][0-9]{8}$"
                                   placeholder="+251911223344 or 0911223344"
                                   title="Enter an Ethiopian mobile number starting with +251 or 0">
                        </div>

                        <div class="mb-3">
                            <label class="field-label" for="tenant-email">Email address:</label>
                            <input id="tenant-email" class="form-control" type="email" name="email" required
                                   placeholder="abebe@example.com">
                        </div>

                        <div class="mb-3">
                            <label class="field-label" for="tenant-id-type">Identification document type:</label>
                            <select id="tenant-id-type" class="form-select" name="id_type" required>
                                <option value="fayda">National ID (Fayda)</option>
                                <option value="passport">Passport</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="field-label" for="tenant-id-number">National ID or passport number:</label>
                            <input id="tenant-id-number" class="form-control" type="text" name="id_number" required
                                   placeholder="Enter your ID or passport number">
                        </div>

                        <div class="mb-0">
                            <label class="field-label" for="tenant-id-photo">Upload an ID or passport image or PDF:</label>
                            <input id="tenant-id-photo" class="form-control" type="file" name="id_photo" accept="image/*,.pdf" required>
                        </div>
                    </fieldset>

                    <fieldset class="mb-4">
                        <legend class="h5 fw-bold border-bottom pb-2 mb-3">Emergency Contact and Guarantor</legend>

                        <div class="mb-3">
                            <label class="field-label" for="tenant-guarantor-name">Guarantor or contact full name:</label>
                            <input id="tenant-guarantor-name" class="form-control" type="text" name="guarantor_name"
                                   placeholder="Full name of family member or guarantor">
                        </div>

                        <div class="mb-3">
                            <label class="field-label" for="tenant-guarantor-phone">Guarantor phone number:</label>
                            <input id="tenant-guarantor-phone" class="form-control" type="tel" name="guarantor_phone"
                                   pattern="^(\+251|0)[79][0-9]{8}$"
                                   placeholder="+251922334455">
                        </div>

                        <div class="mb-0">
                            <label class="field-label" for="tenant-relationship">Relationship:</label>
                            <select id="tenant-relationship" class="form-select" name="relationship">
                                <option>Parent or Guardian</option>
                                <option>Sibling</option>
                                <option>Spouse</option>
                                <option>Employer or Colleague</option>
                                <option>Friend or Relative</option>
                            </select>
                        </div>
                    </fieldset>

                    <fieldset class="mb-4">
                        <legend class="h5 fw-bold border-bottom pb-2 mb-3">Account Security</legend>

                        <div class="mb-3">
                            <label class="field-label" for="tenant-password">Password (at least 8 characters):</label>
                            <input id="tenant-password" class="form-control" type="password" name="password" minlength="8" required>
                        </div>

                        <div class="mb-0">
                            <label class="field-label" for="tenant-password-confirm">Confirm password:</label>
                            <input id="tenant-password-confirm" class="form-control" type="password" name="password_confirm"
                                   minlength="8" required>
                        </div>
                    </fieldset>

                    <div class="form-check mb-4">
                        <input id="tenant-terms" class="form-check-input" type="checkbox" name="terms" required>
                        <label class="form-check-label" for="tenant-terms">
                            I agree to the <a href="../pages/terms-of-use.php">terms of use</a>
                            and confirm that my identification information is true
                            and correct.
                        </label>
                    </div>

                    <div class="d-grid mb-4">
                        <button type="submit" class="btn primary-button">Complete Tenant Registration</button>
                    </div>
                </form>

                <p class="mb-2">
                    Are you a property owner or real estate company?
                    <a href="owner-registration.php">Register as an owner</a>.
                </p>

                <p class="mb-0">
                    Already have an account?
                    <a href="signin.php">Sign in</a>.
                </p>
            </div>
        </div>
    </main>

<?php require __DIR__ . '/../includes/footer.php'; ?>

    <script src="../assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
