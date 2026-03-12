@extends('layout')
@section('content')

<style>
    .dashboard-card {
        background: white;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0,0,0,0.05);
        padding: 25px;
        margin-bottom: 30px;
    }

    #featured-image-preview img, #additional-images-preview img {
        max-width: 100%;
        max-height: 200px;
        object-fit: contain;
    }

    .is-invalid {
        border-color: #dc3545;
    }
</style>

<!-- Breadcrumb Section Start -->
<section class="breadcrumb-section text-white d-flex align-items-center">
  <div class="container text-center">
    <h1 class="display-5 mb-3">{{$title}}</h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb justify-content-center mb-0">
        <li class="breadcrumb-item"><a href="{{url('/')}}" class="text-white-50 text-decoration-none">Home</a></li>
        <li class="breadcrumb-item active text-white" aria-current="page">{{$title}}</li>
      </ol>
    </nav>
  </div>
</section>
<!-- Breadcrumb Section End -->

    <div class="container-fluid py-4">
        <div class="row">
            <!-- Sidebar Navigation -->
            <div class="col-lg-3 pe-lg-0">
                <x-member-sidebar />
            </div>

            <!-- Main Content Area -->
            <div class="col-lg-9 ps-lg-0">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="h4 mb-0">Order #{{ $order->id }}</h1>
                    <span class="badge bg-{{ $order->status == 'completed' ? 'success' : ($order->status == 'processing' ? 'primary' : 'warning') }}">
                        {{ ucfirst($order->status) }}
                    </span>
                </div>

                <div class="row mb-4">
                    <!-- Customer Info -->
                    <div class="col-lg-6">
                        <div class="card shadow-sm border-0">
                            <div class="card-header">
                                <h5><i class="fa fa-user me-2"></i> Customer Info</h5>
                            </div>
                            <div class="card-body">
                                <p><strong>{{ $order->first_name }} {{ $order->last_name }}</strong></p>
                                <p>Email: {{ $order->email }}</p>
                                <p>Phone: {{ $order->phone }}</p>
                                <p>Company: {{ $order->company_name ?: 'N/A' }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Shipping Info -->
                    <div class="col-lg-6">
                        <div class="card shadow-sm border-0">
                            <div class="card-header">
                                <h5><i class="fa fa-truck me-2"></i> Shipping Address</h5>
                            </div>
                            <div class="card-body">
                                <address>
                                    {{ $order->address_line1 }}<br>
                                    @if($order->address_line2) {{ $order->address_line2 }}<br> @endif
                                    {{ $order->city }}, {{ $order->state }} {{ $order->zip_code }}<br>
                                    {{ $order->country }}
                                </address>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Vendor Order Items -->
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header">
                        <h5><i class="fa fa-shopping-cart me-2"></i> Your Sold Products in This Order</h5>
                    </div>
                    <div class="card-body p-0">
                        @if($items->count())
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead class="">
                                    <tr>
                                        <th>#</th>
                                        <th>Product</th>
                                        <th class="text-center">Qty</th>
                                        <th class="text-end">Price</th>
                                        <th class="text-end">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($items as $index => $item)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <img src="{{ asset('webapp/storage/app/public/' . $item->product->featured_image) }}" width="60" class="me-3 rounded" alt="">
                                                    <div>
                                                        <strong>{{ $item->product->name }}</strong><br>
                                                        <small class="text-muted">SKU: {{ $item->product->sku ?? 'N/A' }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center">{{ $item->quantity }}</td>
                                            <td class="text-end">${{ number_format($item->price, 2) }}</td>
                                            <td class="text-end">${{ number_format($item->price * $item->quantity, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @else
                            <div class="p-4">
                                <p class="text-muted mb-0">No products sold by you in this order.</p>
                            </div>
                        @endif
                    </div>
                </div>


            </div>
        </div>
    </div>




@endsection
