<?php

use App\Http\Controllers\OAuth\DiscoveryController;
use App\Http\Controllers\OAuth\JwksController;
use App\Http\Controllers\OAuth\TokenController;
use App\Http\Controllers\OAuth\UserInfoController;
use Illuminate\Support\Facades\Route;
use Laravel\Passport\Http\Controllers\ApproveAuthorizationController;
use Laravel\Passport\Http\Controllers\AuthorizationController;
use Laravel\Passport\Http\Controllers\DenyAuthorizationController;
use Laravel\Passport\Http\Controllers\TransientTokenController;

Route::prefix('oauth')->group(function () {
    Route::post('/token', [TokenController::class, 'issueToken'])
        ->middleware('throttle:oauth-token')
        ->name('passport.token');

    Route::get('/authorize', [AuthorizationController::class, 'authorize'])
        ->middleware(['web', \App\Http\Middleware\LogAuthorizationAccess::class])
        ->name('passport.authorizations.authorize');

    Route::middleware(['web', 'auth'])->group(function () {
        Route::post('/token/refresh', [TransientTokenController::class, 'refresh'])
            ->name('passport.token.refresh');

        Route::post('/authorize', [ApproveAuthorizationController::class, 'approve'])
            ->name('passport.authorizations.approve');

        Route::delete('/authorize', [DenyAuthorizationController::class, 'deny'])
            ->name('passport.authorizations.deny');
    });

    Route::get('/userinfo', [UserInfoController::class, 'show'])
        ->middleware('auth:api')
        ->name('passport.userinfo');
});

Route::get('/.well-known/openid-configuration', [DiscoveryController::class, 'show'])
    ->name('passport.oidc.discovery');

Route::get('/.well-known/jwks.json', [JwksController::class, 'show'])
    ->name('passport.oidc.jwks');
