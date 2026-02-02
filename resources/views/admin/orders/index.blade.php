@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Orders Management</h2>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Order ID</th>
                            <th>Customer</th>
                            <th>Date</th>
                            <th>Subtotal</th>
                            <th>Discount</th>
                            <th>Points Redeemed</th>
                            <th>Total</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                        <tr>
                            <td class="ps-4 fw-bold">#{{ $order->id }}</td>
                            <td>{{ $order->user ? $order->user->name : 'Walk-in Customer' }}</td>
                            <td>{{ $order->created_at->format('M d, Y H:i') }}</td>
                            <td>${{ number_format($order->total + $order->discount_amount + $order->points_redeemed, 2) }}</td>
                            <td class="text-warning">-${{ number_format($order->discount_amount, 2) }}</td>
                            <td class="text-info">-${{ number_format($order->points_redeemed, 2) }}</td>
                            <td class="fw-bold text-success">${{ number_format($order->total, 2) }}</td>
                            <td class="text-center">
                                <span class="badge bg-success opacity-75">Completed</span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">No orders found</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white border-0 py-3">
            {{ $orders->links() }}
        </div>
    </div>
</div>
@endsection
