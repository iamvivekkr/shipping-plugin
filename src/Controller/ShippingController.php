<?php

namespace App\Controller;

use App\Service\ShippingCalculator;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class ShippingController
{
    
    #[Route('/api/v1/getRates', name: 'get_shipping_rates', methods: ['POST'])]
    public function getRates(Request $request, ShippingCalculator $calculator): JsonResponse
    {
        $token = $request->getContent();

        // Decode WITHOUT verification (for testing)
        $parts = explode('.', $token);
        $payload = json_decode(base64_decode($parts[1]), true);

        // Log decoded data
        file_put_contents('decoded_log.txt', print_r($payload, true), FILE_APPEND);

        $data = $payload['data']['request'] ?? [];

        $rates = $calculator->calculate($data);

        return new JsonResponse([
            "shippingRates" => $rates
        ]);
    }
}