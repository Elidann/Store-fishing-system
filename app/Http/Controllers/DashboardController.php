<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;

class DashboardController extends Controller
{
    // all good/working all 
    public function index (){
        $totalProducts = Product::count();
        $totalCustomers = Customer::count();
        $totalSales = Sale::count();
        $totalRevenue = Sale::sum('total_amount');
        $lowStockProducts = Product::where('quantity', '<=', 5)->orderBy('quantity')->get();
        $recentSales = Sale::with('customer')->latest()->take(5)->get();

        return view('dashboard', compact(
            'totalProducts',
            'totalCustomers',
            'totalSales',
            'totalRevenue',
            'lowStockProducts',
            'recentSales'
        ));
    }
}
