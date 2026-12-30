// Filter the sample houses when the search form is submitted.
const searchForm = document.getElementById('house-search-form');
const listings = document.querySelectorAll('[data-bedrooms]');
const feedback = document.getElementById('search-feedback');
const count = document.getElementById('search-count');

searchForm.addEventListener('submit', function (event) {
    event.preventDefault();

    const area = document.getElementById('search-area').value.toLowerCase().trim();
    const words = area.split(/[\s,\-]+/).filter(Boolean);
    const minPrice = Number(document.getElementById('search-minprice').value) || 0;
    const maxValue = document.getElementById('search-maxprice').value;
    const maxPrice = maxValue === '' ? Infinity : Number(maxValue);
    const bedrooms = Number(document.getElementById('search-bedrooms').value) || 0;
    const type = document.getElementById('search-type').value.toLowerCase();
    let matches = 0;

    listings.forEach(function (listing) {
        const location = listing.querySelector('.square-house-title').textContent.toLowerCase();
        const houseType = listing.querySelector('.square-house-type').textContent.toLowerCase();
        const price = Number(listing.querySelector('.square-house-price').textContent.replace(/[^0-9]/g, ''));
        const rooms = Number(listing.dataset.bedrooms);
        const correctArea = words.every(function (word) { return location.includes(word); });
        const correctType = !type || (type === 'room' ? houseType.includes('room') : houseType === type);
        const correctBedrooms = !bedrooms || (bedrooms === 4 ? rooms >= 4 : rooms === bedrooms);
        const show = correctArea && correctType && correctBedrooms && price >= minPrice && price <= maxPrice;

        listing.hidden = !show;
        if (show) matches++;
    });

    count.textContent = matches === 1 ? '1 house found.' : matches + ' houses found.';
    feedback.hidden = false;
    const modal = bootstrap.Modal.getInstance(document.getElementById('filtersModal'));
    if (modal) modal.hide();
});

document.getElementById('clear-search').addEventListener('click', function () {
    searchForm.reset();
    listings.forEach(function (listing) { listing.hidden = false; });
    feedback.hidden = true;
});
