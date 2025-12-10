<?php

namespace App\Http\Controllers\OAuth;

use Illuminate\Http\Request;

class UserInfoController
{
    public function show(Request $request)
    {
        $user = $request->user();

        return response()->json(array_filter([
            'sub' => $user?->uuid ?? (string) $user?->id,
            'name' => $user?->name,
            'preferred_username' => $user?->username,
            'email' => $user?->email,
            'type' => $user?->type,
            'roles' => $user?->getRoleNames()->values()->all(),
            'nis' => $user?->nis,
            'nip' => $user?->nip,
        ], fn ($value) => ! is_null($value) && $value !== ''));
    }
}
