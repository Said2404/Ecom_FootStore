<?php

namespace App\Controller\Admin;

use App\Entity\Product;
use App\Entity\Image;
use App\Enum\ProductStatus;
use App\Repository\ProductRepository;
use App\Repository\CategoryRepository;
use App\Repository\SizeRepository;
use App\Service\ImageUploadService;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/products', name: 'admin_product_')]
#[IsGranted('ROLE_ADMIN')]
class AdminProductController extends AbstractController
{
    #[Route('', name: 'index')]
    public function index(ProductRepository $productRepository, PaginatorInterface $paginator, Request $request): Response
    {
        $query = $productRepository->createQueryBuilder('p')
            ->leftJoin('p.category', 'c')
            ->addSelect('c')
            ->orderBy('p.id', 'DESC')
            ->getQuery();
        
        $products = $paginator->paginate(
            $query,
            $request->query->getInt('page', 1),
            15
        );

        return $this->render('admin/product/index.html.twig', [
            'products' => $products,
        ]);
    }

    #[Route('/new', name: 'new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        ProductRepository $productRepository,
        CategoryRepository $categoryRepository,
        SizeRepository $sizeRepository,
        ImageUploadService $imageUploadService
    ): Response {
        if ($request->isMethod('POST')) {
            $name_fr = $request->request->get('name_fr');
            $name_en = $request->request->get('name_en');
            $price = $request->request->get('price');
            $description_fr = $request->request->get('description_fr');
            $description_en = $request->request->get('description_en');
            $stock = $request->request->get('stock');
            $status = $request->request->get('status');
            $categoryId = $request->request->get('category');

            $category = $categoryRepository->find($categoryId);

            $product = new Product();
            $product->setNameFr($name_fr);
            $product->setNameEn($name_en);
            $product->setPrice($price);
            $product->setDescriptionFr($description_fr);
            $product->setDescriptionEn($description_en);
            $product->setStock((int) $stock);
            $product->calculateStatusFromStock(); // Auto-calculer le status basé sur le stock
            $product->setCategory($category);

            $productRepository->save($product, flush: true);

            // Gestion des images
            if ($request->files->has('images')) {
                $images = $request->files->get('images');
                foreach ($images as $imageFile) {
                    if ($imageFile && $imageFile->isValid()) {
                        $imagePath = $imageUploadService->uploadFile($imageFile);
                        $image = new Image();
                        $image->setUrl($imagePath);
                        $image->setProduct($product);
                        $product->addImage($image);
                    }
                }
            }

            // Gestion des URLs d'images
            $imageUrls = $request->request->all('image_urls');
            foreach ($imageUrls as $url) {
                if ($url && $imageUploadService->validateImageUrl($url)) {
                    $image = new Image();
                    $image->setUrl($url);
                    $image->setProduct($product);
                    $product->addImage($image);
                }
            }

            // Gestion des tailles
            $sizes = $request->request->all('sizes');
            foreach ($sizes as $sizeId) {
                if ($sizeId) {
                    $size = $sizeRepository->find($sizeId);
                    if ($size) {
                        $product->addSize($size);
                    }
                }
            }

            // Synchroniser le stock et le statut
            $product->synchronizeStockWithStatus();
            $productRepository->save($product, flush: true);

            $this->addFlash('success', 'message.product_created');
            return $this->redirectToRoute('admin_product_index');
        }

        $categories = $categoryRepository->findAll();
        $sizes = $sizeRepository->findAll();

        return $this->render('admin/product/new.html.twig', [
            'categories' => $categories,
            'sizes' => $sizes,
            'statuses' => ProductStatus::cases(),
        ]);
    }

    #[Route('/{id}/edit', name: 'edit', methods: ['GET', 'POST'])]
    public function edit(
        Product $product,
        Request $request,
        ProductRepository $productRepository,
        CategoryRepository $categoryRepository,
        SizeRepository $sizeRepository
    ): Response {
        if ($request->isMethod('POST')) {
            $product->setNameFr($request->request->get('name_fr'));
            $product->setNameEn($request->request->get('name_en'));
            $product->setPrice($request->request->get('price'));
            $product->setDescriptionFr($request->request->get('description_fr'));
            $product->setDescriptionEn($request->request->get('description_en'));
            $product->setStock((int) $request->request->get('stock'));
            $product->calculateStatusFromStock(); // Auto-calculer le status basé sur le stock
            
            $category = $categoryRepository->find($request->request->get('category'));
            $product->setCategory($category);

            // Gestion des tailles
            // D'abord, enlever toutes les tailles existantes
            foreach ($product->getSizes() as $size) {
                $product->removeSize($size);
            }
            
            // Ensuite, ajouter les tailles sélectionnées
            $sizeIds = $request->request->all('sizes');
            foreach ($sizeIds as $sizeId) {
                if ($sizeId) {
                    $size = $sizeRepository->find($sizeId);
                    if ($size) {
                        $product->addSize($size);
                    }
                }
            }

            // Synchroniser le stock et le statut
            $product->synchronizeStockWithStatus();
            $productRepository->save($product, flush: true);

            $this->addFlash('success', 'message.product_updated');
            return $this->redirectToRoute('admin_product_index');
        }

        $categories = $categoryRepository->findAll();
        $sizes = $sizeRepository->findAll();

        // Filtrer les tailles selon la catégorie du produit
        $categoryName = $product->getCategory() ? $product->getCategory()->getName() : '';
        
        if (stripos($categoryName, 'chaussure') !== false || stripos($categoryName, 'shoes') !== false) {
            // Tailles pour chaussures
            $sizes = $sizeRepository->findBy(['type' => 'shoe']);
        } elseif (stripos($categoryName, 'maillot') !== false || stripos($categoryName, 'clothing') !== false || stripos($categoryName, 'vêtement') !== false) {
            // Tailles pour vêtements
            $sizes = $sizeRepository->findBy(['type' => 'clothing']);
        } else {
            // Pour les autres catégories (accessoires, ballons), on affiche pas de tailles
            $sizes = [];
        }

        return $this->render('admin/product/edit.html.twig', [
            'product' => $product,
            'categories' => $categories,
            'sizes' => $sizes,
            'statuses' => ProductStatus::cases(),
        ]);
    }

    #[Route('/{id}', name: 'delete', methods: ['POST'])]
    public function delete(
        Product $product,
        ProductRepository $productRepository,
        Request $request
    ): Response {
        // Vérifier qu'il n'est pas utilisé dans une commande
        if ($product->getOrderItems()->count() > 0) {
            $this->addFlash('error', 'message.product_in_use');
            return $this->redirectToRoute('admin_product_index');
        }

        $productRepository->remove($product, flush: true);
        $this->addFlash('success', 'message.product_deleted');

        return $this->redirectToRoute('admin_product_index');
    }
}
