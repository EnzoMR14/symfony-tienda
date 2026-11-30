<?php

namespace App\Controller;

use App\Service\ProductsService;
use App\Service\TeamService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class PageController extends AbstractController
{
    private ProductsService $productsService;
    private TeamService $teamService;

    public function __construct(ProductsService $productsService, TeamService $teamService)
    {
        // Automáticamente, Symfony sirve estos dos servicios
        $this->productsService = $productsService;
        $this->teamService = $teamService;
    }

    #[Route('/', name: 'index')]
    public function index(): Response
    {
        $team = $this->teamService->getTeam();
        $products = $this->productsService->getProducts();

        return $this->render('page/index.html.twig', compact('team', 'products'));
    }

    #[Route('/about', name: 'about')]
    public function about(): Response
    {
        $team = $this->teamService->getTeam();

        return $this->render('page/about.html.twig', compact('team'));
    }

    #[Route('/service', name: 'service')]
    public function service(): Response
    {
        return $this->render('page/service.html.twig', []);
    }

    #[Route('/price', name: 'price')]
    public function price(): Response
    {
        return $this->render('page/price.html.twig', []);
    }

    #[Route('/team', name: 'team')]
    public function team(): Response
    {
        return $this->render('page/team.html.twig', []);
    }

    #[Route('/testimonial', name: 'testimonial')]
    public function testimonial(): Response
    {
        return $this->render('page/testimonial.html.twig', []);
    }

    #[Route('/contact', name: 'contact')]
    public function contact(): Response
    {
        return $this->render('page/contact.html.twig', []);
    }
}
