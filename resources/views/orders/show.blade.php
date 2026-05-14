@extends('layouts.app')

@section('content')
<div class="container mt-4">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h2 class="mb-0">Order #{{ $order->id }}</h2>
                    <span class="badge {{ $order->status === 'paid' ? 'bg-success' : 'bg-warning text-dark' }}">
                        {{ $order->status === 'paid' ? 'Paid' : 'Unpaid' }}
                    </span>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="text-muted small">Rice Name</div>
                            <div class="fw-semibold">{{ $order->riceMenu->name }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="text-muted small">Price per Kilogram</div>
                            <div class="fw-semibold">₱{{ number_format($order->riceMenu->price_per_kg, 2) }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="text-muted small">Quantity</div>
                            <div class="fw-semibold">{{ number_format($order->quantity) }} kg</div>
                        </div>
                        <div class="col-md-6">
                            <div class="text-muted small">Total Amount</div>
                            <div class="fw-bold">₱{{ number_format($order->total_cost, 2) }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="text-muted small">Created At</div>
                            <div class="fw-semibold">{{ $order->created_at->format('M d, Y h:i A') }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="text-muted small">Payments Recorded</div>
                            <div class="fw-semibold">{{ number_format($order->payments->count()) }}</div>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white d-flex justify-content-between">
                    <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">Back to Orders</a>
                    @if($order->status !== 'paid')
                        <a href="{{ route('payments.create', $order) }}" class="btn btn-success">Process Payment</a>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h3 class="h5 mb-0">Payment History</h3>
                </div>
                <div class="card-body p-0">
                    <table class="table table-striped mb-0">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Method</th>
                                <th>Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($order->payments as $payment)
                                <tr>
                                    <td>{{ $payment->paid_at->format('M d, Y') }}</td>
                                    <td>{{ $payment->payment_method }}</td>
                                    <td class="text-end">₱{{ number_format($payment->amount, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-3">No payments recorded yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
