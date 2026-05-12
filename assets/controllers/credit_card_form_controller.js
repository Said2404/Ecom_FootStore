import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['cardholderName', 'cardNumber', 'expiryMonth', 'expiryYear', 'cvv'];

    updateField(event) {
        // Les données sont mises à jour automatiquement via Stimulus
        console.log('Field updated:', event.target.id, event.target.value);
    }

    validate(event) {
        event.preventDefault();
        // Récupérer les valeurs des champs
        const data = {
            cardholderName: document.getElementById('cardholderName')?.value || '',
            cardNumber: document.getElementById('cardNumber')?.value || '',
            expiryMonth: document.getElementById('expiryMonth')?.value || '',
            expiryYear: document.getElementById('expiryYear')?.value || '',
            cvv: document.getElementById('cvv')?.value || '',
        };

        console.log('Validating:', data);
        // La validation est faite côté Live Component
    }

    async submit(event) {
        event.preventDefault();
        // Appeler l'action addCard du Live Component
        const button = event.target;
        button.disabled = true;
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> En cours...';

        try {
            // La soumission est gérée par le Live Component
            console.log('Form submitted to Live Component');
        } catch (error) {
            console.error('Erreur lors de l\'ajout de la carte:', error);
            button.disabled = false;
            button.innerHTML = '<i class="fas fa-save"></i> Ajouter la carte';
        }
    }
}
