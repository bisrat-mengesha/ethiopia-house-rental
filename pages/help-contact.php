<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Help &amp; Contact - Ethiopia House Rental</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.purged.min.css">
    <link rel="stylesheet" href="../assets/css/site.css">
    <link rel="stylesheet" href="../assets/css/components.css">
</head>
<body>
<?php $page = 'help-contact'; require __DIR__ . '/../includes/header.php'; ?>

    <main class="py-5">
        <div class="container">
            <div class="reading-column">
                <p class="mb-3"><a href="../index.php">&larr; Back to home</a></p>
                <h1 class="h3 fw-bold mb-2">Help &amp; Contact</h1>
                <p class="muted-text mb-4">Find answers to common questions or contact our team for help.</p>

                <section id="faq" class="mb-5">
                    <h2 class="h4 fw-bold mb-3">Frequently Asked Questions</h2>
                    <div class="content-box mb-4">
                        <h3 class="h5 fw-bold mb-3">For tenants</h3>
                        <details class="mb-3" open>
                            <summary class="fw-semibold">How can I find a house?</summary>
                            <p class="mt-2 mb-0 muted-text">Use the search on the <a href="../index.php">home page</a> to filter homes by area, maximum price, type, and number of bedrooms.</p>
                        </details>
                        <details class="mb-3">
                            <summary class="fw-semibold">What identification do I need to register?</summary>
                            <p class="mt-2 mb-0 muted-text">The tenant registration form asks you to select a National ID (Fayda) or passport, enter its number, and upload an image or PDF.</p>
                        </details>
                        <details class="mb-3">
                            <summary class="fw-semibold">Are rental payments handled through this website?</summary>
                            <p class="mt-2 mb-0 muted-text">No. Tenants and owners arrange rent and deposit payments directly. The platform does not collect, hold, or track those payments. Keep a record of any payment you make.</p>
                        </details>
                        <details class="mb-3">
                            <summary class="fw-semibold">What should I do before paying for a rental?</summary>
                            <p class="mt-2 mb-0 muted-text">Verify the property and the owner's authority to rent it, and make sure you understand the agreement before paying. If something seems suspicious, <a href="#contact">contact us</a>.</p>
                        </details>
                        <details class="mb-0">
                            <summary class="fw-semibold">Where can I check my rental requests?</summary>
                            <p class="mt-2 mb-0 muted-text">Sign in to your tenant account and open My Requests to see their current status.</p>
                        </details>
                    </div>

                    <div class="content-box">
                        <h3 class="h5 fw-bold mb-3">For property owners and real estate organizations</h3>
                        <details class="mb-3" open>
                            <summary class="fw-semibold">How do I list a property?</summary>
                            <p class="mt-2 mb-0 muted-text">Sign in and open <a href="../owner/manage-listings.php">Manage Listings</a> to complete the Add New Listing form.</p>
                        </details>
                        <details class="mb-3">
                            <summary class="fw-semibold">What information is requested when registering as an owner?</summary>
                            <p class="mt-2 mb-0 muted-text">The registration form requests an ID or passport. Organizations can also provide their commercial license or registration number and TIN.</p>
                        </details>
                        <details class="mb-3">
                            <summary class="fw-semibold">How long does listing verification take?</summary>
                            <p class="mt-2 mb-0 muted-text">An administrator reviews new listings before they appear to tenants. Review times may vary.</p>
                        </details>
                        <details class="mb-0">
                            <summary class="fw-semibold">How do I respond to a rental request?</summary>
                            <p class="mt-2 mb-0 muted-text">Open Rental Requests in your owner account and choose Approve or Reject.</p>
                        </details>
                    </div>
                </section>

                <section id="contact" class="mb-4">
                    <h2 class="h4 fw-bold mb-2">Contact Us</h2>
                    <p class="muted-text mb-4">Have a question or problem? Write to us and we will get back to you as soon as possible, within 3 working days.</p>
                    <div class="content-box mb-4">
                        <h3 class="h5 fw-bold mb-3">Our Contact Information</h3>
                        <p class="mb-1">Email: info@ethiopiahouserental.com</p>
                        <p class="mb-1">Phone: +251 11 123 4567</p>
                        <p class="mb-1">Address: Addis Ababa, Ethiopia</p>
                        <p class="mb-1">Telegram: @ethiopiahouserental</p>
                        <p class="mb-0">Office Hours: 9:00 AM - 5:00 PM, Monday to Friday</p>
                    </div>
                    <div class="content-box">
                        <h3 class="h5 fw-bold mb-3">Send us a Message</h3>
                        <form action="#" method="post">
                            <div class="mb-3">
                                <label class="field-label" for="name">Name:</label>
                                <input class="form-control" type="text" id="name" name="name" required>
                            </div>
                            <div class="mb-3">
                                <label class="field-label" for="email">Email:</label>
                                <input class="form-control" type="email" id="email" name="email" required>
                            </div>
                            <div class="mb-3">
                                <label class="field-label" for="subject">Subject:</label>
                                <input class="form-control" type="text" id="subject" name="subject" required>
                            </div>
                            <div class="mb-3">
                                <label class="field-label" for="message">Message:</label>
                                <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
                            </div>
                            <button type="submit" class="btn primary-button">Send message</button>
                        </form>
                    </div>
                </section>
            </div>
        </div>
    </main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
    <script src="../assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
