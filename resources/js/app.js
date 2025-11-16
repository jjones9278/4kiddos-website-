import './bootstrap';

import Alpine from 'alpinejs';
window.Alpine = Alpine;

// Custom behavior for the login form
document.addEventListener('DOMContentLoaded', () => {
    // Make sure the custom login button submits the Filament form
    const loginButton = document.querySelector('button[form="mountedTableAction"]');
    if (loginButton) {
        loginButton.addEventListener('click', (e) => {
            e.preventDefault();
            // Find the actual form
            const filamentForm = document.querySelector('form[wire\\:submit\\.prevent]');
            if (filamentForm) {
                // This will trigger Livewire's form submission
                const submitEvent = new Event('submit', { bubbles: true, cancelable: true });
                filamentForm.dispatchEvent(submitEvent);
            }
        });
    }
});

Alpine.start();