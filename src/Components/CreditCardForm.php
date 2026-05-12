<?php

namespace App\Components;

use App\Entity\CreditCard;
use App\Entity\User;
use App\Repository\CreditCardRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveAction;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\ComponentToolsTrait;
use Symfony\UX\LiveComponent\DefaultActionTrait;
use Symfony\Component\Routing\RouterInterface;

#[AsLiveComponent('credit_card_form')]
final class CreditCardForm extends AbstractController
{
    use ComponentToolsTrait;
    use DefaultActionTrait;

    #[LiveProp(writable: true)]
    public ?string $cardholderName = null;

    #[LiveProp(writable: true)]
    public ?string $cardNumber = null;

    #[LiveProp(writable: true)]
    public ?string $expiryMonth = null;

    #[LiveProp(writable: true)]
    public ?string $expiryYear = null;

    #[LiveProp(writable: true)]
    public ?string $cvv = null;

    #[LiveProp]
    public array $errors = [];

    #[LiveProp]
    public bool $success = false;

    #[LiveAction]
    public function validate(): void
    {
        $this->errors = [];

        // Validation manuelle des champs
        if (empty($this->cardholderName)) {
            $this->errors['cardholderName'] = 'Le nom du titulaire est requis';
        }

        if (empty($this->cardNumber) || !preg_match('/^\d{13,19}$/', str_replace(' ', '', $this->cardNumber ?? ''))) {
            $this->errors['cardNumber'] = 'Numéro de carte invalide (13-19 chiffres)';
        }

        if (empty($this->expiryMonth) || empty($this->expiryYear)) {
            $this->errors['expiry'] = 'La date d\'expiration est requise';
        } else {
            $month = (int) $this->expiryMonth;
            $year = (int) $this->expiryYear;
            $currentYear = (int) date('Y');
            $currentMonth = (int) date('m');

            if ($year < $currentYear || ($year === $currentYear && $month < $currentMonth)) {
                $this->errors['expiry'] = 'La carte a expiré';
            }

            if ($month < 1 || $month > 12) {
                $this->errors['expiryMonth'] = 'Mois invalide (01-12)';
            }
        }

        if (empty($this->cvv) || !preg_match('/^\d{3}$/', $this->cvv ?? '')) {
            $this->errors['cvv'] = 'CVV invalide (3 chiffres)';
        }
    }

    #[LiveAction]
    public function addCard(
        EntityManagerInterface $em,
        CreditCardRepository $creditCardRepository,
        RouterInterface $router
    ): RedirectResponse|null {
        // Valider d'abord
        $this->validate();

        if (empty($this->errors)) {
            /** @var User $user */
            $user = $this->getUser();

            // Créer la carte
            $creditCard = new CreditCard();
            $creditCard->setUser($user);
            $creditCard->setNumber(str_replace(' ', '', $this->cardNumber ?? ''));
            $creditCard->setExpirationDate("{$this->expiryMonth}/{$this->expiryYear}");
            $creditCard->setCvv($this->cvv);
            $creditCard->setCardholderName($this->cardholderName);

            // Si c'est la première carte, la marquer comme défaut
            if ($creditCardRepository->count(['user' => $user]) === 0) {
                $creditCard->setIsDefault(true);
            }

            $em->persist($creditCard);
            $em->flush();

            // Ajouter un flash message
            $this->addFlash('success', 'message.card_added');

            // Rediriger vers la liste des cartes
            return new RedirectResponse($router->generate('app_credit_cards_index'));
        }

        return null;
    }
}
