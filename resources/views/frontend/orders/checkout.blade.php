@extends('frontend.layout')

@section('content')
<h2>Checkout</h2>

<div class="row">
    <div class="col-md-6">
        <h4>Order Summary</h4>
        <table class="table table-sm">
            <tbody>
                @php $subtotal = 0; @endphp
                @foreach ($cartItems as $id => $item)
                    @php $itemTotal = $item['price'] * $item['quantity']; $subtotal += $itemTotal; @endphp
                    <tr>
                        <td>{{ $item['name'] }} x{{ $item['quantity'] }}</td>
                        <td class="text-end">${{ number_format($itemTotal, 2) }}</td>
                    </tr>
                @endforeach
                <tr class="table-active">
                    <td><strong>Total</strong></td>
                    <td class="text-end"><strong>${{ number_format($total, 2) }}</strong></td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="col-md-6">
        <h4>Shipping Information</h4>
        <form action="{{ route('orders.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" required>
                @error('email')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="mb-3">
                <label for="address" class="form-label">Address</label>
                <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address" rows="3" required></textarea>
                @error('address')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="mb-3">
                <label for="phone" class="form-label">Phone</label>
                <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" required>
                @error('phone')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <button type="submit" class="btn btn-primary btn-lg">Place Order</button>
            <a href="{{ route('cart.view') }}" class="btn btn-secondary">Back to Cart</a>
        </form>
    </div>
</div>
@endsection
