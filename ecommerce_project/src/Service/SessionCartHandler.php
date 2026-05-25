<?php

namespace App\Service;

use App\Repository\ProductRepository;
use Symfony\Component\HttpFoundation\RequestStack;

class SessionCartHandler implements CartHandlerInterface
{
    private const CART_SESSION_KEY = 'shopping_cart';

    public function __construct(
        private RequestStack $requestStack,
        private ProductRepository $productRepository
    ) {}

    public function add(int $productId, int $quantity = 1): void
    {
        $session = $this->requestStack->getSession();
        $cart = $session->get(self::CART_SESSION_KEY, []);

        if (isset($cart[$productId])) {
            $cart[$productId] += $quantity;
        } else {
            $cart[$productId] = $quantity;
        }

        $session->set(self::CART_SESSION_KEY, $cart);
    }

    public function remove(int $productId): void
    {
        $session = $this->requestStack->getSession();
        $cart = $session->get(self::CART_SESSION_KEY, []);

        if (isset($cart[$productId])) {
            unset($cart[$productId]);
        }

        $session->set(self::CART_SESSION_KEY, $cart);
    }

    public function getCart(): array
    {
        $session = $this->requestStack->getSession();
        $cartData = $session->get(self::CART_SESSION_KEY, []);
        $cart = [];

        foreach ($cartData as $id => $quantity) {
            $product = $this->productRepository->find($id);
            if ($product) {
                $cart[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'total' => $product->getPrice() * $quantity
                ];
            }
        }

        return $cart;
    }

    public function getTotal(): float
    {
        $total = 0;
        foreach ($this->getCart() as $item) {
            $total += $item['total'];
        }

        return $total;
    }

    public function clear(): void
    {
        $this->requestStack->getSession()->remove(self::CART_SESSION_KEY);
    }
}
