<?php

namespace App\Controller\Frontend;

use App\Entity\Product;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
final class BraceleteController extends AbstractController
{
    #[Route('/bracelete', name: 'app_bracelete')]
    public function index(EntityManagerInterface $em): Response
    {
        $products = $em->createQueryBuilder()
            ->select('p')
            ->from(Product::class, 'p')
            ->innerJoin('p.category', 'c')
            ->where('c.slug = :slug')
            ->setParameter('slug', 'bracelete')
            ->getQuery()
            ->getResult();

        return $this->render('Frontend/bracelete/index.html.twig', [
            'products' => $products,
        ]);
    }



    #[Route('/bracelete/{id}', name: 'app_bracelete_detail')]
    public function show(Product $product): Response
    {

        return $this->render('Frontend/bracelete/detail.html.twig', [
            'product' => $product
        ]);
    }
}
