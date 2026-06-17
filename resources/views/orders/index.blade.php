@extends('layouts.header')

@section('title', 'Orders')

@section('content')

<style>
body {
    background: #f4f6f9;
    font-family: Arial;
}

.container {
    padding: 20px;
}

table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    border-radius: 10px;
    overflow: hidden;
}

th {
    background: #111;
    color: #fff;
    padding: 12px;
}

td {
    padding: 12px;
    border-bottom: 1px solid #eee;
}

tr:hover {
    background: #f9f9f9;
}

button {
    padding: 6px 10px;
    background: green;
    color: #fff;
    border: none;
    border-radius: 5px;
}

select {
    padding: 6px;
}
</style>

<div class="container">

<h2>🧾 Order Master</h2>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Phone</th>
            <th>Total</th>
            <th>Payment</th>
            <th>Status</th>
            <th>Action</th>
            {{-- <th>Update</th> --}}
        </tr>
    </thead>

    <tbody>
        @foreach($orders as $order)
        <tr>
            <td>#{{ $order->id }}</td>
            <td>{{ $order->full_name }}</td>
            <td>{{ $order->phone }}</td>
            <td>₹{{ $order->grand_total }}</td>
            <td>{{ $order->payment_method }}</td>
            <td>{{ $order->order_status }}</td>

            <td>
                <form method="POST" action="{{ route('orders.update', $order->id) }}">
                    @csrf
                    @method('PUT')

                    <select name="order_status">
                        <option value="pending" {{ $order->order_status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="processing" {{ $order->order_status == 'processing' ? 'selected' : '' }}>Processing</option>
                        <option value="shipped" {{ $order->order_status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                        <option value="delivered" {{ $order->order_status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                    </select>

                    <button type="submit">Update</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

</div>

@endsection