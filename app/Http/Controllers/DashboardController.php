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
        // Customers
        $totalCustomers  = Customer::count();
        $activeCustomers = Customer::where('status', 'active')->count();

        // Products
        $totalProducts  = Product::count();
        $activeProducts = Product::where('status', 'active')->count();

        // Admin users by type
        $adminTypes = User::selectRaw('admin_type, COUNT(*) as c')
            ->groupBy('admin_type')
            ->pluck('c', 'admin_type');

        $stats = [
            'products'          => $totalProducts,
            'products_active'   => $activeProducts,
            'products_inactive' => $totalProducts - $activeProducts,
            'avg_price'         => (float) Product::avg('product_price'),
            'customers'         => $totalCustomers,
            'active'            => $activeCustomers,
            'inactive'          => $totalCustomers - $activeCustomers,
            'new_this_month'    => Customer::whereYear('created_at', now()->year)
                                        ->whereMonth('created_at', now()->month)->count(),
            'admins'            => User::count(),
            'super_admins'      => (int) ($adminTypes['Super Admin'] ?? 0),
            'common_admins'     => (int) ($adminTypes['Common Admin'] ?? 0),
            'today'             => ActivityLog::whereDate('created_at', today())->count(),
        ];

        // Admin activity per day, last 7 days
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

        // New customers per month, last 6 months
        $perMonth = Customer::selectRaw("DATE_FORMAT(created_at, '%Y-%m') as ym, COUNT(*) as c")
            ->where('created_at', '>=', now()->startOfMonth()->subMonths(5))
            ->groupBy('ym')
            ->pluck('c', 'ym');

        $monthLabels = [];
        $monthValues = [];
        for ($i = 5; $i >= 0; $i--) {
            $month         = now()->startOfMonth()->subMonths($i);
            $monthLabels[] = $month->format('M');
            $monthValues[] = (int) ($perMonth[$month->format('Y-m')] ?? 0);
        }

        return view('common.dashboard', [
            'stats'           => $stats,
            'chartLabels'     => $chartLabels,
            'chartValues'     => $chartValues,
            'monthLabels'     => $monthLabels,
            'monthValues'     => $monthValues,
            'latestProducts'  => Product::orderByDesc('Id')->limit(5)->get(),
            'latestCustomers' => Customer::latest()->limit(5)->get(),
            'recentActivity'  => ActivityLog::latest()->limit(6)->get(),
            'userName'        => auth()->user()->name ?? 'Admin',
        ]);
    }
}