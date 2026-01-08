@extends('landing.layout.app')

@section('content')
<div class="invoice-wrapper">
    <div class="invoice-container">
        <!-- Header Invoice -->
        <div class="invoice-header">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1 class="store-name">GAGDETIN STORE</h1>
                    <p class="store-tagline">Your Trusted Gadget Partner</p>
                </div>
                <div class="col-md-6 text-end">
                    <h2 class="invoice-title">INVOICE</h2>
                    <div class="invoice-number">#{{ $orderNumber }}</div>
                </div>
            </div>
        </div>

        <!-- Divider -->
        <div class="invoice-divider"></div>

        <!-- Info Section -->
        <div class="invoice-info">
            <div class="row">
                <div class="col-md-6">
                    <div class="info-box">
                        <h5 class="info-title">Bill To:</h5>
                        <p class="mb-1"><strong>{{ $firstPayment->user->name }}</strong></p>
                        <p class="mb-1 text-muted">{{ $firstPayment->user->email }}</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="info-box text-md-end">
                        <h5 class="info-title">Invoice Details:</h5>
                        <div class="detail-row">
                            <span class="detail-label">Date:</span>
                            <span class="detail-value">{{ $firstPayment->created_at->format('d M Y, H:i') }}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Payment Method:</span>
                            <span class="badge-payment {{ $firstPayment->method == 'cash' ? 'cash' : 'transfer' }}">
                                {{ $firstPayment->method == 'cash' ? 'Cash Payment' : 'Bank Transfer' }}
                            </span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Status:</span>
                            <span class="badge-status {{ $firstPayment->status == 'verified' ? 'verified' : 'pending' }}">
                                {{ $firstPayment->status == 'verified' ? 'Verified' : 'Pending' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Products Table -->
        <div class="invoice-table">
            <table class="table">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="45%">Product Name</th>
                        <th width="20%" class="text-center">Quantity</th>
                        <th width="15%" class="text-end">Unit Price</th>
                        <th width="15%" class="text-end">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($payments as $index => $payment)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            <div class="product-name">{{ $payment->product->name }}</div>
                        </td>
                        <td class="text-center">
                            <span class="quantity-badge">{{ $payment->quantity }}</span>
                        </td>
                        <td class="text-end">Rp {{ number_format($payment->product->price, 0, ',', '.') }}</td>
                        <td class="text-end"><strong>Rp {{ number_format($payment->total_price, 0, ',', '.') }}</strong></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Total Section -->
        <div class="invoice-total">
            <div class="row justify-content-end">
                <div class="col-md-5">
                    <div class="total-box">
                        <div class="total-row">
                            <span>Subtotal:</span>
                            <span>Rp {{ number_format($grandTotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="total-row">
                            <span>Tax (0%):</span>
                            <span>Rp 0</span>
                        </div>
                        <div class="total-divider"></div>
                        <div class="total-row grand-total">
                            <span>GRAND TOTAL:</span>
                            <span>Rp {{ number_format($grandTotal, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Info Alert -->
        @if($firstPayment->method == 'transfer' && $firstPayment->status == 'pending')
        <div class="payment-alert alert-info">
            <div class="alert-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="16" x2="12" y2="12"></line>
                    <line x1="12" y1="8" x2="12.01" y2="8"></line>
                </svg>
            </div>
            <div>
                <strong>Payment Pending</strong>
                <p class="mb-0">Your payment is being verified. We will notify you once it's confirmed.</p>
            </div>
        </div>
        @elseif($firstPayment->status == 'verified')
        <div class="payment-alert alert-success">
            <div class="alert-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
            </div>
            <div>
                <strong>Payment Verified</strong>
                <p class="mb-0">Thank you for your purchase! Your order will be processed shortly.</p>
            </div>
        </div>
        @endif

        <!-- Footer -->
        <div class="invoice-footer">
            <div class="row">
                <div class="col-md-6">
                    <p class="footer-note">
                        <strong>Note:</strong> This is a computer-generated invoice and does not require a signature.
                    </p>
                </div>
                <div class="col-md-6 text-end">
                    <p class="thank-you">Thank you for shopping with us! 🎉</p>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="invoice-actions no-print">
            <button onclick="window.print()" class="btn-action btn-print">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <polyline points="6 9 6 2 18 2 18 9"></polyline>
                    <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                    <rect x="6" y="14" width="12" height="8"></rect>
                </svg>
                Print Invoice
            </button>
            <a href="{{ route('landing') }}" class="btn-action btn-home">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                    <polyline points="9 22 9 12 15 12 15 22"></polyline>
                </svg>
                Back to Home
            </a>
        </div>
    </div>
</div>

<style>
/* ========================
   INVOICE STYLING
   ======================== */
.invoice-wrapper {
    min-height: 100vh;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 40px 20px;
}

.invoice-container {
    max-width: 900px;
    margin: 0 auto;
    background: white;
    border-radius: 20px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
    padding: 50px;
    position: relative;
}

/* Header */
.invoice-header {
    margin-bottom: 40px;
}

.store-name {
    font-size: 2.5rem;
    font-weight: 800;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 5px;
}

.store-tagline {
    color: #6c757d;
    font-size: 0.95rem;
    margin: 0;
}

.invoice-title {
    font-size: 2rem;
    font-weight: 700;
    color: #2d3748;
    margin-bottom: 5px;
}

.invoice-number {
    font-size: 1.1rem;
    color: #667eea;
    font-weight: 600;
}

/* Divider */
.invoice-divider {
    height: 3px;
    background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
    margin: 30px 0;
    border-radius: 10px;
}

/* Info Section */
.invoice-info {
    margin-bottom: 40px;
}

.info-box {
    background: #f8f9fa;
    padding: 25px;
    border-radius: 12px;
    border-left: 4px solid #667eea;
}

.info-title {
    font-size: 0.85rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: #667eea;
    font-weight: 700;
    margin-bottom: 15px;
}

.detail-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
}

.detail-label {
    color: #6c757d;
    font-size: 0.9rem;
}

.detail-value {
    font-weight: 600;
    color: #2d3748;
}

/* Badges */
.badge-payment, .badge-status {
    display: inline-block;
    padding: 6px 16px;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 600;
}

.badge-payment.cash {
    background: #d4edda;
    color: #155724;
}

.badge-payment.transfer {
    background: #d1ecf1;
    color: #0c5460;
}

.badge-status.verified {
    background: #d4edda;
    color: #155724;
}

.badge-status.pending {
    background: #fff3cd;
    color: #856404;
}

/* Table */
.invoice-table {
    margin: 40px 0;
}

.invoice-table table {
    width: 100%;
    margin-bottom: 0;
}

.invoice-table thead {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.invoice-table thead th {
    color: white;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.85rem;
    letter-spacing: 0.5px;
    padding: 15px;
    border: none;
}

.invoice-table tbody td {
    padding: 20px 15px;
    vertical-align: middle;
    border-bottom: 1px solid #e9ecef;
    color: #2d3748;
}

.invoice-table tbody tr:last-child td {
    border-bottom: none;
}

.product-name {
    font-weight: 600;
    color: #2d3748;
}

.quantity-badge {
    background: #f8f9fa;
    padding: 5px 15px;
    border-radius: 20px;
    font-weight: 600;
    color: #667eea;
    border: 2px solid #667eea;
}

/* Total Section */
.invoice-total {
    margin: 40px 0;
}

.total-box {
    background: #f8f9fa;
    padding: 25px;
    border-radius: 12px;
}

.total-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 15px;
    font-size: 1rem;
    color: #2d3748;
}

.total-divider {
    height: 2px;
    background: #dee2e6;
    margin: 20px 0;
}

.grand-total {
    font-size: 1.5rem;
    font-weight: 700;
    color: #667eea;
    margin-bottom: 0;
    padding-top: 10px;
}

/* Payment Alerts */
.payment-alert {
    display: flex;
    gap: 15px;
    padding: 20px;
    border-radius: 12px;
    margin: 30px 0;
}

.payment-alert.alert-info {
    background: #e7f3ff;
    border-left: 4px solid #3498db;
}

.payment-alert.alert-success {
    background: #d4edda;
    border-left: 4px solid #28a745;
}

.alert-icon {
    flex-shrink: 0;
}

.alert-icon svg {
    width: 28px;
    height: 28px;
    stroke-width: 2.5;
}

.payment-alert.alert-info .alert-icon {
    color: #3498db;
}

.payment-alert.alert-success .alert-icon {
    color: #28a745;
}

.payment-alert strong {
    display: block;
    margin-bottom: 5px;
    font-size: 1.05rem;
}

.payment-alert p {
    color: #6c757d;
    font-size: 0.95rem;
}

/* Footer */
.invoice-footer {
    margin-top: 50px;
    padding-top: 30px;
    border-top: 2px dashed #dee2e6;
}

.footer-note {
    color: #6c757d;
    font-size: 0.9rem;
}

.thank-you {
    font-size: 1.1rem;
    font-weight: 600;
    color: #667eea;
    margin: 0;
}

/* Action Buttons */
.invoice-actions {
    display: flex;
    gap: 15px;
    justify-content: center;
    margin-top: 40px;
}

.btn-action {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 14px 30px;
    border-radius: 50px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
    font-size: 1rem;
}

.btn-print {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.btn-print:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
}

.btn-home {
    background: white;
    color: #667eea;
    border: 2px solid #667eea;
}

.btn-home:hover {
    background: #667eea;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
}

/* Print Styles */
@media print {
    body {
        background: white;
    }
    
    .invoice-wrapper {
        background: white;
        padding: 0;
    }
    
    .invoice-container {
        box-shadow: none;
        border-radius: 0;
        padding: 30px;
        max-width: 100%;
    }
    
    .no-print {
        display: none !important;
    }
    
    .payment-alert {
        break-inside: avoid;
    }
    
    .invoice-table {
        break-inside: avoid;
    }
}

/* Responsive */
@media (max-width: 768px) {
    .invoice-container {
        padding: 30px 20px;
    }
    
    .store-name {
        font-size: 1.8rem;
    }
    
    .invoice-title {
        font-size: 1.5rem;
    }
    
    .info-box {
        margin-bottom: 20px;
    }
    
    .invoice-actions {
        flex-direction: column;
    }
    
    .btn-action {
        width: 100%;
        justify-content: center;
    }
    
    .invoice-table {
        overflow-x: auto;
    }
    
    .invoice-table table {
        font-size: 0.85rem;
    }
}
</style>
@endsection