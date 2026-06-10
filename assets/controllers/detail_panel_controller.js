import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['panel', 'body', 'title'];

    #bsPanel = null;

    connect() {
        if (window.bootstrap) {
            this.#bsPanel = new window.bootstrap.Offcanvas(this.panelTarget);
        }
    }

    disconnect() {
        this.#bsPanel?.dispose();
    }

    async open(event) {
        event.preventDefault();
        const url   = event.currentTarget.dataset.url;
        const title = event.currentTarget.dataset.title ?? '';

        this.titleTarget.textContent = title;
        this.bodyTarget.innerHTML = `
            <div class="d-flex align-items-center justify-content-center" style="height:220px;">
                <div class="spinner-border spinner-border-sm text-secondary" role="status"></div>
            </div>`;
        this.#bsPanel?.show();

        try {
            const res  = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            const html = await res.text();
            const doc  = new DOMParser().parseFromString(html, 'text/html');
            const content = doc.getElementById('panel-content');
            this.bodyTarget.innerHTML = content
                ? content.innerHTML
                : '<p class="p-4 text-muted">No se pudo cargar el contenido.</p>';
        } catch {
            this.bodyTarget.innerHTML = '<p class="p-4 text-muted">Error al cargar el contenido.</p>';
        }
    }
}
