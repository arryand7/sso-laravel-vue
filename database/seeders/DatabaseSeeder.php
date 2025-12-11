<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Application;
use Illuminate\Support\Str;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Laravel\Passport\Client;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $roles = ['student', 'teacher', 'parent', 'staff', 'admin', 'superadmin'];
        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role, 'guard_name' => 'web']);
        }

        $admin = User::query()->updateOrCreate(
            [
                'username' => 'admin',
            ],
            [
                'name' => 'Super Admin',
                'email' => 'admin@example.com',
                'type' => 'admin',
                'status' => 'active',
                'password' => 'password',
            ]
        );

        if (! $admin->hasRole('superadmin')) {
            $admin->assignRole('superadmin');
        }

        $this->seedApplications();
    }

    private function seedApplications(): void
    {
        $apps = [
            [
                'name' => 'Smart School System',
                'slug' => 'sss',
                'base_url' => 'https://sss.sabira-iibs.id',
                'redirect_uri' => 'https://sss.sabira-iibs.id/sabiraconnect/callback',
                'category' => 'Akademik',
                'description' => 'Portal akademik & kesiswaan',
                'roles' => ['student', 'teacher', 'staff', 'admin'],
            ],
            [
                'name' => 'Laptop Borrowing',
                'slug' => 'laptop',
                'base_url' => 'https://laptop.sabira-iibs.id',
                'redirect_uri' => 'https://laptop.sabira-iibs.id/auth/callback',
                'category' => 'Sarana',
                'description' => 'Peminjaman laptop & aset',
                'roles' => ['student', 'staff', 'admin'],
            ],
            [
                'name' => 'LMS Moodle',
                'slug' => 'lms',
                'base_url' => 'https://lms.sabira-iibs.id',
                'redirect_uri' => 'https://lms.sabira-iibs.id/auth/oidc/callback',
                'category' => 'LMS',
                'description' => 'Learning Management System',
                'roles' => ['student', 'teacher', 'staff'],
            ],
            [
                'name' => 'Sabira Mart',
                'slug' => 'smart',
                'base_url' => 'https://smart.sabira-iibs.id',
                'redirect_uri' => 'https://smart.sabira-iibs.id/auth/callback',
                'category' => 'Keuangan',
                'description' => 'POS Koperasi / Sabira Mart',
                'roles' => ['student', 'staff', 'admin'],
            ],
        ];

        foreach ($apps as $app) {
            $roleNames = array_unique([...$app['roles'], 'superadmin']);
            $clientId = (string) Str::uuid();
            $clientSecret = Str::random(40);

            /** @var \Laravel\Passport\Client $client */
            $client = Client::query()->create([
                'id' => $clientId,
                'name' => $app['name'].' Client',
                'secret' => $clientSecret,
                'redirect_uris' => [$app['redirect_uri']],
                'grant_types' => ['authorization_code', 'refresh_token'],
                'revoked' => false,
            ]);

            $application = Application::query()->updateOrCreate(
                ['slug' => $app['slug']],
                [
                    'name' => $app['name'],
                    'base_url' => $app['base_url'],
                    'redirect_uri' => $app['redirect_uri'],
                    'category' => $app['category'],
                    'description' => $app['description'],
                    'client_id' => $client->getKey(),
                    'client_secret' => $clientSecret,
                    'is_active' => true,
                ]
            );

            $roleIds = Role::whereIn('name', $roleNames)->pluck('id');
            $application->roles()->sync($roleIds);
        }
    }
}
