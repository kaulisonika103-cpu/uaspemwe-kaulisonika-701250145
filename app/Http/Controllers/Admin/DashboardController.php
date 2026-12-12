<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $today = now()->startOfDay();
        $month = now()->startOfMonth();

        return view('admin.dashboard', [
            'inProcess' => Order::whereIn('status', ['dicuci', 'disetrika'])->count(),
            'waiting' => Order::where('status', 'menunggu')->count(),
            'ready' => Order::where('status', 'siap')->count(),
            'todayCount' => Order::where('created_at', '>=', $today)->count(),
            'monthRevenue' => Order::where('paid', true)->where('created_at', '>=', $month)->sum('total'),
            'unpaid' => Order::where('paid', false)->where('status', '!=', 'menunggu')->sum('total'),
            'latest' => Order::with('service')->latest()->limit(8)->get(),
        ]);
    }
}
