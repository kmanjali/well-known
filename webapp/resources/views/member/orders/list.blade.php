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

                <div class="dashboard-card">
                    <div class="d-flex justify-content-between align-items-center card-header">
                        <h4 class="mb-0">My Orders</h4>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered">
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


            </div>
        </div>
    </div>




@endsection
