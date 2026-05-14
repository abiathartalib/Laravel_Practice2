@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Payments</h2>
        <a href="{{ route('orders.index') }}" class="btn btn-outline-primary">View Orders</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-bordered table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Order ID</th>
                        <th>Rice</th>
                        <th>Method</th>
                        <th>Date Paid</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $payment)
                        <tr>
                            <td class="text-end">{{ $payment->id }}</td>
                            <td class="text-end">{{ $payment->order_id }}</td>
                            <td>{{ $payment->order->riceMenu->name }}</td>
                            <td>{{ $payment->payment_method }}</td>
                            <td>{{ $payment->paid_at->format('M d, Y h:i A') }}</td>
                            <td class="text-end">₱{{ number_format($payment->amount, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-3">No payment history found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
