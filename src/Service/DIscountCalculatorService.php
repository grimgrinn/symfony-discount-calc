<?php
// src/Service/DiscountCalculatorService.php

namespace App\Service;

use App\Entity\Product;

class DIscountCalculatorService
{
    public function calculate(Product $product): int
    {
        // 15% discount to all electronic that more expensive than 10000
        if ($product->getCategory() === 'electronics' && $product->getPrice() > 10000) {
            $discountPrice = $product->getPrice() * 0.85;
            return (int) round($discountPrice);
        }

        return $product->getPrice();
    }
}