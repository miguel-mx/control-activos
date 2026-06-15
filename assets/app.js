import './stimulus_bootstrap.js';
import 'bootstrap/dist/css/bootstrap.min.css';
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

// Antes de iniciar cualquier navegación Turbo — cierra modales abiertos
document.addEventListener('turbo:before-visit', limpiarModales);
// Antes de tomar snapshot de caché — garantiza que el snapshot esté limpio
document.addEventListener('turbo:before-cache', limpiarModales);
// Antes de renderizar nueva página — limpieza defensiva
document.addEventListener('turbo:before-render', limpiarModales);
