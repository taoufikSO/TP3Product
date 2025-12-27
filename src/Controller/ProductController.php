<?php

namespace App\Controller;

use App\Form\Type\AddToCartType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class ProductController extends AbstractController
{
    #[Route('/product', name: 'product_show')]
    public function show(Request $request): Response
    {
        $form = $this->createForm(AddToCartType::class);
        $form->handleRequest($request);

      if ($form->isSubmitted() && $form->isValid()) {
    $data = $form->getData();
    $quantity = $data['quantity'];
    $color = $data['color'];
    // Logique pour ajouter le produit au panier
}

        return $this->render('product/show.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
