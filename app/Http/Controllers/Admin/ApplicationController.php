<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ApplicationRequest;
use App\Models\Application;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Laravel\Passport\Client;
use Spatie\Permission\Models\Role;

class ApplicationController extends Controller
{
    public function index()
    {
        $applications = Application::with('roles:id,name')
            ->orderBy('name')
            ->get();

        $roles = Role::orderBy('name')->pluck('name');

        return Inertia::render('admin/Applications/Index', [
            'applications' => $applications,
            'roles' => $roles,
        ]);
    }

    public function store(ApplicationRequest $request)
    {
        $data = $request->validated();

        $clientId = (string) Str::uuid();
        $clientSecret = Str::random(40);

        Client::query()->create([
            'id' => $clientId,
            'name' => $data['name'].' Client',
            'secret' => $clientSecret,
            'redirect_uris' => [$data['redirect_uri']],
            'grant_types' => ['authorization_code', 'refresh_token'],
            'revoked' => false,
        ]);

        $application = Application::create([
            'name' => $data['name'],
            'slug' => $data['slug'],
            'base_url' => $data['base_url'],
            'redirect_uri' => $data['redirect_uri'],
            'category' => $data['category'] ?? null,
            'icon' => $data['icon'] ?? null,
            'description' => $data['description'] ?? null,
            'client_id' => $clientId,
            'client_secret' => $clientSecret,
            'is_active' => $data['is_active'] ?? true,
        ]);

        $roleIds = Role::whereIn('name', $data['roles'] ?? [])->pluck('id');
        $application->roles()->sync($roleIds);

        return back()->with('status', 'Application created. Client secret: '.$clientSecret);
    }

    public function update(ApplicationRequest $request, Application $application)
    {
        $data = $request->validated();

        $application->update([
            'name' => $data['name'],
            'slug' => $data['slug'],
            'base_url' => $data['base_url'],
            'redirect_uri' => $data['redirect_uri'],
            'category' => $data['category'] ?? null,
            'icon' => $data['icon'] ?? null,
            'description' => $data['description'] ?? null,
            'is_active' => $data['is_active'] ?? true,
        ]);

        $roleIds = Role::whereIn('name', $data['roles'] ?? [])->pluck('id');
        $application->roles()->sync($roleIds);

        // sync oauth client redirect/name
        Client::query()->where('id', $application->client_id)->update([
            'name' => $data['name'].' Client',
            'redirect_uris' => [$data['redirect_uri']],
        ]);

        return back()->with('status', 'Application updated.');
    }

    public function destroy(Application $application)
    {
        Client::query()->where('id', $application->client_id)->delete();
        $application->delete();

        return back()->with('status', 'Application deleted.');
    }

    public function rotateSecret(Application $application)
    {
        $newSecret = Str::random(40);

        $application->update(['client_secret' => $newSecret]);
        Client::query()->where('id', $application->client_id)->update(['secret' => $newSecret]);

        return back()->with('status', 'New client secret: '.$newSecret);
    }
}
