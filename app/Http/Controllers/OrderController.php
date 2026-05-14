<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\RiceMenu;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(): View
    {
        $orders = Order::with(['riceMenu', 'payments'])->latest()->get();

        return view('orders.index', compact('orders'));
    }

    public function create(): View
    {
        $riceMenus = RiceMenu::where('stock', '>', 0)->orderBy('name')->get();

        return view('orders.create', compact('riceMenus'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'rice_menu_id' => 'required|exists:rice_menus,id',
            'quantity'     => 'required|integer|min:1',
        ]);

        $rice = RiceMenu::findOrFail($request->rice_menu_id);

        if ($request->quantity > $rice->stock) {
            return back()
                ->withErrors(['quantity' => 'The requested quantity is greater than the available stock.'])
                ->withInput();
        }

        $totalCost = $rice->price_per_kg * $request->quantity;

        $order = Order::create([
            'rice_menu_id' => $request->rice_menu_id,
            'quantity'     => $request->quantity,
            'total_cost'   => $totalCost,
            'status'       => 'unpaid',
        ]);

        $rice->decrement('stock', $request->quantity);

        return redirect()->route('orders.index')
            ->with('success', "Order #{$order->id} created successfully.");
    }

    public function show(Order $order): View
    {
        $order->load(['riceMenu', 'payments']);

        return view('orders.show', compact('order'));
    }

    public function destroy(Order $order): RedirectResponse
    {
        if ($order->status !== 'paid' && $order->riceMenu) {
            $order->riceMenu->increment('stock', $order->quantity);
        }

        $order->delete();

        return redirect()->route('orders.index')
            ->with('success', 'Order deleted successfully.');
    }
}
