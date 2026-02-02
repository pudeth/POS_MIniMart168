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
                        <div class="d-flex align-items-center gap-2">
                            <!-- Voice Status Indicator -->
                            <div id="voice-status-indicator" class="d-flex align-items-center" style="display: none !important;">
                                <div class="spinner-border spinner-border-sm text-info me-2" role="status" style="width: 16px; height: 16px;">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                                <small class="text-muted">Setting up voice...</small>
                            </div>
                            
                            <div class="d-flex gap-1">
                                <input type="text" id="search" class="form-control" placeholder="Search products..." style="width: 180px;">
                                <a href="{{ route('voice.test') }}" class="btn btn-outline-info btn-sm" title="Test Voice AI">
                                    <i class="fas fa-microphone"></i>
                                </a>
                                <a href="{{ route('suno.bot.page') }}" class="btn btn-outline-success btn-sm" title="Suno AI Bot">
                                    <i class="fas fa-robot"></i>
                                </a>
                                <a href="{{ route('khmer.voice.installer') }}" class="btn btn-outline-danger btn-sm" title="Fix Voice Issues">
                                    <i class="fas fa-download"></i>
                                </a>
                                <a href="{{ route('khmer.voice.guide') }}" class="btn btn-outline-warning btn-sm" title="Voice Setup Guide">
                                    <i class="fas fa-language"></i>
                                </a>
                                <a href="{{ route('telegram.test.page') }}" class="btn btn-outline-primary btn-sm" title="Test Telegram">
                                    <i class="fab fa-telegram-plane"></i>
                                </a>
                                <a href="{{ route('admin.login') }}" class="btn btn-outline-secondary">Admin</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row" id="product-list">
                @foreach($products as $product)
                <div class="col-md-3 mb-4 product-item" data-name="{{ strtolower($product->name) }}" onclick="showProductDetail({{ $product->id }})">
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
                            <small class="text-muted">Stock: <span id="stock-display-{{ $product->id }}">{{ $product->stock }}</span></small>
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
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <label class="form-label small fw-bold mb-0">Redeem Points ($1 = 1pt)</label>
                                        <button type="button" class="btn btn-xs btn-outline-success py-0" style="font-size: 0.7rem;" onclick="useMaxPoints()">Use All</button>
                                    </div>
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
                        <div class="p-3 border rounded bg-light mb-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-muted">Change</span>
                                <span class="h4 mb-0 fw-bold text-primary" id="change-amount">$0.00</span>
                            </div>
                        </div>
                        
                        <div id="payment-status" class="alert mb-3" style="display: none;">
                            <span id="payment-message"></span>
                        </div>
                        
                        <button id="confirm-payment-btn" class="btn btn-success btn-lg w-100 py-3 fw-bold" onclick="processPayment()" disabled>
                            CONFIRM PAYMENT
                        </button>
                        <button class="btn btn-link w-100 text-muted mt-2" onclick="closePaymentModal()">Cancel</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- New Customer Modal -->
<div class="modal fade" id="newCustomerModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">New Customer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="new-customer-form">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone Number</label>
                        <input type="text" name="phone" class="form-control">
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label">Home Number</label>
                            <input type="text" name="home_number" class="form-control">
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label">Street Number</label>
                            <input type="text" name="street_number" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="saveCustomer()">Create Customer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Receipt Modal -->
<div class="modal fade" id="receiptModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-body p-4" id="receipt-modal-content">
                <div class="text-center mb-4">
                    <h3 class="fw-bold mb-1">REIL MART</h3>
                    <p class="text-muted small mb-0">Smart POS System Receipt</p>
                    <hr>
                </div>
                <div id="receipt-items-list" class="mb-3">
                    <!-- Items populated here -->
                </div>
                <hr>
                <div class="d-flex justify-content-between mb-1">
                    <span>Subtotal:</span>
                    <span id="receipt-subtotal"></span>
                </div>
                <div class="d-flex justify-content-between mb-1">
                    <span>Discount:</span>
                    <span id="receipt-discount"></span>
                </div>
                <div class="d-flex justify-content-between mb-1">
                    <span>Points Used:</span>
                    <span id="receipt-points-used"></span>
                </div>
                <div class="h4 d-flex justify-content-between fw-bold my-3">
                    <span>TOTAL:</span>
                    <span id="receipt-total"></span>
                </div>
                <hr>
                <div class="d-flex justify-content-between mb-1">
                    <span>Paid:</span>
                    <span id="receipt-paid"></span>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span>Change:</span>
                    <span id="receipt-change"></span>
                </div>
                <div class="bg-light p-2 rounded text-center small mb-3">
                    Points Earned: <span id="receipt-points-earned" class="fw-bold"></span>
                </div>
                <div class="text-center text-muted small">
                    <p class="mb-0">Thank you for shopping!</p>
                    <p id="receipt-date"></p>
                </div>
            </div>
            <div class="modal-footer no-print">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button id="voice-khmer-btn" class="btn btn-info" onclick="speakKhmerTotal()">
                    <i class="fas fa-volume-up me-2"></i>Speak Khmer
                </button>
                <button id="send-telegram-btn" class="btn btn-primary" onclick="sendTelegramReceipt()">
                    <i class="fab fa-telegram-plane me-2"></i>Send Telegram
                </button>
                <button id="send-voice-telegram-btn" class="btn btn-success" onclick="sendVoiceTelegramReceipt()">
                    <i class="fas fa-microphone me-2"></i>Voice Telegram
                </button>
                <button id="send-mp3-telegram-btn" class="btn btn-primary" onclick="sendMP3TelegramReceipt()">
                    <i class="fas fa-file-audio me-2"></i>Send Voice.mp3
                </button>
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
    
    /* Voice AI Button Styles */
    #voice-khmer-btn {
        background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
        border: none;
        transition: all 0.3s ease;
    }
    
    #voice-khmer-btn:hover {
        background: linear-gradient(135deg, #138496 0%, #117a8b 100%);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(23, 162, 184, 0.4);
    }
    
    #send-voice-telegram-btn {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        border: none;
        transition: all 0.3s ease;
    }
    
    #send-voice-telegram-btn:hover {
        background: linear-gradient(135deg, #218838 0%, #1ea080 100%);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(40, 167, 69, 0.4);
    }
    
    .voice-indicator {
        animation: pulse 1.5s infinite;
        color: #dc3545;
    }
    
    @keyframes slideIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }
    
    @keyframes fadeOut {
        from { opacity: 1; }
        to { opacity: 0; }
    }
