<?php

namespace App\Controller;

use App\Entity\CreditCard;
use App\Entity\User;
use App\Repository\CreditCardRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/mon-compte/cartes', name: 'app_credit_cards_')]
#[IsGranted('ROLE_USER')]
class CreditCardController extends AbstractController
{
    #[Route('', name: 'index')]
    public function index(CreditCardRepository $creditCardRepository): Response
    {
        $user = $this->getUser();
        $cards = $creditCardRepository->findBy(['user' => $user], ['createdAt' => 'DESC']);

        return $this->render('credit_card/index.html.twig', [
            'cards' => $cards,
        ]);
    }

    #[Route('/ajouter', name: 'add', methods: ['GET', 'POST'])]
    public function add(Request $request, CreditCardRepository $creditCardRepository, EntityManagerInterface $em): Response
    {
        // Build form array for manual form handling
        $formData = [
            'cardholderName' => '',
            'cardNumber' => '',
            'expiryMonth' => '',
            'expiryYear' => '',
            'cvv' => '',
            'isDefault' => false,
        ];

        if ($request->isMethod('POST')) {
            $data = $request->request->all();
            
            /** @var User $user */
            $user = $this->getUser();
            
            $card = new CreditCard();
            $card->setUser($user);
            $card->setNumber(str_replace(' ', '', $data['cardNumber'] ?? ''));
            $card->setCvv($data['cvv'] ?? '');
            // Combine month and year into MM/YY format
            $expirationDate = ($data['expiryMonth'] ?? '00') . '/' . (substr($data['expiryYear'] ?? '2025', -2));
            $card->setExpirationDate($expirationDate);
            $card->setIsDefault($data['isDefault'] ?? false);

            // If this is the first card, make it default
            $existingCards = $creditCardRepository->findBy(['user' => $user]);
            if (empty($existingCards)) {
                $card->setIsDefault(true);
            }

            $em->persist($card);
            $em->flush();

            $this->addFlash('success', 'message.card_added');
            return $this->redirectToRoute('app_credit_cards_index');
        }

        return $this->render('credit_card/add.html.twig', [
            'formData' => $formData,
        ]);
    }

    #[Route('/{id}/modifier', name: 'edit', methods: ['GET', 'POST'], requirements: ['id' => '\d+'])]
    public function edit(int $id, Request $request, CreditCardRepository $creditCardRepository, EntityManagerInterface $em): Response
    {
        $card = $creditCardRepository->find($id);
        /** @var User $user */
        $user = $this->getUser();

        if (!$card || $card->getUser() !== $user) {
            throw $this->createAccessDeniedException('Vous n\'avez pas accès à cette carte.');
        }

        if ($request->isMethod('POST')) {
            $data = $request->request->all();
            
            $card->setCvv($data['cvv'] ?? $card->getCvv());
            // Combine month and year into MM/YY format
            $expirationDate = ($data['expiryMonth'] ?? '00') . '/' . (substr($data['expiryYear'] ?? '2025', -2));
            $card->setExpirationDate($expirationDate);
            $card->setIsDefault($data['isDefault'] ?? false);

            $em->flush();

            $this->addFlash('success', 'message.card_modified');
            return $this->redirectToRoute('app_credit_cards_index');
        }

        return $this->render('credit_card/edit.html.twig', [
            'card' => $card,
        ]);
    }

    #[Route('/{id}/supprimer', name: 'delete', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function delete(int $id, CreditCardRepository $creditCardRepository, EntityManagerInterface $em): Response
    {
        $card = $creditCardRepository->find($id);
        /** @var User $user */
        $user = $this->getUser();

        if (!$card || $card->getUser() !== $user) {
            throw $this->createAccessDeniedException('Vous n\'avez pas accès à cette carte.');
        }

        $em->remove($card);
        $em->flush();

        $this->addFlash('success', 'message.card_deleted');
        return $this->redirectToRoute('app_credit_cards_index');
    }

    #[Route('/{id}/defaut', name: 'set_default', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function setDefault(int $id, CreditCardRepository $creditCardRepository, EntityManagerInterface $em): Response
    {
        $card = $creditCardRepository->find($id);
        /** @var User $user */
        $user = $this->getUser();

        if (!$card || $card->getUser() !== $user) {
            throw $this->createAccessDeniedException('Vous n\'avez pas accès à cette carte.');
        }

        // Unset all other default cards
        $otherCards = $creditCardRepository->findBy(['user' => $user]);
        foreach ($otherCards as $otherCard) {
            $otherCard->setIsDefault(false);
        }

        // Set this card as default
        $card->setIsDefault(true);
        $em->flush();

        $this->addFlash('success', 'message.card_default');
        return $this->redirectToRoute('app_credit_cards_index');
    }
}
