// Ask before deleting. Cancel stops the form from being sent.
document.querySelectorAll('.delete-form').forEach(function (form) {
    form.addEventListener('submit', function (e) {
        if (!confirm('Delete "' + form.dataset.name + '"? This cannot be undone.')) {
            e.preventDefault();
        }
    });
});
