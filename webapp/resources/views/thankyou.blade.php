@extends('layout')
@section('content')

<!-- Breadcrumb Section Start -->
<section class="breadcrumb-section text-white d-flex align-items-center">
  <div class="container text-center">
    <h1 class="display-5 mb-3">Thank you</h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb justify-content-center mb-0">
        <li class="breadcrumb-item"><a href="{{url('/')}}" class="text-white-50 text-decoration-none">Home</a></li>
        <li class="breadcrumb-item active text-white" aria-current="page">Thank you</li>
      </ol>
    </nav>
  </div>
</section>
<!-- Breadcrumb Section End -->

<div class="container my-5 py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 text-center">
            <!-- Success Icon -->
            <div class="mb-4">
                <div class="d-inline-flex bg-success bg-opacity-10 p-4 rounded-circle">
                    <i class="fas fa-check-circle text-success" style="font-size: 3rem;"></i>
                </div>
            </div>

            <!-- Thank You Message -->
            <h1 class="mb-3">Thank You For Your Purchase!</h1>
            <p class="lead text-muted mb-4">Your order has been received and is being processed.</p>


            <!-- Next Steps -->
            <div class="mb-5">
                <h4 class="mb-3">What's Next?</h4>
                <div class="d-flex flex-wrap justify-content-center">
                    <div class="px-3 py-2 mb-2">
                        <i class="fas fa-envelope text-primary me-2"></i> You'll receive an order confirmation email
                    </div>
                    <div class="px-3 py-2 mb-2">
                        <i class="fas fa-truck text-primary me-2"></i> We'll notify you when items ship
                    </div>
                    <div class="px-3 py-2 mb-2">
                        <i class="fas fa-headset text-primary me-2"></i> Need help? <a href="{{ route('contact') }}">Contact us</a>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="d-flex justify-content-center flex-wrap">
                <a href="{{route('purchased.history')}}" class="btn btn-primary mx-2 mb-2">
                    <i class="fas fa-clipboard-list me-2"></i> View Your Orders
                </a>
                <a href="{{ route('products') }}" class="btn btn-outline-primary mx-2 mb-2">
                    <i class="fas fa-shopping-bag me-2"></i> Continue Shopping
                </a>
            </div>

            <!-- Support Message -->
            <div class="mt-5 pt-4 border-top">
                <p class="text-muted">Having trouble with your order? We're here to help!</p>
                <a href="{{ route('contact') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-question-circle me-2"></i> Get Help
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-success {
        background-color: #28a745 !important;
    }
    .bg-info {
        background-color: #17a2b8 !important;
    }
    .card {
        border-radius: 10px;
        overflow: hidden;
    }
    .list-unstyled li {
        padding: 3px 0;
    }
    @media (max-width: 768px) {
        .d-flex.flex-wrap div {
            flex: 0 0 100%;
        }
    }
</style>

@endsection
