import Alpine from 'alpinejs';
import site from './site';

Alpine.data('site', site);

// The in-page editor registers a store that the page's markup uses, so it has to
// be there before Alpine reads the DOM. It is only ever loaded on /edit.
if (document.documentElement.classList.contains('cms-on')) {
    await import('./editor');
}

window.Alpine = Alpine;
Alpine.start();
