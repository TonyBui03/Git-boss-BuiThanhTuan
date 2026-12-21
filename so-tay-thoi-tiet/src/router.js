import { renderHome } from './views/home.js';
import { renderCity } from './views/city.js';

export function initRouter(rootEl) {
    function handleRoute() {
        const hash = window.location.hash || '#/';
        const cityMatch = hash.match(/^#\/city\/(\d+)$/);

        if (cityMatch) {
            renderCity(rootEl, cityMatch[1]);
        } else {
            renderHome(rootEl);
        }
    }

    window.addEventListener('hashchange', handleRoute);
    handleRoute();
}