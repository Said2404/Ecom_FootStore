<?php

namespace App\Controller;

use App\Entity\CreditCard;
use App\Form\CreditCardType;
use App\Repository\CreditCardRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/cartes-bancaires')]
#[IsGranted('ROLE_USER')]
class CardsManagementController extends AbstractController
{
    #[Route('', name: 'app_cards_management')]
    public function index(CreditCardRepository $creditCardRepository): Response
    {
        $user = $this->getUser();
        $cards = $creditCardRepository->findBy(['user' => $user], ['createdAt' => 'DESC']);

        return $this->render('cards/index.html.twig', [
            'cards' => $cards,
        ]);
    }

    #[Route('/ajouter', name: 'app_cards_add', methods: ['GET', 'POST'])]
    public function add(Request $request, CreditCardRepository $creditCardRepository, EntityManagerInterface $em): Response
    {
        $creditCard = new CreditCard();
        $form = $this->createForm(CreditCardType::class, $creditCard);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $user = $this->getUser();
            $creditCard->setUser($user);

            // Si c'est la première carte, la mettre par défaut
            $existingCards = $creditCardRepository->findBy(['user' => $user]);
            if (empty($existingCards)) {
                $creditCard->setIsDefault(true);
            }

            $em->persist($creditCard);
            $em->flush();

            $this->addFlash('success', 'message.card_added');
            return $this->redirectToRoute('app_cards_management');
        }

        return $this->render('cards/add.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}/supprimer', name: 'app_cards_delete', methods: ['POST'])]
    public function delete(int $id, CreditCardRepository $creditCardRepository, EntityManagerInterface $em): Response
    {
        $user = $this->getUser();
        $card = $creditCardRepository->find($id);

        if (!$card || $card->getUser() !== $user) {
            throw $this->createAccessDeniedException('Accès refusé');
        }

        $em->remove($card);
        $em->flush();

        $this->addFlash('success', 'message.card_deleted');
        return $this->redirectToRoute('app_cards_management');
    }

    #[Route('/{id}/par-defaut', name: 'app_cards_set_default', methods: ['POST'])]
    public function setDefault(int $id, CreditCardRepository $creditCardRepository, EntityManagerInterface $em): Response
    {
        $user = $this->getUser();
        $card = $creditCardRepository->find($id);

        if (!$card || $card->getUser() !== $user) {
            throw $this->createAccessDeniedException('Accès refusé');
        }

        // Retirer la valeur par défaut de toutes les cartes
        $allCards = $creditCardRepository->findBy(['user' => $user]);
        foreach ($allCards as $c) {
            $c->setIsDefault(false);
        }

        // Définir la nouvelle carte par défaut
        $card->setIsDefault(true);
        $em->flush();

        $this->addFlash('success', 'message.card_default');
        return $this->redirectToRoute('app_cards_management');
    }
}
