<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class MayarService
{
    public function __construct(
        protected ?string $apiKey = null,
        protected ?string $baseUrl = null,
    ) {
        $this->apiKey = $apiKey ?? (string) config('services.mayar.api_key', '');
        $this->baseUrl = $this->normalizeBaseUrl($baseUrl ?? (string) config('services.mayar.base_url', 'https://api.mayar.id/hl/v2'));
    }

    public function isConfigured(): bool
    {
        return filled($this->apiKey);
    }

    public function baseUrl(): string
    {
        return $this->baseUrl;
    }

    public function createInvoice(array $payload): array
    {
        $response = $this->request()->post($this->endpoint('/invoices/create'), $payload);

        if (! $response->successful()) {
            throw new RuntimeException('Mayar gagal membuat invoice: '.$response->body());
        }

        $data = $response->json();

        if (! is_array($data) || ($data['statusCode'] ?? 0) >= 400) {
            throw new RuntimeException('Mayar gagal membuat invoice: '.($data['messages'] ?? 'Respons tidak valid.'));
        }

        return $data['data'] ?? [];
    }

    public function getTransaction(string $transactionId): array
    {
        $response = $this->request()->get($this->endpoint('/transactions/'.$transactionId));

        if (! $response->successful()) {
            throw new RuntimeException('Mayar gagal mengambil transaksi: '.$response->body());
        }

        $data = $response->json();

        if (! is_array($data) || ($data['statusCode'] ?? 0) >= 400) {
            throw new RuntimeException('Mayar gagal mengambil transaksi: '.($data['messages'] ?? 'Respons tidak valid.'));
        }

        return $data['data'] ?? [];
    }

    protected function request(): PendingRequest
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('Mayar belum dikonfigurasi. Isi MAYAR_API_KEY terlebih dahulu.');
        }

        return Http::withToken($this->apiKey)
            ->acceptJson()
            ->asJson()
            ->timeout(30);
    }

    protected function normalizeBaseUrl(string $url): string
    {
        $url = rtrim(trim($url), '/');

        if ($url === '') {
            $url = 'https://api.mayar.id/hl/v2';
        }

        // Mayar API v1 is deprecated after 1 October 2026; prefer v2 endpoints.
        if (str_contains($url, '/hl/v1')) {
            $url = str_replace('/hl/v1', '/hl/v2', $url);
        }

        return $url;
    }

    protected function endpoint(string $path): string
    {
        return $this->baseUrl.'/'.ltrim($path, '/');
    }
}
