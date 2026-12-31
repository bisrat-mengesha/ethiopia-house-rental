<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rental Requests - Ethiopia House Rental</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/site.css">
    <link rel="stylesheet" href="../assets/css/components.css">
</head>
<body>
<?php require __DIR__ . '/header.php'; ?>

    <main class="py-4 py-md-5">
        <div class="container">
            <a class="d-inline-block mb-3" href="dashboard.php">&larr; Back to dashboard</a>
            <h1 class="h3 fw-bold mb-4">Approve or Reject Request</h1>

            <div class="table-card">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Request ID</th><th>Tenant</th><th>House</th><th>Date</th><th>Status</th><th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>R-102</td><td>Abebe Kebede</td><td>H-004</td><td>2026-11-12</td>
                                <td><span class="badge text-bg-warning">Pending</span></td>
                                <td>
                                    <form action="#" method="post" class="d-flex gap-2">
                                        <input type="hidden" name="request_id" value="R-102">
                                        <button type="submit" name="action" value="approve" class="btn primary-button btn-sm">Approve</button>
                                        <button type="submit" name="action" value="reject" class="btn btn-outline-danger btn-sm">Reject</button>
                                    </form>
                                </td>
                            </tr>
                            <tr>
                                <td>R-103</td><td>Marta Tesfaye</td><td>H-002</td><td>2026-11-15</td>
                                <td><span class="badge text-bg-warning">Pending</span></td>
                                <td>
                                    <form action="#" method="post" class="d-flex gap-2">
                                        <input type="hidden" name="request_id" value="R-103">
                                        <button type="submit" name="action" value="approve" class="btn primary-button btn-sm">Approve</button>
                                        <button type="submit" name="action" value="reject" class="btn btn-outline-danger btn-sm">Reject</button>
                                    </form>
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
