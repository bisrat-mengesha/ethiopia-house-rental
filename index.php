<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Houses - Ethiopia House Rental</title>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.purged.min.css">
    <link rel="stylesheet" href="assets/css/site.css">
    <link rel="stylesheet" href="assets/css/property-listings.css">
</head>
<body>
<?php $page = 'index'; require __DIR__ . '/includes/header.php'; ?>

    <main class="py-4">
        <div class="container">
            <section class="mb-5">
                <h1 class="visually-hidden">Find a House to Rent</h1>
                <form class="search-bar-wrap" id="house-search-form">
                    <div class="search-bar">
                        <div class="row g-2 align-items-center">
                            <div class="col-12 col-lg-4 search-bar-field">
                                <label class="search-bar-label" for="search-area">Area</label>
                                <input id="search-area" class="form-control" type="text" name="area" list="ethiopia-locations"
                                       placeholder="Bole, Hawassa, Bahir Dar, Adama">
                                <datalist id="ethiopia-locations">
                                    <?php
                                    $optionItems = [
                                        ['Addis Ababa - Bole', ''],
                                        ['Addis Ababa - Kazanchis', ''],
                                        ['Addis Ababa - CMC', ''],
                                        ['Addis Ababa - Sarbet', ''],
                                        ['Addis Ababa - Piassa', ''],
                                        ['Addis Ababa - Summit', ''],
                                        ['Addis Ababa - Yeka', ''],
                                        ['Addis Ababa - Megenagna', ''],
                                        ['Hawassa', ''],
                                        ['Bahir Dar', ''],
                                        ['Adama (Nazret)', ''],
                                        ['Dire Dawa', ''],
                                        ['Mekelle', ''],
                                        ['Gondar', ''],
                                        ['Bishoftu (Debre Zeyit)', ''],
                                        ['Jimma', ''],
                                        ['Jigjiga', ''],
                                        ['Dessie', ''],
                                    ];
                                    ?>
                                    <?php foreach ($optionItems as $option): ?>
                                        <option value="<?= htmlspecialchars($option[0], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($option[1], ENT_QUOTES, 'UTF-8') ?>
                                    <?php endforeach; ?>
                                </datalist>
                            </div>

                            <div class="col-12 col-lg-3 search-bar-field">
                                <label class="search-bar-label" for="search-maxprice">Max price (ETB)</label>
                                <input id="search-maxprice" class="form-control" type="number" name="maxprice" min="4000" step="any" placeholder="Any">
                            </div>

                            <div class="col-12 col-lg-2 search-bar-field search-bar-field-last">
                                <label class="search-bar-label" for="search-bedrooms">Bedrooms</label>
                                <select id="search-bedrooms" class="form-select" name="bedrooms">
                                    <option value="">Any</option>
                                    <option>1</option>
                                    <option>2</option>
                                    <option>3</option>
                                    <option value="4">4 or more</option>
                                </select>
                            </div>

                            <div class="col-12 col-lg-3 d-flex align-items-center justify-content-lg-end gap-2 mt-2 mt-lg-0">
                                <button type="button" class="btn filter-button" data-bs-toggle="modal" data-bs-target="#filtersModal">
                                    Filters
                                </button>
                                <button type="submit" class="btn primary-button search-button" aria-label="Search Houses">
                                    Go
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Filters Modal inside the same form -->
                    <div class="modal fade" id="filtersModal" tabindex="-1" aria-labelledby="filtersModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h2 class="modal-title fs-5" id="filtersModalLabel">Filters</h2>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="field-label" for="search-minprice">Minimum price (ETB):</label>
                                        <input id="search-minprice" class="form-control" type="number" name="minprice" min="4000" step="any" placeholder="4000 or more">
                                    </div>
                                    <div class="mb-2">
                                        <label class="field-label" for="search-type">House type:</label>
                                        <select id="search-type" class="form-select" name="type">
                                            <option value="">Any type</option>
                                            <option>Room</option>
                                            <option>Apartment</option>
                                            <option>House</option>
                                            <option value="compound house">Compound house</option>
                                            <option value="Villa">Villa</option>
                                        </select>
                                    </div>
                                    <p class="muted-text small mb-0">Set maximum price directly in the search bar above.</p>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Done</button>
                                    <button type="submit" class="btn primary-button">Search Houses</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </section>

            <section>
                <h2 class="h4 fw-bold mb-2">Stay in Addis Ababa</h2>
                <div id="search-feedback" class="mb-3" hidden>
                    <span id="search-count" role="status" aria-live="polite"></span>
                    <button type="button" class="btn outline-button btn-sm ms-2" id="clear-search">Clear search</button>
                </div>
                <div class="row row-cols-2 row-cols-md-3 g-4">
                    <?php
                    $houseItems = [
                        ['2', 'house-details/house-detail.php', 'assets/images/MyHouse1.png', 'Apartment in Bole, Addis Ababa', 'Bole, Addis Ababa', 'Apartment', '12,000 ETB/month', 'Rented'],
                        ['1', 'house-details/house-detail-2.php', 'assets/images/MyHouse2.png', 'Single room in Mekanisa, Addis Ababa', 'Mekanisa, Addis Ababa', 'Single Room', '8,000 ETB/month', 'Available'],
                        ['3', 'house-details/house-detail-3.php', 'assets/images/MyHouse3.png', 'Apartment in Piassa, Addis Ababa', 'Piassa, Addis Ababa', 'Apartment', '60,000 ETB/month', 'Rented'],
                        ['3', 'house-details/house-detail-4.php', 'assets/images/MyHouse4.png', 'Family house in Sarbet, Addis Ababa', 'Sarbet, Addis Ababa', 'House', '35,000 ETB/month', 'Available'],
                        ['3', 'house-details/house-detail-5.php', 'assets/images/MyHouse5.png', 'Compound house in CMC, Addis Ababa', 'CMC, Addis Ababa', 'Compound house', '45,000 ETB/month', 'Available'],
                        ['4', 'house-details/house-detail-6.php', 'assets/images/MyHouse6.png', 'Modern villa in Kazanchis, Addis Ababa', 'Kazanchis, Addis Ababa', 'Villa', '75,000 ETB/month', 'Available'],
                    ];
                    ?>
                    <?php foreach ($houseItems as $house): ?>
                        <div class="col" data-bedrooms="<?= htmlspecialchars($house[0], ENT_QUOTES, 'UTF-8') ?>">
                            <a class="square-house-card details-link" href="<?= htmlspecialchars($house[1], ENT_QUOTES, 'UTF-8') ?>">
                                <img src="<?= htmlspecialchars($house[2], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($house[3], ENT_QUOTES, 'UTF-8') ?>" class="square-house-img">
                                <p class="square-house-title"><?= htmlspecialchars($house[4], ENT_QUOTES, 'UTF-8') ?></p>
                                <p class="square-house-type"><?= htmlspecialchars($house[5], ENT_QUOTES, 'UTF-8') ?></p>
                                <p class="square-house-price"><?= htmlspecialchars($house[6], ENT_QUOTES, 'UTF-8') ?></p>
                                <?php if ($house[7] === 'Rented'): ?>
                                    <span class="badge text-bg-secondary">Rented</span>
                                <?php endif; ?>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        </div>
    </main>

<?php require __DIR__ . '/includes/footer.php'; ?>

    <script src="assets/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/house-search.js"></script>
</body>
</html>
