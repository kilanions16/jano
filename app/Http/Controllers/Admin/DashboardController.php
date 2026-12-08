<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Message;
use App\Models\Order;

class DashboardController extends Controller
{
    public function index()
    {
        $productsCount = Product::count();

        $categoriesCount = Category::count();

        $brandsCount = Brand::count();

        $messagesCount = Message::count();

        $ordersCount = Order::count();

        $recentProducts = Product::latest()->take(5)->get();

        $recentMessages = Message::latest()->take(5)->get();

        $recentOrders = Order::with(['user', 'items.product'])
            ->latest()
            ->take(5)
            ->get();
        return view('admin.dashboard', compact(
            'productsCount',
            'categoriesCount',
            'brandsCount',
            'messagesCount',
            'ordersCount',
            'recentProducts',
            'recentMessages',
            'recentOrders'
        ));
    }
}
