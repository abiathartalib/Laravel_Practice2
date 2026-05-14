@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Orders</h2>
        <a href="{{ route('orders.create') }}" class="btn btn-primary">+ New Order</a>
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
                        <th>Rice</th>
                        <th>Quantity (kg)</th>
                        <th>Price/kg</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td class="text-end">{{ $order->id }}</td>
                            <td>{{ $order->riceMenu->name }}</td>
                            <td class="text-end">{{ number_format($order->quantity) }}</td>
                            <td class="text-end">₱{{ number_format($order->riceMenu->price_per_kg, 2) }}</td>
                            <td class="text-end">₱{{ number_format($order->total_cost, 2) }}</td>
                            <td>
                                <span class="badge {{ $order->status === 'paid' ? 'bg-success' : 'bg-warning text-dark' }}">
                                    {{ $order->status === 'paid' ? 'Paid' : 'Unpaid' }}
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-info text-white">View</a>
                                @if($order->status !== 'paid')
                                    <a href="{{ route('payments.create', $order) }}" class="btn btn-sm btn-success">Pay</a>
                                @endif
                                <form action="{{ route('orders.destroy', $order) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Delete this order?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-3">No orders found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
