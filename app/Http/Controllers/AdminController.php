<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $totalUsers = User::where('role', 'customer')->count();
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $totalOrders = Order::count();

        $selectedYear = $request->input('year', date('Y'));

        $availableYears = Order::where('payment_status', 'paid')
            ->selectRaw('YEAR(created_at) as year')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year')
            ->toArray();
        
        if (!in_array(date('Y'), $availableYears)) {
            $availableYears[] = date('Y');
        }
        
        if (!in_array($selectedYear, $availableYears)) {
            $availableYears[] = $selectedYear;
        }
        
        rsort($availableYears);

        $monthlySales = Order::where('payment_status', 'paid')
            ->whereYear('created_at', $selectedYear)
            ->selectRaw('MONTH(created_at) as month, SUM(grand_total) as total')
            ->groupBy('month')
            ->pluck('total', 'month')
            ->toArray();

        $salesData = [];
        for ($i = 1; $i <= 12; $i++) {
            // jadiin jutaan biar chart-nya ga kepanjangan angkanya
            $totalInMillions = isset($monthlySales[$i]) ? round($monthlySales[$i] / 1000000, 2) : 0;
            $salesData[] = $totalInMillions;
        }

        $recentOrders = Order::with('user')->orderBy('created_at', 'desc')->take(5)->get();
        
        $lowStockProducts = Product::where('stock', '<=', 5)->orderBy('stock', 'asc')->take(5)->get();

        return view('admin.dashboard', compact(
            'totalUsers', 'totalProducts', 'totalCategories', 'totalOrders', 
            'salesData', 'selectedYear', 'availableYears', 'recentOrders', 'lowStockProducts'
        ));
    }
}