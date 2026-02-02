@extends('layouts.app')

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">
<div class="container-fluid">
    <div id="product-detail-sidebar" class="position-fixed h-100 shadow-sm p-3" style="display: none; left: 0; top: 0; width: 300px; z-index: 1050; background: white; border-right: 1px solid #dee2e6;">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="mb-0 fw-bold">Product Details</h5>
            <button class="btn-close" onclick="closeProductDetail()"></button>
        </div>
        <div id="sidebar-product-image" class="text-center mb-3"></div>
        <h4 id="sidebar-product-name" class="fw-bold"></h4>
        <div class="d-flex justify-content-between mb-3">
            <span class="text-muted">Price:</span>
            <span id="sidebar-product-price" class="fw-bold text-primary"></span>
        </div>
        <div class="d-flex justify-content-between mb-4">
            <span class="text-muted">Stock:</span>
            <span id="sidebar-product-stock" class="badge bg-info"></span>
        </div>
        <button id="sidebar-add-btn" class="btn btn-primary w-100 py-2">
            <i class="fas fa-cart-plus me-2"></i>Add to Cart
        </button>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0 fw-bold text-primary"><i class="fas fa-shopping-basket me-2"></i>Smart POS</h4>
                        <div class="d-flex gap-2">
                            <input type="text" id="search" class="form-control" placeholder="Search products..." style="width: 250px;">
                            <a href="{{ route('admin.login') }}" class="btn btn-outline-secondary">Admin</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row" id="product-list">
                @foreach($products as $product)
                <div class="col-md-3 mb-4 product-item" data-name="{{ strtolower($product->name) }}" onclick="showProductDetail({{ $product }})">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="card-body text-center p-3">
                            @if($product->image)
                                <img src="/images/{{ $product->image }}" class="img-fluid mb-3 rounded" style="height: 100px; object-fit: contain;">
                            @else
                                <div class="bg-light py-4 mb-3 rounded text-muted">
                                    <i class="fas fa-box fa-2x"></i>
                                </div>
                            @endif
                            <h6 class="fw-bold mb-1 text-truncate">{{ $product->name }}</h6>
                            <p class="text-primary fw-bold mb-1">${{ number_format($product->price, 2) }}</p>
                            <small class="text-muted">Stock: {{ $product->stock }}</small>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0 sticky-top" style="top: 20px;">
                <div class="card-header bg-white py-3 border-bottom">
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-uppercase text-muted mb-1">Find Customer (Phone)</label>
                        <div class="input-group input-group-sm mb-2">
                            <input type="text" id="search-phone" class="form-control shadow-none" placeholder="Enter phone number...">
                            <button class="btn btn-primary" onclick="searchCustomerByPhone()">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="form-label fw-bold small text-uppercase text-muted mb-0">Select Customer</label>
                        <button class="btn btn-sm btn-outline-primary py-0" data-bs-toggle="modal" data-bs-target="#newCustomerModal">
                            <i class="fas fa-plus me-1"></i>New
                        </button>
                    </div>
                    <select id="customer-select" class="form-select border-0 bg-light shadow-none" onchange="updateCustomerInfo()">
                        <option value="">Walk-in Customer</option>
                        @foreach($users as $user)
                        <option value="{{ $user->id }}" data-points="{{ $user->points }}">{{ $user->name }} ({{ $user->points }} pts)</option>
                        @endforeach
                    </select>
                </div>
                
                <div class="card-body p-0">
                    <div id="cart-items" style="max-height: 400px; overflow-y: auto; padding: 0 1.25rem;">
                        <p class="text-center text-muted py-5">Cart is empty</p>
                    </div>
                </div>

                <div class="card-footer bg-white border-top p-4">
                    <!-- Customer Points Info -->
                    <div id="customer-points-info" class="mb-3 p-3 bg-gradient rounded border border-success" style="display: none; background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-success fw-bold">Available Points</small>
                                <div class="h5 mb-0 text-success"><span id="available-points">0</span> pts</div>
                            </div>
                            <div class="text-end">
                                <small class="text-muted">Worth</small>
                                <div class="h6 mb-0 text-success">$<span id="points-value">0.00</span></div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Discount Buttons -->
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-uppercase text-muted mb-2">Quick Discounts</label>
                        <div class="d-flex gap-2 mb-2">
                            <button class="btn btn-outline-warning btn-sm flex-fill quick-discount-btn" onclick="applyDiscount(5)">5%</button>
                            <button class="btn btn-outline-warning btn-sm flex-fill quick-discount-btn" onclick="applyDiscount(10)">10%</button>
                            <button class="btn btn-outline-warning btn-sm flex-fill quick-discount-btn" onclick="applyDiscount(15)">15%</button>
                            <button class="btn btn-outline-warning btn-sm flex-fill quick-discount-btn" onclick="applyDiscount(20)">20%</button>
                        </div>
                    </div>

                    <!-- Advanced Options (Collapsible) -->
                    <div class="mb-3">
                        <button class="btn btn-link p-0 text-decoration-none small" type="button" data-bs-toggle="collapse" data-bs-target="#advancedOptions">
                            <i class="fas fa-cog me-1"></i>Advanced Options
                        </button>
                        <div class="collapse" id="advancedOptions">
                            <div class="mt-2">
                                <div id="redeem-points-container" class="mb-3" style="display: none;">
                                    <label class="form-label small fw-bold">Redeem Points ($1 = 1pt)</label>
                                    <input type="number" id="redeem-points" class="form-control shadow-none" value="0" min="0" oninput="calculateTotal()">
                                </div>
                                <div class="row">
                                    <div class="col-6 mb-2">
                                        <label class="form-label small fw-bold">Discount (%)</label>
                                        <input type="number" id="discount-percent" class="form-control shadow-none" value="0" min="0" max="100" oninput="calculateTotal()">
                                    </div>
                                    <div class="col-6 mb-2">
                                        <label class="form-label small fw-bold">Fixed Discount ($)</label>
                                        <input type="number" id="additional-discount" class="form-control shadow-none" value="0" min="0" oninput="calculateTotal()">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Order Summary -->
                    <div class="payment-summary rounded p-3 mb-3 animate-fade-in">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted small">Subtotal:</span>
                            <span id="summary-subtotal" class="fw-bold">$0.00</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1" id="discount-row" style="display: none;">
                            <span class="text-warning small">Discount:</span>
                            <span id="summary-discount" class="text-warning fw-bold">-$0.00</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1" id="points-row" style="display: none;">
                            <span class="text-info small">Points Used:</span>
                            <span id="summary-points" class="text-info fw-bold">-$0.00</span>
                        </div>
                        <hr class="my-2">
                        <div class="d-flex justify-content-between">
                            <span class="h5 fw-bold text-success mb-0">TOTAL:</span>
                            <span id="summary-total" class="h4 fw-bold text-success mb-0">$0.00</span>
                        </div>
                        <div class="text-end mt-1">
                            <small class="text-muted">Earn: <span id="points-earned" class="fw-bold text-success">0</span> points</small>
                        </div>
                    </div>

                    <!-- Buy Now Button -->
                    <button class="btn btn-success w-100 py-3 fw-bold shadow-lg" onclick="showPaymentModal()" style="font-size: 1.1rem; border-radius: 12px;">
                        <i class="fas fa-shopping-cart me-2"></i>BUY NOW
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Payment Modal -->
<div class="modal fade" id="paymentModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="border-radius: 15px;">
            <div class="modal-header bg-success text-white" style="border-radius: 15px 15px 0 0;">
                <h4 class="modal-title fw-bold mb-0">
                    <i class="fas fa-cash-register me-2"></i>Complete Payment
                </h4>
            </div>
            <div class="modal-body p-4">
                <div class="row">
                    <!-- Order Summary -->
                    <div class="col-md-6">
                        <h5 class="fw-bold mb-3 text-primary">
                            <i class="fas fa-receipt me-2"></i>Order Summary
                        </h5>
                        <div class="bg-light rounded p-3 mb-3">
                            <div class="table-responsive">
                                <table class="table table-sm mb-0">
                                    <thead>
                                        <tr class="border-bottom">
                                            <th class="border-0 small text-muted">Item</th>
                                            <th class="border-0 small text-muted text-center">Qty</th>
                                            <th class="border-0 small text-muted text-end">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody id="payment-items-list">
                                        <!-- Items will be populated here -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        
                        <!-- Totals -->
                        <div class="bg-white border rounded p-3">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Subtotal:</span>
                                <span id="payment-subtotal" class="fw-bold">$0.00</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2" id="payment-discount-row" style="display: none;">
                                <span class="text-warning">Discount:</span>
                                <span id="payment-discount" class="text-warning fw-bold">-$0.00</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2" id="payment-points-row" style="display: none;">
                                <span class="text-info">Points Used:</span>
                                <span id="payment-points" class="text-info fw-bold">-$0.00</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between">
                                <span class="h5 fw-bold text-success">TOTAL:</span>
                                <span id="payment-total" class="h4 fw-bold text-success">$0.00</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Payment Section -->
                    <div class="col-md-6">
                        <h5 class="fw-bold mb-3 text-primary">
                            <i class="fas fa-money-bill-wave me-2"></i>Payment Details
                        </h5>
                        
                        <!-- Amount to Pay -->
                        <div class="bg-success bg-opacity-10 border border-success rounded p-3 mb-3 text-center">
                            <small class="text-muted d-block">Amount to Pay</small>
                            <div class="h2 fw-bold text-success mb-0" id="amount-to-pay">$0.00</div>
                        </div>
                        
                        <!-- Payment Input -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">
                                <i class="fas fa-dollar-sign me-1"></i>Amount Paid
                            </label>
                            <input type="number" id="amount-paid" class="form-control form-control-lg fw-bold text-center" 
                                   style="font-size: 1.5rem; border: 2px solid #28a745; border-radius: 10px;" 
                                   placeholder="0.00" min="0" step="0.01" oninput="calculateChange()">
                        </div>
                        
                        <!-- Quick Amount Buttons -->
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Quick Amount</label>
                            <div class="row g-2" id="quick-amounts">
                                <!-- Quick amount buttons will be generated here -->
                            </div>
                        </div>
                        
                        <!-- Change Display -->
                        <div class="bg-warning bg-opacity-10 border border-warning rounded p-3 mb-3 text-center">
                            <small class="text-muted d-block">Change</small>
                            <div class="h3 fw-bold mb-0" id="change-amount" style="color: #f57c00;">$0.00</div>
                        </div>
                        
                        <!-- Payment Status -->
                        <div id="payment-status" class="alert alert-info" style="display: none;">
                            <i class="fas fa-info-circle me-2"></i>
                            <span id="payment-message"></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light" style="border-radius: 0 0 15px 15px;">
                <button type="button" class="btn btn-secondary btn-lg" onclick="closePaymentModal()">
                    <i class="fas fa-times me-2"></i>Cancel
                </button>
                <button type="button" class="btn btn-success btn-lg px-4" id="confirm-payment-btn" onclick="processPayment()" disabled>
                    <i class="fas fa-check-circle me-2"></i>Complete Payment
                </button>
            </div>
        </div>
    </div>
