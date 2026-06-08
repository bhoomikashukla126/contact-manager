<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class CentralAuthService
{
    public function authorizationUrl(?string $state = null): string
    {
        return rtrim(config('central.url'), '/').'/oauth/authorize?'.http_build_query([
            'client_id' => config('central.client_id'),
            'redirect_uri' => config('central.redirect_uri'),
            'response_type' => 'code',
            'scope' => config('central.scopes'),
            'state' => $state ?? bin2hex(random_bytes(16)),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function exchangeCode(string $code): array
    {
        $response = Http::timeout(10)
            ->acceptJson()
            ->asForm()
            ->post(rtrim(config('central.url'), '/').'/oauth/token', [
                'grant_type' => 'authorization_code',
                'client_id' => config('central.client_id'),
                'client_secret' => config('central.client_secret'),
                'redirect_uri' => config('central.redirect_uri'),
                'code' => $code,
            ]);

        if ($response->failed()) {
            throw new RuntimeException($response->json('error_description') ?? $response->json('error') ?? 'Token exchange failed.');
        }

        return $response->json();
    }

    /**
     * @return array<string, mixed>
     */
    public function userInfo(string $accessToken): array
    {
        $response = Http::timeout(10)
            ->acceptJson()
            ->withToken($accessToken)
            ->get(rtrim(config('central.url'), '/').'/oauth/userinfo');

        if ($response->failed()) {
            throw new RuntimeException($response->json('error_description') ?? $response->json('error') ?? 'Userinfo request failed.');
        }

        return $response->json();
    }

    /**
     * @return array{id: string, name: string, slug: string, domain: ?string}|null
     */
    public function verifyLaunchState(?string $state): ?array
    {
        if (! $state || ! str_contains($state, '.')) {
            return null;
        }

        [$encoded, $signature] = explode('.', $state, 2);

        $expected = $this->base64UrlEncode(
            hash_hmac('sha256', $encoded, (string) config('central.client_secret'), true)
        );

        if (! hash_equals($expected, $signature)) {
            return null;
        }

        $payload = json_decode($this->base64UrlDecode($encoded), true);

        if (! is_array($payload) || ! isset($payload['exp']) || $payload['exp'] < time()) {
            return null;
        }

        return [
            'id' => $payload['workspace_id'],
            'name' => $payload['workspace_name'],
            'slug' => $payload['workspace_slug'],
            'domain' => $payload['workspace_domain'] ?? null,
        ];
    }

    private function base64UrlEncode(string $value): string
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }

    private function base64UrlDecode(string $value): string
    {
        $value = strtr($value, '-_', '+/');
        $padding = strlen($value) % 4;

        if ($padding > 0) {
            $value .= str_repeat('=', 4 - $padding);
        }

        $decoded = base64_decode($value, true);

        if ($decoded === false) {
            throw new RuntimeException('Invalid launch state payload.');
        }

        return $decoded;
    }
}
