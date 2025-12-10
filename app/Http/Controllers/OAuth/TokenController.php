<?php

namespace App\Http\Controllers\OAuth;

use App\Models\User;
use App\Services\OidcTokenService;
use Illuminate\Http\JsonResponse;
use Laravel\Passport\Http\Controllers\AccessTokenController;
use Laravel\Passport\TokenRepository;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

class TokenController
{
    public function __construct(
        private readonly AccessTokenController $accessTokenController,
        private readonly TokenRepository $tokens,
        private readonly OidcTokenService $oidcTokens,
    ) {
    }

    /**
     * Issue OAuth2 token and append OIDC id_token.
     */
    public function issueToken(ServerRequestInterface $psrRequest, ResponseInterface $psrResponse): JsonResponse
    {
        $response = $this->accessTokenController->issueToken($psrRequest, $psrResponse);

        if ($response->getStatusCode() >= 400) {
            return response()->json(
                json_decode($response->getContent(), true),
                $response->getStatusCode(),
                $response->headers->all()
            );
        }

        $data = json_decode($response->getContent(), true) ?? [];

        if (isset($data['access_token'])) {
            $token = $this->tokens->findForToken($data['access_token']);

            if ($token && $token->user_id) {
                /** @var User|null $user */
                $user = User::query()->find($token->user_id);
                $scopes = match (true) {
                    is_array($token->scopes) => $token->scopes,
                    is_string($token->scopes) => json_decode($token->scopes, true) ?: [],
                    default => [],
                };

                if ($user) {
                    $data['id_token'] = $this->oidcTokens->make(
                        $user,
                        (string) $token->client_id,
                        $scopes,
                        $data['expires_in'] ?? null
                    );
                }
            }
        }

        return response()->json($data, $response->getStatusCode(), $response->headers->all());
    }
}
