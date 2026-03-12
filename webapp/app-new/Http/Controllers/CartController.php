<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Session;

class CartController extends Controller
{
    public function addToCart(Request $request)
    {
        $productId = $request->input('product_id');
        $quantity = $request->input('quantity', 1);

        if (Auth::check()) {
            // Logged-in user - store in DB
            $cartItem = Cart::where('user_id', Auth::id())
                            ->where('product_id', $productId)
                            ->first();

            if ($cartItem) {
                $cartItem->quantity += $quantity;
                $cartItem->save();
            } else {
                Cart::create([
                    'user_id' => Auth::id(),
                    'product_id' => $productId,
                    'quantity' => $quantity,
                ]);
            }
        } else {
            // Guest user - store in session
            $cart = Session::get('cart', []);
            if (isset($cart[$productId])) {
                $cart[$productId] += $quantity;
            } else {
                $cart[$productId] = $quantity;
            }
            Session::put('cart', $cart);
        }

        return response()->json(['message' => 'Product added to cart successfully!']);
    }

    public function updateCart(Request $request)
    {
        $quantities = $request->input('quantities'); // format: [product_id => quantity]

        foreach ($quantities as $productId => $quantity) {
            if (Auth::check()) {
                Cart::where('user_id', Auth::id())
                    ->where('product_id', $productId)
                    ->update(['quantity' => $quantity]);
            } else {
                $cart = Session::get('cart', []);
                if (isset($cart[$productId])) {
                    $cart[$productId] = $quantity;
                    Session::put('cart', $cart);
                }
            }
        }

        return redirect()->route('cart')->with('success', 'Cart updated successfully.');
    }

    public function getCartItems()
    {
        $items = [];
        $total = 0;

        if (Auth::check()) {
            $cartItems = Cart::with('product')->where('user_id', Auth::id())->get();
            foreach ($cartItems as $item) {
                $price = $item->product->sale_price ?? $item->product->price;
                $items[] = [
                    'name' => $item->product->name,
                    'price' => $price,
                    'quantity' => $item->quantity,
                ];
                $total += $price * $item->quantity;
            }
        } else {
            $cart = Session::get('cart', []);
            foreach ($cart as $productId => $quantity) {
                $product = Product::find($productId);
                if ($product) {
                    $price = $product->sale_price ?? $product->price;
                    $items[] = [
                        'name' => $product->name,
                        'price' => $price,
                        'quantity' => $quantity,
                    ];
                    $total += $price * $quantity;
                }
            }
        }

        return response()->json([
            'items' => $items,
            'total' => $total
        ]);
    }

    // After user logs in, move session cart to DB
    public function migrateCart()
    {
        if (Auth::check() && Session::has('cart')) {
            $sessionCart = Session::get('cart');
            foreach ($sessionCart as $productId => $quantity) {
                $cartItem = Cart::where('user_id', Auth::id())
                                ->where('product_id', $productId)
                                ->first();

                if ($cartItem) {
                    $cartItem->quantity += $quantity;
                    $cartItem->save();
                } else {
                    Cart::create([
                        'user_id' => Auth::id(),
                        'product_id' => $productId,
                        'quantity' => $quantity,
                    ]);
                }
            }
            Session::forget('cart');
        }
    }

    public function removeItem(Request $request)
    {
        $productId = $request->input('product_id');

        if (Auth::check()) {
            Cart::where('user_id', Auth::id())
                ->where('product_id', $productId)
                ->delete();
        } else {
            $cart = Session::get('cart', []);
            if (isset($cart[$productId])) {
                unset($cart[$productId]);
                Session::put('cart', $cart);
            }
        }

        return response()->json(['message' => 'Item removed from cart']);
    }

}
