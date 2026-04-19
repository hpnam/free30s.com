<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class SmmcostService
{
    protected string $defaultEndpoint;
    protected array $defaultHeaders;
    protected string $defaultMethod;
    protected int $timeout = 15;

    public function __construct()
    {
        $this->defaultEndpoint = config('smmcost.smmcost.base_url', '');
        $this->defaultHeaders = [
            'Content-Type' => 'application/json',
        ];
        $this->defaultMethod = 'POST';
    }

    /**
     * Thực thi request đến API SMMCost với khả năng tuỳ chỉnh endpoint, header, method và payload.
     *
     * @param  string|null $endpoint
     * @param  array       $httpHeader
     * @param  string|null $httpMethod
     * @param  array       $payload
     * @return array|null
     */
    public function sendRequest(
        ?string $endpoint = null,
        array $httpHeader = [],
        ?string $httpMethod = null,
        array $payload = []
    ): ?array {
        $endpoint ??= $this->defaultEndpoint;
        $httpMethod = strtoupper($httpMethod ?? $this->defaultMethod);
        $headers = array_merge($this->defaultHeaders, $httpHeader);
        $payload = $payload ?: [];

        Log::info('SMMCOST API request', [
            'endpoint' => $endpoint,
            'method' => $httpMethod,
            'headers' => $headers,
            'payload' => $payload,
        ]);

        try {
            $response = Http::timeout($this->timeout)
                ->withHeaders($headers)
                ->send($httpMethod, $endpoint, ['json' => $payload]);

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('SMMCOST API error', [
                'endpoint' => $endpoint,
                'method' => $httpMethod,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return null;
        } catch (Exception $e) {
            Log::error('SMMCOST API exception', [
                'endpoint' => $endpoint,
                'method' => $httpMethod,
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return null;
        }
    }

    /**
     * Gửi đơn hàng mới đến API SMMCost
     *
     * @param  string  $serviceId
     * @param  string  $link
     * @param  int     $quantity
     * @return array|null
     */
    public function createOrder(string $serviceId, string $link, int $quantity): ?array
    {
        return $this->sendRequest(
            payload: array_filter([
                'key' => config('smmcost.smmcost.key'),
                'action' => 'add',
                'service' => $serviceId,
                'link' => $link,
                'quantity' => $quantity,
            ], static fn ($value) => $value !== null)
        );
    }
}
