<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>House Details - Ethiopia House Rental</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/site.css">
    <link rel="stylesheet" href="../assets/css/components.css">
    <link rel="stylesheet" href="../assets/css/property-listings.css">
</head>
<body>
<?php require __DIR__ . '/header.php'; ?>

    <main class="py-4 py-md-5">
        <div class="container">
            <a class="back-link d-inline-block mb-3" href="../index.php">&larr; Back to houses</a>

            <div class="mb-4">
                <img src="../assets/images/MyHouse1.png" alt="Modern Apartment in Bole" class="detail-photo">
            </div>

            <div class="row g-4 align-items-start">
                <div class="col-12 col-lg-7">
                    <span class="badge rounded-pill text-bg-secondary mb-2">Verified listing &middot; Rented</span>
                    <h1 class="h2 fw-bold mb-2">Modern Apartment in Bole</h1>
                    <p class="fs-5 mb-1"><strong>12,000 ETB</strong> / month</p>
                    <p class="muted-text mb-4">Bole, Addis Ababa</p>

                    <div class="content-box mb-4">
                        <div class="row g-2 mb-3">
                            <div class="col-6 col-sm-3"><span class="muted-text d-block small">Property type</span><strong>Apartment</strong></div>
                            <div class="col-6 col-sm-3"><span class="muted-text d-block small">Bedrooms</span><strong>2</strong></div>
                            <div class="col-6 col-sm-3"><span class="muted-text d-block small">Bathrooms</span><strong>2</strong></div>
                            <div class="col-6 col-sm-3"><span class="muted-text d-block small">Area</span><strong>110 m²</strong></div>
                        </div>

                        <h2 class="h5 fw-bold mt-4 mb-2">About this house</h2>
                        <p class="mb-4">A comfortable modern apartment close to shops, restaurants, schools, and public transport.</p>

                        <h2 class="h5 fw-bold mb-2">Features</h2>
                        <ul class="mb-0">
                            <li>Balcony</li>
                            <li>Parking</li>
                            <li>Water reserve tank</li>
                            <li>24-hour security</li>
                        </ul>
                    </div>
                </div>

                <div class="col-12 col-lg-5">
                    <section class="request-box interest-form">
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
