// Open the password tab linked from another page.
const passwordTab = window.location.hash === '#change-password'
    ? document.getElementById('change-password-tab')
    : document.getElementById('reset-password-tab');
bootstrap.Tab.getOrCreateInstance(passwordTab).show();

// Keep the link address in sync when the visitor changes tabs.
document.querySelectorAll('#password-help-tabs [data-bs-toggle="pill"]').forEach(function (tab) {
    tab.addEventListener('shown.bs.tab', function (event) {
        history.replaceState(null, '', event.target.getAttribute('data-bs-target'));
    });
});
