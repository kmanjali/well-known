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

    <div class="container-fluid py-4 ref-page">
        <div class="row">
            <!-- Sidebar Navigation -->
            <div class="col-lg-3 pe-lg-0">
                <x-member-sidebar />
            </div>

            <!-- Main Content Area -->
            <div class="col-lg-9 ps-lg-0">
                <div class="account-content">
                    <!-- Page Header -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2 class="mb-0">My Wishlist</h2>

                    </div>

                    <!-- Wishlist Items -->
                    <div class="row" id="wishlistItems">
                        @forelse($products as $wishlistItem)
                        @php $product = $wishlistItem->product; @endphp
                        <div class="col-md-6 col-lg-4 mb-4" id="wishlistItem-{{ $wishlistItem->id }}">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="position-relative">
                                    <a href="{{route('product.detail', $product->slug)}}">
                                        <img src="{{ asset('webapp/storage/app/public/' . $product->featured_image) }}" class="card-img-top" alt="{{ $product->name }}" style="height: 200px; object-fit: cover;">
                                    </a>
                                    <button class="btn btn-danger btn-sm position-absolute top-0 end-0 m-2 remove-wishlist" data-wishlist-id="{{ $wishlistItem->id }}">
                                        X
                                    </button>
                                    <span class="badge bg-{{ $product->quantity > 5 ? 'success' : ($product->quantity > 0 ? 'warning text-dark' : 'danger') }} position-absolute bottom-0 start-0 m-2">
                                        {{ $product->quantity > 5 ? 'In Stock' : ($product->quantity > 0 ? 'Low Stock' : 'Out of Stock') }}
                                    </span>
                                </div>
                                <div class="card-body">
                                    <h5 class="card-title">{{ $product->name }}</h5>
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="text-muted">Added: {{ $wishlistItem->created_at->diffForHumans() }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h5 class="mb-0 text-primary">
                                            ${{ number_format($product->sale_price ?? $product->price, 2) }}
                                            @if($product->sale_price)
                                            <small class="text-decoration-line-through text-muted">${{ number_format($product->price, 2) }}</small>
                                            @endif
                                        </h5>
                                        @if($product->quantity > 0)
                                        <button class="btn btn-sm btn-outline-primary add-to-cart-btn add-to-cart" data-id="{{ $product->id }}">
                                            <i class="fas fa-shopping-cart me-1"></i> Add to Cart
                                        </button>
                                        @else

                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="col-12 text-center py-5" id="emptyWishlist">
                            <div class="mb-4">
                                <i class="far fa-heart fa-4x text-muted"></i>
                            </div>
                            <h4 class="mb-3">Your wishlist is empty</h4>
                            <p class="text-muted mb-4">Save your favorite items here to keep track of them later</p>
                            <a href="{{ route('products') }}" class="btn btn-primary">Browse Products</a>
                        </div>
                        @endforelse
                    </div>

                    <!-- Pagination -->
                    @if($products->count() > 0)
                    <nav aria-label="Wishlist pagination" class="mt-4">
                        <ul class="pagination justify-content-center">
                            @if($products->onFirstPage())
                            <li class="page-item disabled">
                                <a class="page-link" href="#" tabindex="-1" aria-disabled="true">Previous</a>
                            </li>
                            @else
                            <li class="page-item">
                                <a class="page-link" href="{{ $products->previousPageUrl() }}" tabindex="-1">Previous</a>
                            </li>
                            @endif

                            @foreach(range(1, $products->lastPage()) as $i)
                            <li class="page-item {{ $products->currentPage() == $i ? 'active' : '' }}">
                                <a class="page-link" href="{{ $products->url($i) }}">{{ $i }}</a>
                            </li>
                            @endforeach

                            @if($products->hasMorePages())
                            <li class="page-item">
                                <a class="page-link" href="{{ $products->nextPageUrl() }}">Next</a>
                            </li>
                            @else
                            <li class="page-item disabled">
                                <a class="page-link" href="#">Next</a>
                            </li>
                            @endif
                        </ul>
                    </nav>
                    @endif
                </div>
            </div>

        </div>
    </div>

    <script>
        $(document).on('click', '.remove-wishlist', function() {
        const wishlistId = $(this).data('wishlist-id');
        const $item = $('#wishlistItem-' + wishlistId);
        $("#overlay").fadeIn(300);
        $.ajax({
            url: '{{ route("member.wishlist.remove") }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                wishlist_id: wishlistId
            },
            beforeSend: function() {
                $item.find('.remove-wishlist').html('<i class="fas fa-spinner fa-spin"></i>');
            },
            success: function(response) {
                $("#overlay").fadeOut(300);
                if(response.success) {
                    createAlert('', 'Removed!', response.message, 'warning', true, true, 'alert_messages');
                }else{
                    createAlert('', 'Failed!', response.message, 'danger', true, true, 'alert_messages');
                }
            },
            complete: function() {
                $("#overlay").fadeOut(300);
                $(".ref-page").load(location.href + " .ref-page");
            }
        });
    });
    </script>

@endsection
