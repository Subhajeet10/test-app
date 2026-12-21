<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Customer;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // Top cards
        $totalCustomers  = Customer::count();
        $activeCustomers = Customer::where('status', 'active')->count();

        $stats = [
            'products'  => Product::count(),
            'customers' => $totalCustomers,
            'active'    => $activeCustomers,
            'inactive'  => $totalCustomers - $activeCustomers,
            'admins'    => User::count(),
            'today'     => ActivityLog::whereDate('created_at', today())->count(),
        ];

        // Activity per day for the last 7 days (chart)
        $perDay = ActivityLog::selectRaw('DATE(created_at) as d, COUNT(*) as c')
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->groupBy('d')
            ->pluck('c', 'd');

        $chartLabels = [];
        $chartValues = [];
        for ($i = 6; $i >= 0; $i--) {
            $day           = now()->subDays($i);
            $chartLabels[] = $day->format('D');
            $chartValues[] = (int) ($perDay[$day->toDateString()] ?? 0);
        }

        return view('common.dashboard', [
            'stats'           => $stats,
            'chartLabels'     => $chartLabels,
            'chartValues'     => $chartValues,
            'latestProducts'  => Product::orderByDesc('Id')->limit(5)->get(),
            'latestCustomers' => Customer::latest()->limit(5)->get(),
            'recentActivity'  => ActivityLog::latest()->limit(6)->get(),
            'userName'        => auth()->user()->name ?? 'Admin',
        ]);
    }
}