<?php

namespace App\Http\Controllers\Dashboard;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware(['auth']);
    // }
    public function index()
    {
        $user = Auth::user();
        $stats = [];
        if ($user->isAdmin()) {
            $stats = [
                'total_sales' => Order::where('payment_status', '=', 'paid')->sum('total'),
                'vendors_count' => Store::count(),
                'products_count' => Product::count(),
                'recent_orders' => Order::with('user')->latest()->take(5)->get(),
            ];
            return view('dashboard.index', compact('stats'));
        }

        if ($user->isVendor()) {
            $stats = [
                'my_sales' => Order::where('payment_status', '=', 'paid')->sum('total'),
                'my_products' => Product::count(),
                'pending_orders' => Order::where('status', '=', 'pending')->count(),
                'recent_orders' => Order::with('user')->latest()->take(5)->get(),
            ];
            return view('dashboard.index', compact('stats'));
        }

        abort(403);
    }
}
