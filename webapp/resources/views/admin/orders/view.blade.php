<x-admin-header />

<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Order #{{ $order->id }}</h1>
        <div class="d-flex">
            <span class="badge bg-{{ $order->status == 'completed' ? 'success' : ($order->status == 'processing' ? 'primary' : 'warning') }} me-2 align-self-center">
                {{ ucfirst($order->status) }}
            </span>
            <a href="{{route('orders.invoice', $order->id)}}" target="_blank" class="btn btn-sm btn-outline-secondary">
                <i class="fa fa-print"></i> Print
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Order Summary Card -->
        <div class="col-lg-4 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-header bg-white border-bottom-0">
                    <h5 class="mb-0"><i class="fa fa-file-text-o me-2"></i> Order Summary</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Order Date:</span>
                        <strong>{{ $order->created_at->format('d M Y, h:i A') }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Payment Method:</span>
                        <strong>{{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Subtotal:</span>
                        <strong>${{ number_format($order->total_amount - $order->shipping_cost, 2) }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Shipping:</span>
                        <strong>${{ number_format($order->shipping_cost, 2) }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Total:</span>
                        <strong class="text-primary">${{ number_format($order->total_amount, 2) }}</strong>
                    </div>
                    <hr>
                    <div class="d-grid gap-2">
                        <button class="btn btn-sm btn-outline-primary">
                            <i class="fa fa-pencil me-1"></i> Update Status
                        </button>
                        <button class="btn btn-sm btn-outline-secondary">
                            <i class="fa fa-envelope me-1"></i> Resend Invoice
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Customer Details Card -->
        <div class="col-lg-4 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-header bg-white border-bottom-0">
                    <h5 class="mb-0"><i class="fa fa-user me-2"></i> Customer Details</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="flex-shrink-0">
                            <div class="bg-light rounded-circle p-3 text-center" style="width: 50px; height: 50px;">
                                <i class="fa fa-user text-muted"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="mb-0">{{ $order->first_name }} {{ $order->last_name }}</h6>
                            <small class="text-muted">{{ $order->email }}</small>
                        </div>
                    </div>
                    <div class="mb-2">
                        <small class="text-muted">Phone:</small>
                        <p class="mb-1">{{ $order->phone }}</p>
                    </div>
                    <div class="mb-2">
                        <small class="text-muted">Company:</small>
                        <p class="mb-1">{{ $order->company_name ?: 'N/A' }}</p>
                    </div>
                    <div class="mb-2">
                        <small class="text-muted">Order Notes:</small>
                        <p class="mb-1">{{ $order->order_notes ?: 'None' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Shipping Address Card -->
        <div class="col-lg-4 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-header bg-white border-bottom-0">
                    <h5 class="mb-0"><i class="fa fa-truck me-2"></i> Shipping Address</h5>
                </div>
                <div class="card-body">
                    <address class="mb-0">
                        {{ $order->address_line1 }}<br>
                        @if($order->address_line2)
                            {{ $order->address_line2 }}<br>
                        @endif
                        {{ $order->city }}, {{ $order->state }} {{ $order->zip_code }}<br>
                        {{ $order->country }}<br>
                    </address>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Shipping Method:</span>
                        <strong>Standard Shipping</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Order Items Card -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white border-bottom-0">
            <h5 class="mb-0"><i class="fa fa-shopping-basket me-2"></i> Order Items</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="50px">#</th>
                            <th>Product</th>
                            <th class="text-end">Price</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order->items as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0 me-3">
                                            <img src="{{ asset('webapp/storage/app/public/' . $item->product->featured_image) }}" alt="{{ $item->product->name ?? 'N/A' }}" class="img-fluid rounded" width="60">
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-0">{{ $item->product->name ?? 'N/A' }}</h6>
                                            <small class="text-muted">SKU: {{ $item->product->sku ?? 'N/A' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-end">${{ number_format($item->price, 2) }}</td>
                                <td class="text-center">{{ $item->quantity }}</td>
                                <td class="text-end">${{ number_format($item->quantity * $item->price, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <td colspan="4" class="text-end">Subtotal:</td>
                            <td class="text-end">${{ number_format($order->total_amount - $order->shipping_cost, 2) }}</td>
                        </tr>
                        <tr>
                            <td colspan="4" class="text-end">Shipping:</td>
                            <td class="text-end">${{ number_format($order->shipping_cost, 2) }}</td>
                        </tr>
                        <tr>
                            <td colspan="4" class="text-end fw-bold">Total:</td>
                            <td class="text-end fw-bold">${{ number_format($order->total_amount, 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>

<x-admin-footer />

<style>
    .card {
        border-radius: 0.5rem;
    }
    .table th {
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
    }
    .table td, .table th {
        vertical-align: middle;
        padding: 1rem;
    }
    .table-hover tbody tr:hover {
        background-color: rgba(0,0,0,0.02);
    }
    .badge {
        font-size: 0.75rem;
        padding: 0.35em 0.65em;
    }
</style>
