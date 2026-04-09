<?php

namespace App\Controller\Api;

use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/products')]
class ProductController extends AbstractController
{
    #[Route('', name: 'api_products_list', methods: ['GET'])]
    public function list(ProductRepository $productRepository): JsonResponse
    {
        // 1. On récupère tous les produits en base de données
        $products = $productRepository->findAll();

        // 2. On les renvoie en JSON avec le groupe "product:read" qu'on a mis dans l'entité
        return $this->json($products, 200, [], ['groups' => 'product:read']);
    }
}