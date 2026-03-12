@extends('layout')
@section('content')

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
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white border-bottom-0 py-3">
                        <h4 class="mb-0" id="formTitle">{{$title}}</h4>
                        <p class="text-muted mb-0"></p>
                    </div>

                    <div class="card-body">
                        @forelse ($orders as $order)
                            <div class="card mb-4">
                                <div class="card-header">
                                    <strong>Order #{{ $order->id }}</strong>
                                    <span class="float-end">{{ $order->created_at->format('d M Y, h:i A') }}</span>
                                </div>
                                <div class="card-body">
                                    <p><strong>Total:</strong> ${{ number_format($order->total_amount, 2) }}</p>
                                    <p><strong>Payment Method:</strong> {{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</p>

                                    <table class="table mt-3">
                                        <thead>
                                            <tr>
                                                <th>Product</th>
                                                <th>Qty</th>
                                                <th>Price</th>
                                                <th>Subtotal</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($order->items as $item)
                                                <tr>
                                                    <td>{{ $item->product->name ?? 'N/A' }}</td>
                                                    <td>{{ $item->quantity }}</td>
                                                    <td>${{ number_format($item->price, 2) }}</td>
                                                    <td>${{ number_format($item->quantity * $item->price, 2) }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @empty
                            <p>No orders found.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>


@endsection
