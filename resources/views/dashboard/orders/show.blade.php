@extends('layouts.dashboard')

@section('title', 'Order Details #' . $order->number)

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Order Items</h3>
            </div>
            <div class="card-body p-0">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->products as $product)
                        <tr>
                            <td>{{ $product->pivot->product_name }}</td>
                            <td>{{ number_format($product->pivot->price, 2) }}</td>
                            <td>{{ $product->pivot->quantity }}</td>
                            <td>{{ number_format($product->pivot->price * $product->pivot->quantity, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header">Shipping Address</div>
            <div class="card-body">
                @php $address = $order->shippingAddress; @endphp
                <p>
                    <strong>Name:</strong> {{ $address->first_name }} {{ $address->last_name }} <br>
                    <strong>Email:</strong> {{ $address->email }} <br>
                    <strong>Address:</strong> {{ $address->street_address }}, {{ $address->city }} <br>
                    <strong>Country:</strong> {{ $address->country }}
                </p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-primary card-outline">
            <div class="card-header">Update Status</div>
            <div class="card-body">
                <form action="{{ route('dashboard.orders.update', $order->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label>Order Status</label>
                        <select name="status" class="form-control">
                            @foreach(['pending', 'processing', 'shipped', 'delivered', 'cancelled'] as $st)
                            <option value="{{ $st }}" @selected($order->status == $st)>{{ ucfirst($st) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Update Status</button>
                </form>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header">Order Summary</div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr>
                        <td>Subtotal:</td>
                        <td class="text-right">{{ number_format($order->total - $order->tax, 2) }}</td>
                    </tr>
                    <tr>
                        <td>Tax:</td>
                        <td class="text-right">{{ number_format($order->tax, 2) }}</td>
                    </tr>
                    <tr>
                        <td><strong>Total:</strong></td>
                        <td class="text-right"><strong>{{ number_format($order->total, 2) }}</strong></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection