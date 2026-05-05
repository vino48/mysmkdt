<?php

namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Collection;

class CbtApiService
{
    protected Client $client;
    protected string $baseUrl;
    protected ?string $apiKey;

    public function __construct()
    {
        $this->baseUrl = config('services.cbt.base_url') ?: env('CBT_API_BASE_URL', '');
        $this->apiKey = config('services.cbt.api_key') ?: env('CBT_API_KEY', null);
        $this->client = new Client(['base_uri' => $this->baseUrl, 'timeout' => 10.0]);
    }

    public function fetchResults(array $params): array
    {
        if (empty($this->baseUrl)) {
            return [];
        }

        $options = ['query' => $params];
        if ($this->apiKey) {
            $options['headers']['Authorization'] = 'Bearer ' . $this->apiKey;
        }

        $response = $this->client->request('GET', '/results', $options);
        $payload = json_decode($response->getBody()->getContents(), true);

        return is_array($payload) ? $payload : [];
    }

    public function syncResults(int $academicYearId, string $semester, int $subjectId, int $classId, int $teacherId): Collection
    {
        $payload = $this->fetchResults([
            'academic_year_id' => $academicYearId,
            'semester' => $semester,
            'subject_id' => $subjectId,
            'class_id' => $classId,
        ]);

        return collect($payload)->map(function ($item) use ($academicYearId, $semester, $subjectId, $classId, $teacherId) {
            return [
                'student_id' => $item['student_id'] ?? null,
                'subject_id' => $subjectId,
                'academic_year_id' => $academicYearId,
                'semester' => $semester,
                'jenis_penilaian' => $item['jenis_penilaian'] ?? 'uts',
                'nilai' => isset($item['nilai']) ? (float) $item['nilai'] : null,
                'source' => $item['source'] ?? 'cbt_api',
                'payload' => $item,
                'imported_at' => now(),
            ];
        })->filter(fn($item) => !empty($item['student_id']))->values();
    }
}
