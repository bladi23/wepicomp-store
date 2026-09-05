<?php

namespace App\Http\Controllers;

use App\Models\AccessLog;
use App\Models\OrderMessage;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if ($user->isCustomer() && $request->session()->pull('checkout_after_auth') && array_sum(session('cart', [])) > 0) {
            return redirect()->route('checkout.create');
        }

        return view('dashboard', [
            'totalEmployees' => $user->isAdmin() ? User::where('role', User::ROLE_EMPLOYEE)->count() : null,
            'activeEmployees' => $user->isAdmin() ? User::where('role', User::ROLE_EMPLOYEE)->where('is_active', true)->count() : null,
            'loginsToday' => $user->isAdmin() ? AccessLog::where('event', 'login')->whereDate('occurred_at', today())->count() : null,
            'recentAccesses' => $user->isCustomer() ? collect() : AccessLog::query()
                ->with('user')
                ->when(! $user->isAdmin(), fn ($query) => $query->where('user_id', $user->id))
                ->latest('occurred_at')
                ->limit(10)
                ->get(),
            'ordersCount' => $user->isCustomer() ? $user->orders()->count() : null,
            'activeOrdersCount' => $user->isCustomer() ? $user->orders()->whereNotIn('status', ['completed', 'cancelled'])->count() : null,
            'unreadMessagesCount' => $user->isCustomer() ? OrderMessage::query()->whereHas('order', fn ($query) => $query->where('user_id', $user->id))->whereNull('customer_read_at')->count() : null,
            'recentOrders' => $user->isCustomer() ? $user->orders()->withCount('items')->latest()->limit(3)->get() : collect(),
        ]);
    }
}
