<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Owner Registration - Ethiopia House Rental</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.purged.min.css">
    <link rel="stylesheet" href="../assets/css/site.css">
    <link rel="stylesheet" href="../assets/css/components.css">
</head>
<body>
<?php $page = 'owner-registration'; require __DIR__ . '/../includes/header.php'; ?>

    <main class="py-5">
        <div class="container">
            <div class="form-panel wide-form-panel">
                <p class="mb-3"><a href="register.php">&larr; Back to account selection</a></p>

                <h1 class="h3 fw-bold mb-2">Register as a House Owner or Real Estate Organization</h1>
                <p class="muted-text mb-4">
                    For individual landlords, family property owners, property
                    management agencies, and real estate developers.
                </p>

                <form method="post" enctype="multipart/form-data">
                    <fieldset class="mb-4">
                        <legend class="h5 fw-bold border-bottom pb-2 mb-3">Owner Category</legend>
                        <p class="muted-text mb-2">Select the category that best describes you:</p>

                        <?php
                        $ownerTypeItems = [
                            ['owner-type-individual', 'individual', 'Individual Homeowner', 'Single private property owner'],
                            ['owner-type-group', 'group', 'Family or Joint Owners', 'Shared or family property'],
                            ['owner-type-company', 'company', 'Organization or Real Estate Agency', 'Registered business'],
                        ];
                        ?>
                        <?php foreach ($ownerTypeItems as $ownerType): ?>
                            <?php $firstOwnerType = $ownerType[1] === 'individual'; $lastOwnerType = $ownerType[1] === 'company'; ?>
                            <div class="form-check <?= $lastOwnerType ? 'mb-0' : 'mb-2' ?>">
                                <input id="<?= htmlspecialchars($ownerType[0], ENT_QUOTES, 'UTF-8') ?>" class="form-check-input" type="radio" name="owner_type" value="<?= htmlspecialchars($ownerType[1], ENT_QUOTES, 'UTF-8') ?>"<?= $firstOwnerType ? ' checked' : '' ?>>
                                <label class="form-check-label" for="<?= htmlspecialchars($ownerType[0], ENT_QUOTES, 'UTF-8') ?>">
                                    <strong><?= htmlspecialchars($ownerType[2], ENT_QUOTES, 'UTF-8') ?></strong> — <?= htmlspecialchars($ownerType[3], ENT_QUOTES, 'UTF-8') ?>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    </fieldset>

                    <fieldset class="mb-4">
                        <legend class="h5 fw-bold border-bottom pb-2 mb-3">Owner or Organization Information</legend>

                        <div class="mb-3">
                            <label class="field-label" for="owner-name">Full name or organization name:</label>
                            <input id="owner-name" class="form-control" type="text" name="owner_name" required
                                   placeholder="Your name or organization name">
                        </div>

                        <div class="mb-3">
                            <label class="field-label" for="owner-rep">Authorized representative or manager:</label>
                            <input id="owner-rep" class="form-control" type="text" name="rep_name"
                                   placeholder="Primary contact person's name">
                        </div>

                        <div class="mb-3">
                            <label class="field-label" for="owner-id-type">Identification document type:</label>
                            <select id="owner-id-type" class="form-select" name="id_type" required>
                                <option value="fayda">National ID (Fayda)</option>
                                <option value="passport">Passport</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="field-label" for="owner-id">National ID or passport number:</label>
                            <input id="owner-id" class="form-control" type="text" name="owner_id" required
                                   placeholder="Enter your ID or passport number">
                        </div>

                        <div class="mb-3">
                            <label class="field-label" for="owner-id-photo">Upload an ID or passport image or PDF:</label>
                            <input id="owner-id-photo" class="form-control" type="file" name="owner_id_photo"
                                   accept="image/*,.pdf" required>
                        </div>

                        <div class="mb-3">
                            <label class="field-label" for="owner-license">Commercial license or registration number:</label>
                            <input id="owner-license" class="form-control" type="text" name="trade_license"
                                   placeholder="For organizations">
                        </div>

                        <div class="mb-0">
                            <label class="field-label" for="owner-tin">Taxpayer Identification Number (TIN):</label>
                            <input id="owner-tin" class="form-control" type="text" name="tin_number"
                                   placeholder="Optional for individuals">
                        </div>
                    </fieldset>

                    <fieldset class="mb-4">
                        <legend class="h5 fw-bold border-bottom pb-2 mb-3">Contact Information</legend>

                        <div class="mb-3">
                            <label class="field-label" for="owner-phone">Phone number:</label>
                            <input id="owner-phone" class="form-control" type="tel" name="phone" required
                                   pattern="^(\+251|0)[79][0-9]{8}$"
                                   placeholder="+251911223344 or 0911223344"
                                   title="Enter an Ethiopian mobile number starting with +251 or 0">
                        </div>

                        <div class="mb-3">
                            <label class="field-label" for="owner-alt-phone">Alternative phone number:</label>
                            <input id="owner-alt-phone" class="form-control" type="tel" name="alt_phone"
                                   pattern="^(\+251|0)[79][0-9]{8}$"
                                   placeholder="+251911223344">
                        </div>

                        <div class="mb-3">
                            <label class="field-label" for="owner-email">Email address:</label>
                            <input id="owner-email" class="form-control" type="email" name="email" required
                                   placeholder="contact@example.com">
                        </div>

                        <div class="mb-0">
                            <label class="field-label" for="owner-city">City or regional state:</label>
                            <select id="owner-city" class="form-select" name="city">
                                <?php
                                $cityItems = [
                                'Addis Ababa', 'Dire Dawa',
                                'Oromia', 'Amhara',
                                'Sidama', 'Tigray',
                                'Somali', 'South Ethiopia',
                                'Central Ethiopia', 'Southwest Ethiopia',
                                'Harari', 'Afar',
                                'Benishangul-Gumuz', 'Gambella',
                            ];
                                ?>
                                <?php foreach ($cityItems as $city): ?>
                                    <option><?= htmlspecialchars($city, ENT_QUOTES, 'UTF-8') ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </fieldset>

                    <fieldset class="mb-4">
                        <legend class="h5 fw-bold border-bottom pb-2 mb-3">Account Security</legend>

                        <div class="mb-3">
                            <label class="field-label" for="owner-password">Password (at least 8 characters):</label>
                            <input id="owner-password" class="form-control" type="password" name="password" minlength="8" required>
                        </div>

                        <div class="mb-0">
                            <label class="field-label" for="owner-password-confirm">Confirm password:</label>
                            <input id="owner-password-confirm" class="form-control" type="password" name="password_confirm"
                                   minlength="8" required>
                        </div>
                    </fieldset>

                    <div class="form-check mb-4">
                        <input id="owner-terms" class="form-check-input" type="checkbox" name="terms" required>
                        <label class="form-check-label" for="owner-terms">
                            I agree to the <a href="../pages/terms-of-use.php">terms of use</a>
                            and confirm that the property and ownership documents I
                            submit are genuine and authorized.
                        </label>
                    </div>

                    <div class="d-grid mb-4">
                        <button type="submit" class="btn primary-button">Complete Owner Registration</button>
                    </div>
                </form>

                <p class="mb-2">
                    Looking to rent a house?
                    <a href="tenant-registration.php">Register as a tenant</a>.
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
