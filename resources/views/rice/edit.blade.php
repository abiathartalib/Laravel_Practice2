@extends('layouts.app')

@section('content')
<div class="container mt-4" style="max-width: 600px;">
    <h2>✏️ Edit Rice Item</h2>

    @if($errors->any())
        <div class="alert alert-danger mt-3">
            @foreach($errors->all() as $e)
                <div>{{ $e }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('rice.update', $riceMenu->id) }}" method="POST" class="mt-3">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label fw-bold">Rice Name</label>
            <input type="text" name="name" class="form-control"
                   value="{{ old('name', $riceMenu->name) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Price per kg (₱)</label>
            <input type="number" name="price" step="0.01" class="form-control"
                   value="{{ old('price', $riceMenu->price) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Stock (kg)</label>
            <input type="number" name="stock" class="form-control"
                   value="{{ old('stock', $riceMenu->stock) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Description</label>
            <textarea name="description" class="form-control" rows="3">{{ old('description', $riceMenu->description) }}</textarea>
        </div>

        <button type="submit" class="btn btn-warning">Update Rice Item</button>
        <a href="{{ route('rice.index') }}" class="btn btn-secondary ms-2">Cancel</a>
    </form>
</div>
@endsection