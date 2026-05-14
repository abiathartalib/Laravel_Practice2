@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h2 class="mb-0">Create Order</h2>
                </div>
                <div class="card-body">
                    <form action="{{ route('orders.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="rice_menu_id" class="form-label">Rice Item</label>
                            <select name="rice_menu_id" id="rice_menu_id" class="form-select" required>
                                <option value="">Select rice item</option>
                                @foreach($riceMenus as $rice)
                                    <option value="{{ $rice->id }}" @selected(old('rice_menu_id') == $rice->id)>
                                        {{ $rice->name }} - ₱{{ number_format($rice->price_per_kg, 2) }}/kg (Stock: {{ number_format($rice->stock) }} kg)
                                    </option>
                                @endforeach
                            </select>
                            @error('rice_menu_id')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="quantity" class="form-label">Quantity (kg)</label>
                            <input
                                type="number"
                                name="quantity"
                                id="quantity"
                                min="1"
                                value="{{ old('quantity') }}"
                                class="form-control"
                                required
                            >
                            @error('quantity')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">Back</a>
                            <button type="submit" class="btn btn-primary">Save Order</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
