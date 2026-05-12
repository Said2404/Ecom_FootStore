<?php

namespace App\Controller;

use App\Service\CartService;
use App\Repository\ProductRepository;
use App\Entity\Order;
use App\Entity\OrderItem;
use App\Enum\OrderStatus;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/panier')]
class CartController extends AbstractController
{
    #[Route('', name: 'app_cart')]
    public function index(CartService $cartService): Response
    {
        $cart = $cartService->getCartWithProducts();
        
        $total = $cartService->getCartTotal();
        $cartCount = $cartService->getCartCount();

        return $this->render('cart/index.html.twig', [
            'cart' => $cart,
            'total' => $total,
            'cartCount' => $cartCount,
        ]);
    }

    #[Route('/api/ajouter/{productId}', name: 'app_cart_add_api', methods: ['POST'])]
    public function addApi(int $productId, Request $request, CartService $cartService, ProductRepository $productRepository): JsonResponse
    {
        try {
            // Démarrer la session si elle n'est pas démarrée
            if (!$request->hasSession()) {
                $request->setSession($request->getSession());
            }
            $session = $request->getSession();
            if (!$session->isStarted()) {
                $session->start();
            }

            $product = $productRepository->find($productId);
            if (!$product) {
                return new JsonResponse(['error' => 'Produit non trouvé'], 404);
            }

            $quantity = $request->request->getInt('quantity', 1);
            $size = $request->request->get('size');
            
            $cartService->addToCart($productId, $quantity, $size);

            return new JsonResponse([
                'success' => true,
                'message' => 'Produit ajouté au panier',
                'cart_count' => $cartService->getCartCount(),
                'cart_total' => $cartService->getCartTotal(),
            ]);
        } catch (\Exception $e) {
            return new JsonResponse(['error' => $e->getMessage()], 400);
        }
    }

    #[Route('/api/retirer/{cartKey}', name: 'app_cart_remove_api', methods: ['POST'])]
    public function removeApi(string $cartKey, Request $request, CartService $cartService): JsonResponse
    {
        try {
            // Démarrer la session si elle n'est pas démarrée
            if (!$request->hasSession()) {
                $request->setSession($request->getSession());
            }
            $session = $request->getSession();
            if (!$session->isStarted()) {
                $session->start();
            }

            $cartService->removeFromCart($cartKey);
            return new JsonResponse([
                'success' => true,
                'message' => 'Produit retiré du panier',
                'cart_count' => $cartService->getCartCount(),
                'cart_total' => $cartService->getCartTotal(),
            ]);
        } catch (\Exception $e) {
            return new JsonResponse(['error' => $e->getMessage()], 400);
        }
    }

    #[Route('/api/infos', name: 'app_cart_info', methods: ['GET'])]
    public function getCartInfo(CartService $cartService): JsonResponse
    {
        return new JsonResponse([
            'count' => $cartService->getCartCount(),
            'total' => $cartService->getCartTotal(),
            'cart' => $cartService->getCart(),
        ]);
    }

    #[Route('/ajouter/{productId}', name: 'app_cart_add', methods: ['POST'])]
    public function add(int $productId, Request $request, CartService $cartService): Response
    {
        $quantity = $request->request->getInt('quantity', 1);
        $size = $request->request->get('size');
        
        try {
            $cartService->addToCart($productId, $quantity, $size);
            $this->addFlash('success', 'message.product_added');
        } catch (\Exception $e) {
            $this->addFlash('error', 'message.cart_error');
        }

        return $this->redirect($request->headers->get('referer', $this->generateUrl('app_catalog')));
    }

    #[Route('/retirer/{cartKey}', name: 'app_cart_remove', methods: ['POST', 'GET'])]
    public function remove(string $cartKey, CartService $cartService): Response
    {
        $cartService->removeFromCart($cartKey);
        $this->addFlash('success', 'message.product_removed');

        return $this->redirectToRoute('app_cart');
    }

    #[Route('/modifier/{cartKey}', name: 'app_cart_update', methods: ['POST'])]
    public function update(string $cartKey, Request $request, CartService $cartService): Response
    {
        $quantity = $request->request->getInt('quantity', 1);
        
        $cartService->updateQuantity($cartKey, $quantity);
        $this->addFlash('success', 'message.quantity_updated');

        return $this->redirectToRoute('app_cart');
    }

    #[Route('/vider', name: 'app_cart_clear', methods: ['POST', 'GET'])]
    public function clear(CartService $cartService): Response
    {
        $cartService->clearCart();
        $this->addFlash('success', 'message.cart_cleared');

        return $this->redirectToRoute('app_catalog');
    }

    #[Route('/commander', name: 'app_checkout', methods: ['GET', 'POST'])]
    public function checkout(Request $request, CartService $cartService, ProductRepository $productRepository, EntityManagerInterface $em): Response
    {
        // Vérifier que l'utilisateur est connecté
        if (!$this->getUser()) {
            $this->addFlash('error', 'message.login_required');
            return $this->redirectToRoute('app_login');
        }

        $cart = $cartService->getCart();
        
        if (empty($cart)) {
            $this->addFlash('error', 'message.empty_cart');
            return $this->redirectToRoute('app_cart');
        }

        if ($request->isMethod('POST')) {
            // Créer la commande
            $order = new Order();
            $order->setUser($this->getUser());
            $order->setReference(uniqid('CMD-'));
            $order->setCreatedAt(new \DateTimeImmutable());
            $order->setStatus(OrderStatus::PENDING);

            $totalPrice = 0;

            // Ajouter les produits à la commande
            foreach ($cart as $productId => $item) {
                $product = $productRepository->find($productId);
                
                if (!$product) {
                    $this->addFlash('error', 'message.product_not_found');
                    return $this->redirectToRoute('app_cart');
                }

                // Vérifier le stock
                if ($product->getStock() < $item['quantity']) {
                    $this->addFlash('error', 'message.insufficient_stock');
                    return $this->redirectToRoute('app_cart');
                }

                // Créer l'OrderItem
                $orderItem = new OrderItem();
                $orderItem->setOrder($order);
                $orderItem->setProduct($product);
                $orderItem->setQuantity($item['quantity']);
                $orderItem->setProductPrice($item['price']);

                $order->addOrderItem($orderItem);
                
                // Mettre à jour le stock
                $product->setStock($product->getStock() - $item['quantity']);
                
                $totalPrice += $item['price'] * $item['quantity'];

                $em->persist($product);
                $em->persist($orderItem);
            }

            $em->persist($order);
            $em->flush();

            // Vider le panier
            $cartService->clearCart();

            $this->addFlash('success', 'message.order_placed');
            
            return $this->redirectToRoute('app_orders_show', ['id' => $order->getId()]);
        }

        return $this->render('cart/checkout.html.twig', [
            'cart' => $cart,
            'total' => $cartService->getCartTotal(),
            'user' => $this->getUser(),
        ]);
    }
}
