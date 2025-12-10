<?php

namespace App\Services;

use App\Models\User;
use Firebase\JWT\JWT;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class OidcTokenService
{
    /**
     * Build an ID Token (JWT RS256) with Sabira claims.
     */
    public function make(User $user, string $clientId, array $scopes = [], ?int $expiresIn = null): string
    {
        $issuedAt = now()->unix();
        $expiresAt = $expiresIn
            ? $issuedAt + $expiresIn
            : now()->addHour()->unix();

        $payload = array_filter([
            'iss' => rtrim(config('app.url'), '/'),
            'aud' => $clientId,
            'sub' => $user->uuid ?? (string) $user->id,
            'iat' => $issuedAt,
            'exp' => $expiresAt,
            'name' => $user->name,
            'preferred_username' => $user->username,
            'email' => $user->email,
            'type' => $user->type,
            'roles' => $user->getRoleNames()->values()->all(),
            'nis' => $user->nis,
            'nip' => $user->nip,
            'scope' => $scopes,
        ], fn ($value) => ! is_null($value) && $value !== '');

        return JWT::encode($payload, $this->privateKey(), 'RS256', $this->keyId());
    }

    /**
     * Return JWKS (single RSA key) for OIDC discovery.
     */
    public function jwks(): array
    {
        $publicKey = $this->publicKey();
        if (! $publicKey) {
            return ['keys' => []];
        }

        $details = openssl_pkey_get_details(openssl_pkey_get_public($publicKey));
        if (! $details || empty($details['rsa'])) {
            Log::warning('Unable to read RSA public key for JWKS');

            return ['keys' => []];
        }

        $n = $this->base64Url($details['rsa']['n']);
        $e = $this->base64Url($details['rsa']['e']);

        return [
            'keys' => [
                [
                    'kty' => 'RSA',
                    'use' => 'sig',
                    'kid' => $this->keyId(),
                    'alg' => 'RS256',
                    'n' => $n,
                    'e' => $e,
                ],
            ],
        ];
    }

    private function privateKey(): string
    {
        $key = config('passport.private_key');

        if (! $key && file_exists(storage_path('oauth-private.key'))) {
            $key = file_get_contents(storage_path('oauth-private.key'));
        }

        if (! $key) {
            throw new \RuntimeException('Passport private key not found for signing id_token.');
        }

        return $key;
    }

    private function publicKey(): ?string
    {
        $key = config('passport.public_key');

        if (! $key && file_exists(storage_path('oauth-public.key'))) {
            $key = file_get_contents(storage_path('oauth-public.key'));
        }

        return $key ?: null;
    }

    private function keyId(): string
    {
        $public = $this->publicKey();

        return sha1($public ?: Str::random(8));
    }

    private function base64Url(string $value): string
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }
}
