@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h2 class="mb-0">Process Payment for Order #{{ $order->id }}</h2>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <div><strong>Rice:</strong> {{ $order->riceMenu->name }}</div>
                        <div><strong>Quantity:</strong> {{ number_format($order->quantity) }} kg</div>
                        <div><strong>Total Due:</strong> ₱{{ number_format($order->total_cost, 2) }}</div>
                    </div>

                    <form action="{{ route('payments.store', $order) }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="amount" class="form-label">Payment Amount</label>
                            <input
                                type="number"
                                name="amount"
                                id="amount"
                                step="0.01"
                                min="0.01"
                                value="{{ old('amount', number_format($order->total_cost, 2, '.', '')) }}"
                                class="form-control"
                                required
                            >
                            @error('amount')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="payment_method" class="form-label">Payment Method</label>
                            <select name="payment_method" id="payment_method" class="form-select" required>
                                <option value="">Select payment method</option>
                                <option value="Cash" @selected(old('payment_method') === 'Cash')>Cash</option>
                                <option value="GCash" @selected(old('payment_method') === 'GCash')>GCash</option>
                                <option value="Bank Transfer" @selected(old('payment_method') === 'Bank Transfer')>Bank Transfer</option>
                            </select>
                            @error('payment_method')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="paid_at" class="form-label">Date Paid</label>
                            <input
                                type="datetime-local"
                                name="paid_at"
                                id="paid_at"
                                value="{{ old('paid_at', now()->format('Y-m-d\TH:i')) }}"
                                class="form-control"
                                required
                            >
                            @error('paid_at')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea name="notes" id="notes" rows="3" class="form-control">{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('orders.show', $order) }}" class="btn btn-outline-secondary">Back to Order</a>
                            <button type="submit" class="btn btn-success">Record Payment</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
