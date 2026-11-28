'use strict';
document.addEventListener('click', event => {
    const trigger = event.target.closest('[data-dialog]');
    if (trigger) {
        const dialog = document.getElementById(trigger.dataset.dialog);
        dialog.showModal();
    }
    const close = event.target.closest('[data-close], [data-finish]');
    if (close) close.closest('dialog').close();
    if (event.target.closest('[data-finish]')) {
        const feedback = document.querySelector('.feedback');
        feedback.hidden = false;
    }
});
