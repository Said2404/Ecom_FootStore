<?php

namespace App\Controller;

use App\Repository\ProductRepository;
use App\Repository\CategoryRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class CatalogController extends AbstractController
{
    #[Route('/catalogue', name: 'app_catalog')]
    public function catalog(Request $request, ProductRepository $productRepository, CategoryRepository $categoryRepository): Response
    {
        // Récupérer toutes les catégories avec eager loading
        $categories = $categoryRepository->findAll();

        // Récupérer la catégorie sélectionnée (si présente)
        $categoryId = $request->query->get('category');
        $selectedCategory = null;
        $products = [];

        if ($categoryId) {
            $selectedCategory = $categoryRepository->find($categoryId);
            if ($selectedCategory) {
                $products = $productRepository->findByCategory($selectedCategory);
            }
        } else {
            // Charger tous les produits avec eager loading des relations
            $products = $productRepository->findAllWithCategory();
        }

        return $this->render('catalog/index.html.twig', [
            'products' => $products,
            'categories' => $categories,
            'selectedCategory' => $selectedCategory,
        ]);
    }

    #[Route('/produit/{id}', name: 'app_product_detail')]
    public function detail(int $id, ProductRepository $productRepository): Response
    {
        $product = $productRepository->find($id);

        if (!$product) {
            throw $this->createNotFoundException('Produit non trouvé');
        }

        // Récupérer les produits similaires avec eager loading
        $similarProducts = $productRepository->findSimilar($product, 4);

        return $this->render('catalog/detail.html.twig', [
            'product' => $product,
            'similarProducts' => $similarProducts,
        ]);
    }
}
