<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $soldProducts = Product::where('is_sold', true)->orWhere('stock', 0)->count();
        $lowStockProducts = Product::where('stock', '<=', 2)->where('is_sold', false)->get();
        $totalCategories = Category::count();
        
        $recentProducts = Product::orderBy('created_at', 'desc')->limit(5)->get();

        return view('admin.dashboard', compact(
            'totalProducts',
            'soldProducts',
            'lowStockProducts',
            'totalCategories',
            'recentProducts'
        ));
    }
}
