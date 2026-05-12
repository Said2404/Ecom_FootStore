<?php

namespace App\Controller;

use App\Service\CartService;
use App\Entity\Order;
use App\Entity\OrderItem;
use App\Entity\User;
use App\Enum\OrderStatus;
use App\Repository\ProductRepository;
use App\Repository\CreditCardRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
class CheckoutController extends AbstractController
{
    #[Route('/commander', name: 'app_checkout')]
    public function checkout(CartService $cartService, CreditCardRepository $creditCardRepository): Response
    {
        $cart = $cartService->getCartWithProducts();
        
        if (count($cart) === 0) {
            $this->addFlash('warning', 'message.empty_cart');
            return $this->redirectToRoute('app_catalog');
        }

        /** @var User $user */
        $user = $this->getUser();
        $addresses = $user->getAddresses();
        $creditCards = $creditCardRepository->findBy(['user' => $user]);
        $defaultCard = null;
        
        foreach ($creditCards as $card) {
            if ($card->isDefault()) {
                $defaultCard = $card;
                break;
            }
        }

        return $this->render('checkout/index.html.twig', [
            'cart' => $cart,
            'total' => $cartService->getCartTotal(),
            'addresses' => $addresses,
            'creditCards' => $creditCards,
            'defaultCard' => $defaultCard,
        ]);
    }

    #[Route('/commander/valider/{addressId}', name: 'app_checkout_confirm', methods: ['POST'])]
    public function confirmCheckout(int $addressId, Request $request, CartService $cartService, EntityManagerInterface $em, ProductRepository $productRepository, CreditCardRepository $creditCardRepository): Response
    {
        $cart = $cartService->getCartWithProducts();
        
        if (count($cart) === 0) {
            $this->addFlash('error', 'message.empty_cart');
            return $this->redirectToRoute('app_catalog');
        }

        /** @var User $user */
        $user = $this->getUser();
        $address = $user->getAddresses()->filter(fn($a) => $a->getId() === $addressId)->first();
        
        if (!$address) {
            $this->addFlash('error', 'message.invalid_address');
            return $this->redirectToRoute('app_checkout');
        }

        // Vérifier la carte bancaire
        $cardId = $request->request->get('creditCard');
        if (!$cardId) {
            $this->addFlash('error', 'message.card_not_selected');
            return $this->redirectToRoute('app_checkout');
        }

        $creditCard = $creditCardRepository->find($cardId);
        if (!$creditCard || $creditCard->getUser() !== $user) {
            $this->addFlash('error', 'message.card_invalid');
            return $this->redirectToRoute('app_checkout');
        }

        // ✅ SÉPARER LES ARTICLES EN DEUX CATÉGORIES
        $availableItems = [];
        $preOrderItems = [];
        
        foreach ($cart as $item) {
            $product = $item['product'];
            if (!$product) {
                continue;
            }

            // Les produits en rupture NE peuvent pas être commandés
            if ($product->getStatus()->value === 'out_of_stock') {
                $this->addFlash('error', 'message.product_out_of_stock');
                return $this->redirectToRoute('app_checkout');
            }

            // Catégoriser selon le statut
            if ($product->getStatus()->value === 'pre_order') {
                $preOrderItems[] = $item;
            } else {
                $availableItems[] = $item;
            }
        }

        // Créer les commandes (max 2)
        $orders = [];
        
        // COMMANDE 1 : Articles disponibles
        if (!empty($availableItems)) {
            $order = $this->createOrder($availableItems, $user, $address, OrderStatus::PENDING, $em);
            $orders[] = $order;
        }
        
        // COMMANDE 2 : Articles en précommande
        if (!empty($preOrderItems)) {
            $order = $this->createOrder($preOrderItems, $user, $address, OrderStatus::PRE_ORDER, $em);
            $orders[] = $order;
        }

        $em->flush();

        // Vider le panier
        $cartService->clearCart();

        // Message de confirmation
        if (count($orders) === 2) {
            $this->addFlash('info', 'message.order_split_notification');
        } else {
            $this->addFlash('success', 'message.order_placed');
        }

        // Rediriger vers la première commande
        return $this->redirectToRoute('app_orders_show', ['id' => $orders[0]->getId()]);
    }

    private function createOrder(array $items, User $user, $address, OrderStatus $status, EntityManagerInterface $em): Order
    {
        $total = 0;
        
        $order = new Order();
        $order->setUser($user);
        $order->setAddress($address);
        $order->setReference('ORD-' . uniqid());
        $order->setCreatedAt(new \DateTimeImmutable());
        $order->setStatus($status);

        // Ajouter les articles
        foreach ($items as $item) {
            $product = $item['product'];
            if (!$product) {
                continue;
            }

            // ✅ RÉDUIRE LE STOCK DU PRODUIT
            $newStock = $product->getStock() - $item['quantity'];
            $product->setStock($newStock);
            $em->persist($product);

            $orderItem = new OrderItem();
            $orderItem->setOrder($order);
            $orderItem->setProduct($product);
            $orderItem->setQuantity($item['quantity']);
            $orderItem->setProductPrice($item['product']->getPrice());
            $orderItem->setSize($item['size'] ?? null);
            
            $total += ($item['product']->getPrice() * $item['quantity']);
            $em->persist($orderItem);
        }

        $order->setTotalAmount((string) $total);
        $em->persist($order);

        return $order;
    }
}
