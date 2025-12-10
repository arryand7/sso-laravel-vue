<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LoginLog;
use Inertia\Inertia;

class LoginLogController extends Controller
{
    public function index()
    {
        $logs = LoginLog::with('user:id,name,username')
            ->latest('login_at')
            ->take(200)
            ->get([
                'id',
                'user_id',
                'ip_address',
                'user_agent',
                'client_app',
                'login_at',
            ]);

        return Inertia::render('admin/Logs/Index', [
            'logs' => $logs,
        ]);
    }
}
