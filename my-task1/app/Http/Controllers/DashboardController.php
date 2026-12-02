<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Seller;
use App\Models\Catigore;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $usersCount = User::count();
        $sellersCount = Seller::count();
        $categoriesCount = Catigore::count();
        $productsCount = Product::count();
        $ordersCount = Order::count();

        $totalRevenue = DB::table('orderitems')
            ->join('products', 'orderitems.product_id', '=', 'products.id')
            ->sum(DB::raw('orderitems.quantity * products.price'));

        $recentOrders = Order::with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'usersCount',
            'sellersCount',
            'categoriesCount',
            'productsCount',
            'ordersCount',
            'totalRevenue',
            'recentOrders'
        ));
    }
}