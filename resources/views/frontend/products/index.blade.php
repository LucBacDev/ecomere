@extends('frontend.layout')

@section('content')
<h2>Featured Products</h2>

@if ($products->isEmpty())
    <div class="alert alert-info mt-3">
        No products available yet.
    </div>
@else
    <div class="row mt-3">
        @foreach ($products as $product)
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    @if ($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" alt="{{ $product->name }}" style="height: 250px; object-fit: cover;">
                    @else
                        <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center" style="height: 250px;">
                            <span class="text-white">No Image</span>
                        </div>
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <p class="card-text text-muted">{{ Str::limit($product->description, 100) }}</p>
                        <h4 class="text-primary">${{ number_format($product->price, 2) }}</h4>
                    </div>
                    <div class="card-footer">
                        <a href="{{ route('frontend.products.show', $product) }}" class="btn btn-primary btn-sm">View Details</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
