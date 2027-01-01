<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report User - Ethiopia House Rental</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.purged.min.css">
    <link rel="stylesheet" href="../assets/css/site.css">
    <link rel="stylesheet" href="../assets/css/components.css">
</head>
<body>
<?php require __DIR__ . '/header.php'; ?>

    <main class="py-5">
        <div class="container">
            <div class="form-panel">
                <p class="mb-3"><a href="dashboard.php">&larr; Back to dashboard</a></p>
                <h1 class="h3 fw-bold mb-4">Report User</h1>

                <form action="#" method="post">
                    <div class="mb-3">
                        <label class="field-label" for="tenant">Select user:</label>
                        <select class="form-select" id="tenant" name="tenant" required>
                            <option value="Abebe Kebede">Abebe Kebede</option>
                            <option value="Dawit Alemu">Dawit Alemu</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="field-label" for="reason">Reason:</label>
                        <select class="form-select" id="reason" name="reason" required>
                            <option value="spam"> a spam tenant </option>
                            <option value="fake">fake tenant</option>
                            <option value="scam">scam tenant</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="field-label" for="details">Description:</label>
                        <textarea class="form-control" id="details" name="details" rows="5" required></textarea>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn primary-button">Submit report</button>
                    </div>
                </form>
            </div>
        </div>
    </main>

<?php require __DIR__ . '/footer.php'; ?>

    <script src="../assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
