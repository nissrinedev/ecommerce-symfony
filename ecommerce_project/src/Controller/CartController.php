<?php

namespace App\Controller;

use App\Service\CartHandlerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class CartController extends AbstractController
{
    #[Route('/cart/add/{id}', name: 'cart_add', methods: ['GET', 'POST'])]
    public function add(int $id, Request $request, CartHandlerInterface $cartHandler): Response
    {
        $quantity = max(1, (int) $request->request->get('quantity', 1));
        $cartHandler->add($id, $quantity);
        $this->addFlash('success', 'Produit ajouté au panier !');

        return $this->redirectToRoute('app_home');
    }

    #[Route('/cart/remove/{id}', name: 'cart_remove')]
    public function remove(int $id, CartHandlerInterface $cartHandler): Response
    {
        $cartHandler->remove($id);
        $this->addFlash('info', 'Produit retiré du panier.');
        
        return $this->redirectToRoute('app_cart');
    }

    #[Route('/cart/clear', name: 'cart_clear')]
    public function clear(CartHandlerInterface $cartHandler): Response
    {
        $cartHandler->clear();
        return $this->redirectToRoute('app_cart');
    }
}
