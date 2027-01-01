<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Single Room in Mekanisa - Ethiopia House Rental</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.purged.min.css">
    <link rel="stylesheet" href="../assets/css/site.css">
    <link rel="stylesheet" href="../assets/css/components.css">
    <link rel="stylesheet" href="../assets/css/property-listings.css">
</head>
<body>
<?php require __DIR__ . '/header.php'; ?>

    <main class="py-4 py-md-5">
        <div class="container">
            <a class="d-inline-block mb-3" href="../index.php">&larr; Back to houses</a>

            <div class="mb-4">
                <img src="../assets/images/MyHouse2.png" alt="Single room in Mekanisa, Addis Ababa" class="detail-photo">
            </div>

            <div class="row g-4 align-items-start">
                <div class="col-12 col-lg-7">
                    <span class="badge rounded-pill text-bg-success mb-2">Verified listing &middot; Available</span>
                    <h1 class="h2 fw-bold mb-2">Single Room in Mekanisa</h1>
                    <p class="fs-5 mb-1"><strong>8,000 ETB</strong> / month</p>
                    <p class="muted-text mb-4">Mekanisa, Addis Ababa</p>

                    <div class="content-box mb-4">
                        <dl class="row g-2 mb-3">
                            <div class="col-6 col-sm-3"><dt class="muted-text fw-normal small">Property type</dt><dd class="fw-bold mb-0">Single Room</dd></div>
                            <div class="col-6 col-sm-3"><dt class="muted-text fw-normal small">Bedrooms</dt><dd class="fw-bold mb-0">1</dd></div>
                            <div class="col-6 col-sm-3"><dt class="muted-text fw-normal small">Bathrooms</dt><dd class="fw-bold mb-0">1</dd></div>
                            <div class="col-6 col-sm-3"><dt class="muted-text fw-normal small">Area</dt><dd class="fw-bold mb-0">70 m²</dd></div>
                        </dl>

                        <h2 class="h5 fw-bold mt-4 mb-2">About this house</h2>
                        <p class="mb-4">A clean furnished room in a quiet residential area with easy access to the city.</p>

                        <h2 class="h5 fw-bold mb-2">Features</h2>
                        <ul class="mb-0">
                            <li>Furnished</li>
                            <li>Shared kitchen</li>
                            <li>Private bathroom</li>
                            <li>Public transport nearby</li>
                        </ul>
                    </div>
                </div>

                <div class="col-12 col-lg-5">
                    <section class="request-box">
                        <h2 class="h4 fw-bold mb-1">Interested in this house?</h2>
                        <p class="muted-text mb-4">Send a request or ask the owner a question before applying.</p>

                        <form action="#" method="post">
                            <div class="mb-3">
                                <label class="field-label" for="full-name">Full name:</label>
                                <input class="form-control" type="text" id="full-name" name="name" required>
                            </div>

                            <div class="mb-3">
                                <label class="field-label" for="phone">Phone number:</label>
                                <input class="form-control" type="tel" id="phone" name="phone" required>
                            </div>

                            <div class="mb-3">
                                <label class="field-label" for="move-date">Preferred move-in date:</label>
                                <input class="form-control" type="date" id="move-date" name="move_date">
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn primary-button">Send Request</button>
                            </div>
                        </form>
                    </section>
                </div>
            </div>
        </div>
    </main>

<?php require __DIR__ . '/footer.php'; ?>

    <script src="../assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
