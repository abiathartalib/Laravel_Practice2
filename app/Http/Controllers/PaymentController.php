<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(): View
    {
        $payments = Payment::with(['order.riceMenu'])->latest('paid_at')->get();

        return view('payments.index', compact('payments'));
    }

    public function create(Order $order): View|RedirectResponse
    {
        $order->load('riceMenu');

        if ($order->status === 'paid') {
            return redirect()->route('orders.show', $order)
                ->with('success', 'This order has already been paid.');
        }

        return view('payments.create', compact('order'));
    }

    public function store(Request $request, Order $order): RedirectResponse
    {
        if ($order->status === 'paid') {
            return redirect()->route('orders.show', $order)
                ->with('success', 'This order has already been paid.');
        }

        $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01'],
            'payment_method' => ['required', 'string', 'max:255'],
            'paid_at' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        if (round((float) $request->amount, 2) !== round((float) $order->total_cost, 2)) {
            return back()
                ->withErrors(['amount' => 'Payment amount must match the total order cost.'])
                ->withInput();
        }

        Payment::create([
            'order_id' => $order->id,
            'amount' => $request->amount,
            'payment_method' => $request->payment_method,
            'paid_at' => $request->paid_at,
            'notes' => $request->notes,
        ]);

        $order->update(['status' => 'paid']);

        return redirect()->route('orders.show', $order)
            ->with('success', 'Payment recorded successfully.');
    }
}
