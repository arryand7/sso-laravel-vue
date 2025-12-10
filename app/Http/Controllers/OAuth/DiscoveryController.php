<?php

namespace App\Http\Controllers\OAuth;

use Illuminate\Http\JsonResponse;

class DiscoveryController
{
    public function show(): JsonResponse
    {
        $issuer = rtrim(config('app.url'), '/');

        return response()->json([
            'issuer' => $issuer,
            'authorization_endpoint' => $issuer.'/oauth/authorize',
            'token_endpoint' => $issuer.'/oauth/token',
            'userinfo_endpoint' => $issuer.'/oauth/userinfo',
            'jwks_uri' => $issuer.'/.well-known/jwks.json',
            'response_types_supported' => ['code'],
            'subject_types_supported' => ['public'],
            'id_token_signing_alg_values_supported' => ['RS256'],
            'token_endpoint_auth_methods_supported' => ['client_secret_basic', 'client_secret_post'],
            'scopes_supported' => ['openid', 'profile', 'email', 'roles'],
            'claims_supported' => [
                'iss',
                'aud',
                'sub',
                'exp',
                'iat',
                'name',
                'preferred_username',
                'email',
                'type',
                'roles',
                'nis',
                'nip',
            ],
            'grant_types_supported' => ['authorization_code', 'refresh_token'],
        ]);
    }
}
