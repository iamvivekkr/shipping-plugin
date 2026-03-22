<?php

namespace App\Service;

class ShippingCalculator
{
    public function calculate(array $data): array
    {
        $totalWeight = 0;
        $totalPrice = 0;

        // Extract cart details
        if (!empty($data['items'])) {
            foreach ($data['items'] as $item) {
                $weight = $item['weight'] ?? 0;
                $quantity = $item['quantity'] ?? 1;
                $price = $item['price'] ?? 0;

                $totalWeight += $weight * $quantity;
                $totalPrice += $price * $quantity;
            }
        }

        // Basic logic
        $standardPrice = 50;
        $expressPrice = 120;

        // Free shipping condition
        if ($totalPrice > 1000) {
            $standardPrice = 0;
        }

        // Weight-based adjustment
        if ($totalWeight > 5) {
            $standardPrice += 30;
            $expressPrice += 50;
        }

        return [
            [
                "title" => "Standard Delivery",
                "price" => $standardPrice,
                "estimatedDeliveryTime" => "3-5 days"
            ],
            [
                "title" => "Express Delivery",
                "price" => $expressPrice,
                "estimatedDeliveryTime" => "1-2 days"
            ]
        ];
    }
}