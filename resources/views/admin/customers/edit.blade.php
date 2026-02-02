@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold text-dark">Edit Customer</h2>
    <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-2"></i>Back to Customers
    </a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0 fw-bold">Customer Information</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('customers.update', $customer) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Full Name</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                                   value="{{ old('name', $customer->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Phone Number</label>
                            <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" 
                                   value="{{ old('phone', $customer->phone) }}">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Home Number</label>
                            <input type="text" name="home_number" class="form-control @error('home_number') is-invalid @enderror" 
                                   value="{{ old('home_number', $customer->home_number) }}">
                            @error('home_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Street Number</label>
                            <input type="text" name="street_number" class="form-control @error('street_number') is-invalid @enderror" 
                                   value="{{ old('street_number', $customer->street_number) }}">
                            @error('street_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold">Loyalty Points</label>
                        <input type="number" name="points" class="form-control @error('points') is-invalid @enderror" 
                               value="{{ old('points', $customer->points) }}" min="0" step="0.01" required>
                        @error('points')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Current points value: ${{ number_format($customer->points, 2) }}</small>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Update Customer
                        </button>
                        <a href="{{ route('customers.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <!-- Customer Summary Card -->
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h6 class="mb-0 fw-bold">
                    <i class="fas fa-user me-2"></i>Customer Summary
                </h6>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center mx-auto mb-2" style="width: 60px; height: 60px;">
                        <span class="text-white fw-bold h4 mb-0">{{ strtoupper(substr($customer->name, 0, 1)) }}</span>
                    </div>
                    <h5 class="fw-bold">{{ $customer->name }}</h5>
                    <small class="text-muted">Customer ID: #{{ $customer->id }}</small>
                </div>
                
                <hr>
                
                <div class="mb-2">
                    <small class="text-muted">Member Since:</small>
                    <div class="fw-bold">{{ $customer->created_at->format('F d, Y') }}</div>
                </div>
                
                <div class="mb-2">
                    <small class="text-muted">Last Updated:</small>
                    <div class="fw-bold">{{ $customer->updated_at->format('F d, Y') }}</div>
                </div>
                
                <div class="mb-2">
                    <small class="text-muted">Current Points:</small>
                    <div class="fw-bold text-success">{{ number_format($customer->points, 0) }} points</div>
                    <small class="text-muted">(Worth ${{ number_format($customer->points, 2) }})</small>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions Card -->
        <div class="card">
            <div class="card-header bg-white">
                <h6 class="mb-0 fw-bold">Quick Actions</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <button class="btn btn-outline-success btn-sm" onclick="addPoints()">
                        <i class="fas fa-plus me-2"></i>Add Points
                    </button>
                    <button class="btn btn-outline-warning btn-sm" onclick="deductPoints()">
                        <i class="fas fa-minus me-2"></i>Deduct Points
                    </button>
                    <button class="btn btn-outline-info btn-sm" onclick="resetPoints()">
                        <i class="fas fa-refresh me-2"></i>Reset Points
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function addPoints() {
    const points = prompt('How many points to add?');
    if (points && !isNaN(points) && points > 0) {
        const currentPoints = parseFloat(document.querySelector('input[name="points"]').value);
        document.querySelector('input[name="points"]').value = currentPoints + parseFloat(points);
    }
}

function deductPoints() {
    const points = prompt('How many points to deduct?');
    if (points && !isNaN(points) && points > 0) {
        const currentPoints = parseFloat(document.querySelector('input[name="points"]').value);
        const newPoints = Math.max(0, currentPoints - parseFloat(points));
        document.querySelector('input[name="points"]').value = newPoints;
    }
}

function resetPoints() {
    if (confirm('Are you sure you want to reset points to 0?')) {
        document.querySelector('input[name="points"]').value = 0;
    }
}
</script>
@endsection