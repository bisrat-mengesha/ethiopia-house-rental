<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Listings - Ethiopia House Rental</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.purged.min.css">
    <link rel="stylesheet" href="../assets/css/site.css">
    <link rel="stylesheet" href="../assets/css/components.css">
</head>
<body>
<?php require __DIR__ . '/header.php'; ?>

    <main class="py-4 py-md-5">
        <div class="container">
            <a class="d-inline-block mb-3" href="dashboard.php">&larr; Back to dashboard</a>
            <h1 class="h3 fw-bold mb-4">Manage Listings</h1>

            <div class="table-card mb-5">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th><th>Title</th><th>Type</th><th>Location</th><th>Price (ETB)</th><th>Status</th><th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>H-001</td><td>Modern Apartment in Bole</td><td>Apartment</td><td>Bole, Addis Ababa</td><td>12,000</td>
                                <td><span class="badge text-bg-secondary">Rented</span></td>
                                <td><button type="button" class="btn btn-link p-0" data-owner-action="edit">Edit</button> | <button type="button" class="btn btn-link p-0" data-owner-action="delete">Delete</button></td>
                            </tr>
                            <tr>
                                <td>H-002</td><td>Single Room in Mekanisa</td><td>Single Room</td><td>Mekanisa, Addis Ababa</td><td>8,000</td>
                                <td><span class="badge text-bg-success">Available</span></td>
                                <td><button type="button" class="btn btn-link p-0" data-owner-action="edit">Edit</button> | <button type="button" class="btn btn-link p-0" data-owner-action="delete">Delete</button></td>
                            </tr>
                            <tr>
                                <td>H-003</td><td>Apartment in Piassa</td><td>Apartment</td><td>Piassa, Addis Ababa</td><td>60,000</td>
                                <td><span class="badge text-bg-secondary">Rented</span></td>
                                <td><button type="button" class="btn btn-link p-0" data-owner-action="edit">Edit</button> | <button type="button" class="btn btn-link p-0" data-owner-action="delete">Delete</button></td>
                            </tr>
                            <tr>
                                <td>H-004</td><td>Family House in Sarbet</td><td>House</td><td>Sarbet, Addis Ababa</td><td>35,000</td>
                                <td><span class="badge text-bg-success">Available</span></td>
                                <td><button type="button" class="btn btn-link p-0" data-owner-action="edit">Edit</button> | <button type="button" class="btn btn-link p-0" data-owner-action="delete">Delete</button></td>
                            </tr>
                            <tr>
                                <td>H-005</td><td>Compound House in CMC</td><td>Compound house</td><td>CMC, Addis Ababa</td><td>45,000</td>
                                <td><span class="badge text-bg-success">Available</span></td>
                                <td><button type="button" class="btn btn-link p-0" data-owner-action="edit">Edit</button> | <button type="button" class="btn btn-link p-0" data-owner-action="delete">Delete</button></td>
                            </tr>
                            <tr>
                                <td>H-006</td><td>Modern Villa in Kazanchis</td><td>Villa</td><td>Kazanchis, Addis Ababa</td><td>75,000</td>
                                <td><span class="badge text-bg-success">Available</span></td>
                                <td><button type="button" class="btn btn-link p-0" data-owner-action="edit">Edit</button> | <button type="button" class="btn btn-link p-0" data-owner-action="delete">Delete</button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="form-panel wide-form-panel">
                <p class="mb-3"><a href="dashboard.php">&larr; Back to dashboard</a></p>
                <h2 class="h4 fw-bold mb-4">Add New Listing</h2>
                <form action="#" method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="field-label" for="title">Title:</label>
                        <input class="form-control" type="text" id="title" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label class="field-label" for="type">House type:</label>
                        <select class="form-select" id="type" name="type" required>
                            <option value="">Select type</option>
                            <option>Room</option>
                            <option>Apartment</option>
                            <option>House</option>
                            <option value="compound house">Compound house</option>
                            <option value="Villa">Villa</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="field-label" for="location">Location:</label>
                        <input class="form-control" type="text" id="location" name="location" required>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-12 col-sm-6">
                            <label class="field-label" for="price">Monthly price (ETB):</label>
                            <input class="form-control" type="number" id="price" name="price" min="0" required>
                        </div>
                        <div class="col-12 col-sm-6">
                            <label class="field-label" for="bedrooms">Bedrooms:</label>
                            <input class="form-control" type="number" id="bedrooms" name="bedrooms" min="0">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="field-label" for="description">Description:</label>
                        <textarea class="form-control" id="description" name="description" rows="4"></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="field-label" for="photos">Photos:</label>
                        <input class="form-control" type="file" id="photos" name="photos" accept="image/*" multiple>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn primary-button">Save listing</button>
                        <button type="reset" class="btn btn-light border">Clear</button>
                    </div>
                </form>
            </div>
        </div>
    </main>

<?php require __DIR__ . '/footer.php'; ?>

    <script src="../assets/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/owner-actions.js"></script>
</body>
</html>
