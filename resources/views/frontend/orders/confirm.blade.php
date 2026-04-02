@extends('frontend.layout')

@section('content')
<div class="alert alert-success">
    <h2>Order Confirmed!</h2>
</div>

<div class="row">
    <div class="col-md-6">
        <h4>Order Details</h4>
        <table class="table">
            <tr>
                <th>Order ID:</th>
                <td>{{ $order->id }}</td>
            </tr>
            <tr>
                <th>Status:</th>
                <td><span class="badge bg-warning">{{ ucfirst($order->status) }}</span></td>
            </tr>
            <tr>
                <th>Total:</th>
                <td>${{ number_format($order->total, 2) }}</td>
            </tr>
            <tr>
                <th>Email:</th>
                <td>{{ $order->email }}</td>
            </tr>
            <tr>
                <th>Address:</th>
                <td>{{ $order->address }}</td>
            </tr>
            <tr>
                <th>Phone:</th>
                <td>{{ $order->phone }}</td>
            </tr>
        </table>
    </div>

    <div class="col-md-6">
        <h4>Items Ordered</h4>
        <table class="table table-sm">
            <tbody>
                @foreach ($order->items as $id => $item)
                    <tr>
                        <td>{{ $item['name'] }} x{{ $item['quantity'] }}</td>
                        <td class="text-end">${{ number_format($item['price'] * $item['quantity'], 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">
    <p class="text-muted">Thank you for your order! We will process it soon.</p>
    <a href="{{ route('frontend.products.index') }}" class="btn btn-primary">Continue Shopping</a>
</div>
@endsection
