<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tenant Dashboard - Ethiopia House Rental</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.purged.min.css">
    <link rel="stylesheet" href="../assets/css/site.css">
    <link rel="stylesheet" href="../assets/css/components.css">
</head>
<body>
<?php require __DIR__ . '/header.php'; ?>

    <main class="py-4 py-md-5">
        <div class="container">
            <h1 class="h3 fw-bold mb-4">Welcome back, Abebe Kebede!</h1>

            <div class="row g-4 align-items-start">
                <div class="col-12 col-md-4">
                    <div class="summary-card text-center">
                        <img src="../assets/images/Abebe.jpg" alt="Abebe Kebede" class="tenant-avatar mb-3">
                        <h2 class="h5 fw-bold mb-1">Abebe Kebede</h2>
                        <p class="muted-text mb-3">Tenant Account</p>
                        <div class="d-grid gap-2">
                            <button class="btn primary-button btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#profileEditor" aria-expanded="false" aria-controls="profileEditor">Edit Profile</button>
                            <a class="btn outline-button btn-sm" href="../auth/password-help.php#change-password">Change Password</a>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-8">
                    <div class="table-card">
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle mb-0">
                                <caption class="caption-top muted-text">Profile Information</caption>
                                <tbody>
                                    <tr>
                                        <th class="table-light w-25">Name:</th>
                                        <td>Abebe Kebede</td>
                                    </tr>
                                    <tr>
                                        <th class="table-light">Email:</th>
                                        <td>abebe.kebede@example.com</td>
                                    </tr>
                                    <tr>
                                        <th class="table-light">Phone:</th>
                                        <td>+251 912 345 678</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <section class="collapse mt-4" id="profileEditor" aria-labelledby="profileEditorHeading">
                <div class="form-panel wide-form-panel">
                    <h2 class="h4 fw-bold mb-4" id="profileEditorHeading">Edit Profile</h2>
                    <form action="dashboard.php" method="post" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="field-label" for="profile-name">Name:</label>
                            <input class="form-control" type="text" id="profile-name" name="name" value="Abebe Kebede">
                        </div>
                        <div class="mb-3">
                            <label class="field-label" for="profile-email">Email:</label>
                            <input class="form-control" type="email" id="profile-email" name="email" value="abebe.kebede@example.com">
                        </div>
                        <div class="mb-3">
                            <label class="field-label" for="profile-phone">Phone:</label>
                            <input class="form-control" type="tel" id="profile-phone" name="phone" value="+251 912 345 678">
                        </div>
                        <div class="mb-4">
                            <label class="field-label" for="profile-photo">Profile Photo:</label>
                            <input class="form-control" type="file" id="profile-photo" name="photo">
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            <button class="btn primary-button" type="submit">Update Profile</button>
                            <button class="btn btn-light border" type="button" data-bs-toggle="collapse" data-bs-target="#profileEditor">Cancel</button>
                        </div>
                    </form>
                </div>
            </section>
        </div>
    </main>

<?php require __DIR__ . '/footer.php'; ?>

    <script src="../assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
