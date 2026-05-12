<?php

namespace App\Controller;

use App\Entity\Address;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
class AddressController extends AbstractController
{
    #[Route('/mon-compte/adresses', name: 'app_address_index')]
    public function index(): Response
    {
        /** @var User $user */
        $user = $this->getUser();
        $addresses = $user->getAddresses();

        return $this->render('address/index.html.twig', [
            'addresses' => $addresses,
        ]);
    }

    #[Route('/mon-compte/adresse/ajouter', name: 'app_address_add')]
    public function add(Request $request, EntityManagerInterface $em): Response
    {
        $address = new Address();
        $address->setUser($this->getUser());

        if ($request->isMethod('POST')) {
            $address->setStreet($request->request->get('street'));
            $address->setPostalCode($request->request->get('postalCode'));
            $address->setCity($request->request->get('city'));
            $address->setCountry($request->request->get('country', 'France'));

            $em->persist($address);
            $em->flush();

            $this->addFlash('success', 'Adresse ajoutée avec succès');

            // Si on vient du checkout, revenir là-bas
            $referer = $request->headers->get('referer');
            if (strpos($referer, '/commander') !== false) {
                return $this->redirectToRoute('app_checkout');
            }

            return $this->redirectToRoute('app_address_index');
        }

        return $this->render('address/add.html.twig', [
            'address' => $address,
        ]);
    }

    #[Route('/mon-compte/adresse/{id}/modifier', name: 'app_address_edit')]
    public function edit(int $id, Request $request, EntityManagerInterface $em): Response
    {
        $address = $em->getRepository(Address::class)->find($id);

        if (!$address || $address->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        if ($request->isMethod('POST')) {
            $address->setStreet($request->request->get('street'));
            $address->setPostalCode($request->request->get('postalCode'));
            $address->setCity($request->request->get('city'));
            $address->setCountry($request->request->get('country'));

            $em->flush();

            $this->addFlash('success', 'Adresse modifiée avec succès');
            return $this->redirectToRoute('app_address_index');
        }

        return $this->render('address/edit.html.twig', [
            'address' => $address,
        ]);
    }

    #[Route('/mon-compte/adresse/{id}/supprimer', name: 'app_address_delete', methods: ['POST'])]
    public function delete(int $id, EntityManagerInterface $em): Response
    {
        $address = $em->getRepository(Address::class)->find($id);

        if (!$address || $address->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        $em->remove($address);
        $em->flush();

        $this->addFlash('success', 'Adresse supprimée');
        return $this->redirectToRoute('app_address_index');
    }
}
