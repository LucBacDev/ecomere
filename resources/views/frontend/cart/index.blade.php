@extends('frontend.layout')

@section('content')
<h2>Shopping Cart</h2>

@if (empty($cartItems))
    <div class="alert alert-info mt-3">
        Your cart is empty. <a href="{{ route('frontend.products.index') }}">Continue shopping</a>
    </div>
@else
    <table class="table table-striped mt-3">
        <thead>
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Subtotal</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($cartItems as $item)
                <tr>
                    <td>{{ $item['product']->name }}</td>
                    <td>${{ number_format($item['product']->price, 2) }}</td>
                    <td>
                        <div class="btn-group" role="group">
                            <form action="{{ route('cart.decrease', $item['product']) }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-secondary">-</button>
                            </form>
                            <span class="btn btn-sm btn-outline-secondary" disabled>{{ $item['quantity'] }}</span>
                            <form action="{{ route('cart.increase', $item['product']) }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-secondary">+</button>
                            </form>
                        </div>
                    </td>
                    <td>${{ number_format($item['subtotal'], 2) }}</td>
                    <td>
                        <form action="{{ route('cart.remove', $item['product']) }}" method="POST" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-danger">Remove</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="alert alert-light mt-3">
        <h4>
            Total: $<strong>{{ number_format($total, 2) }}</strong>
        </h4>
    </div>

    <a href="{{ route('checkout') }}" class="btn btn-primary btn-lg">Proceed to Checkout</a>
    <a href="{{ route('frontend.products.index') }}" class="btn btn-secondary">Continue Shopping</a>
@endif
@endsection
