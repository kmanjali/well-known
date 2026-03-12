@php
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\Cart;

$cartItems = [];
$total = 0;

if (Auth::check()) {
    $cartItems = Cart::with('product')->where('user_id', Auth::id())->get();
    foreach ($cartItems as $item) {
        $price = $item->product->sale_price ?? $item->product->price;
        $item->subtotal = $price * $item->quantity;
        $total += $item->subtotal;
    }
} else {
    $sessionCart = session('cart', []);
    foreach ($sessionCart as $productId => $qty) {
        $product = Product::find($productId);
        if ($product) {
            $price = $product->sale_price ?? $product->price;
            $cartItems[] = (object)[
                'product' => $product,
                'quantity' => $qty,
                'subtotal' => $price * $qty,
            ];
            $total += $price * $qty;
        }
    }
}
@endphp

<div class="offcanvas-body">
    <div class="order-md-last">
        <h4 class="d-flex justify-content-between align-items-center mb-3">
            <span class="text-primary">Your cart</span>
            <span class="badge bg-primary rounded-pill">{{ count($cartItems) }}</span>
        </h4>

        <ul class="list-group mb-3">
            @forelse ($cartItems as $item)
                <li class="list-group-item d-flex justify-content-between lh-sm align-items-center">
                    <div>
                        <h6 class="my-0">{{ $item->product->name }}</h6>
                        <small class="text-muted">Qty: {{ $item->quantity }}</small>
                    </div>
                    <div class="text-end">
                        <span class="text-muted d-block mb-1">${{ number_format($item->subtotal, 2) }}</span>
                        <button class="btn btn-sm btn-outline-danger remove-cart-item" data-id="{{ $item->product->id }}">Remove</button>
                    </div>
                </li>
            @empty
                <li class="list-group-item text-center">Your cart is empty.</li>
            @endforelse

            @if ($total > 0)
                <li class="list-group-item d-flex justify-content-between">
                    <strong>Total</strong>
                    <strong>${{ number_format($total, 2) }}</strong>
                </li>
            @endif
        </ul>

        @if ($total > 0)
        <a href="{{route('cart')}}" class="w-100 btn btn-dark btn-lg mb-2">View Cart</a>
        <a href="{{route('checkout')}}" class="w-100 btn btn-primary btn-lg">Continue to checkout</a>
        @endif
    </div>
</div>
