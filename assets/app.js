import './stimulus_bootstrap.js';
import 'bootstrap/dist/css/bootstrap.min.css';
/*
 * Welcome to your app's main JavaScript file!
 *
 * This file will be included onto the page via the importmap() Twig function,
 * which should already be in your base.html.twig.
 */
import './styles/app.css';

function limpiarModales() {
    document.querySelectorAll('.modal.show').forEach(el => {
        el.classList.remove('show');
        el.style.display = '';
        el.setAttribute('aria-hidden', 'true');
        el.removeAttribute('aria-modal');
    });
    document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
    document.body.classList.remove('modal-open');
    document.body.style.removeProperty('overflow');
    document.body.style.removeProperty('padding-right');
}

// Antes de que Turbo tome el snapshot — evita que el backdrop quede en caché
document.addEventListener('turbo:before-cache', limpiarModales);

// Antes de renderizar la nueva página — limpieza defensiva
document.addEventListener('turbo:before-render', limpiarModales);
