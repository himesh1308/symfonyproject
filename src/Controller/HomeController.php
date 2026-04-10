<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    // base page route
    #[Route(path: '/', name: 'app_home')]
    public function app_home(): Response
    {
        return $this->render('/Frontend/home/index.html.twig', [
            'controller_name' => 'HomeController',
        ]);
    }

    // index page route

    #[Route('/home', name: 'app_index')]
    public function index(): Response
    {
        return $this->render('/Frontend/home/index.html.twig');
    }


    //  About page route
    #[Route('/about', name: 'app_about')]
    public function about(): Response
    {
        return $this->render('about/index.html.twig');
    }


    // services page route
    #[Route('/services', name: 'app_services')]
    public function services(): Response
    {
        return $this->render('services/index.html.twig');
    }


    // Contact page route
    #[Route('/contact', name: 'app_contact')]
    public function contact(): Response
    {
        return $this->render('contact/index.html.twig');
    }

      // Cart page route
    #[Route('/cart', name: 'app_cart')]
    public function cart(): Response
    {
        return $this->render('Frontend/cart/cart.html.twig');
    }
}
