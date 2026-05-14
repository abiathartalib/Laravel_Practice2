@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>📋 Orders</h2>
        <a href="{{ route('orders.create') }}" class="btn btn-primary">+ New Order</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Rice</th>
                <th>Quantity (kg)</th>
                <th>Total</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
            <tr>
                <td>{{ $order->id }}</td>
                <td>{{ $order->riceMenu->name }}</td>
                <td>{{ $order->quantity }}</td>
                <td>₱{{ number_format($order->total_cost, 2) }}</td>
                <td>
                    <span class="badge {{ $order->status === 'paid' ? 'bg-success' : 'bg-warning text-dark' }}">
                        {{ ucfirst($order->status) }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-info">View</a>
                    <form action="{{ route('orders.destroy', $order) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Delete this order?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center text-muted py-3">No orders yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection