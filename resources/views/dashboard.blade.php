@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Dashboard</h2>

    {{-- Stat Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card stat-card green shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Rice Items</div>
                    <div class="fs-2 fw-bold text-success stat-value">{{ number_format($totalRiceItems) }}</div>
                    <span class="stat-note">View all</span>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card blue shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Total Orders</div>
                    <div class="fs-2 fw-bold text-primary stat-value">{{ number_format($totalOrders) }}</div>
                    <span class="stat-note">View all</span>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card orange shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Unpaid Orders</div>
                    <div class="fs-2 fw-bold text-warning stat-value">{{ number_format($unpaidOrders) }}</div>
                    <span class="stat-note">View orders</span>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card red shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Total Revenue</div>
                    <div class="fs-2 fw-bold text-danger stat-value">₱{{ number_format($totalRevenue, 2) }}</div>
                    <span class="stat-note">Paid orders only</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        {{-- Recent Orders --}}
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white fw-bold">🕐 Recent Orders</div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Rice</th>
                                <th>Qty (kg)</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentOrders as $order)
                            <tr>
                                <td class="text-end">{{ $order->id }}</td>
                                <td>{{ $order->riceMenu->name }}</td>
                                <td class="text-end">{{ number_format($order->quantity) }}</td>
                                <td class="text-end">₱{{ number_format($order->total_cost, 2) }}</td>
                                <td>
                                    <span class="badge {{ $order->status === 'paid' ? 'bg-success' : 'bg-warning text-dark' }}">
                                        {{ $order->status === 'paid' ? 'Paid' : 'Unpaid' }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="text-center text-muted py-3">No orders yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Low Stock Alert --}}
        <div class="col-md-4">
            <div class="card shadow-sm border-warning">
                <div class="card-header bg-warning text-dark fw-bold">⚠️ Low Stock Items</div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @forelse($lowStock as $item)
                        <li class="list-group-item d-flex justify-content-between">
                            <span>{{ $item->name }}</span>
                            <span class="badge bg-danger">{{ number_format($item->stock) }} kg</span>
                        </li>
                        @empty
                        <li class="list-group-item text-muted text-center">All stocks are good ✅</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
