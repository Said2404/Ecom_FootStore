<?php

namespace App\Controller;

use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/recherche')]
class SearchController extends AbstractController
{
    #[Route('', name: 'app_search')]
    public function search(Request $request, ProductRepository $productRepository): Response
    {
        $query = $request->query->get('q', '');
        $products = [];

        if (strlen($query) >= 2) {
            $products = $productRepository->searchByName($query);
        }

        return $this->render('search/index.html.twig', [
            'query' => $query,
            'products' => $products,
        ]);
    }

    #[Route('/api/autocomplete', name: 'app_search_api', methods: ['GET'])]
    public function autocomplete(Request $request, ProductRepository $productRepository): JsonResponse
    {
        $query = $request->query->get('query', '');

        if (strlen($query) < 2) {
            return new JsonResponse([]);
        }

        $products = $productRepository->searchByName($query);

        // Formater pour Autocomplete
        $results = array_map(function ($product) {
            return [
                'value' => $product->getId(),
                'text' => $product->getName(),
                'image' => $product->getImages()->count() > 0 
                    ? $product->getImages()[0]->getUrl() 
                    : 'https://via.placeholder.com/50',
                'price' => $product->getPrice(),
                'url' => $this->generateUrl('app_product_detail', ['id' => $product->getId()]),
            ];
        }, $products);

        return new JsonResponse($results);
    }
}
