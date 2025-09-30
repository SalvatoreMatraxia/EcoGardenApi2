<?php

namespace App\Controller;

use App\Service\WeatherService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

final class WeatherController extends AbstractController
{
    #[Route('/meteo', name: 'weather_current_user', methods: ['GET'])]
    public function getWeatherForCurrentUser(Security $security, WeatherService $weatherService): JsonResponse
    {
        $user = $security->getUser();
        if (!$user || !$user->getCity()) {
            return $this->json([
                'error' => true,
                'message' => 'Nessuna città impostata nel profilo utente'
            ], 400);
        }
        $weatherData = $weatherService->getWeatherByCity($user->getCity());
        $statusCode = 200;
        if (isset($weatherData['error']) && $weatherData['error']) {
            $statusCode = match ($weatherData['errorCode'] ?? 500) {
                404 => 404,
                401 => 502,
                429 => 429,
                default => 503
            };
        }
        return $this->json($weatherData, $statusCode);
    }

    #[Route('/meteo/{ville}', name: 'weather_by_city', methods: ['GET'])]
    public function getWeatherByCity(string $ville, WeatherService $weatherService): JsonResponse
    {
        $weatherData = $weatherService->getWeatherByCity($ville);
        $statusCode = 200;

        if (isset($weatherData['error']) && $weatherData['error']) {
            $statusCode = match ($weatherData['errorCode'] ?? 500) {
                404 => 404,
                401 => 502,
                429 => 429,
                default => 503
            };
        }
        return $this->json($weatherData, $statusCode);
    }
}
