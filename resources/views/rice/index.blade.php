@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2> Rice Menu</h2>
        <a href="{{ route('rice.create') }}" class="btn btn-primary">+ Add New Rice</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Price/kg</th>
                <th>Stock</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($riceMenus as $rice)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $rice->name }}</td>
                <td>₱{{ number_format($rice->price, 2) }}</td>
                <td>{{ $rice->stock }} kg</td>
                <td>{{ $rice->description }}</td>
                <td>
                    <a href="{{ route('rice.edit', $rice->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('rice.destroy', $rice->id) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Delete this rice item?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center text-muted py-3">No rice items yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection