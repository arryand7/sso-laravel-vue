<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserRequest;
use App\Models\User;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('roles:id,name')
            ->orderBy('name')
            ->get([
                'id',
                'uuid',
                'name',
                'username',
                'email',
                'type',
                'status',
                'nis',
                'nip',
                'last_login_at',
            ]);

        $roles = Role::orderBy('name')->pluck('name');

        return Inertia::render('admin/Users/Index', [
            'users' => $users,
            'roles' => $roles,
        ]);
    }

    public function store(UserRequest $request)
    {
        $data = $request->validated();
        $password = Str::random(12);

        $user = User::create([
            ...$data,
            'password' => $password,
        ]);

        if (! empty($data['roles'])) {
            $user->syncRoles($data['roles']);
        }

        return back()->with('status', 'User created. Temp password: '.$password);
    }

    public function update(UserRequest $request, User $user)
    {
        $data = $request->validated();
        $user->update($data);

        $user->syncRoles($data['roles'] ?? []);

        return back()->with('status', 'User updated.');
    }

    public function resetPassword(User $user)
    {
        $newPassword = Str::random(12);
        $user->update(['password' => $newPassword]);

        return back()->with('status', 'New password for '.$user->username.': '.$newPassword);
    }

    public function destroy(User $user)
    {
        $user->delete();

        return back()->with('status', 'User deleted.');
    }
}
