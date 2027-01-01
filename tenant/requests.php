<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Requests - Ethiopia House Rental</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.purged.min.css">
    <link rel="stylesheet" href="../assets/css/site.css">
    <link rel="stylesheet" href="../assets/css/components.css">
</head>
<body>
<?php require __DIR__ . '/header.php'; ?>

    <main class="py-4 py-md-5">
        <div class="container">
            <a class="d-inline-block mb-3" href="dashboard.php">&larr; Back to dashboard</a>
            <h1 class="h3 fw-bold mb-4">My Requests</h1>

            <div class="table-card">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0">
                        <caption class="caption-top muted-text">Request Information</caption>
                        <thead class="table-light">
                            <tr>
                                <th>Request ID</th>
                                <th>Date</th>
                                <th>House</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>R-101</td>
                                <td>2026-11-10</td>
                                <td>Modern Apartment in Bole (H-001)</td>
                                <td><span class="badge text-bg-success">Approved</span></td>
                            </tr>
                            <tr>
                                <td>R-102</td>
                                <td>2026-11-12</td>
                                <td>Family House in Sarbet (H-004)</td>
                                <td>
                                    <span class="badge text-bg-warning me-2">Pending</span>
                                    <input class="btn btn-outline-danger btn-sm" type="button" id="cancel-btn" value="Cancel">
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

<?php require __DIR__ . '/footer.php'; ?>

    <script src="../assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
