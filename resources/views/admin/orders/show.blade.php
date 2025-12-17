@include('include.master')

@section('content')
<div class="container mt-4">
    <h1 class="mb-3">Order #{{ $order->id }}</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row mb-4">
        <div class="col-md-6">
            <h5>Customer</h5>
            <p class="mb-1"><strong>{{ $order->name }}</strong></p>
            <p class="mb-1">{{ $order->email }} | {{ $order->phone }}</p>
            <p class="mb-0">{{ $order->address }}, {{ $order->city }}, {{ $order->state }} - {{ $order->pincode }}</p>
        </div>
        <div class="col-md-6">
            <h5>Order Summary</h5>
            <p class="mb-1">Subtotal: {{ $order->subtotal }}</p>
            <p class="mb-1">Shipping: {{ $order->shipping }}</p>
            <p class="mb-1">COD Fee: {{ $order->cod_fee }}</p>
            <p class="mb-1">Discount: -{{ $order->discount }}</p>
            <p class="mb-1">Online Discount: -{{ $order->online_discount }}</p>
            <p class="mb-1"><strong>Total: {{ $order->final_total }}</strong></p>
            <p class="mb-1">Payment Method: {{ strtoupper($order->payment_method) }}</p>
            <p class="mb-1">Payment Status: {{ ucfirst($order->payment_status) }}</p>
            <p class="mb-0">Status: {{ ucfirst($order->status) }}</p>
        </div>
    </div>

    <h5>Items</h5>
    <table class="table table-sm table-striped mb-4">
        <thead>
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Qty</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->product_name }}</td>
                    <td>{{ $item->price }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ $item->price * $item->quantity }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h5>Update Status</h5>
    <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST" class="row g-3 align-items-end">
        @csrf
        <div class="col-md-4">
            <label class="form-label">Order Status</label>
            <select name="status" class="form-select">
                @foreach(['pending','shipped','delivered','cancelled'] as $status)
                    <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">Payment Status</label>
            <select name="payment_status" class="form-select">
                @foreach(['pending','paid','failed','refunded'] as $status)
                    <option value="{{ $status }}" @selected($order->payment_status === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <button type="submit" class="btn btn-primary">Save</button>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-link">Back</a>
        </div>
    </form>
</div>
@endsection
