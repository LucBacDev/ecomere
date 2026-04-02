@extends('admin.layout')

@section('content')
<div class="row">
    <div class="col-md-8">
        <h2>Products</h2>
    </div>
    <div class="col-md-4 text-end">
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">Create New Product</a>
    </div>
</div>

@if ($products->isEmpty())
    <div class="alert alert-info mt-3">
        No products yet. <a href="{{ route('admin.products.create') }}">Create one</a>
    </div>
@else
    <table class="table table-striped mt-3">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Price</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td>{{ $product->name }}</td>
                    <td>${{ number_format($product->price, 2) }}</td>
                    <td>
                        <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('admin.products.destroy', $product) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif
@endsection
