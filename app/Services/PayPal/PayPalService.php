<?php

namespace App\Services\PayPal;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

class PayPalService
{
    /**
     * @return array{0:string,1:string,2:string}
     */
    private function config(): array
    {
        $clientId = config('services.paypal.client_id');
        $secret = config('services.paypal.secret');
        $baseUrl = rtrim((string) config('services.paypal.base_url'), '/');

        if (! is_string($clientId) || $clientId === '' || ! is_string($secret) || $secret === '' || $baseUrl === '') {
            throw new \RuntimeException('PayPal credentials are not configured.');
        }

        return [$clientId, $secret, $baseUrl];
    }

    private function accessToken(): string
    {
        [$clientId, $secret, $baseUrl] = $this->config();

        /** @var Response $res */
        $res = Http::asForm()
            ->withBasicAuth($clientId, $secret)
            ->post($baseUrl . '/v1/oauth2/token', [
                'grant_type' => 'client_credentials',
            ]);

        if (! $res->successful()) {
            throw new \RuntimeException('PayPal token request failed.');
        }

        $token = data_get($res->json(), 'access_token');
        if (! is_string($token) || $token === '') {
            throw new \RuntimeException('PayPal token missing from response.');
        }

        return $token;
    }

    /**
     * @return array<string, mixed>
     */
    public function createOrder(float $total, string $returnUrl, string $cancelUrl, string $currencyCode = 'USD'): array
    {
        $token = $this->accessToken();
        [, , $baseUrl] = $this->config();

        /** @var Response $res */
        $res = Http::withToken($token)
            ->post($baseUrl . '/v2/checkout/orders', [
                'intent' => 'CAPTURE',
                'purchase_units' => [[
                    'amount' => [
                        'currency_code' => $currencyCode,
                        'value' => number_format($total, 2, '.', ''),
                    ],
                ]],
                'application_context' => [
                    'return_url' => $returnUrl,
                    'cancel_url' => $cancelUrl,
                    'user_action' => 'PAY_NOW',
                ],
            ]);

        if (! $res->successful()) {
            throw new \RuntimeException('PayPal order creation request failed.');
        }

        $json = $res->json();
        $paypalOrderId = data_get($json, 'id');
        if (! is_string($paypalOrderId) || $paypalOrderId === '') {
            throw new \RuntimeException('PayPal order id missing from response.');
        }

        return $json;
    }

    /**
     * @return array<string, mixed>
     */
    public function captureOrder(string $paypalOrderId): array
    {
        $token = $this->accessToken();
        [, , $baseUrl] = $this->config();

        /** @var Response $res */
        $res = Http::withToken($token)
            ->withHeaders(['Prefer' => 'return=representation'])
            ->post($baseUrl . '/v2/checkout/orders/' . $paypalOrderId . '/capture');

        if (! $res->successful()) {
            throw new \RuntimeException('PayPal capture request failed.');
        }

        return $res->json();
    }
}

