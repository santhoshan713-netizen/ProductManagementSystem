<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'productCount' => Product::count(),
            'categoryCount' => Category::count(),
            'lowStockCount' => Product::where('quantity', '<', 5)->count(),
            'latestProducts' => Product::with('category')->latest()->take(5)->get(),
        ]);
    }
}