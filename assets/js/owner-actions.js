// Owner actions are placeholders until the backend is connected.
document.addEventListener('click', function (event) {
    const button = event.target.closest('[data-owner-action]');
    if (!button) return;

    const action = button.dataset.ownerAction;
    if (action === 'delete' && !window.confirm('Are you sure you want to delete this listing?')) {
        return;
    }

    const messages = {
        edit: 'Editing listings is coming soon.',
        delete: 'Deleting listings is coming soon. No listing was deleted.',
        view: 'Viewing tenant details is coming soon.'
    };
    window.alert(messages[action]);
});
