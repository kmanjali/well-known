@extends('layout')
@section('content')

<!-- Breadcrumb Section Start -->
<section class="breadcrumb-section text-white d-flex align-items-center">
  <div class="container text-center">
    <h1 class="display-5 mb-3">Cart</h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb justify-content-center mb-0">
        <li class="breadcrumb-item"><a href="{{url('/')}}" class="text-white-50 text-decoration-none">Home</a></li>
        <li class="breadcrumb-item active text-white" aria-current="page">Cart</li>
      </ol>
    </nav>
  </div>
</section>
<!-- Breadcrumb Section End -->

<form method="POST" action="{{ route('cart.update') }}">
    @csrf
    <div class="container py-5">
    <div class="row">
            <div class="col-md-8">

                <div class="cart-table">
                    <div class="cart-header">
                        <div class="row d-flex">
                            <h6 class="cart-title text-uppercase text-muted col-lg-4 pb-3">Product</h6>
                            <h6 class="cart-title text-uppercase text-muted col-lg-3 pb-3">Quantity</h6>
                            <h6 class="cart-title text-uppercase text-muted col-lg-4 pb-3">Subtotal</h6>
                        </div>
                    </div>

                    @forelse ($cartItems as $item)
                        <div class="cart-item border-top border-bottom py-3">
                            <div class="row align-items-center">
                                <div class="col-lg-4 col-md-3">
                                    <div class="cart-info d-flex flex-wrap align-items-center">
                                        <div class="col-lg-5">
                                            <div class="card-image">
                                                <img src="{{ asset('webapp/storage/app/public/' . $item->product->featured_image) }}" alt="product" class="img-fluid">
                                            </div>
                                        </div>
                                        <div class="col-lg-7">
                                            <div class="card-detail ps-3">
                                                <h5 class="card-title">
                                                    <a href="{{ route('product.detail', $item->product->slug) }}" class="text-decoration-none">{{ $item->product->name }}</a>
                                                </h5>
                                                <div class="card-price">
                                                    <span class="money text-dark">${{ number_format($item->product->sale_price ?? $item->product->price, 2) }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-6 col-md-7">
                                    <div class="row d-flex">
                                        <div class="col-md-6">
                                            <div class="input-group product-qty">
                                                <span class="input-group-btn">
                                                    <button type="button" class="quantity-left-minus btn btn-light btn-number" data-type="minus" data-field="">
                                                    <svg width="16" height="16"><use xlink:href="#minus"></use></svg>
                                                    </button>
                                                </span>
                                                <input type="number" id="quantity" name="quantities[{{ $item->product->id }}]" class="form-control input-number text-center"  value="{{ $item->quantity }}" min="1" max="{{$item->product->quantity}}">
                                                <span class="input-group-btn">
                                                    <button type="button" class="quantity-right-plus btn btn-light btn-number" data-type="plus" data-field="">
                                                        <svg width="16" height="16"><use xlink:href="#plus"></use></svg>
                                                    </button>
                                                </span>
                                            </div>
                                            </div>

                                        <div class="col-lg-5 text-center">
                                            <div class="total-price">
                                                <span class="money text-dark">${{ number_format($item->subtotal, 2) }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-1 col-md-2">
                                    <div class="cart-remove">
                                        <a href="{{ route('cart.remove', $item->product->id) }}">
                                            <svg width="32px">
                                                <use xlink:href="#trash"></use>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-center py-5">Your cart is empty.</p>
                    @endforelse
                </div>

            </form>
            </div>
            <div class="col-md-4">
            <div class="cart-totals bg-grey py-5">
                <h4 class="text-dark pb-4">Cart Total</h4>
                <div class="total-price pb-5">
                <table cellspacing="0" class="table text-uppercase">
                    <tbody>
                    @if(count($cartItems) > 0)
                    <tr class="subtotal pt-2 pb-2 border-top border-bottom">
                        <th>Subtotal</th>
                        <td data-title="Subtotal">
                        <span class="price-amount amount text-dark ps-5">
                            <bdi>
                            <span class="price-currency-symbol">$</span>{{ number_format($total, 2) }}
                            </bdi>
                        </span>
                        </td>
                    </tr>
                    <tr class="order-total pt-2 pb-2 border-bottom">
                        <th>Total</th>
                        <td data-title="Total">
                        <span class="price-amount amount text-dark ps-5">
                            <bdi>
                            <span class="price-currency-symbol">$</span>{{ number_format($total, 2) }}</bdi>
                        </span>
                        </td>
                    </tr>
                    @endif
                    </tbody>
                </table>
                </div>
                <div class="button-wrap row g-2">
                <div class="col-md-6"><button type="submit" class="btn btn-dark text-uppercase btn-rounded-none w-100">Update Cart</button></div>
                <div class="col-md-6"><a href="{{route('products')}}" class="btn btn-dark text-uppercase btn-rounded-none w-100">Continue Shopping</a></div>
                <div class="col-md-12"><a href="{{route('checkout')}}" class="btn btn-primary text-uppercase btn-rounded-none w-100">Proceed to checkout</a></div>
                </div>
            </div>
            </div>

        </div>
    </div>
</form>

<script>
$(document).ready(function () {
    $('.quantity-left-minus').click(function (e) {
        e.preventDefault();
        let input = $(this).closest('.product-qty').find('input');
        let value = parseInt(input.val());
        if (value > 1) input.val(value - 1);
    });

    $('.quantity-right-plus').click(function (e) {
        e.preventDefault();
        let input = $(this).closest('.product-qty').find('input');
        let value = parseInt(input.val());
        input.val(value + 1);
    });
});
</script>


@endsection
