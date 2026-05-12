import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['addButton', 'cartCount', 'cartTotal', 'cartContainer'];
    static values = {
        productId: Number,
    };

    connect() {
        // Le contrôleur est connecté
    }

    async addToCart(event) {
        event.preventDefault();

        const quantity = this.quantityInput?.value || 1;
        const productId = this.productIdValue;

        try {
            const response = await fetch(`/panier/api/ajouter/${productId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: `quantity=${quantity}`,
            });

            if (!response.ok) {
                throw new Error('Erreur lors de l\'ajout au panier');
            }

            const data = await response.json();

            if (data.success) {
                // Mettre à jour le compte du panier
                this.updateCartUI(data);
                this.showNotification('Produit ajouté au panier!', 'success');
            } else {
                this.showNotification(data.error, 'error');
            }
        } catch (error) {
            console.error('Erreur:', error);
            this.showNotification('Erreur lors de l\'ajout au panier', 'error');
        }
    }

    async removeFromCart(event) {
        event.preventDefault();
        const cartKey = event.currentTarget.dataset.cartKey;

        try {
            const response = await fetch(`/panier/api/retirer/${encodeURIComponent(cartKey)}`, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (!response.ok) {
                throw new Error('Erreur lors de la suppression');
            }

            const data = await response.json();

            if (data.success) {
                // Recharger la page pour afficher les changements
                location.reload();
            } else {
                alert(data.error || 'Erreur lors de la suppression');
            }
        } catch (error) {
            console.error('Erreur:', error);
            alert('Erreur lors de la suppression du produit');
        }
    }

    updateCartUI(data) {
        // Mettre à jour le nombre d'articles
        if (this.hasCartCountTarget) {
            this.cartCountTarget.textContent = data.cart_count;
            // Animation
            this.cartCountTarget.classList.add('animate-bounce');
            setTimeout(() => {
                this.cartCountTarget.classList.remove('animate-bounce');
            }, 500);
        }

        // Mettre à jour le total
        if (this.hasCartTotalTarget) {
            this.cartTotalTarget.textContent = data.cart_total.toFixed(2) + ' €';
        }
    }

    showNotification(message, type = 'info') {
        const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
        const alert = document.createElement('div');
        alert.className = `alert ${alertClass} alert-dismissible fade show`;
        alert.role = 'alert';
        alert.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;

        // Insérer après la navbar
        const navbar = document.querySelector('nav');
        if (navbar) {
            navbar.insertAdjacentElement('afterend', alert);
        } else {
            document.body.insertAdjacentElement('afterbegin', alert);
        }

        // Supprimer après 4 secondes
        setTimeout(() => {
            alert.remove();
        }, 4000);
    }

    get quantityInput() {
        return this.element.querySelector('[name="quantity"]');
    }

    increaseQty(event) {
        event.preventDefault();
        const input = this.quantityInput;
        if (input) {
            input.value = Math.max(1, parseInt(input.value) + 1);
        }
    }

    decreaseQty(event) {
        event.preventDefault();
        const input = this.quantityInput;
        if (input) {
            input.value = Math.max(1, parseInt(input.value) - 1);
        }
    }
}
