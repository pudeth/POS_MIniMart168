@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4">System Settings</h2>

    <div class="row">
        <div class="col-md-6">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold text-primary"><i class="fas fa-inventory me-2"></i>Inventory Settings</h5>
                </div>
                <div class="card-body">
                    <form action="{{ url('admin/settings') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-bold">Low Stock Threshold</label>
                            <input type="number" name="low_stock_threshold" class="form-control" value="5">
                            <div class="form-text">Products with stock at or below this level will show a "Low Stock" warning.</div>
                        </div>
                        <button type="submit" class="btn btn-primary">Save Inventory Settings</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold text-success"><i class="fas fa-coins me-2"></i>Points & Loyalty</h5>
                </div>
                <div class="card-body">
                    <form action="{{ url('admin/settings') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-bold">Points Earning Rate</label>
                            <div class="input-group">
                                <span class="input-group-text">$10 spent =</span>
                                <input type="number" name="points_rate" class="form-control" value="1">
                                <span class="input-group-text">Points</span>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Points Redemption Value</label>
                            <div class="input-group">
                                <span class="input-group-text">1 Point =</span>
                                <span class="input-group-text">$</span>
                                <input type="number" name="redemption_value" class="form-control" value="1" step="0.01">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success">Save Loyalty Settings</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
