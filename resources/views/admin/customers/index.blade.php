@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold text-dark">Customers Management</h2>
    <div class="d-flex gap-2">
        <input type="text" id="searchCustomer" class="form-control" placeholder="Search customers..." style="width: 250px;">
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Address</th>
                        <th>Points</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="customersTable">
                    @forelse($customers as $customer)
                    <tr class="customer-row" data-name="{{ strtolower($customer->name) }}" data-phone="{{ $customer->phone ?? '' }}">
                        <td>{{ $customer->id }}</td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px;">
                                    <span class="text-white fw-bold small">{{ strtoupper(substr($customer->name, 0, 1)) }}</span>
                                </div>
                                <span class="fw-bold">{{ $customer->name }}</span>
                            </div>
                        </td>
                        <td>
                            @if($customer->phone)
                                <span class="text-muted">{{ $customer->phone }}</span>
                            @else
                                <span class="text-muted fst-italic">No phone</span>
                            @endif
                        </td>
                        <td>
                            @if($customer->home_number || $customer->street_number)
                                <small class="text-muted">
                                    {{ $customer->home_number }} {{ $customer->street_number }}
                                </small>
                            @else
                                <span class="text-muted fst-italic">No address</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-success fs-6">{{ number_format($customer->points, 0) }} pts</span>
                        </td>
                        <td>{{ $customer->created_at->format('M d, Y') }}</td>
                        <td>
                            <a href="{{ route('customers.edit', $customer) }}" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form method="POST" action="{{ route('customers.destroy', $customer) }}" class="d-inline" onsubmit="return confirm('Are you sure? This will delete all customer data.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            <i class="fas fa-users fa-2x mb-2"></i>
                            <p>No customers found.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($customers->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $customers->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Customer Statistics Cards -->
<div class="row mt-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body text-center">
                <i class="fas fa-users fa-2x mb-2"></i>
                <h4>{{ $customers->total() }}</h4>
                <small>Total Customers</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body text-center">
                <i class="fas fa-star fa-2x mb-2"></i>
                <h4>{{ number_format($customers->sum('points'), 0) }}</h4>
                <small>Total Points</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body text-center">
                <i class="fas fa-phone fa-2x mb-2"></i>
                <h4>{{ $customers->whereNotNull('phone')->count() }}</h4>
                <small>With Phone</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body text-center">
                <i class="fas fa-map-marker-alt fa-2x mb-2"></i>
                <h4>{{ $customers->where(function($q) { return $q->whereNotNull('home_number')->orWhereNotNull('street_number'); })->count() }}</h4>
                <small>With Address</small>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.getElementById('searchCustomer').addEventListener('input', function(e) {
    const term = e.target.value.toLowerCase();
    const rows = document.querySelectorAll('.customer-row');
    
    rows.forEach(row => {
        const name = row.getAttribute('data-name');
        const phone = row.getAttribute('data-phone');
        const matches = name.includes(term) || phone.includes(term);
        row.style.display = matches ? '' : 'none';
    });
});
</script>
@endsection