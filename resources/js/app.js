

import Alpine from 'alpinejs';
import './pickup-scanner';
import './package-qr-share';
import './seller-live-search';
import './package-live-search';

window.Alpine = Alpine;

document.addEventListener('keydown', (event) => {
    if (event.key === 'Enter' && event.target instanceof HTMLElement && event.target.hasAttribute('data-prevent-enter-submit')) {
        event.preventDefault();
    }
}, true);

Alpine.start();
