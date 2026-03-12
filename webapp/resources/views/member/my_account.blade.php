@extends('layout')
@section('content')

<style>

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
                <div class="account-content">
                    <!-- Welcome Card -->
                    <div class="dashboard-card welcome-message">
                        <h3 class="text-white">Welcome back, {{ Auth::user()->first_name }}!</h3>
                        <p class="mb-0">You have {{$count_orders}} orders, {{$count_products}} products listed, and {{$count_wishlist}} items in your wishlist.</p>
                    </div>

                    <!-- Quick Stats -->
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <div class="dashboard-card">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="text-muted mb-1">Total Orders</h6>
                                        <h3 class="mb-0">{{$count_orders}}</h3>
                                    </div>
                                    <div class="bg-primary bg-opacity-10 p-3 rounded">
                                        <i class="fas fa-shopping-bag text-primary"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="dashboard-card">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="text-muted mb-1">Products Listed</h6>
                                        <h3 class="mb-0">{{$count_products}}</h3>
                                    </div>
                                    <div class="bg-success bg-opacity-10 p-3 rounded">
                                        <i class="fas fa-boxes text-success"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="dashboard-card">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="text-muted mb-1">Account Balance</h6>
                                        <h3 class="mb-0">${{number_format($acount_balance, 2)}}</h3>
                                    </div>
                                    <div class="bg-info bg-opacity-10 p-3 rounded">
                                        <i class="fas fa-wallet text-info"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Orders -->
                    <div class="dashboard-card">
                        <div class="d-flex justify-content-between align-items-center card-header">
                            <h4 class="mb-0">Recent Orders</h4>
                            <a href="{{route('user.orders')}}" class="btn btn-sm btn-outline-primary">View All</a>
                        </div>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Product</th>
                                        <th>Date</th>
                                        <th>Items</th>
                                        <th>Total</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($orderItems as $item)
                                        <tr>
                                            <td>#{{ $item->order->id ?? '-' }}</td>
                                            <td>{{ optional($item->product)->name }}</td>
                                            <td>{{ $item->created_at->format('d M Y') }}</td>
                                            <td>{{ $item->quantity }}</td>
                                            <td>{{ $item->price }}</td>
                                            <td><a href="{{route('user.order.detail', base64_encode($item->order->id))}}" class="btn btn-sm btn-outline-secondary">View</a></td>

                                        </tr>
                                    @empty
                                        <tr><td colspan="6">No orders yet.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- My Products -->
                    <div class="dashboard-card">
                        <div class="d-flex justify-content-between align-items-center card-header">
                            <h4 class="mb-0">My Products</h4>
                            <a href="{{route('member.product.add')}}" class="btn btn-sm btn-primary">Add New</a>
                        </div>
                        <div class="row">
                            <!-- Product Item -->
                            @forelse ($products as $item)
                                <div class="col-md-4 mb-4">
                                    <div class="card border-0 shadow-sm h-100">
                                        <img src="{{ asset('webapp/storage/app/public/' . $item->featured_image) }}" class="card-img-top" alt="Product">
                                        <div class="card-body">
                                            <h5 class="card-title">{{$item->name}}</h5>
                                            <p class="text-muted small">Listed: {{date('d M Y', strtotime($item->created_at))}}15 Jun 2023</p>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="fw-bold">${{$item->price}}</span>
                                                <span class="badge bg-{{$item->status=='Active'?'success':'danger'}}">{{$item->status}}</span>
                                            </div>
                                        </div>
                                        <div class="card-footer bg-white border-top-0">
                                            <div class="d-flex justify-content-between">
                                                {{--<a href="{{route('member.product.edit', base64_encode($item->id))}}" class="btn btn-sm btn-outline-secondary">Edit</a>--}}
                                                <a href="#" class="btn btn-sm btn-outline-danger">Delete</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-12">
                                    <div class="alert alert-warning text-center">No products found.</div>
                                </div>
                            @endforelse

                            <!-- Repeat product items as needed -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


@endsection
