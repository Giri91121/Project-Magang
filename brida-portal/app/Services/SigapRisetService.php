<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class SigapRisetService
{
    private string $baseUrl;
    private int $timeout;

    public function __construct()
    {
        $this->baseUrl = rtrim((string) config('services.sigap.base_url', 'https://sigap.brida.makassarkota.go.id/api/v1'), '/');
        $this->timeout = max(5, min(8, (int) config('services.sigap.timeout', 7)));
    }

    /**
     * Ambil daftar penelitian dengan pagination dan filter (cache 10 menit).
     */
    public function getResearches(array $params = []): array
    {
        $query = $this->normalizeListParams($params);
        $cacheKey = 'sigap:riset:list:' . md5(json_encode($query));

        $cached = Cache::get($cacheKey);
        if (is_array($cached)) {
            return $cached;
        }

        try {
            $response = Http::timeout($this->timeout)
                ->acceptJson()
                ->get($this->baseUrl . '/riset', $query);

            if ($response->successful()) {
                $json = $response->json();
                if (is_array($json) && ($json['success'] ?? false)) {
                    $result = [
                        'ok' => true,
                        'data' => $json['data'] ?? [],
                        'links' => $json['links'] ?? [],
                        'meta' => $json['meta'] ?? [
                            'current_page' => $query['page'],
                            'last_page' => 1,
                            'per_page' => $query['per_page'],
                            'total' => count($json['data'] ?? []),
                        ],
                        'error' => null,
                    ];

                    Cache::put($cacheKey, $result, now()->addMinutes(10));
                    return $result;
                }
            }

            Log::warning('SIGAP API /riset returned non-success response', [
                'status' => $response->status(),
                'query' => $query,
            ]);
        } catch (Throwable $e) {
            Log::warning('SIGAP API /riset request failed: ' . $e->getMessage(), ['query' => $query]);
        }

        return [
            'ok' => false,
            'data' => [],
            'links' => [],
            'meta' => [
                'current_page' => $query['page'],
                'last_page' => 1,
                'per_page' => $query['per_page'],
                'total' => 0,
            ],
            'error' => 'Data penelitian dari server SIGAP sedang tidak dapat diakses. Silakan coba beberapa saat lagi.',
        ];
    }

    /**
     * Ambil detail satu penelitian beserta maksimal 4 penelitian terkait (cache 10 menit).
     */
    public function getResearchDetail(int|string $id): array
    {
        $cacheKey = 'sigap:riset:detail:' . $id;

        $cached = Cache::get($cacheKey);
        if (is_array($cached)) {
            return $cached;
        }

        try {
            $response = Http::timeout($this->timeout)
                ->acceptJson()
                ->get($this->baseUrl . '/riset/' . urlencode((string) $id));

            if ($response->status() === 404) {
                return [
                    'ok' => false,
                    'not_found' => true,
                    'data' => null,
                    'related' => [],
                    'error' => 'Data penelitian tidak ditemukan.',
                ];
            }

            if ($response->successful()) {
                $json = $response->json();
                if (is_array($json) && ($json['success'] ?? false) && !empty($json['data'])) {
                    $result = [
                        'ok' => true,
                        'not_found' => false,
                        'data' => $json['data'],
                        'related' => array_slice($json['related'] ?? [], 0, 4),
                        'error' => null,
                    ];

                    Cache::put($cacheKey, $result, now()->addMinutes(10));
                    return $result;
                }
            }

            Log::warning('SIGAP API /riset/{id} returned non-success response', [
                'id' => $id,
                'status' => $response->status(),
            ]);
        } catch (Throwable $e) {
            Log::warning('SIGAP API /riset/{id} request failed: ' . $e->getMessage(), ['id' => $id]);
        }

        return [
            'ok' => false,
            'not_found' => false,
            'data' => null,
            'related' => [],
            'error' => 'Detail penelitian dari server SIGAP sedang tidak dapat diakses. Silakan coba beberapa saat lagi.',
        ];
    }

    /**
     * Ambil opsi filter dan statistik ringkas (cache 30 menit).
     */
    public function getFilters(): array
    {
        $cacheKey = 'sigap:riset:filters';

        $cached = Cache::get($cacheKey);
        if (is_array($cached)) {
            return $cached;
        }

        try {
            $response = Http::timeout($this->timeout)
                ->acceptJson()
                ->get($this->baseUrl . '/riset/filters');

            if ($response->successful()) {
                $json = $response->json();
                if (is_array($json) && ($json['success'] ?? false)) {
                    $data = $json['data'] ?? [];
                    $result = [
                        'ok' => true,
                        'years' => $data['years'] ?? [],
                        'types' => $data['types'] ?? ['internal', 'kolaborasi', 'eksternal'],
                        'categories' => $data['categories'] ?? [],
                        'tags' => $data['tags'] ?? [],
                        'stats' => [
                            'total_researches' => (int) ($data['stats']['total_researches'] ?? 0),
                            'public_count' => (int) ($data['stats']['public_count'] ?? 0),
                            'total_views' => (int) ($data['stats']['total_views'] ?? 0),
                            'total_downloads' => (int) ($data['stats']['total_downloads'] ?? 0),
                        ],
                    ];

                    Cache::put($cacheKey, $result, now()->addMinutes(30));
                    return $result;
                }
            }

            Log::warning('SIGAP API /riset/filters returned non-success response', [
                'status' => $response->status(),
            ]);
        } catch (Throwable $e) {
            Log::warning('SIGAP API /riset/filters request failed: ' . $e->getMessage());
        }

        return [
            'ok' => false,
            'years' => [],
            'types' => ['internal', 'kolaborasi', 'eksternal'],
            'categories' => [],
            'tags' => [],
            'stats' => [
                'total_researches' => 0,
                'public_count' => 0,
                'total_views' => 0,
                'total_downloads' => 0,
            ],
        ];
    }

    private function normalizeListParams(array $params): array
    {
        $perPage = (int) ($params['per_page'] ?? 12);
        $perPage = max(1, min(50, $perPage));
        $page = max(1, (int) ($params['page'] ?? 1));

        $rawSort = $params['sort'] ?? 'latest';
        $sort = in_array($rawSort, ['latest', 'oldest', 'az', 'za'], true)
            ? $rawSort
            : 'latest';

        $query = [
            'sort' => $sort,
            'per_page' => $perPage,
            'page' => $page,
        ];

        foreach (['q', 'type', 'tags', 'author', 'stakeholder'] as $strKey) {
            $val = trim((string) ($params[$strKey] ?? ''));
            if ($val !== '') {
                $query[$strKey] = $val;
            }
        }

        if (!empty($params['year']) && ctype_digit((string) $params['year'])) {
            $query['year'] = (int) $params['year'];
        }

        if (!empty($params['only_public']) && (string) $params['only_public'] === '1') {
            $query['only_public'] = 1;
        }

        if (!empty($params['has_doi']) && (string) $params['has_doi'] === '1') {
            $query['has_doi'] = 1;
        }

        return $query;
    }
}