</div>

<!-- New Customer Modal -->
<div class="modal fade" id="newCustomerModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Add New Customer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="new-customer-form">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Full Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Phone Number</label>
                        <input type="text" name="phone" class="form-control">
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold">Home Number</label>
                            <input type="text" name="home_number" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold">Street Number</label>
                            <input type="text" name="street_number" class="form-control">
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary px-4" onclick="saveCustomer()">Save Customer</button>
            </div>
        </div>
    </div>
</div>

<!-- Receipt Modal -->
<div class="modal fade" id="receiptModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-sm">
        <div class="modal-content" id="receipt-modal-content" style="border-radius: 15px;">
            <div class="modal-body p-4">
                <div class="text-center mb-4">
                    <h3 class="fw-bold mb-1 text-success">
                        <i class="fas fa-check-circle me-2"></i>PAYMENT SUCCESS
                    </h3>
                    <h5 class="fw-bold mb-0">SMART MART</h5>
                    <small class="text-muted">Customer Receipt</small>
                </div>
                
                <hr style="border-top: 2px dashed #28a745;">
                
                <div id="receipt-items-list" class="small mb-3"></div>
                
                <hr style="border-top: 1px dashed #000;">
                
                <div class="d-flex justify-content-between small mb-1">
                    <span>Subtotal:</span>
                    <span id="receipt-subtotal" class="fw-bold"></span>
                </div>
                <div class="d-flex justify-content-between small text-warning mb-1">
                    <span>Discount:</span>
                    <span id="receipt-discount" class="fw-bold"></span>
                </div>
                <div class="d-flex justify-content-between small text-info mb-2">
                    <span>Points Used:</span>
                    <span id="receipt-points-used" class="fw-bold"></span>
                </div>
                
                <div class="bg-success bg-opacity-10 rounded p-2 mb-3">
                    <div class="d-flex justify-content-between fw-bold h5 mb-0 text-success">
                        <span>TOTAL:</span>
                        <span id="receipt-total"></span>
                    </div>
                </div>
                
                <hr style="border-top: 1px dashed #000;">
                
                <div class="d-flex justify-content-between small mb-1">
                    <span>Amount Paid:</span>
                    <span id="receipt-paid" class="fw-bold"></span>
                </div>
                <div class="d-flex justify-content-between small fw-bold mb-3">
                    <span>Change:</span>
                    <span id="receipt-change" class="text-warning"></span>
                </div>
                
                <div class="bg-gradient rounded p-3 text-center border border-success mb-4" style="background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);">
                    <h6 class="text-success fw-bold mb-1">
                        <i class="fas fa-star me-1"></i>POINTS EARNED
                    </h6>
                    <div class="h4 fw-bold text-success mb-0">
                        <span id="receipt-points-earned"></span> POINTS
                    </div>
                </div>
                
                <div class="text-center small text-muted mb-3">
                    <div>Thank you for shopping with us!</div>
                    <div>{{ date('Y-m-d H:i:s') }}</div>
                </div>
                
                <div class="text-center no-print">
                    <button class="btn btn-success w-100 mb-2 fw-bold" onclick="location.reload()">
                        <i class="fas fa-plus me-2"></i>NEW SALE
                    </button>
                    <button class="btn btn-outline-secondary w-100" onclick="window.print()">
                        <i class="fas fa-print me-2"></i>Print Receipt
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @media print {
        .no-print { display: none !important; }
        body * { visibility: hidden; }
        #receipt-modal-content, #receipt-modal-content * { visibility: visible; }
        #receipt-modal-content { position: absolute; left: 0; top: 0; width: 100%; }
    }
    .product-item { 
        cursor: pointer; 
        transition: all 0.3s ease;
    }
    .product-item:hover { 
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }
    .btn-white { 
        background: white; 
        color: #333; 
    }
    .cart-item {
        transition: all 0.2s ease;
    }
    .cart-item:hover {
        background-color: #f8f9fa;
        border-radius: 8px;
    }
    .bg-gradient {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    .btn-success {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        border: none;
        transition: all 0.3s ease;
    }
    .btn-success:hover {
        background: linear-gradient(135deg, #218838 0%, #1ea080 100%);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(40, 167, 69, 0.4);
    }
    .modal-content {
        border: none;
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    }
    .form-control:focus {
        border-color: #28a745;
        box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
    }
    .quick-discount-btn {
        transition: all 0.2s ease;
    }
    .quick-discount-btn:hover {
        transform: scale(1.05);
    }
    .payment-summary {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-left: 4px solid #28a745;
    }
    .animate-fade-in {
        animation: fadeIn 0.3s ease-in;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .pulse {
        animation: pulse 2s infinite;
    }
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }
</style>

<script>
    let cart = [];
    let paymentModal = new bootstrap.Modal(document.getElementById('paymentModal'));

    function showProductDetail(product) {
        document.getElementById('product-detail-sidebar').style.display = 'block';
        document.getElementById('sidebar-product-name').innerText = product.name;
        document.getElementById('sidebar-product-price').innerText = '$' + parseFloat(product.price).toFixed(2);
        document.getElementById('sidebar-product-stock').innerText = product.stock;
        
        const imageContainer = document.getElementById('sidebar-product-image');
        if (product.image) {
            imageContainer.innerHTML = `<img src="/images/${product.image}" class="img-fluid rounded shadow-sm" style="max-height: 100px;">`;
        } else {
            imageContainer.innerHTML = `<div class="bg-light py-3 rounded"><i class="fas fa-box fa-2x text-muted"></i></div>`;
        }

        const addBtn = document.getElementById('sidebar-add-btn');
        addBtn.onclick = function() {
            addToCart(product);
        };
    }

    function closeProductDetail() {
        document.getElementById('product-detail-sidebar').style.display = 'none';
    }

    function addToCart(product) {
        if (product.stock <= 0) {
            alert('Out of stock!');
            return;
        }

        let item = cart.find(i => i.id === product.id);
        if (item) {
            if (item.quantity < product.stock) {
                item.quantity++;
            } else {
                alert('Cannot add more than available stock');
            }
        } else {
            cart.push({...product, quantity: 1});
        }
        renderCart();
    }

    function removeFromCart(index) {
        cart.splice(index, 1);
        renderCart();
    }

    function updateQuantity(index, delta) {
        let item = cart[index];
        if (delta > 0 && item.quantity < item.stock) {
            item.quantity++;
        } else if (delta < 0 && item.quantity > 1) {
            item.quantity--;
        }
        renderCart();
    }

    function applyDiscount(percent) {
        document.getElementById('discount-percent').value = percent;
        calculateTotal();
    }

    function updateCustomerInfo() {
        const select = document.getElementById('customer-select');
        const option = select.options[select.selectedIndex];
        const points = parseFloat(option.dataset.points) || 0;
        
        const infoDiv = document.getElementById('customer-points-info');
        const redeemDiv = document.getElementById('redeem-points-container');
        
        if (select.value) {
            infoDiv.style.display = 'block';
            redeemDiv.style.display = 'block';
            document.getElementById('available-points').innerText = points;
            document.getElementById('points-value').innerText = points.toFixed(2);
            document.getElementById('redeem-points').max = points;
        } else {
            infoDiv.style.display = 'none';
            redeemDiv.style.display = 'none';
            document.getElementById('redeem-points').value = 0;
        }
        calculateTotal();
    }

    function renderCart() {
        const container = document.getElementById('cart-items');
        if (cart.length === 0) {
            container.innerHTML = '<p class="text-center text-muted py-5">Cart is empty</p>';
            calculateTotal();
            return;
        }

        let html = '';
        cart.forEach((item, index) => {
            const imgHtml = item.image 
                ? `<img src="/images/${item.image}" width="45" height="45" class="rounded shadow-sm border">`
                : `<div class="bg-light rounded border text-center" style="width:45px; height:45px; line-height:45px;"><i class="fas fa-box text-muted small"></i></div>`;

            html += `
                <div class="cart-item border-bottom py-3">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div class="d-flex align-items-center">
                            <div class="me-3">${imgHtml}</div>
                            <div>
                                <div class="fw-bold small mb-0">${item.name}</div>
                                <div class="text-muted" style="font-size: 0.75rem;">$${parseFloat(item.price).toFixed(2)} each</div>
                            </div>
                        </div>
                        <button class="btn btn-sm btn-outline-danger border-0" onclick="removeFromCart(${index})">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center bg-light rounded border p-1">
                            <button class="btn btn-sm btn-white border shadow-sm px-2 py-0" onclick="updateQuantity(${index}, -1)">-</button>
                            <span class="mx-3 fw-bold small">${item.quantity}</span>
                            <button class="btn btn-sm btn-white border shadow-sm px-2 py-0" onclick="updateQuantity(${index}, 1)">+</button>
                        </div>
                        <div class="fw-bold text-primary">
                            $${(item.price * item.quantity).toFixed(2)}
                        </div>
                    </div>
                </div>
            `;
        });
        container.innerHTML = html;
        calculateTotal();
    }

    function calculateTotal() {
        const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        
        // Percentage discount
        const discountPercent = parseFloat(document.getElementById('discount-percent').value) || 0;
        const percentAmount = subtotal * (discountPercent / 100);
        
        // Fixed additional discount
        const additionalDiscount = parseFloat(document.getElementById('additional-discount').value) || 0;
        
        const totalDiscount = percentAmount + additionalDiscount;
        
        let redeemPoints = parseFloat(document.getElementById('redeem-points').value) || 0;
        const maxPoints = parseFloat(optionDatasetPoints()) || 0;
        
        if (redeemPoints > maxPoints) {
            redeemPoints = maxPoints;
            document.getElementById('redeem-points').value = redeemPoints;
        }

        const afterDiscount = Math.max(0, subtotal - totalDiscount);
        
        if (redeemPoints > afterDiscount) {
            redeemPoints = afterDiscount;
            document.getElementById('redeem-points').value = redeemPoints;
        }

        const finalTotal = afterDiscount - redeemPoints;
        const pointsToEarn = Math.floor(finalTotal / 10);

        document.getElementById('summary-subtotal').innerText = '$' + subtotal.toFixed(2);
        document.getElementById('summary-discount').innerText = '-$' + totalDiscount.toFixed(2);
        document.getElementById('summary-points').innerText = '-$' + redeemPoints.toFixed(2);
        document.getElementById('summary-total').innerText = '$' + finalTotal.toFixed(2);
        document.getElementById('points-earned').innerText = pointsToEarn;

        // Show/hide discount and points rows
        document.getElementById('discount-row').style.display = totalDiscount > 0 ? 'flex' : 'none';
        document.getElementById('points-row').style.display = redeemPoints > 0 ? 'flex' : 'none';
    }

    function optionDatasetPoints() {
        const select = document.getElementById('customer-select');
        const option = select.options[select.selectedIndex];
        return option ? (option.dataset.points || 0) : 0;
    }

    function showPaymentModal() {
        if (cart.length === 0) return alert('Cart is empty!');

        const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        const discountPercent = parseFloat(document.getElementById('discount-percent').value) || 0;
        const percentAmount = subtotal * (discountPercent / 100);
        const additionalDiscount = parseFloat(document.getElementById('additional-discount').value) || 0;
        const totalDiscount = percentAmount + additionalDiscount;
        
        const redeemPoints = parseFloat(document.getElementById('redeem-points').value) || 0;
        const finalTotal = Math.max(0, subtotal - totalDiscount - redeemPoints);
        
        // Populate order items
        let itemsHtml = '';
        cart.forEach(item => {
            itemsHtml += `
                <tr>
                    <td class="small">${item.name}</td>
                    <td class="text-center small">${item.quantity}</td>
                    <td class="text-end small fw-bold">$${(item.price * item.quantity).toFixed(2)}</td>
                </tr>
            `;
        });
        document.getElementById('payment-items-list').innerHTML = itemsHtml;
        
        // Populate totals
        document.getElementById('payment-subtotal').innerText = '$' + subtotal.toFixed(2);
        document.getElementById('payment-discount').innerText = '-$' + totalDiscount.toFixed(2);
        document.getElementById('payment-points').innerText = '-$' + redeemPoints.toFixed(2);
        document.getElementById('payment-total').innerText = '$' + finalTotal.toFixed(2);
        document.getElementById('amount-to-pay').innerText = '$' + finalTotal.toFixed(2);
        
        // Show/hide discount and points rows
        document.getElementById('payment-discount-row').style.display = totalDiscount > 0 ? 'flex' : 'none';
        document.getElementById('payment-points-row').style.display = redeemPoints > 0 ? 'flex' : 'none';
        
        // Generate quick amount buttons
        generateQuickAmounts(finalTotal);
        
        // Reset payment form
        document.getElementById('amount-paid').value = '';
        document.getElementById('change-amount').innerText = '$0.00';
        document.getElementById('confirm-payment-btn').disabled = true;
        document.getElementById('payment-status').style.display = 'none';

        paymentModal.show();
    }

    function generateQuickAmounts(total) {
        const container = document.getElementById('quick-amounts');
        const amounts = [
            Math.ceil(total),
            Math.ceil(total / 5) * 5,
            Math.ceil(total / 10) * 10,
            Math.ceil(total / 20) * 20
        ];
        
        // Remove duplicates and sort
        const uniqueAmounts = [...new Set(amounts)].sort((a, b) => a - b);
        
        let html = '';
        uniqueAmounts.forEach(amount => {
            if (amount >= total) {
                html += `
                    <div class="col-6">
                        <button class="btn btn-outline-primary btn-sm w-100" onclick="setAmountPaid(${amount})">
                            $${amount}
                        </button>
                    </div>
                `;
            }
        });
        container.innerHTML = html;
    }

    function setAmountPaid(amount) {
        document.getElementById('amount-paid').value = amount.toFixed(2);
        calculateChange();
    }

    function calculateChange() {
        const totalText = document.getElementById('payment-total').innerText.replace('$', '');
        const total = parseFloat(totalText) || 0;
        const paid = parseFloat(document.getElementById('amount-paid').value) || 0;
        const change = Math.max(0, paid - total);
        
        document.getElementById('change-amount').innerText = '$' + change.toFixed(2);
        
        const statusDiv = document.getElementById('payment-status');
        const messageSpan = document.getElementById('payment-message');
        const confirmBtn = document.getElementById('confirm-payment-btn');
        
        if (paid === 0) {
            statusDiv.style.display = 'none';
            confirmBtn.disabled = true;
        } else if (paid < total) {
            statusDiv.className = 'alert alert-warning';
            statusDiv.style.display = 'block';
            messageSpan.innerHTML = `<strong>Insufficient payment!</strong> Need $${(total - paid).toFixed(2)} more.`;
            confirmBtn.disabled = true;
        } else {
            statusDiv.className = 'alert alert-success';
            statusDiv.style.display = 'block';
            messageSpan.innerHTML = `<strong>Payment sufficient!</strong> ${change > 0 ? `Change: $${change.toFixed(2)}` : 'Exact amount.'}`;
            confirmBtn.disabled = false;
        }
    }

    function closePaymentModal() {
        paymentModal.hide();
    }

    function processPayment() {
        const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        
        const discountPercent = parseFloat(document.getElementById('discount-percent').value) || 0;
        const percentAmount = subtotal * (discountPercent / 100);
        const additionalDiscount = parseFloat(document.getElementById('additional-discount').value) || 0;
        const totalDiscount = percentAmount + additionalDiscount;
        
        const redeemPoints = parseFloat(document.getElementById('redeem-points').value) || 0;
        const finalTotal = Math.max(0, subtotal - totalDiscount - redeemPoints);
        
        const amountPaid = parseFloat(document.getElementById('amount-paid').value) || 0;
        if (amountPaid < finalTotal) {
            return alert('Insufficient payment!');
        }
        const change = amountPaid - finalTotal;

        const pointsEarned = Math.floor(finalTotal / 10);
        const customerId = document.getElementById('customer-select').value;

        fetch('/checkout', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                items: cart,
                subtotal: subtotal,
                discount_percent: discountPercent,
                discount_amount: totalDiscount,
                points_redeemed: redeemPoints,
                total: finalTotal,
                points_earned: pointsEarned,
                user_id: customerId
            })
        })
        .then(res => {
            if (!res.ok) {
                return res.json().then(err => { throw err; });
            }
            return res.json();
        })
        .then(data => {
            if (data.success) {
                paymentModal.hide();
                
                // Show Receipt Modal
                document.getElementById('receipt-subtotal').innerText = '$' + subtotal.toFixed(2);
                document.getElementById('receipt-discount').innerText = '-$' + totalDiscount.toFixed(2);
                document.getElementById('receipt-points-used').innerText = '-$' + redeemPoints.toFixed(2);
                document.getElementById('receipt-total').innerText = '$' + finalTotal.toFixed(2);
                document.getElementById('receipt-paid').innerText = '$' + amountPaid.toFixed(2);
                document.getElementById('receipt-change').innerText = '$' + change.toFixed(2);
                document.getElementById('receipt-points-earned').innerText = pointsEarned;

                let itemsHtml = '';
                cart.forEach(item => {
                    itemsHtml += `
                        <div class="d-flex justify-content-between">
                            <span>${item.name} x${item.quantity}</span>
                            <span>$${(item.price * item.quantity).toFixed(2)}</span>
                        </div>
                    `;
                });
                document.getElementById('receipt-items-list').innerHTML = itemsHtml;

                const rModal = new bootstrap.Modal(document.getElementById('receiptModal'));
                rModal.show();
                
                cart = [];
                renderCart();
                
                // Reset form
                document.getElementById('discount-percent').value = 0;
                document.getElementById('additional-discount').value = 0;
                document.getElementById('redeem-points').value = 0;
                document.getElementById('customer-select').value = '';
                updateCustomerInfo();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Checkout Error:', error);
            alert('Checkout failed: ' + (error.message || 'Check console for details'));
        });
    }

    function searchCustomerByPhone() {
        const phone = document.getElementById('search-phone').value;
        if (!phone) return alert('Please enter a phone number');

        fetch(`/customers/search?phone=${phone}`)
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                if (data.found) {
                    const select = document.getElementById('customer-select');
                    select.value = data.user.id;
                    updateCustomerInfo();
                    alert(`Customer found: ${data.user.name}`);
                } else {
                    if (confirm('Customer not found. Create new?')) {
                        const modal = new bootstrap.Modal(document.getElementById('newCustomerModal'));
                        document.querySelector('#newCustomerModal [name="phone"]').value = phone;
                        modal.show();
                    }
                }
            }
        });
    }

    function saveCustomer() {
        const form = document.getElementById('new-customer-form');
        const formData = new FormData(form);
        const data = Object.fromEntries(formData.entries());

        fetch('/customers', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify(data)
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const select = document.getElementById('customer-select');
                const option = new Option(`${data.user.name} (0 pts)`, data.user.id);
                option.dataset.points = 0;
                select.add(option);
                select.value = data.user.id;
                updateCustomerInfo();
                
                const modal = bootstrap.Modal.getInstance(document.getElementById('newCustomerModal'));
                modal.hide();
                form.reset();
            } else {
                alert('Error: ' + JSON.stringify(data.errors));
            }
        });
    }

    document.getElementById('search').addEventListener('input', function(e) {
        const term = e.target.value.toLowerCase();
        document.querySelectorAll('.product-item').forEach(item => {
            const name = item.getAttribute('data-name');
            item.style.display = name.includes(term) ? 'block' : 'none';
        });
    });
</script>
@endsection
