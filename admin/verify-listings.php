<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify House Listings - Ethiopia House Rental</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/site.css">
    <link rel="stylesheet" href="../assets/css/components.css">
</head>
<body>
<?php require __DIR__ . '/header.php'; ?>

    <main class="py-4 py-md-5">
        <div class="container">
            <a class="d-inline-block mb-3" href="admin-dashboard.php">&larr; Back to dashboard</a>
            <h1 class="h3 fw-bold mb-1">House Listing Verification</h1>
            <p class="muted-text mb-4">Review property information and check submitted listings before approval.</p>

            <section class="content-box mb-4">
                <h2 class="h5 fw-bold mb-3">Search and Filter Listings</h2>
                <form action="#" method="get">
                    <div class="row g-3 align-items-end">
                        <div class="col-12 col-md-5">
                            <label class="field-label" for="search">Search by Listing ID or Property:</label>
                            <input class="form-control" type="search" id="search" name="search">
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="field-label" for="status">Listing Status:</label>
                            <select class="form-select" id="status" name="status">
                                <option value="">All Statuses</option>
                                <option value="pending">Pending</option>
                                <option value="approved">Approved</option>
                                <option value="rejected">Rejected</option>
                            </select>
                        </div>

                        <div class="col-12 col-md-3 d-flex gap-2">
                            <button type="submit" class="btn primary-button btn-sm">Search Listings</button>
                            <button type="reset" class="btn btn-light border btn-sm">Clear Filters</button>
                        </div>
                    </div>
                </form>
            </section>

            <section class="mb-4">
                <h2 class="h5 fw-bold mb-3">Submitted House Listings</h2>
                <div class="table-card">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Listing ID</th>
                                    <th>Property Type</th>
                                    <th>Owner</th>
                                    <th>Location</th>
                                    <th>Monthly Rent</th>
                                    <th>Bedrooms</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>H-001</td>
                                    <td>Apartment</td>
                                    <td>Dereje Kebede</td>
                                    <td>Bole, Addis Ababa</td>
                                    <td>12,000 ETB</td>
                                    <td>2</td>
                                    <td><span class="badge text-bg-success">Approved</span></td>
                                </tr>
                                <tr>
                                    <td>H-002</td>
                                    <td>Single Room</td>
                                    <td>Dereje Kebede</td>
                                    <td>Mekanisa, Addis Ababa</td>
                                    <td>8,000 ETB</td>
                                    <td>1</td>
                                    <td><span class="badge text-bg-success">Approved</span></td>
                                </tr>
                                <tr>
                                    <td>H-003</td>
                                    <td>Apartment</td>
                                    <td>Dereje Kebede</td>
                                    <td>Piassa, Addis Ababa</td>
                                    <td>60,000 ETB</td>
                                    <td>3</td>
                                    <td><span class="badge text-bg-success">Approved</span></td>
                                </tr>
                                <tr>
                                    <td>H-004</td>
                                    <td>House</td>
                                    <td>Dereje Kebede</td>
                                    <td>Sarbet, Addis Ababa</td>
                                    <td>35,000 ETB</td>
                                    <td>3</td>
                                    <td><span class="badge text-bg-success">Approved</span></td>
                                </tr>
                                <tr>
                                    <td>H-005</td>
                                    <td>Compound house</td>
                                    <td>Dereje Kebede</td>
                                    <td>CMC, Addis Ababa</td>
                                    <td>45,000 ETB</td>
                                    <td>3</td>
                                    <td><span class="badge text-bg-success">Approved</span></td>
                                </tr>
                                <tr>
                                    <td>H-006</td>
                                    <td>Villa</td>
                                    <td>Dereje Kebede</td>
                                    <td>Kazanchis, Addis Ababa</td>
                                    <td>75,000 ETB</td>
                                    <td>4</td>
                                    <td><span class="badge text-bg-success">Approved</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <div class="row g-4 mb-4">
                <div class="col-12 col-lg-6">
                    <section class="form-panel h-100 mw-100">
                        <h2 class="h5 fw-bold mb-3">Review and Make a Decision</h2>
                        <form action="#" method="post">
                            <div class="mb-3">
                                <label class="field-label" for="listing-id">Listing ID:</label>
                                <input class="form-control" type="text" id="listing-id" name="listing_id" required>
                            </div>

                            <div class="mb-3">
                                <label class="field-label" for="decision">Verification Decision:</label>
                                <select class="form-select" id="decision" name="decision" required>
                                    <option value="">Select Decision</option>
                                    <option value="approved">Approve Listing</option>
                                    <option value="rejected">Reject Listing</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="field-label" for="reason">Reason or Admin Comment:</label>
                                <textarea class="form-control" id="reason" name="reason" rows="4"></textarea>
                            </div>

                            <button type="submit" class="btn primary-button">Submit Decision</button>
                        </form>
                    </section>
                </div>

                <div class="col-12 col-lg-6 d-flex flex-column gap-4">
                    <section class="summary-card">
                        <h2 class="h5 fw-bold mb-3">Property Verification Details</h2>
                        <ul class="mb-0 d-grid gap-1">
                            <li>Check the property title and description.</li>
                            <li>Verify the house location and address.</li>
                            <li>Review the monthly rental price.</li>
                            <li>Check the number of bedrooms and property type.</li>
                            <li>Review property photos and submitted documents.</li>
                            <li>Confirm the owner's information.</li>
                        </ul>
                    </section>

                    <section class="summary-card">
                        <h2 class="h5 fw-bold mb-3">Verification Guidelines</h2>
                        <ol class="mb-0 d-grid gap-1">
                            <li>Review all submitted property information.</li>
                            <li>Check the owner's details and property documents.</li>
                            <li>Identify suspicious or fake listings.</li>
                            <li>Review complaints and reported houses.</li>
                            <li>Approve valid listings.</li>
                            <li>Reject invalid listings and record the reason.</li>
                            <li>Notify the house owner about the decision.</li>
                        </ol>
                    </section>
                </div>
            </div>
        </div>
    </main>

<?php require __DIR__ . '/footer.php'; ?>

    <script src="../assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
