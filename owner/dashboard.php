<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Owner Dashboard - Ethiopia House Rental</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.purged.min.css">
    <link rel="stylesheet" href="../assets/css/site.css">
    <link rel="stylesheet" href="../assets/css/components.css">
</head>
<body>
<?php require __DIR__ . '/header.php'; ?>

    <main class="py-4 py-md-5">
        <div class="container">
            <h1 class="h3 fw-bold mb-1">Welcome back, Dereje Kebede!</h1>
            <p class="muted-text mb-4">House Owner Dashboard</p>

            <div class="row g-4 mb-5 align-items-stretch">
                <div class="col-12 col-md-4">
                    <div class="summary-card text-center">
                        <img src="../assets/images/HouseOwnerImage.png" alt="Dereje Kebede" class="img-fluid rounded-4 mb-3">
                        <h2 class="h6 fw-bold mb-0">Dereje Kebede</h2>
                    </div>
                </div>

                <div class="col-12 col-md-8">
                    <div class="row g-3 h-100">
                        <div class="col-12 col-sm-6">
                            <div class="summary-card d-flex flex-column justify-content-between">
                                <div>
                                    <h3 class="h6 fw-bold">Manage Listings</h3>
                                    <p class="muted-text small mb-3">add, edit or delete your houses</p>
                                </div>
                                <a class="btn primary-button btn-sm" href="manage-listings.php">Manage Listings</a>
                            </div>
                        </div>

                        <div class="col-12 col-sm-6">
                            <div class="summary-card d-flex flex-column justify-content-between">
                                <div>
                                    <h3 class="h6 fw-bold">Accept or Reject Requests</h3>
                                    <p class="muted-text small mb-3">respond to tenant requests</p>
                                </div>
                                <a class="btn primary-button btn-sm" href="rental-requests.php">Accept or Reject Requests</a>
                            </div>
                        </div>

                        <div class="col-12 col-sm-6">
                            <div class="summary-card d-flex flex-column justify-content-between">
                                <div>
                                    <h3 class="h6 fw-bold">View My Tenants</h3>
                                    <p class="muted-text small mb-3">see who is renting from you</p>
                                </div>
                                <a class="btn outline-button btn-sm" href="my-tenants.php">View My Tenants</a>
                            </div>
                        </div>

                        <div class="col-12 col-sm-6">
                            <div class="summary-card d-flex flex-column justify-content-between">
                                <div>
                                    <h3 class="h6 fw-bold">Report User</h3>
                                    <p class="muted-text small mb-3">report a problem tenant</p>
                                </div>
                                <a class="btn outline-button btn-sm" href="report-user.php">Report User</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <h2 class="h4 fw-bold mb-3">My Houses To Rent</h2>
            <div class="table-card">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>House Image</th>
                                <th>Location</th>
                                <th>Type</th>
                                <th>Rent(ETB)</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $houseItems = [
                                ['../assets/images/MyHouse1.png', 'Bole, Addis Ababa', 'Bole, Addis Ababa', 'Apartment', '12,000', 'badge text-bg-secondary', 'Rented'],
                                ['../assets/images/MyHouse2.png', 'Mekanisa, Addis Ababa', 'Mekanisa, Addis Ababa', 'Single Room', '8,000', 'badge text-bg-success', 'Available'],
                                ['../assets/images/MyHouse3.png', 'Piassa, Addis Ababa', 'Piassa, Addis Ababa', 'Apartment', '60,000', 'badge text-bg-secondary', 'Rented'],
                                ['../assets/images/MyHouse4.png', 'Sarbet, Addis Ababa', 'Sarbet, Addis Ababa', 'House', '35,000', 'badge text-bg-success', 'Available'],
                                ['../assets/images/MyHouse5.png', 'CMC, Addis Ababa', 'CMC, Addis Ababa', 'Compound house', '45,000', 'badge text-bg-success', 'Available'],
                                ['../assets/images/MyHouse6.png', 'Kazanchis, Addis Ababa', 'Kazanchis, Addis Ababa', 'Villa', '75,000', 'badge text-bg-success', 'Available'],
                            ];
                            ?>
                            <?php foreach ($houseItems as $house): ?>
                                <tr>
                                    <td><img src="<?= htmlspecialchars($house[0], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($house[1], ENT_QUOTES, 'UTF-8') ?>" class="owner-thumb"></td>
                                    <td><?= htmlspecialchars($house[2], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($house[3], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($house[4], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><span class="<?= htmlspecialchars($house[5], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($house[6], ENT_QUOTES, 'UTF-8') ?></span></td>
                                    <td>
                                        <button type="button" class="btn outline-button btn-sm me-1" data-owner-action="edit">Edit</button>
                                        <button type="button" class="btn btn-outline-danger btn-sm" data-owner-action="delete">Delete</button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

<?php require __DIR__ . '/footer.php'; ?>

    <script src="../assets/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/owner-actions.js"></script>
</body>
</html>
