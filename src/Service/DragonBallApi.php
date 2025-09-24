<?php
declare(strict_types=1);

namespace App\Service;

use Cake\Http\Client;
use Cake\Log\Log;

/**
 * Simple client for the public Dragon Ball API.
 * Designed for teaching MVC basics: fetches characters list and detail.
 */
class DragonBallApi
{
    private const BASE_URL = 'https://dragonball-api.com/api';

    private Client $httpClient;

    public function __construct(?Client $client = null)
    {
        $this->httpClient = $client ?? new Client([
            'headers' => [
                'Accept' => 'application/json',
                'User-Agent' => 'CakePHP-DragonBall-Demo/1.0'
            ],
            'timeout' => 10,
        ]);
    }

    /**
     * Fetch paginated list of characters.
     *
     * @param int $page One-based page number
     * @param int $limit Items per page
     * @return array{items: array<int, array<string, mixed>>, pagination: array<string, mixed>, error?: string}
     */
    public function listCharacters(int $page = 1, int $limit = 20): array
    {
        $page = max(1, $page);
        $limit = max(1, min(50, $limit));

        try {
            $response = $this->httpClient->get(self::BASE_URL . '/characters', [
                'page' => $page,
                'limit' => $limit,
            ]);

            if (!$response->isOk()) {
                return [
                    'items' => [],
                    'pagination' => ['page' => $page, 'limit' => $limit, 'total' => 0],
                    'error' => 'API error: ' . $response->getStatusCode(),
                ];
            }

            $data = $response->getJson();
            // API returns { items: [...], meta: { totalItems, totalPages, currentPage } } or similar
            $items = $data['items'] ?? $data ?? [];
            $meta = $data['meta'] ?? [];

            return [
                'items' => is_array($items) ? $items : [],
                'pagination' => [
                    'page' => (int)($meta['currentPage'] ?? $page),
                    'limit' => $limit,
                    'total' => (int)($meta['totalItems'] ?? count($items)),
                    'totalPages' => (int)($meta['totalPages'] ?? 1),
                ],
            ];
        } catch (\Throwable $e) {
            Log::warning('DragonBallApi listCharacters failed: ' . $e->getMessage());
            return [
                'items' => [],
                'pagination' => ['page' => $page, 'limit' => $limit, 'total' => 0, 'totalPages' => 0],
                'error' => 'Network error. Please try again later.',
            ];
        }
    }

    /**
     * Fetch a single character by id.
     *
     * @param int $id
     * @return array<string, mixed>|null
     */
    public function getCharacter(int $id): ?array
    {
        $id = max(1, $id);
        try {
            $response = $this->httpClient->get(self::BASE_URL . '/characters/' . $id);
            if (!$response->isOk()) {
                return null;
            }
            $data = $response->getJson();
            return is_array($data) ? $data : null;
        } catch (\Throwable $e) {
            Log::warning('DragonBallApi getCharacter failed: ' . $e->getMessage());
            return null;
        }
    }
}


