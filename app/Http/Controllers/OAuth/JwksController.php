<?php

namespace App\Http\Controllers\OAuth;

use App\Services\OidcTokenService;
use Illuminate\Http\JsonResponse;

class JwksController
{
    public function __construct(private readonly OidcTokenService $oidcTokens)
    {
    }

    public function show(): JsonResponse
    {
        return response()->json($this->oidcTokens->jwks());
    }
}
