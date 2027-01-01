<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Tenants - Ethiopia House Rental</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.purged.min.css">
    <link rel="stylesheet" href="../assets/css/site.css">
    <link rel="stylesheet" href="../assets/css/components.css">
</head>
<body>
<?php require __DIR__ . '/header.php'; ?>

    <main class="py-4 py-md-5">
        <div class="container">
            <a class="d-inline-block mb-3" href="dashboard.php">&larr; Back to dashboard</a>
            <h1 class="h3 fw-bold mb-4">View My Tenants</h1>

            <div class="table-card">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Tenant name</th><th>Phone</th><th>House</th><th>Start date</th><th>Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Abebe Kebede</td><td>+251 912 345 678</td><td>H-001</td><td>2026-12-01</td>
                                <td><button type="button" class="btn btn-link p-0" data-owner-action="view">View</button></td>
                            </tr>
                            <tr>
                                <td>Dawit Alemu</td><td>0979880657</td><td>H-003</td><td>2026-08-01</td>
                                <td><button type="button" class="btn btn-link p-0" data-owner-action="view">View</button></td>
                            </tr>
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
