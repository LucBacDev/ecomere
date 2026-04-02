@extends('frontend.layout')

@section('content')
<div class="row">
    <div class="col-md-6">
        <h2>{{ $product->name }}</h2>
        <p class="text-muted mt-2">{{ $product->description }}</p>
        <h3 class="text-primary mt-3">${{ number_format($product->price, 2) }}</h3>

        <form action="{{ route('cart.add', $product) }}" method="POST" class="mt-3">
            @csrf
            <div class="mb-3">
                <label for="quantity" class="form-label">Quantity</label>
                <input type="number" class="form-control" id="quantity" name="quantity" value="1" min="1">
            </div>
            <button type="submit" class="btn btn-primary btn-lg">Add to Cart</button>
        </form>
    </div>
    <div class="col-md-6">
        @if ($product->image)
            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="img-fluid rounded" style="max-height: 400px; object-fit: cover;">
        @else
            <div class="bg-light p-5 rounded d-flex align-items-center justify-content-center" style="height: 400px;">
                <p class="text-muted">No Image Available</p>
            </div>
        @endif
    </div>
</div>

<a href="{{ route('frontend.products.index') }}" class="btn btn-secondary mt-3">Back to Products</a>
@endsection
