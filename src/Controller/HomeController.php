<?php

namespace App\Controller;

use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(ProductRepository $productRepository): Response
    {
        return $this->render('home/index.html.twig', [
            'topProducts' => $productRepository->findByNameAndLimit('category.jerseys', 4),
        ]);
    }

    #[Route('/language/{locale}', name: 'app_set_language')]
    public function setLanguage(Request $request, string $locale): Response
    {
        if (!in_array($locale, ['fr', 'en'], true)) {
            $locale = 'fr';
        }

        $request->getSession()->set('_locale', $locale);

        $referer = $request->headers->get('referer');

        return $referer ? $this->redirect($referer) : $this->redirectToRoute('app_home');
    }
}
