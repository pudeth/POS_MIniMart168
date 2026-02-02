@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4">Dashboard Overview</h2>
    
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card card-summary bg-primary text-white">
                <div class="card-body">
                    <h5>Total Sales</h5>
                    <h2>${{ number_format($totalSales, 2) }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-summary bg-success text-white">
                <div class="card-body">
                    <h5>Orders Count</h5>
                    <h2>{{ $totalOrders }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-summary bg-info text-white">
                <div class="card-body">
                    <h5>Total Products</h5>
                    <h2>{{ $totalProducts }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-none shadow-sm">
        <div class="card-header bg-white">
            <h5 class="mb-0">Recent Orders</h5>
        </div>
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Order ID</th>
                        <th>Date</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentOrders as $order)
                    <tr>
                        <td>
                            <span class="fw-bold">#{{ $order->id }}</span>
                        </td>
                        <td>{{ $order->created_at->format('M d, Y H:i') }}</td>
                        <td>
                            <span class="fw-bold text-success">${{ number_format($order->total, 2) }}</span>
                        </td>
                        <td>
                            <span class="badge bg-success">{{ ucfirst($order->status) }}</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
