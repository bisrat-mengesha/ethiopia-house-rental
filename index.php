<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Houses - Ethiopia House Rental</title>
    <link rel="stylesheet" href="bootstrap-5.3.9-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/site.css">
    <link rel="stylesheet" href="css/property-listings.css">
</head>
<body>
<?php $page = 'index'; require __DIR__ . '/header.php'; ?>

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
                                    <option value="Addis Ababa - Bole">
                                    <option value="Addis Ababa - Kazanchis">
                                    <option value="Addis Ababa - CMC">
                                    <option value="Addis Ababa - Sarbet">
                                    <option value="Addis Ababa - Piassa">
                                    <option value="Addis Ababa - Summit">
                                    <option value="Addis Ababa - Yeka">
                                    <option value="Addis Ababa - Megenagna">
                                    <option value="Hawassa">
                                    <option value="Bahir Dar">
                                    <option value="Adama (Nazret)">
                                    <option value="Dire Dawa">
                                    <option value="Mekelle">
                                    <option value="Gondar">
                                    <option value="Bishoftu (Debre Zeyit)">
                                    <option value="Jimma">
                                    <option value="Jigjiga">
                                    <option value="Dessie">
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
                    <div class="col" data-bedrooms="2">
                        <a class="square-house-card details-link" href="house-details/house-detail.html">
                            <img src="owner/HouseOwnerAssets/MyHouse1.png" alt="Apartment in Bole, Addis Ababa" class="square-house-img">
                            <p class="square-house-title">Bole, Addis Ababa</p>
                            <p class="square-house-type">Apartment</p>
                            <p class="square-house-price">12,000 ETB/month</p>
                        </a>
                    </div>

                    <div class="col" data-bedrooms="1">
                        <a class="square-house-card details-link" href="house-details/house-detail-2.html">
                            <img src="owner/HouseOwnerAssets/MyHouse2.png" alt="Single room in Mekanisa, Addis Ababa" class="square-house-img">
                            <p class="square-house-title">Mekanisa, Addis Ababa</p>
                            <p class="square-house-type">Single Room</p>
                            <p class="square-house-price">8,000 ETB/month</p>
                        </a>
                    </div>

                    <div class="col" data-bedrooms="3">
                        <a class="square-house-card details-link" href="house-details/house-detail-3.html">
                            <img src="owner/HouseOwnerAssets/MyHouse3.png" alt="Apartment in Piassa, Addis Ababa" class="square-house-img">
                            <p class="square-house-title">Piassa, Addis Ababa</p>
                            <p class="square-house-type">Apartment</p>
                            <p class="square-house-price">60,000 ETB/month</p>
                        </a>
                    </div>

                    <div class="col" data-bedrooms="3">
                        <a class="square-house-card details-link" href="house-details/house-detail-4.html">
                            <img src="owner/HouseOwnerAssets/MyHouse4.png" alt="Family house in Sarbet, Addis Ababa" class="square-house-img">
                            <p class="square-house-title">Sarbet, Addis Ababa</p>
                            <p class="square-house-type">House</p>
                            <p class="square-house-price">35,000 ETB/month</p>
                        </a>
                    </div>

                    <div class="col" data-bedrooms="3">
                        <a class="square-house-card details-link" href="house-details/house-detail-5.html">
                            <img src="owner/HouseOwnerAssets/MyHouse5.png" alt="Compound house in CMC, Addis Ababa" class="square-house-img">
                            <p class="square-house-title">CMC, Addis Ababa</p>
                            <p class="square-house-type">Compound house</p>
                            <p class="square-house-price">45,000 ETB/month</p>
                        </a>
                    </div>

                    <div class="col" data-bedrooms="4">
                        <a class="square-house-card details-link" href="house-details/house-detail-6.html">
                            <img src="owner/HouseOwnerAssets/MyHouse6.png" alt="Modern villa in Kazanchis, Addis Ababa" class="square-house-img">
                            <p class="square-house-title">Kazanchis, Addis Ababa</p>
                            <p class="square-house-type">Villa</p>
                            <p class="square-house-price">75,000 ETB/month</p>
                        </a>
                    </div>
                </div>
            </section>
        </div>
    </main>

<?php require __DIR__ . '/footer.php'; ?>

    <script src="bootstrap-5.3.9-dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/house-search.js"></script>
</body>
</html>
