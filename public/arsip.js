const passwordToggle = document.querySelector('[data-toggle-password]');
if (passwordToggle) {
    const password = document.getElementById(passwordToggle.getAttribute('aria-controls'));
    passwordToggle.hidden = false;
    passwordToggle.addEventListener('click', () => {
        const visible = password.type === 'password';
        password.type = visible ? 'text' : 'password';
        passwordToggle.setAttribute('aria-pressed', String(visible));
    });
}

const menu = document.querySelector('.mobile-menu');
if (menu) {
    document.addEventListener('click', event => {
        if (!menu.contains(event.target)) menu.open = false;
    });
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && menu.open) {
            menu.open = false;
            menu.querySelector('summary').focus();
        }
    });
}

const archiveType = document.getElementById('archive_type');
if (archiveType) {
    const locationField = document.querySelector('[data-location-field]');
    const file = document.getElementById('file');
    function syncArchiveFields() {
        const physical = archiveType.value === 'fisik';
        locationField.hidden = !physical;
        const location = locationField.querySelector('input');
        location.required = physical;
        location.disabled = !physical;
        file.required = !physical && file.dataset.hasFile !== 'true';
    }
    archiveType.addEventListener('change', syncArchiveFields);
    syncArchiveFields();
}
