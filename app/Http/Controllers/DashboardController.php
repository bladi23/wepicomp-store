<?php

namespace App\Http\Controllers;

use App\Models\AccessLog;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        return view('dashboard', [
            'totalEmployees' => $user->isAdmin() ? User::where('role', User::ROLE_EMPLOYEE)->count() : null,
            'activeEmployees' => $user->isAdmin() ? User::where('role', User::ROLE_EMPLOYEE)->where('is_active', true)->count() : null,
            'loginsToday' => $user->isAdmin() ? AccessLog::where('event', 'login')->whereDate('occurred_at', today())->count() : null,
            'recentAccesses' => AccessLog::query()
                ->with('user')
                ->when(! $user->isAdmin(), fn ($query) => $query->where('user_id', $user->id))
                ->latest('occurred_at')
                ->limit(10)
                ->get(),
        ]);
    }
}
