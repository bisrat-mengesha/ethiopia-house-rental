<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Ethiopia House Rental</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.purged.min.css">
    <link rel="stylesheet" href="../assets/css/site.css">
    <link rel="stylesheet" href="../assets/css/components.css">
</head>
<body>
<?php require __DIR__ . '/header.php'; ?>

    <main class="py-4 py-md-5">
        <div class="container">
            <a class="d-inline-block mb-3" href="admin-dashboard.php">&larr; Back to dashboard</a>
            <h1 class="h3 fw-bold mb-1">Manage Registered Users</h1>
            <p class="muted-text mb-4">View and manage tenant and house owner accounts.</p>

            <section class="content-box mb-4">
                <h2 class="h5 fw-bold mb-3">Search and Filter Users</h2>
                <form action="#" method="get">
                    <div class="row g-3 align-items-end">
                        <div class="col-12 col-md-4">
                            <label class="field-label" for="search">Search by Name or User ID:</label>
                            <input class="form-control" type="search" id="search" name="search">
                        </div>

                        <div class="col-12 col-md-3">
                            <label class="field-label" for="role">User Role:</label>
                            <select class="form-select" id="role" name="role">
                                <option value="">All Roles</option>
                                <option value="tenant">Tenant</option>
                                <option value="owner">House Owner</option>
                            </select>
                        </div>

                        <div class="col-12 col-md-3">
                            <label class="field-label" for="status">Account Status:</label>
                            <select class="form-select" id="status" name="status">
                                <option value="">All Statuses</option>
                                <option value="active">Active</option>
                                <option value="suspended">Suspended</option>
                            </select>
                        </div>

                        <div class="col-12 col-md-2 d-flex gap-2">
                            <button type="submit" class="btn primary-button btn-sm">Search Users</button>
                            <button type="reset" class="btn btn-light border btn-sm">Clear Filters</button>
                        </div>
                    </div>
                </form>
            </section>

            <section class="mb-4">
                <h2 class="h5 fw-bold mb-3">Registered Users</h2>
                <div class="table-card">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>User ID</th>
                                    <th>Full Name</th>
                                    <th>Role</th>
                                    <th>Phone</th>
                                    <th>Email</th>
                                    <th>Account Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>U001</td>
                                    <td>Dereje Kebede</td>
                                    <td>House Owner</td>
                                    <td>0911000001</td>
                                    <td>dereje@example.com</td>
                                    <td><span class="badge text-bg-success">Active</span></td>
                                </tr>
                                <tr>
                                    <td>U002</td>
                                    <td>Abebe Kebede</td>
                                    <td>Tenant</td>
                                    <td>+251 912 345 678</td>
                                    <td>abebe.kebede@example.com</td>
                                    <td><span class="badge text-bg-success">Active</span></td>
                                </tr>
                                <tr>
                                    <td>U003</td>
                                    <td>Dawit Alemu</td>
                                    <td>Tenant</td>
                                    <td>0979880657</td>
                                    <td>dawit@example.com</td>
                                    <td><span class="badge text-bg-success">Active</span></td>
                                </tr>
                                <tr>
                                    <td>U004</td>
                                    <td>Marta Tesfaye</td>
                                    <td>Tenant</td>
                                    <td>0911000004</td>
                                    <td>marta@example.com</td>
                                    <td><span class="badge text-bg-danger">Suspended</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <div class="row g-4">
                <div class="col-12 col-md-6">
                    <section class="summary-card">
                        <h2 class="h5 fw-bold mb-3">User Account Management</h2>
                        <ul class="mb-0 d-grid gap-1">
                            <li>View registered user information.</li>
                            <li>Review tenant and house owner accounts.</li>
                            <li>Suspend accounts that violate system rules.</li>
                            <li>Reactivate suspended accounts when appropriate.</li>
                            <li>Identify suspicious user activities.</li>
                            <li>Review user account complaints.</li>
                        </ul>
                    </section>
                </div>

                <div class="col-12 col-md-6">
                    <section class="summary-card">
                        <h2 class="h5 fw-bold mb-3">Account Management Guidelines</h2>
                        <ol class="mb-0 d-grid gap-1">
                            <li>Review the user's registration information.</li>
                            <li>Check the user's account status.</li>
                            <li>Investigate reported account problems.</li>
                            <li>Take appropriate action according to system rules.</li>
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
