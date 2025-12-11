<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Application;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $user = Auth::user();
        $roles = $user?->getRoleNames()->all() ?? [];

        $applications = Application::query()
            ->where('is_active', true)
            ->when($user && $user->hasRole('superadmin') === false, function ($query) use ($roles) {
                $query->whereHas('roles', function ($roleQuery) use ($roles) {
                    $roleQuery->whereIn('name', $roles);
                });
            })
            ->orderBy('category')
            ->orderBy('name')
            ->get([
                'id',
                'name',
                'slug',
                'base_url',
                'category',
                'icon',
                'description',
            ]);

        return Inertia::render('Dashboard', [
            'applications' => $applications,
        ]);
    }
}
