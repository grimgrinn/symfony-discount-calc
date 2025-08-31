<?php

namespace App\Controller;

use App\Entity\Product;
use App\Service\DIscountCalculatorService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

class ProductController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private DIscountCalculatorService $discountCalculator
    ) {}

    #[Route('/api/products/{id}', name: 'api_product_show', methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        // search for goods in database by id
        $product = $this->entityManager->getRepository(Product::class)->find($id);

        // if there is no product was find return 404
        if (!$product) {
            return $this->json(['message' => 'Product not found'], 404);
        }

        // use service for calc final price
        $finalPrice = $this->discountCalculator->calculate($product);

        // return product data in json format
        return $this->json([
            'id' => $product->getId(),
            'name' => $product->getName(),
            'price' => $product->getPrice(),
            'category' => $product->getCategory(),
            'finalPrice' => $finalPrice
        ]);
    }


}
    