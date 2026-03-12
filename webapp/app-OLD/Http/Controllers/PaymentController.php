<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Razorpay\Api\Api;
use App\Models\payment_gateway;
use App\Models\order;
use App\Models\cart;
use App\Models\user_address;
use App\Models\country;
use App\Models\state;
use App\Models\coupon;
use App\Models\order_detail;
use App\Models\shipping_charge;
use DB;
use Session;
use Redirect;
use Srmklive\PayPal\Services\PayPal as PayPalClient;

class PaymentController extends Controller
{
    function razorPay(Request $request){
        $input = $request->all();
        $gateway = payment_gateway::where('id', 1)->first();
        $api = new Api($gateway->private_key, $gateway->secret_key);
        $payment = $api->payment->fetch($request->razorpay_payment_id);
        if(count($input)  && !empty($input['razorpay_payment_id'])) {
            try {
                $payment->capture(array('amount'=>$payment['amount']));
            } catch (\Exception $e) {
                return  $e->getMessage();
                \Session::put('error',$e->getMessage());
                return redirect()->to(url('order_failed'));
            }
        }

        $coupon = coupon::where('applied_by', session('user_id'))->whereNull('used')->orWhere('used', '<', 1)->first();
        
        if(!empty($coupon)){
            $coupon_name = $coupon->name;
            if($coupon->amount_type == 1){
                $coupon_amount = $coupon->amount;
            }else{
                $coupon_amount  = $coupon->amount.'%';
            }
            coupon::where('applied_by', session('user_id'))->whereNull('used')->orWhere('used', '<', 1)->update(['used' => 1]);
        }else{
            $coupon_name = NULL;
            $coupon_amount = NULL;
        }

        $order_data = array(
            'payment' => $request->amount,
            'payment_id' => $request->razorpay_payment_id,
            'coupon_name' => $coupon_name,
            'coupon_amount' => $coupon_amount,
            'status' => 3
        );
        order::where('order_id', session('order_id'))->update($order_data);
        session()->forget('shipping');
        
        cart::where('user_id', session('user_id'))->delete();
        
        return redirect()->to(url('order_success'));
    }

    function paymentProcess(Request $request){

        
        $address = user_address::select('user_addresses.*', 'countries.country_name', 'states.state_name')
        ->join('countries', 'user_addresses.country', '=', 'countries.id')
        ->join('states', 'user_addresses.state', '=', 'states.id')
        ->where('user_addresses.user_id', session('user_id'))
        ->where('user_addresses.default_address', 1)
        ->first();

        if(!empty($address->id)){
            $address = user_address::select('user_addresses.*', 'countries.country_name', 'states.state_name')
            ->join('countries', 'user_addresses.country', '=', 'countries.id')
            ->join('states', 'user_addresses.state', '=', 'states.id')
            ->where('user_addresses.user_id', session('user_id'))
            ->first();
        }

        $carts = cart::select('carts.*', 'products.product_price')
        ->join('products', 'carts.product_id', 'products.id')
        ->where('user_id', session('user_id'))->get();
        foreach($carts as $cart){
            if(empty(request()->cookie('cart')) && !empty($cart->variation_id)){
                $variation_data = DB::table('product_prices')->select('product_prices.*', 'product_variations.name')
                                                ->join('product_variations', 'product_prices.variation_id', '=', 'product_variations.id')
                                                ->where('product_prices.product_id', $cart->product_id)
                                                ->where('product_prices.variation_id', $cart->variation_id)
                                                ->first();
            }
            $product_price = !empty($variation_data)?!empty($variation_data->sale_price)?$variation_data->sale_price:$variation_data->price: $cart->product_price;
            $variation_id = !empty($cart->variation_id)?$cart->variation_id:0;

            $product_arr[] = $cart->product_id.'|'.$variation_id.'|'.$product_price.'|'.$cart->qty; //Product_ID | variation_id | Price | Qty
        }

        $shipping = shipping_charge::select('shipping_charges.charges', 'shpping_types.shipping_type as shippingtype')
        ->join('shpping_types', 'shipping_charges.shipping_type', '=', 'shpping_types.id')
        ->where('shipping_charges.id', session('shipping'))->first();


        $order_obj = new order;
        $order_obj->user_id = session('user_id');
        $order_obj->name = $address->name;
        $order_obj->email = $address->email;
        $order_obj->phone = $address->phone;
        $order_obj->country = $address->country;
        $order_obj->street_address = $address->street_address;
        $order_obj->city = $address->city;
        $order_obj->state = $address->state;
        $order_obj->postcode = $address->postcode;
        if(!empty($shipping->charges)){
            $order_obj->shipping = $shipping->charges.'|'.$shipping->shippingtype;
        }
        $order_obj->product = serialize( $product_arr);
        $order_obj->payment_gateway = 'RazorPay';
        $order_obj->status = 1;
        $inserted = $order_obj->save();
        
        $order_id = sprintf("%04s", $order_obj->id);
        $order_id = 'ORD-'.$order_id;
        $updated = order::where('id', $order_obj->id)->update(['order_id' => $order_id]);
        
        if($updated){
            $request->session()->put('order_id', $order_id);
            $success = true;
        }else{
            $success = false;
        }
        
        return response()->json(array(
            'success' => $success
        ));
    }

    public function processTransaction(Request $request)
    {
        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $paypalToken = $provider->getAccessToken();

        $response = $provider->createOrder([
            "intent" => "CAPTURE",
            "application_context" => [
                "return_url" => url('order_success'),
                "cancel_url" => url('order_failed'),
            ],
            "purchase_units" => [
                0 => [
                    "amount" => [
                        "currency_code" => "USD",
                        "value" => "1000.00"
                    ]
                ]
            ]
        ]);

        if (isset($response['id']) && $response['id'] != null) {

            // redirect to approve href
            foreach ($response['links'] as $links) {
                if ($links['rel'] == 'approve') {
                    return redirect()->away($links['href']);
                }
            }

            return redirect()
                ->route('createTransaction')
                ->with('error', 'Something went wrong.');

        } else {
            return redirect()
                ->route('createTransaction')
                ->with('error', $response['message'] ?? 'Something went wrong.');
        }
    }


}
