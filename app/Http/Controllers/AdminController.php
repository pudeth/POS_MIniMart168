<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $totalSales = Order::sum('total');
        $totalOrders = Order::count();
        $totalProducts = Product::count();
        $recentOrders = Order::latest()->take(5)->get();
        return view('admin.dashboard', compact('totalSales', 'totalOrders', 'totalProducts', 'recentOrders'));
    }

    public function orders()
    {
        $orders = Order::with('user')->latest()->paginate(10);
        return view('admin.orders.index', compact('orders'));
    }

    public function settings()
    {
        return view('admin.settings');
    }

    public function updateSettings(Request $request)
    {
        // For demonstration, we'll just redirect back with success
        // In a real app, you'd save these to a database or config file
        return redirect()->back()->with('success', 'Settings updated successfully!');
    }
}
