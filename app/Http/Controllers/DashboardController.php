<?php
namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\StockTransaction;
use App\Models\Sale;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts   = Product::count();
        $totalCategories = Category::count();
        $totalSuppliers  = Supplier::count();
        $lowStock        = Product::whereColumn('stock', '<=', 'min_stock')->count();

        if (auth()->user()->isAdmin()) {
            $totalUsers = \App\Models\User::count();
            $recentTx   = StockTransaction::with('product')->latest()->take(5)->get();
            return view('dashboard-admin', compact(
                'totalProducts','totalCategories','totalSuppliers',
                'lowStock','recentTx','totalUsers'
            ));
        }

        // Untuk user - ambil permintaan terbaru milik user ini
        $recentTx = Sale::with('product')
            ->where('user_id', auth()->id())
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard-user', compact(
            'totalProducts','lowStock','recentTx'
        ));
    }
}