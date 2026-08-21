<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;

class SettingController extends Controller
{   

    // complete ng use and stats check 
    public function index  (){
        $stats = [
            'users' => User::count(),
            'admins' => User::where('role', 'admin')->count(),
            'products' => Product::count(),
            'customers' => Customer::count(),
            'sales' => Sale::count(),
        ];
        return view('admin.settings', compact('stats'));
    }
}
