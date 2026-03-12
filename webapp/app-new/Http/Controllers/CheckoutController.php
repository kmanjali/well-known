<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function showCheckoutForm()
    {
        $userId = Auth::id();
        $cartItems = Cart::with('product')->where('user_id', $userId)->get();

        $subtotal = $cartItems->sum(function ($item) {
            $price = $item->product->sale_price ?? $item->product->price;
            return $price * $item->quantity;
        });

        $title = 'Checkout';

        return view('member.checkout', compact('cartItems', 'subtotal', 'title'));
    }

    public function placeOrder(Request $request)
    {
        $userId = Auth::id();
        $cartItems = Cart::with('product')->where('user_id', $userId)->get();

        if ($cartItems->isEmpty()) {
            return response()->json(['message' => 'Your cart is empty.'], 400);
        }

        DB::beginTransaction();

        try {
            $total = $cartItems->sum(function ($item) {
                $price = $item->product->sale_price ?? $item->product->price;
                return $price * $item->quantity;
            });

            $order = Order::create([
                'user_id' => $userId,
                'first_name' => $request->input('firstname'),
                'last_name' => $request->input('lastname'),
                'company_name' => $request->input('companyname'),
                'country' => $request->input('country', 'Unknown'),
                'address_line1' => $request->input('address_one'),  // First address input
                'address_line2' => $request->input('address_two'),  // Second address input
                'city' => $request->input('city'),
                'state' => $request->input('state', 'Unknown'),
                'zip_code' => $request->input('zip'),
                'phone' => $request->input('phone'),
                'email' => $request->input('email'),
                'order_notes' => $request->input('order_notes'),
                'payment_method' => 'cash_on_delivery',
                'total_amount' => $total
            ]);

            foreach ($cartItems as $item) {
                $product = $item->product;

                // Calculate remaining stock
                $remainingQuantity = $product->quantity - $item->quantity;

                if ($remainingQuantity < 0) {
                    throw new \Exception("Insufficient stock for product: {$product->name}");
                }

                // Update the product's quantity
                $product->quantity = $remainingQuantity;
                $product->save();

                // Create the order item
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $product->sale_price ?? $product->price,
                ]);
            }

            Cart::where('user_id', $userId)->delete();

            DB::commit();
            return response()->json(['message' => 'Order placed successfully!']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Something went wrong.', 'error' => $e->getMessage()], 500);
        }
    }


    function thankYou(){
        return view('thankyou');
    }
}
