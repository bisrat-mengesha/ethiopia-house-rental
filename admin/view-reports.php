<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - Ethiopia House Rental</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/site.css">
    <link rel="stylesheet" href="../assets/css/components.css">
</head>
<body>
<?php require __DIR__ . '/header.php'; ?>

    <main class="py-4 py-md-5">
        <div class="container">
            <a class="d-inline-block mb-3" href="admin-dashboard.php">&larr; Back to dashboard</a>
            <h1 class="h3 fw-bold mb-1">Reports</h1>
            <p class="muted-text mb-4">View and monitor reports about the activities of the rental management system.</p>

            <section class="content-box mb-4">
                <h2 class="h5 fw-bold mb-3">Report Selection</h2>
                <form action="#" method="get">
                    <div class="row g-3 align-items-end">
                        <div class="col-12 col-md-3">
                            <label class="field-label" for="report-type">Select Report Type:</label>
                            <select class="form-select" id="report-type" name="report-type">
                                <option value="">Choose Report</option>
                                <option value="users">Users Report</option>
                                <option value="listings">House Listings Report</option>
                                <option value="requests">Rental Requests Report</option>
                                <option value="complaints">Complaints Report</option>
                            </select>
                        </div>

                        <div class="col-12 col-md-3">
                            <label class="field-label" for="from-date">From Date:</label>
                            <input class="form-control" type="date" id="from-date" name="from-date">
                        </div>

                        <div class="col-12 col-md-3">
                            <label class="field-label" for="to-date">To Date:</label>
                            <input class="form-control" type="date" id="to-date" name="to-date">
                        </div>

                        <div class="col-12 col-md-3">
                            <label class="field-label" for="period">Report Period:</label>
                            <select class="form-select" id="period" name="period">
                                <option value="">Select Period</option>
                                <option value="weekly">Weekly</option>
                                <option value="monthly">Monthly</option>
                                <option value="custom">Custom Date Range</option>
                            </select>
                        </div>

                        <div class="col-12 d-flex gap-2">
                            <button type="submit" class="btn primary-button btn-sm">Generate Report</button>
                            <button type="reset" class="btn btn-light border btn-sm">Clear Form</button>
                        </div>
                    </div>
                </form>
            </section>

            <section class="mb-4">
                <h2 class="h5 fw-bold mb-3">System Activity Summary</h2>
                <div class="table-card">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Activity</th>
                                    <th>Description</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>User Registration</td>
                                    <td>New users registered in the system.</td>
                                </tr>
                                <tr>
                                    <td>House Listings</td>
                                    <td>New properties submitted by house owners.</td>
                                </tr>
                                <tr>
                                    <td>Listing Verification</td>
                                    <td>House listings approved or rejected by administrators.</td>
                                </tr>
                                <tr>
                                    <td>User Complaints</td>
                                    <td>Complaints and reports submitted by users.</td>
                                </tr>
                                <tr>
                                    <td>Account Management</td>
                                    <td>User accounts suspended or reactivated.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <div class="row g-4">
                <div class="col-12 col-md-6">
                    <section class="summary-card">
                        <h2 class="h5 fw-bold mb-3">Available Reports</h2>
                        <dl class="mb-0">
                            <dt><strong>Users Report</strong></dt>
                            <dd class="muted-text">Displays registered tenants, house owners, and account statuses.</dd>

                            <dt><strong>House Listings Report</strong></dt>
                            <dd class="muted-text">Displays submitted houses, approved listings, pending listings, and rejected listings.</dd>

                            <dt><strong>Rental Requests Report</strong></dt>
                            <dd class="muted-text">Displays rental requests submitted by tenants and their current statuses.</dd>

                            <dt><strong>Complaints Report</strong></dt>
                            <dd class="muted-text mb-0">Displays complaints and reported houses submitted by users.</dd>
                        </dl>
                    </section>
                </div>

                <div class="col-12 col-md-6">
                    <section class="summary-card">
                        <h2 class="h5 fw-bold mb-3">Report Management Guidelines</h2>
                        <ol class="mb-0 d-grid gap-1">
                            <li>Select the report category you want to review.</li>
                            <li>Choose the required date range.</li>
                            <li>Generate the report.</li>
                            <li>Review the report information carefully.</li>
                            <li>Use the information to monitor system activities.</li>
                        </ol>
                    </section>
                </div>
            </div>

            <section class="mt-4 mb-4">
                <h2 class="h5 fw-bold mb-3">Reported Users</h2>
                <div class="table-card">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Report ID</th>
                                    <th>Reported By</th>
                                    <th>Reported Landlord or Organization</th>
                                    <th>Reason</th>
                                    <th>Date Submitted</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>R-001</td>
                                    <td>Abebe Kebede</td>
                                    <td>Dawit Bekele</td>
                                    <td>Inappropriate behavior</td>
                                    <td>2026-10-15</td>
                                    <td>
                                        <span class="badge text-bg-warning me-2">Pending</span>
                                        <input class="btn primary-button btn-sm" type="button" name="status" value="Verify">
                                    </td>
                                </tr>
                                <tr>
                                    <td>R-002</td>
                                    <td>Hana Tesfaye</td>
                                    <td>Selamawit Mekonnen</td>
                                    <td>Property damage</td>
                                    <td>2026-10-20</td>
                                    <td>
                                        <span class="badge text-bg-warning me-2">Pending</span>
                                        <input class="btn primary-button btn-sm" type="button" name="status" value="Verify">
                                    </td>
                                </tr>
                                <tr>
                                    <td>R-003</td>
                                    <td>Meron Alemu</td>
                                    <td>Addis Realty Group</td>
                                    <td>Use of a fake photo</td>
                                    <td>2026-10-25</td>
                                    <td>
                                        <span class="badge text-bg-success me-2">Resolved</span>
                                        <input class="btn outline-button btn-sm" type="button" name="status" value="view decision">
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <section>
                <h2 class="h5 fw-bold mb-1">Reported Houses</h2>
                <p class="muted-text mb-3">Review houses reported by tenants or other users.</p>
                <div class="table-card">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Report ID</th>
                                    <th>Listing ID</th>
                                    <th>Reported By</th>
                                    <th>Report Reason</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>R001</td>
                                    <td>H-001</td>
                                    <td>Tenant U002</td>
                                    <td>Incorrect property information</td>
                                    <td><span class="badge text-bg-warning">Pending Review</span></td>
                                </tr>
                                <tr>
                                    <td>R002</td>
                                    <td>H-003</td>
                                    <td>Tenant U003</td>
                                    <td>Suspected fake listing</td>
                                    <td><span class="badge text-bg-secondary">Under Review</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        </div>
    </main>

<?php require __DIR__ . '/footer.php'; ?>

    <script src="../assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
