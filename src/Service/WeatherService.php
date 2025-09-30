<?php

namespace App\Service;

use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Cache\ItemInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class WeatherService
{
    private HttpClientInterface $httpClient;

    private string $apiKey;
    private CacheInterface $cache;

    public function __construct(HttpClientInterface $httpClient, string $apiKey, CacheInterface $cache)
    {
        $this->httpClient = $httpClient;
        $this->apiKey = $apiKey;
        $this->cache = $cache;
    }

    public function getWeatherByCity(string $city): array
    {
        $cacheKey = 'weather_data_' . strtolower($city);

        $result = $this->cache->get($cacheKey, function (ItemInterface $item) use ($city) {
            $item->expiresAfter(600);

            try {
                $response = $this->httpClient->request('GET',
                    'https://api.openweathermap.org/data/2.5/weather', [
                        'query' => [
                            'q' => $city,
                            'appid' => $this->apiKey,
                            'units' => 'metric',
                            'lang' => 'it'
                        ]
                    ]);
                $data = $response->toArray();

                return [
                    'city' => $data['name'],
                    'temperature' => round($data['main']['temp'], 1),
                    'description' => ucfirst($data['weather'][0]['description']),
                    'humidity' => $data['main']['humidity'],
                    'cached' => false,
                ];

            } catch (\Exception $e) {
                $statusCode = method_exists($e, 'getResponse') && $e->getResponse()
                    ? $e->getResponse()->getStatusCode()
                    : 500;

                $message = match ($statusCode) {
                    404 => "Città '$city' non trovata. Verifica il nome e riprova.",
                    401 => "Errore di autenticazione con il servizio meteo.",
                    429 => "Troppe richieste. Riprova tra qualche minuto.",
                    default => "Servizio meteo temporaneamente non disponibile."
                };

                return [
                    'city' => $city,
                    'temperature' => null,
                    'description' => $message,
                    'humidity' => null,
                    'error' => true,
                    'errorCode' => $statusCode,
                ];
            }
        });
        if (!isset($result['error']) && isset($result['cached']) && $result['cached'] === false) {
            $result['cached'] = true;
        }
        return $result;
    }
}