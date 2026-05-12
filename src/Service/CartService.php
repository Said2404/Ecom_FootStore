<?php

namespace App\Service;

use App\Repository\ProductRepository;
use Symfony\Component\HttpFoundation\RequestStack;

class CartService
{
    private const CART_SESSION_KEY = 'cart';

    public function __construct(
        private RequestStack $requestStack,
        private ProductRepository $productRepository
    ) {
    }

    /**
     * Obtenir le panier complet
     */
    public function getCart(): array
    {
        return $this->getSession()->get(self::CART_SESSION_KEY, []);
    }

    /**
     * Obtenir le panier avec les produits hydratés depuis la DB
     */
    public function getCartWithProducts(): array
    {
        $cart = $this->getCart();
        $cartWithProducts = [];
        
        foreach ($cart as $cartKey => $item) {
            // Gérer les deux cas: ancien format (objet) et nouveau format (ID)
            $productId = $item['productId'] ?? ($item['product']->getId() ?? null);
            
            if ($productId) {
                $product = $this->productRepository->find($productId);
                if ($product) {
                    $cartWithProducts[$cartKey] = [
                        'product' => $product,
                        'quantity' => $item['quantity'],
                        'size' => $item['size'] ?? null,
                    ];
                }
            }
        }
        
        return $cartWithProducts;
    }

    /**
     * Ajouter un produit au panier avec sa taille
     */
    public function addToCart(int $productId, int $quantity = 1, ?string $size = null): void
    {
        $cart = $this->getCart();
        
        // Créer une clé unique pour le produit + taille
        $cartKey = $this->getCartKey($productId, $size);
        
        if (isset($cart[$cartKey])) {
            $cart[$cartKey]['quantity'] += $quantity;
        } else {
            $product = $this->productRepository->find($productId);
            if (!$product) {
                throw new \Exception('Produit non trouvé');
            }
            
            // Stocker seulement l'ID du produit et les métadonnées, pas l'objet
            $cart[$cartKey] = [
                'productId' => $productId,
                'quantity' => $quantity,
                'size' => $size,
            ];
        }
        
        $this->getSession()->set(self::CART_SESSION_KEY, $cart);
    }

    /**
     * Générer une clé unique pour le panier (produit + taille)
     */
    private function getCartKey(int $productId, ?string $size = null): string
    {
        if ($size) {
            return $productId . '_' . $size;
        }
        return (string) $productId;
    }

    /**
     * Retirer un produit du panier par sa clé
     */
    public function removeFromCart(string $cartKey): void
    {
        $cart = $this->getCart();
        unset($cart[$cartKey]);
        $this->getSession()->set(self::CART_SESSION_KEY, $cart);
    }

    /**
     * Modifier la quantité d'un produit
     */
    public function updateQuantity(string $cartKey, int $quantity): void
    {
        $cart = $this->getCart();
        
        if (!isset($cart[$cartKey])) {
            return;
        }
        
        if ($quantity <= 0) {
            $this->removeFromCart($cartKey);
        } else {
            $cart[$cartKey]['quantity'] = $quantity;
            $this->getSession()->set(self::CART_SESSION_KEY, $cart);
        }
    }

    /**
     * Vider le panier
     */
    public function clearCart(): void
    {
        $this->getSession()->remove(self::CART_SESSION_KEY);
    }

    /**
     * Obtenir le nombre d'articles dans le panier
     */
    public function getCartCount(): int
    {
        $cart = $this->getCart();
        $count = 0;
        
        foreach ($cart as $item) {
            $count += $item['quantity'];
        }
        
        return $count;
    }

    /**
     * Obtenir le total du panier
     */
    public function getCartTotal(): float
    {
        $cart = $this->getCart();
        $total = 0;
        
        foreach ($cart as $item) {
            // Gérer les deux cas: ancien format (objet) et nouveau format (ID)
            $product = null;
            
            if (isset($item['productId'])) {
                $product = $this->productRepository->find($item['productId']);
            } elseif (isset($item['product']) && is_object($item['product'])) {
                $product = $item['product'];
            }
            
            if ($product) {
                $total += (float)$product->getPrice() * $item['quantity'];
            }
        }
        
        return $total;
    }

    /**
     * Vérifier si le panier est vide
     */
    public function isCartEmpty(): bool
    {
        return count($this->getCart()) === 0;
    }

    /**
     * Obtenir la session
     */
    private function getSession()
    {
        $request = $this->requestStack->getCurrentRequest();
        if (!$request) {
            throw new \Exception('Pas de request disponible');
        }
        
        return $request->getSession();
    }
}
