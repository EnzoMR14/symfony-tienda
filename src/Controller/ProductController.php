<?php

namespace App\Controller;

use App\Service\ProductService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ProductController extends AbstractController
{
    private ProductService $productsService;

    public function __construct(ProductService $productsService)
    {
        $this->productsService = $productsService;
    }

    #[Route('/product', name: 'product')]
    public function product(): Response
    {
        $products = $this->productsService->getProducts();

        return $this->render('product/product.html.twig', compact('products'));
    }
    
}
