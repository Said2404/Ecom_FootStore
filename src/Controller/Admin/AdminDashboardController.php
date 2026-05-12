<?php

namespace App\Controller\Admin;

use App\Repository\ProductRepository;
use App\Repository\OrderRepository;
use App\Repository\UserRepository;
use App\Repository\CategoryRepository;
use App\Enum\OrderStatus;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin', name: 'admin_')]
#[IsGranted('ROLE_ADMIN')]
class AdminDashboardController extends AbstractController
{
    /**
     * Fonction pour calculer les statistiques du dashboard
     */
    private function getStats(
        ProductRepository $productRepository,
        OrderRepository $orderRepository,
        UserRepository $userRepository,
        CategoryRepository $categoryRepository
    ): array {
        // Produits par catégorie
        $categories = $categoryRepository->findAll();
        $productsByCategory = [];
        foreach ($categories as $category) {
            $productsByCategory[] = [
                'name' => $category->getName(),
                'count' => $productRepository->count(['category' => $category]),
            ];
        }

        // Compte des statuts de produits
        $allProducts = $productRepository->findAll();
        $statusCounts = [
            'available' => 0,
            'out_of_stock' => 0,
            'pre_order' => 0,
        ];
        foreach ($allProducts as $product) {
            $statusCounts[$product->getStatus()->value]++;
        }

        // Commandes par mois (derniers 6 mois)
        $orders = $orderRepository->findLastOrders(100); // Récupère les 100 dernières commandes triées DESC
        $salesByMonth = [];
        
        for ($i = 5; $i >= 0; $i--) {
            $date = new \DateTime("-{$i} months");
            $monthKey = $date->format('Y-m');
            $salesByMonth[$monthKey] = 0;
        }

        // Calculer le total des revenus (toutes les commandes sauf cancelled)
        $totalRevenue = 0;
        foreach ($orders as $order) {
            if ($order->getStatus() !== OrderStatus::CANCELLED) {
                $total = $order->getTotalAmount() ?? 0;
                $totalRevenue += $total;
                
                // Ajouter au graphique si le mois existe
                $monthKey = $order->getCreatedAt()->format('Y-m');
                if (isset($salesByMonth[$monthKey])) {
                    $salesByMonth[$monthKey] += $total;
                }
            }
        }

        // Statistiques générales
        return [
            'total_products' => count($allProducts),
            'total_users' => $userRepository->count([]),
            'total_orders' => $orderRepository->count([]),
            'delivered_orders' => count(array_filter($orders, fn($o) => $o->getStatus() === OrderStatus::DELIVERED)),
            'total_revenue' => $totalRevenue,
            'products_available' => $statusCounts['available'] ?? 0,
            'products_out_of_stock' => $statusCounts['out_of_stock'] ?? 0,
            'products_pre_order' => $statusCounts['pre_order'] ?? 0,
            'latest_orders' => array_slice($orders, 0, 5),
            'products_by_category' => $productsByCategory,
            'sales_by_month' => $salesByMonth,
        ];
    }

    #[Route('/', name: 'dashboard')]
    public function dashboard(
        ProductRepository $productRepository,
        OrderRepository $orderRepository,
        UserRepository $userRepository,
        CategoryRepository $categoryRepository
    ): Response {
        $stats = $this->getStats($productRepository, $orderRepository, $userRepository, $categoryRepository);

        return $this->render('admin/dashboard.html.twig', [
            'stats' => $stats,
        ]);
    }

    /**
     * Endpoint API pour récupérer les stats en JSON (pour auto-refresh AJAX)
     */
    #[Route('/api/stats', name: 'api_stats', methods: ['GET'])]
    public function apiStats(
        ProductRepository $productRepository,
        OrderRepository $orderRepository,
        UserRepository $userRepository,
        CategoryRepository $categoryRepository
    ): JsonResponse {
        $stats = $this->getStats($productRepository, $orderRepository, $userRepository, $categoryRepository);
        
        // Formater les données pour JSON
        return $this->json([
            'total_products' => $stats['total_products'],
            'total_users' => $stats['total_users'],
            'total_orders' => $stats['total_orders'],
            'total_revenue' => round($stats['total_revenue'], 2),
            'products_available' => $stats['products_available'],
            'products_out_of_stock' => $stats['products_out_of_stock'],
            'products_pre_order' => $stats['products_pre_order'],
        ]);
    }
}