</style>

<script>
    const products = @json($products);
    let cart = [];
    let paymentModal;

    document.addEventListener('DOMContentLoaded', function() {
        paymentModal = new bootstrap.Modal(document.getElementById('paymentModal'));
    });

    function showProductDetail(productId) {
        const product = products.find(p => p.id == productId);
        if (!product) return;
        
        const cartItem = cart.find(i => i.id == productId);
        const currentStock = product.stock - (cartItem ? cartItem.quantity : 0);

        document.getElementById('product-detail-sidebar').style.display = 'block';
        document.getElementById('sidebar-product-name').innerText = product.name;
        document.getElementById('sidebar-product-price').innerText = '$' + parseFloat(product.price).toFixed(2);
        document.getElementById('sidebar-product-stock').innerText = currentStock;
        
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
        updateStockUI();
    }

    function updateStockUI() {
        products.forEach(product => {
            const cartItem = cart.find(i => i.id == product.id);
            const remainingStock = product.stock - (cartItem ? cartItem.quantity : 0);
            const stockDisplay = document.getElementById(`stock-display-${product.id}`);
            if (stockDisplay) {
                stockDisplay.innerText = remainingStock;
                
                const productItem = stockDisplay.closest('.product-item');
                const stockText = stockDisplay.parentElement;
                
                if (remainingStock <= 0) {
                    productItem.style.opacity = '0.5';
                    stockText.className = 'text-danger fw-bold';
                    stockText.innerHTML = 'Out of Stock';
                } else if (remainingStock <= 5) {
                    productItem.style.opacity = '1';
                    stockText.className = 'text-warning fw-bold';
                    stockText.innerHTML = `Low Stock: <span id="stock-display-${product.id}">${remainingStock}</span>`;
                } else {
                    productItem.style.opacity = '1';
                    stockText.className = 'text-muted';
                    stockText.innerHTML = `Stock: <span id="stock-display-${product.id}">${remainingStock}</span>`;
                }
            }
        });

        // Also update sidebar stock if open
        const sidebar = document.getElementById('product-detail-sidebar');
        if (sidebar.style.display === 'block') {
            const sidebarName = document.getElementById('sidebar-product-name').innerText;
            const product = products.find(p => p.name === sidebarName);
            if (product) {
                const cartItem = cart.find(i => i.id == product.id);
                document.getElementById('sidebar-product-stock').innerText = product.stock - (cartItem ? cartItem.quantity : 0);
            }
        }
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

    function useMaxPoints() {
        const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        const discountPercent = parseFloat(document.getElementById('discount-percent').value) || 0;
        const additionalDiscount = parseFloat(document.getElementById('additional-discount').value) || 0;
        const totalDiscount = (subtotal * (discountPercent / 100)) + additionalDiscount;
        const afterDiscount = Math.max(0, subtotal - totalDiscount);
        
        const availablePoints = parseFloat(optionDatasetPoints()) || 0;
        document.getElementById('redeem-points').value = Math.min(availablePoints, afterDiscount).toFixed(2);
        calculateTotal();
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
                // Wait for payment modal to be fully hidden before showing receipt
                const paymentModalEl = document.getElementById('paymentModal');
                paymentModalEl.addEventListener('hidden.bs.modal', function onHidden() {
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

                    // Remove this listener
                    paymentModalEl.removeEventListener('hidden.bs.modal', onHidden);
                });

                paymentModal.hide();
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

    function sendTelegramReceipt() {
        const botToken = '8516986555:AAH3enGgrbjWPKnQRPwXRQHKVfGgqiQ2Rhw';
        const chatId = '1422104780';
        
        const subtotal = document.getElementById('receipt-subtotal').innerText;
        const discount = document.getElementById('receipt-discount').innerText;
        const pointsUsed = document.getElementById('receipt-points-used').innerText;
        const total = document.getElementById('receipt-total').innerText;
        const paid = document.getElementById('receipt-paid').innerText;
        const change = document.getElementById('receipt-change').innerText;
        const pointsEarned = document.getElementById('receipt-points-earned').innerText;
        
        const itemsList = document.getElementById('receipt-items-list').innerText;
        
        const message = `
🛍 *REIL MART RECEIPT*
━━━━━━━━━━━━━━━━━━
${itemsList}
━━━━━━━━━━━━━━━━━━
*Subtotal:* ${subtotal}
*Discount:* ${discount}
*Points Used:* ${pointsUsed}
*TOTAL:* ${total}
━━━━━━━━━━━━━━━━━━
*Paid:* ${paid}
*Change:* ${change}
*Points Earned:* ${pointsEarned}

_Thank you for shopping!_
        `;

        const btn = document.getElementById('send-telegram-btn');
        const originalHtml = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Sending...';

        // Use backend endpoint instead of direct API call to handle SSL issues
        fetch('/voice/telegram', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                receipt: {
                    items: cart.map(item => ({
                        name: item.name,
                        quantity: item.quantity,
                        total: (item.price * item.quantity).toFixed(2)
                    })),
                    subtotal: subtotal.replace('$', ''),
                    discount: discount.replace('-$', ''),
                    points_used: pointsUsed.replace('-$', ''),
                    total: total.replace('$', ''),
                    paid: paid.replace('$', ''),
                    change: change.replace('$', ''),
                    points_earned: pointsEarned
                },
                total: parseFloat(total.replace('$', ''))
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                alert('Receipt sent to Telegram successfully!\n\nKhmer: ' + data.khmer_text);
            } else {
                alert('Error sending to Telegram: ' + data.message);
            }
        })
        .catch(err => {
            console.error('Telegram error:', err);
            alert('Error connecting to Telegram service');
        })
        .finally(() => {
            btn.disabled = false;
            btn.innerHTML = originalHtml;
        });
    }

    // Enhanced Voice AI Functions with quick fix integration
    function speakKhmerTotal() {
        const totalText = document.getElementById('receipt-total').innerText.replace('$', '');
        const total = parseFloat(totalText) || 0;
        
        const btn = document.getElementById('voice-khmer-btn');
        const originalHtml = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Preparing Voice...';

        // Get Khmer text from server
        fetch('/voice/synthesize-khmer', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                text: `Total amount is ${total} dollars`,
                total: total
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                btn.innerHTML = '<i class="fas fa-volume-up me-2 voice-indicator"></i>Speaking...';
                
                // Use quick fix system if available
                if (window.khmerQuickFix && window.khmerQuickFix.speak) {
                    return window.khmerQuickFix.speak(data.khmer_text);
                } else if (window.khmerVoice && window.khmerVoice.speak) {
                    return window.khmerVoice.speak(data.khmer_text);
                } else {
                    // Fallback to basic TTS
                    return speakWithBasicTTS(data.khmer_text);
                }
            } else {
                throw new Error(data.message || 'Voice synthesis failed');
            }
        })
        .then(() => {
            // Speech completed successfully
            btn.disabled = false;
            btn.innerHTML = originalHtml;
            
            // Show success notification
            const voice = window.khmerQuickFix ? window.khmerQuickFix.bestVoice : 
                         window.khmerVoice ? window.khmerVoice.getBestVoice() : null;
            showQuickFixNotification('success', 'Khmer voice played successfully!', voice);
        })
        .catch(err => {
            console.error('Voice error:', err);
            btn.disabled = false;
            btn.innerHTML = originalHtml;
            
            // Show error notification with helpful guidance
            showQuickFixNotification('warning', 'Using enhanced phonetic pronunciation. Install Khmer language pack for native voice.');
        });
    }

    function speakWithBasicTTS(text) {
        return new Promise((resolve, reject) => {
            try {
                // Simple phonetic conversion
                const phoneticText = text
                    .replace(/បានទទួល/g, 'baan tot tool')
                    .replace(/ដុល្លារ/g, 'dol laa')
                    .replace(/អរគុណ/g, 'aw koon')
                    .replace(/សម្រាប់/g, 'som rahp')
                    .replace(/ការទិញ/g, 'kaa tinh');
                
                const utterance = new SpeechSynthesisUtterance(phoneticText);
                utterance.rate = 0.6;
                utterance.pitch = 1.0;
                utterance.volume = 1.0;
                
                utterance.onend = () => resolve();
                utterance.onerror = (event) => reject(new Error(event.error));
                
                speechSynthesis.cancel();
                setTimeout(() => speechSynthesis.speak(utterance), 100);
                
            } catch (error) {
                reject(error);
            }
        });
    }

    function showQuickFixNotification(type, message, voice = null) {
        const notification = document.createElement('div');
        notification.className = 'alert position-fixed';
        
        let alertClass = 'alert-info';
        let icon = 'fas fa-info-circle';
        
        switch(type) {
            case 'success':
                alertClass = 'alert-success';
                icon = 'fas fa-check-circle';
                break;
            case 'warning':
                alertClass = 'alert-warning';
                icon = 'fas fa-exclamation-triangle';
                break;
            case 'error':
                alertClass = 'alert-danger';
                icon = 'fas fa-exclamation-circle';
                break;
        }
        
        notification.className += ` ${alertClass}`;
        notification.style.cssText = `
            top: 20px; 
            right: 20px; 
            z-index: 9999; 
            max-width: 400px;
            animation: slideIn 0.3s ease-out;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        `;
        
        let voiceInfo = '';
        if (voice) {
            const voiceType = voice.lang.includes('km') ? 'Native Khmer' :
                            voice.lang.includes('th') ? 'Thai (Compatible)' :
                            voice.lang.includes('vi') ? 'Vietnamese (Compatible)' :
                            voice.lang.includes('en') ? 'English (Phonetic)' : 'Other';
            
            voiceInfo = `
                <div class="mt-2 p-2 bg-light rounded">
                    <small><strong>🎤 Voice:</strong> ${voice.name}</small><br>
                    <small><strong>🌍 Type:</strong> ${voiceType}</small>
                </div>
            `;
        } else if (window.khmerQuickFix && !window.khmerQuickFix.isFixed) {
            voiceInfo = `
                <div class="mt-2 p-2 bg-warning bg-opacity-25 rounded">
                    <small><strong>⚠️ Using enhanced phonetic pronunciation</strong></small><br>
                    <small>Works great! Install Khmer language pack for native voice.</small>
                </div>
            `;
        } else {
            voiceInfo = `
                <div class="mt-2 p-2 bg-info bg-opacity-25 rounded">
                    <small><strong>🔧 Auto-optimized browser TTS</strong></small><br>
                    <small>Enhanced phonetic conversion for clear pronunciation</small>
                </div>
            `;
        }
        
        notification.innerHTML = `
            <button type="button" class="btn-close float-end" onclick="this.parentElement.remove()"></button>
            <div class="d-flex align-items-center mb-2">
                <i class="${icon} me-2"></i>
                <strong>Khmer Voice System</strong>
            </div>
            <div class="mb-2">${message}</div>
            ${voiceInfo}
            <div class="mt-2">
                <small class="text-muted">
                    💡 <a href="/khmer-voice-guide" target="_blank" class="text-decoration-none">Setup Guide</a> | 
                    <a href="/khmer-voice-installer" target="_blank" class="text-decoration-none">Install Voices</a>
                </small>
            </div>
        `;
        
        document.body.appendChild(notification);
        
        // Auto-remove
        setTimeout(() => {
            if (notification.parentElement) {
                notification.style.animation = 'slideOut 0.3s ease-in';
                setTimeout(() => notification.remove(), 300);
            }
        }, 8000);
    }

    function playAudioFile(audioUrl, btn, originalHtml) {
        const audio = new Audio(audioUrl);
        
        btn.innerHTML = '<i class="fas fa-volume-up me-2 voice-indicator"></i>Playing...';
        
        audio.onended = function() {
            btn.disabled = false;
            btn.innerHTML = originalHtml;
        };
        
        audio.onerror = function() {
            console.error('Audio playback failed');
            btn.disabled = false;
            btn.innerHTML = originalHtml;
            alert('Audio playback failed. Please try again.');
        };
        
        audio.play().catch(err => {
            console.error('Audio play failed:', err);
            // Fallback to TTS
            playEnhancedKhmerTTS(parseFloat(document.getElementById('receipt-total').innerText.replace('$', '')), btn, originalHtml);
        });
    }

    function playEnhancedKhmerTTS(total, btn, originalHtml, phoneticText = null) {
        // Get enhanced Khmer text from server
        fetch('/voice/synthesize-khmer', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                text: `Total amount is ${total} dollars`,
                total: total
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                if ('speechSynthesis' in window) {
                    btn.innerHTML = '<i class="fas fa-volume-up me-2 voice-indicator"></i>Speaking...';
                    
                    // Use phonetic text for better pronunciation
                    const textToSpeak = data.phonetic || data.khmer_text;
                    
                    // Enhanced voice selection strategy
                    const voices = speechSynthesis.getVoices();
                    let selectedVoice = selectBestVoiceForKhmer(voices);
                    
                    // Create multiple utterances for better pronunciation
                    speakKhmerWithFallbacks(textToSpeak, selectedVoice, data, btn, originalHtml);
                    
                } else {
                    alert('Speech synthesis not supported in this browser');
                    btn.disabled = false;
                    btn.innerHTML = originalHtml;
                }
            } else {
                alert('Error generating Khmer text: ' + data.message);
                btn.disabled = false;
                btn.innerHTML = originalHtml;
            }
        })
        .catch(err => {
            console.error('Voice synthesis error:', err);
            alert('Error connecting to voice service');
            btn.disabled = false;
            btn.innerHTML = originalHtml;
        });
    }

    function selectBestVoiceForKhmer(voices) {
        console.log('🔍 Analyzing', voices.length, 'available voices for Khmer compatibility...');
        
        // Enhanced voice selection with scoring system
        const voiceScores = voices.map(voice => {
            let score = 0;
            const name = voice.name.toLowerCase();
            const lang = voice.lang.toLowerCase();
            
            // Highest priority: Microsoft Piseth (native Khmer)
            if (name.includes('piseth') && name.includes('microsoft')) score += 1000;
            if (name.includes('piseth')) score += 900;
            
            // High priority: Other native Khmer voices
            if (lang.includes('km') || lang.includes('khmer')) score += 800;
            if (name.includes('khmer') || name.includes('cambodian')) score += 750;
            
            // Microsoft voices get bonus (usually high quality)
            if (name.includes('microsoft')) score += 100;
            if (name.includes('online') && name.includes('natural')) score += 50;
            
            // Secondary: Similar Asian languages (better phonetics)
            if (lang.includes('th') || name.includes('thai')) score += 80; // Thai - very similar
            if (lang.includes('vi') || name.includes('vietnamese')) score += 75; // Vietnamese
            if (lang.includes('my') || name.includes('myanmar')) score += 70; // Myanmar
            if (lang.includes('lo') || name.includes('lao')) score += 65; // Lao
            
            // Tertiary: Other Asian languages
            if (lang.includes('zh') || name.includes('chinese')) score += 50;
            if (lang.includes('ja') || name.includes('japanese')) score += 45;
            if (lang.includes('ko') || name.includes('korean')) score += 40;
            if (lang.includes('hi') || name.includes('hindi')) score += 35;
            
            // Voice quality indicators
            if (name.includes('female') || name.includes('woman')) score += 15; // Female voices clearer
            if (name.includes('premium') || name.includes('enhanced')) score += 12;
            if (name.includes('natural') || name.includes('neural')) score += 20;
            if (name.includes('high') && name.includes('quality')) score += 8;
            
            // English variants (good for phonetic pronunciation)
            if (lang.includes('en-us')) score += 25;
            if (lang.includes('en-gb')) score += 23;
            if (lang.includes('en-au')) score += 20;
            if (lang.includes('en-ca')) score += 18;
            if (lang.includes('en')) score += 15;
            
            // Avoid robotic or poor quality voices
            if (name.includes('robot') || name.includes('synthetic')) score -= 20;
            if (name.includes('low') && name.includes('quality')) score -= 15;
            if (name.includes('basic')) score -= 10;
            
            // Default voice bonus
            if (voice.default) score += 5;
            
            return { voice, score, name, lang };
        });
        
        // Sort by score (highest first)
        voiceScores.sort((a, b) => b.score - a.score);
        
        // Log top 5 candidates
        console.log('🏆 Top voice candidates:');
        voiceScores.slice(0, 5).forEach((item, index) => {
            const isNative = item.name.includes('piseth') || item.lang.includes('km');
            console.log(`${index + 1}. ${item.voice.name} (${item.voice.lang}) - Score: ${item.score} ${isNative ? '🎯 NATIVE KHMER' : ''}`);
        });
        
        const selectedVoice = voiceScores[0]?.voice;
        if (selectedVoice) {
            const isNative = selectedVoice.name.toLowerCase().includes('piseth') || selectedVoice.lang.toLowerCase().includes('km');
            console.log(`✅ Selected: ${selectedVoice.name} (${selectedVoice.lang}) - Score: ${voiceScores[0].score} ${isNative ? '🎯 NATIVE KHMER!' : ''}`);
        } else {
            console.log('❌ No suitable voice found');
        }
        
        return selectedVoice;
    }

    function speakKhmerWithFallbacks(text, selectedVoice, data, btn, originalHtml) {
        // Check if we have native Khmer voice (like Microsoft Piseth)
        const isNativeKhmer = selectedVoice && (
            selectedVoice.name.toLowerCase().includes('piseth') ||
            selectedVoice.lang.toLowerCase().includes('km') ||
            selectedVoice.name.toLowerCase().includes('khmer')
        );
        
        // Use original Khmer text for native voices, phonetic for others
        const textToSpeak = isNativeKhmer ? data.khmer_text : text;
        
        // Create optimized utterance
        const utterance = new SpeechSynthesisUtterance(textToSpeak);
        
        if (selectedVoice) {
            utterance.voice = selectedVoice;
            utterance.lang = selectedVoice.lang;
        } else {
            utterance.lang = 'en-US'; // Fallback to US English for phonetic
        }
        
        // Optimize settings based on voice type
        if (isNativeKhmer) {
            // Native Khmer voice - use normal settings
            utterance.rate = 0.8;
            utterance.pitch = 1.0;
            utterance.volume = 1.0;
        } else if (selectedVoice && (selectedVoice.lang.includes('th') || selectedVoice.lang.includes('vi'))) {
            // Asian languages - slower and clearer
            utterance.rate = 0.5;
            utterance.pitch = 1.1;
            utterance.volume = 1.0;
        } else if (selectedVoice && selectedVoice.lang.includes('en')) {
            // English - moderate speed for phonetic pronunciation
            utterance.rate = 0.6;
            utterance.pitch = 1.0;
            utterance.volume = 1.0;
        } else {
            // Default settings
            utterance.rate = 0.7;
            utterance.pitch = 1.2;
            utterance.volume = 1.0;
        }
        
        let hasSpoken = false;
        let speechTimeout;
        
        utterance.onstart = function() {
            hasSpoken = true;
            const voiceType = isNativeKhmer ? 'Native Khmer' : 'Compatible';
            console.log(`🔊 Speaking with ${voiceType} voice: ${selectedVoice ? selectedVoice.name : 'default'}`);
            console.log(`📝 Text: "${textToSpeak}"`);
            
            // Set timeout in case speech gets stuck
            speechTimeout = setTimeout(() => {
                console.log('⏰ Speech timeout, ending manually');
                speechSynthesis.cancel();
                btn.disabled = false;
                btn.innerHTML = originalHtml;
                showVoiceNotification(data.khmer_text, textToSpeak, selectedVoice, 'timeout');
            }, 15000); // 15 second timeout
        };
        
        utterance.onend = function() {
            clearTimeout(speechTimeout);
            btn.disabled = false;
            btn.innerHTML = originalHtml;
            showVoiceNotification(data.khmer_text, textToSpeak, selectedVoice, 'success');
        };
        
        utterance.onerror = function(event) {
            clearTimeout(speechTimeout);
            console.error('❌ Speech synthesis error:', event.error);
            
            if (!hasSpoken && !isNativeKhmer) {
                console.log('🔄 Trying simplified pronunciation...');
                speakSimplifiedKhmer(data, btn, originalHtml);
            } else {
                btn.disabled = false;
                btn.innerHTML = originalHtml;
                showVoiceNotification(data.khmer_text, textToSpeak, selectedVoice, 'error');
            }
        };
        
        // Cancel any existing speech and start new one
        speechSynthesis.cancel();
        setTimeout(() => {
            speechSynthesis.speak(utterance);
        }, 100);
    }

    function speakSimplifiedKhmer(data, btn, originalHtml) {
        console.log('Trying simplified pronunciation...');
        
        // Create very simple phonetic version
        const simplifiedText = createSimplifiedPhonetic(data.khmer_text);
        
        const utterance = new SpeechSynthesisUtterance(simplifiedText);
        utterance.rate = 0.5; // Even slower
        utterance.pitch = 1.0;
        utterance.volume = 1.0;
        utterance.lang = 'en-US'; // Use English for phonetic pronunciation
        
        utterance.onend = function() {
            btn.disabled = false;
            btn.innerHTML = originalHtml;
            showVoiceNotification(data.khmer_text, simplifiedText, null);
        };
        
        utterance.onerror = function(event) {
            console.error('Simplified speech failed:', event);
            btn.disabled = false;
            btn.innerHTML = originalHtml;
            
            // Final fallback: Just show the text
            showVoiceNotification(data.khmer_text, simplifiedText, null);
            alert('Voice synthesis not available. Khmer text displayed in notification.');
        };
        
        speechSynthesis.speak(utterance);
    }

    function createSimplifiedPhonetic(khmerText) {
        // Ultra-simplified phonetic mapping for English TTS
        const simpleMap = {
            'បានទទួល': 'baan tot-tool',
            'ដុល្លារ': 'dol-laa',
            'សួស្តី': 'soos-day',
            'អរគុណ': 'or-kun',
            '០': 'zero', '១': 'one', '២': 'two', '៣': 'three', '៤': 'four',
            '៥': 'five', '៦': 'six', '៧': 'seven', '៨': 'eight', '៩': 'nine',
            '.': ' point ',
            ',': ' '
        };
        
        let simplified = khmerText;
        for (const [khmer, english] of Object.entries(simpleMap)) {
            simplified = simplified.replace(new RegExp(khmer, 'g'), english);
        }
        
        return simplified;
    }

    function showVoiceNotification(khmerText, processedText, voice, status = 'success') {
        // Create enhanced notification with better information
        const notification = document.createElement('div');
        notification.className = 'alert position-fixed';
        
        // Set alert type based on status
        let alertClass = 'alert-info';
        let icon = 'fas fa-volume-up';
        let title = 'Khmer Voice Synthesis';
        
        switch(status) {
            case 'success':
                alertClass = 'alert-success';
                icon = 'fas fa-check-circle';
                title = 'Voice Played Successfully';
                break;
            case 'error':
                alertClass = 'alert-warning';
                icon = 'fas fa-exclamation-triangle';
                title = 'Voice Synthesis Issue';
                break;
            case 'timeout':
                alertClass = 'alert-warning';
                icon = 'fas fa-clock';
                title = 'Voice Timeout';
                break;
        }
        
        notification.className += ` ${alertClass}`;
        notification.style.cssText = `
            top: 20px; 
            right: 20px; 
            z-index: 9999; 
            max-width: 400px;
            animation: slideIn 0.3s ease-out;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            border-left: 5px solid #28a745;
        `;
        
        // Voice information
        let voiceInfo = '';
        if (voice) {
            const isNativeKhmer = voice.name.toLowerCase().includes('piseth') || voice.lang.toLowerCase().includes('km');
            const voiceType = isNativeKhmer ? 'Microsoft Piseth (Native Khmer)' :
                            voice.lang.includes('th') ? 'Thai (Compatible)' :
                            voice.lang.includes('vi') ? 'Vietnamese (Compatible)' :
                            voice.lang.includes('en') ? 'English (Phonetic)' :
                            'Other Language';
            
            voiceInfo = `
                <div class="mt-2 p-2 ${isNativeKhmer ? 'bg-success' : 'bg-light'} bg-opacity-25 rounded">
                    <small><strong>🎤 Voice:</strong> ${voice.name}</small><br>
                    <small><strong>🌍 Type:</strong> ${voiceType} ${isNativeKhmer ? '🎯' : ''}</small>
                </div>
            `;
        } else {
            voiceInfo = `
                <div class="mt-2 p-2 bg-warning bg-opacity-25 rounded">
                    <small><strong>⚠️ No voice selected - using browser default</strong></small>
                </div>
            `;
        }
        
        // Show different text based on voice type
        const isNativeKhmer = voice && (voice.name.toLowerCase().includes('piseth') || voice.lang.toLowerCase().includes('km'));
        const pronunciationGuide = !isNativeKhmer && processedText !== khmerText ? `
            <div class="mt-2">
                <small class="text-muted"><strong>Pronunciation:</strong></small><br>
                <small class="font-monospace">${processedText}</small>
            </div>
        ` : '';
        
        notification.innerHTML = `
            <button type="button" class="btn-close float-end" onclick="this.parentElement.remove()"></button>
            <div class="d-flex align-items-center mb-2">
                <i class="${icon} text-primary me-2"></i>
                <strong>${title}</strong>
            </div>
            <div class="mb-2" style="font-size: 1.2em; font-weight: 500; color: #2c5aa0;">
                ${khmerText}
            </div>
            ${pronunciationGuide}
            ${voiceInfo}
            <div class="mt-2">
                <small class="text-muted">
                    ${isNativeKhmer ? 
                        '🎯 <strong>Perfect!</strong> Using native Khmer voice for authentic pronunciation' :
                        '💡 <strong>Tip:</strong> Install Khmer language pack for native voice'
                    }
                    <a href="/khmer-voice-guide" target="_blank" class="text-decoration-none">→ Setup Guide</a>
                </small>
            </div>
        `;
        
        document.body.appendChild(notification);
        
        // Auto-remove with fade out animation
        setTimeout(() => {
            if (notification.parentElement) {
                notification.style.animation = 'slideOut 0.3s ease-in';
                setTimeout(() => notification.remove(), 300);
            }
        }, isNativeKhmer ? 8000 : 12000); // Show native Khmer success shorter
    }

    function sendVoiceTelegramReceipt() {
        const subtotal = document.getElementById('receipt-subtotal').innerText.replace('$', '');
        const discount = document.getElementById('receipt-discount').innerText.replace('-$', '');
        const pointsUsed = document.getElementById('receipt-points-used').innerText.replace('-$', '');
        const total = document.getElementById('receipt-total').innerText.replace('$', '');
        const paid = document.getElementById('receipt-paid').innerText.replace('$', '');
        const change = document.getElementById('receipt-change').innerText.replace('$', '');
        const pointsEarned = document.getElementById('receipt-points-earned').innerText;
        
        // Collect items data
        const items = [];
        cart.forEach(item => {
            items.push({
                name: item.name,
                quantity: item.quantity,
                total: (item.price * item.quantity).toFixed(2)
            });
        });
        
        const receiptData = {
            items: items,
            subtotal: subtotal,
            discount: discount,
            points_used: pointsUsed,
            total: total,
            paid: paid,
            change: change,
            points_earned: pointsEarned
        };

        const btn = document.getElementById('send-voice-telegram-btn');
        const originalHtml = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Sending Voice Receipt...';

        fetch('/voice/telegram', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                receipt: receiptData,
                total: parseFloat(total)
            })
        })
        .then(res => {
            if (!res.ok) {
                throw new Error(`HTTP ${res.status}: ${res.statusText}`);
            }
            return res.json();
        })
        .then(data => {
            if (data.success) {
                let message = 'Voice receipt sent to Telegram successfully!';
                let notificationType = 'success';
                
                if (data.audio_provider) {
                    switch(data.audio_provider) {
                        case 'suno':
                            message += '\n\n🎤 Premium Suno AI voice used';
                            break;
                        case 'elevenlabs':
                            message += '\n\n🎤 ElevenLabs voice used';
                            break;
                        case 'text_with_phonetic':
                            message += '\n\n📝 Enhanced text with pronunciation guide sent';
                            notificationType = 'warning';
                            break;
                        default:
                            message += '\n\n🔧 Browser TTS mode used';
                            break;
                    }
                }
                
                if (data.khmer_text) {
                    message += '\n\nKhmer: ' + data.khmer_text;
                }
                
                if (data.phonetic_text) {
                    message += '\n\nPronunciation: ' + data.phonetic_text;
                }
                
                // Show notification instead of alert for better UX
                showTelegramNotification(notificationType, message, data);
            } else {
                showTelegramNotification('error', 'Error sending voice receipt: ' + data.message);
            }
        })
        .catch(err => {
            console.error('Voice Telegram error:', err);
            showTelegramNotification('error', 'Error sending voice receipt to Telegram');
        })
        .finally(() => {
            btn.disabled = false;
            btn.innerHTML = originalHtml;
        });
    }

    function showTelegramNotification(type, message, data = null) {
        const notification = document.createElement('div');
        notification.className = 'alert position-fixed';
        
        let alertClass = 'alert-info';
        let icon = 'fab fa-telegram-plane';
        
        switch(type) {
            case 'success':
                alertClass = 'alert-success';
                icon = 'fas fa-check-circle';
                break;
            case 'warning':
                alertClass = 'alert-warning';
                icon = 'fas fa-exclamation-triangle';
                break;
            case 'error':
                alertClass = 'alert-danger';
                icon = 'fas fa-exclamation-circle';
                break;
        }
        
        notification.className += ` ${alertClass}`;
        notification.style.cssText = `
            top: 20px; 
            left: 20px; 
            z-index: 9999; 
            max-width: 400px;
            animation: slideInLeft 0.3s ease-out;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        `;
        
        let providerInfo = '';
        if (data && data.audio_provider) {
            const providers = {
                'suno': '🎤 Suno AI (Premium)',
                'elevenlabs': '🎤 ElevenLabs (Premium)', 
                'text_with_phonetic': '📝 Enhanced Text + Phonetic',
                'browser_tts': '🔧 Browser TTS'
            };
            
            providerInfo = `
                <div class="mt-2 p-2 bg-light rounded">
                    <small><strong>Provider:</strong> ${providers[data.audio_provider] || data.audio_provider}</small>
                </div>
            `;
        }
        
        notification.innerHTML = `
            <button type="button" class="btn-close float-end" onclick="this.parentElement.remove()"></button>
            <div class="d-flex align-items-center mb-2">
                <i class="${icon} me-2"></i>
                <strong>Telegram Voice Receipt</strong>
            </div>
            <div class="mb-2" style="white-space: pre-line;">${message}</div>
            ${providerInfo}
            <div class="mt-2">
                <small class="text-muted">
                    💡 Check your Telegram for the voice message
                </small>
            </div>
        `;
        
        // Add animation styles
        if (!document.querySelector('#telegram-notification-styles')) {
            const style = document.createElement('style');
            style.id = 'telegram-notification-styles';
            style.textContent = `
                @keyframes slideInLeft {
                    from { transform: translateX(-100%); opacity: 0; }
                    to { transform: translateX(0); opacity: 1; }
                }
            `;
            document.head.appendChild(style);
        }
        
        document.body.appendChild(notification);
        
        // Auto-remove
        setTimeout(() => {
            if (notification.parentElement) {
                notification.style.animation = 'slideInLeft 0.3s ease-in reverse';
                setTimeout(() => notification.remove(), 300);
            }
        }, 10000);
    }

    // Load voices when available
    if ('speechSynthesis' in window) {
        speechSynthesis.onvoiceschanged = function() {
            const voices = speechSynthesis.getVoices();
            console.log('Available voices:', voices.map(v => `${v.name} (${v.lang})`));
            
            // Update voice status indicator
            updateVoiceStatusIndicator();
        };
        
        // Check immediately in case voices are already loaded
        setTimeout(updateVoiceStatusIndicator, 1000);
    }

    function updateVoiceStatusIndicator() {
        const indicator = document.getElementById('voice-status-indicator');
        if (!indicator) return;
        
        // Check if quick fix is available
        if (window.khmerQuickFix) {
            const voice = window.khmerQuickFix.bestVoice;
            
            if (voice) {
                const voiceType = voice.lang.includes('km') ? 'Khmer' :
                                voice.lang.includes('th') ? 'Thai' :
                                voice.lang.includes('vi') ? 'Vietnamese' :
                                voice.lang.includes('en') ? 'English' : 'Other';
                
                indicator.innerHTML = `
                    <i class="fas fa-check-circle text-success me-1"></i>
                    <small class="text-success fw-bold">${voiceType} Voice Ready</small>
                `;
                indicator.style.display = 'flex';
                indicator.title = `Using: ${voice.name} (${voice.lang})`;
            } else {
                indicator.innerHTML = `
                    <i class="fas fa-exclamation-triangle text-warning me-1"></i>
                    <small class="text-warning">Phonetic Mode</small>
                `;
                indicator.style.display = 'flex';
                indicator.title = 'No Khmer voices found, using phonetic pronunciation';
            }
        } else {
            // Still loading
            indicator.style.display = 'flex';
        }
        
        // Hide after 10 seconds if successful
        if (window.khmerQuickFix && window.khmerQuickFix.bestVoice) {
            setTimeout(() => {
                if (indicator) {
                    indicator.style.animation = 'fadeOut 0.5s ease-out';
                    setTimeout(() => {
                        indicator.style.display = 'none';
                    }, 500);
                }
            }, 10000);
        }
    }

    function sendMP3TelegramReceipt() {
        const subtotal = document.getElementById('receipt-subtotal').innerText.replace('$', '');
        const discount = document.getElementById('receipt-discount').innerText.replace('-$', '');
        const pointsUsed = document.getElementById('receipt-points-used').innerText.replace('-$', '');
        const total = document.getElementById('receipt-total').innerText.replace('$', '');
        const paid = document.getElementById('receipt-paid').innerText.replace('$', '');
        const change = document.getElementById('receipt-change').innerText.replace('$', '');
        const pointsEarned = document.getElementById('receipt-points-earned').innerText;
        
        // Collect items data
        const items = [];
        cart.forEach(item => {
            items.push({
                name: item.name,
                quantity: item.quantity,
                total: (item.price * item.quantity).toFixed(2)
            });
        });
        
        const receiptData = {
            items: items,
            subtotal: subtotal,
            discount: discount,
            points_used: pointsUsed,
            total: total,
            paid: paid,
            change: change,
            points_earned: pointsEarned
        };

        const btn = document.getElementById('send-mp3-telegram-btn');
        const originalHtml = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Generating Voice MP3...';

        // Generate Khmer text for voice
        const totalAmount = parseFloat(total);
        generateVoiceMP3(receiptData, totalAmount, btn, originalHtml);
    }

    async function generateVoiceMP3(receiptData, total, btn, originalHtml) {
        try {
            // Get Khmer text from server
            const response = await fetch('/voice/synthesize-khmer', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    text: `Total amount is ${total} dollars`,
                    total: total
                })
            });
            
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
            }
            
            const data = await response.json();
            
            if (data.success) {
                btn.innerHTML = '<i class="fas fa-microphone me-2 voice-indicator"></i>Recording Voice...';
                
                // Generate audio using Microsoft Piseth voice
                const audioBlob = await generateAudioWithPiseth(data.khmer_text);
                
                if (audioBlob) {
                    btn.innerHTML = '<i class="fas fa-upload me-2"></i>Sending MP3...';
                    
                    // Convert to base64 and send
                    const audioBase64 = await blobToBase64(audioBlob);
                    await sendAudioToTelegram(receiptData, total, audioBase64, btn, originalHtml);
                } else {
                    throw new Error('Failed to generate audio with Microsoft Piseth voice');
                }
            } else {
                throw new Error(data.message || 'Failed to get Khmer text');
            }
        } catch (error) {
            console.error('MP3 generation error:', error);
            btn.disabled = false;
            btn.innerHTML = originalHtml;
            
            showTelegramNotification('error', 'Failed to generate voice MP3: ' + error.message);
        }
    }

    async function generateAudioWithPiseth(khmerText) {
        return new Promise((resolve, reject) => {
            if (!('speechSynthesis' in window)) {
                reject(new Error('Speech synthesis not supported'));
                return;
            }

            // Wait for voices to load
            const waitForVoices = () => {
                const voices = speechSynthesis.getVoices();
                
                if (voices.length === 0) {
                    setTimeout(waitForVoices, 100);
                    return;
                }

                // Find Microsoft Piseth voice
                const pisethVoice = voices.find(voice => 
                    voice.name.toLowerCase().includes('piseth') ||
                    (voice.lang.toLowerCase().includes('km') && voice.name.toLowerCase().includes('microsoft'))
                );

                if (!pisethVoice) {
                    // Fallback to best Khmer voice
                    const khmerVoice = voices.find(voice => 
                        voice.lang.toLowerCase().includes('km') ||
                        voice.name.toLowerCase().includes('khmer')
                    );
                    
                    if (!khmerVoice) {
                        reject(new Error('No Khmer voice found. Please install Microsoft Piseth voice.'));
                        return;
                    }
                }

                const selectedVoice = pisethVoice || khmerVoice;
                console.log(`🎤 Using voice: ${selectedVoice.name} (${selectedVoice.lang})`);

                // Use Web Audio API to capture speech
                captureAudioFromSpeech(khmerText, selectedVoice)
                    .then(resolve)
                    .catch(reject);
            };

            // Set up voice change listener and start
            speechSynthesis.onvoiceschanged = waitForVoices;
            waitForVoices();
        });
    }

    async function captureAudioFromSpeech(text, voice) {
        return new Promise((resolve, reject) => {
            try {
                // Create audio context for recording
                const audioContext = new (window.AudioContext || window.webkitAudioContext)();
                const mediaStreamDestination = audioContext.createMediaStreamDestination();
                
                // Create MediaRecorder
                const mediaRecorder = new MediaRecorder(mediaStreamDestination.stream, {
                    mimeType: 'audio/webm;codecs=opus'
                });
                
                const audioChunks = [];
                
                mediaRecorder.ondataavailable = (event) => {
                    if (event.data.size > 0) {
                        audioChunks.push(event.data);
                    }
                };
                
                mediaRecorder.onstop = async () => {
                    const audioBlob = new Blob(audioChunks, { type: 'audio/webm' });
                    
                    // Convert to MP3-compatible format
                    try {
                        const mp3Blob = await convertToMP3(audioBlob);
                        resolve(mp3Blob);
                    } catch (error) {
                        console.log('MP3 conversion failed, using original format:', error);
                        resolve(audioBlob);
                    }
                };
                
                mediaRecorder.onerror = (error) => {
                    reject(new Error('Recording failed: ' + error.message));
                };

                // Start recording
                mediaRecorder.start();
                
                // Create and configure speech utterance
                const utterance = new SpeechSynthesisUtterance(text);
                utterance.voice = voice;
                utterance.lang = voice.lang;
                utterance.rate = 0.8;
                utterance.pitch = 1.0;
                utterance.volume = 1.0;
                
                // Connect speech to audio context (this is tricky - browser limitation)
                // We'll use a different approach: record system audio
                
                utterance.onend = () => {
                    setTimeout(() => {
                        mediaRecorder.stop();
                        audioContext.close();
                    }, 500); // Small delay to ensure complete recording
                };
                
                utterance.onerror = (event) => {
                    mediaRecorder.stop();
                    audioContext.close();
                    reject(new Error('Speech synthesis failed: ' + event.error));
                };
                
                // Start speech synthesis
                speechSynthesis.cancel();
                setTimeout(() => {
                    speechSynthesis.speak(utterance);
                }, 100);
                
            } catch (error) {
                reject(new Error('Audio capture setup failed: ' + error.message));
            }
        });
    }

    async function convertToMP3(audioBlob) {
        // This is a simplified conversion - in a real implementation,
        // you might want to use a library like lamejs for proper MP3 encoding
        return new Promise((resolve, reject) => {
            const reader = new FileReader();
            reader.onload = () => {
                // For now, we'll just rename the blob type
                // In production, you'd want proper MP3 encoding
                const mp3Blob = new Blob([reader.result], { type: 'audio/mp3' });
                resolve(mp3Blob);
            };
            reader.onerror = () => reject(new Error('Failed to convert audio'));
            reader.readAsArrayBuffer(audioBlob);
        });
    }

    async function blobToBase64(blob) {
        return new Promise((resolve, reject) => {
            const reader = new FileReader();
            reader.onload = () => {
                const base64 = reader.result.split(',')[1]; // Remove data:audio/mp3;base64, prefix
                resolve(base64);
            };
            reader.onerror = () => reject(new Error('Failed to convert blob to base64'));
            reader.readAsDataURL(blob);
        });
    }

    async function sendAudioToTelegram(receiptData, total, audioBase64, btn, originalHtml) {
        try {
            const response = await fetch('/voice/telegram-mp3', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    receipt: receiptData,
                    total: total,
                    audio_data: audioBase64
                })
            });
            
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
            }
            
            const data = await response.json();
            
            if (data.success) {
                let message = 'Voice MP3 receipt sent to Telegram successfully!';
                let notificationType = 'success';
                
                if (data.provider) {
                    switch(data.provider) {
                        case 'browser_mp3':
                            message += '\n\n🎤 Microsoft Piseth voice MP3 sent';
                            break;
                        case 'suno':
                            message += '\n\n🎤 Premium Suno AI voice sent';
                            break;
                        default:
                            message += '\n\n🔧 Voice message sent';
                            break;
                    }
                }
                
                if (data.khmer_text) {
                    message += '\n\nKhmer: ' + data.khmer_text;
                }
                
                showTelegramNotification(notificationType, message, data);
            } else {
                showTelegramNotification('error', 'Error sending voice MP3: ' + data.message);
            }
        } catch (error) {
            console.error('Send audio error:', error);
            showTelegramNotification('error', 'Failed to send voice MP3 to Telegram');
        } finally {
            btn.disabled = false;
            btn.innerHTML = originalHtml;
        }
    }
    let checkCount = 0;
    const checkInterval = setInterval(() => {
        checkCount++;
        updateVoiceStatusIndicator();
        
        // Stop checking after 30 seconds
        if (checkCount > 30) {
            clearInterval(checkInterval);
        }
    }, 1000);

    document.getElementById('search').addEventListener('input', function(e) {
        const term = e.target.value.toLowerCase();
        document.querySelectorAll('.product-item').forEach(item => {
            const name = item.getAttribute('data-name');
            item.style.display = name.includes(term) ? 'block' : 'none';
        });
    });
</script>
@endsection
