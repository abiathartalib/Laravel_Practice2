<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\RiceMenu;

class DashboardController extends Controller
{
    public function index()
    {
        $totalRiceItems  = RiceMenu::count();
        $totalOrders     = Order::count();
        $unpaidOrders    = Order::where('status', '!=', 'paid')->count();
        $totalRevenue    = Payment::sum('amount');
        $recentOrders    = Order::with('riceMenu')->latest()->take(5)->get();
        $lowStock        = RiceMenu::where('stock', '<', 10)->get();

        return view('dashboard', compact(
            'totalRiceItems',
            'totalOrders',
            'unpaidOrders',
            'totalRevenue',
            'recentOrders',
            'lowStock'
        ));
    }
}
