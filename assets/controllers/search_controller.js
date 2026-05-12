import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['input', 'resultsContainer'];

    connect() {
        // Le contrôleur est connecté
    }

    async search(event) {
        const query = event.target.value.trim();

        // Nettoyer les anciens résultats
        if (this.hasResultsContainerTarget) {
            this.resultsContainerTarget.innerHTML = '';
        }

        // Moins de 2 caractères, ne rien faire
        if (query.length < 2) {
            return;
        }

        try {
            const response = await fetch(`/recherche/api/autocomplete?query=${encodeURIComponent(query)}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (!response.ok) {
                throw new Error('Erreur de recherche');
            }

            const results = await response.json();
            this.displayResults(results, query);
        } catch (error) {
            console.error('Erreur:', error);
        }
    }

    displayResults(results, query) {
        if (!this.hasResultsContainerTarget) {
            return;
        }

        // Si pas de résultats
        if (results.length === 0) {
            this.resultsContainerTarget.innerHTML = `
                <div class="list-group-item text-muted">
                    <i class="fas fa-search"></i> Aucun résultat pour "${query}"
                </div>
            `;
            return;
        }

        // Afficher les résultats
        const html = results.map(product => `
            <a href="${product.url}" class="list-group-item list-group-item-action">
                <div class="d-flex w-100 justify-content-between align-items-center">
                    <div class="flex-grow-1">
                        <h6 class="mb-1">${this.escapeHtml(product.text)}</h6>
                        <small class="text-muted">${product.price}€</small>
                    </div>
                    <img src="${product.image}" alt="${product.text}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                </div>
            </a>
        `).join('');

        this.resultsContainerTarget.innerHTML = `
            <div class="list-group">
                ${html}
            </div>
        `;
    }

    escapeHtml(text) {
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return text.replace(/[&<>"']/g, m => map[m]);
    }
}
