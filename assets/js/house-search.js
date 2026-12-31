// Filter the sample houses using the search form and category buttons.
const searchForm = document.getElementById('house-search-form');
const listings = document.querySelectorAll('[data-bedrooms]');
const categoryButtons = document.querySelectorAll('[data-category]');
const feedback = document.getElementById('search-feedback');
const count = document.getElementById('search-count');
let category = 'all';
let filters = readFilters();

function readFilters() {
    return {
        area: document.getElementById('search-area').value.toLowerCase().trim(),
        minPrice: Number(document.getElementById('search-minprice').value) || 0,
        maxPrice: document.getElementById('search-maxprice').value === ''
            ? Infinity : Number(document.getElementById('search-maxprice').value),
        bedrooms: Number(document.getElementById('search-bedrooms').value) || 0,
        type: document.getElementById('search-type').value.toLowerCase()
    };
}

function matchesType(houseType, selectedType) {
    if (!selectedType || selectedType === 'all') return true;
    if (selectedType === 'room') return houseType === 'single room' || houseType === 'room';
    return houseType === selectedType;
}

function showListings() {
    const words = filters.area.split(/[\s,\-]+/).filter(Boolean);
    let matches = 0;

    listings.forEach(function (listing) {
        const location = listing.querySelector('.square-house-title').textContent.toLowerCase();
        const houseType = listing.querySelector('.square-house-type').textContent.toLowerCase();
        const price = Number(listing.querySelector('.square-house-price').textContent.replace(/[^0-9]/g, ''));
        const rooms = Number(listing.dataset.bedrooms);
        const correctArea = words.every(function (word) { return location.includes(word); });
        const correctBedrooms = !filters.bedrooms || (filters.bedrooms === 4 ? rooms >= 4 : rooms === filters.bedrooms);
        const show = correctArea && correctBedrooms &&
            matchesType(houseType, category) && matchesType(houseType, filters.type) &&
            price >= filters.minPrice && price <= filters.maxPrice;

        listing.hidden = !show;
        if (show) matches++;
    });

    count.textContent = matches === 1 ? '1 house found.' : matches + ' houses found.';
    feedback.hidden = false;
}

function selectCategory(selected) {
    category = selected.toLowerCase();
    categoryButtons.forEach(function (button) {
        const active = button.dataset.category.toLowerCase() === category;
        button.classList.toggle('active', active);
        button.setAttribute('aria-pressed', String(active));
    });
}

categoryButtons.forEach(function (button) {
    button.addEventListener('click', function () {
        selectCategory(button.dataset.category);
        showListings();
    });
});

searchForm.addEventListener('submit', function (event) {
    event.preventDefault();
    filters = readFilters();
    showListings();
    const modal = bootstrap.Modal.getInstance(document.getElementById('filtersModal'));
    if (modal) modal.hide();
});

document.getElementById('clear-search').addEventListener('click', function () {
    searchForm.reset();
    filters = readFilters();
    selectCategory('all');
    listings.forEach(function (listing) { listing.hidden = false; });
    feedback.hidden = true;
});
