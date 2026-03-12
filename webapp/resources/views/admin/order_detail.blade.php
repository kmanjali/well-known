<x-admin-header />

<h1 class="h3 mb-3">Order Detail</h1>
<div class="row">
    <div class="col-xl-12 col-xxl-12 d-flex">
        <div class="w-100">
            <div class="row">
                <div class="col-sm-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col mt-0">
                                    <h5 class="card-title">Payment Info</h5>
                                </div>

                                <div class="col-auto">
                                    <div class="stat text-primary">
                                        <i class="fa fa-shopping-cart" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                            <table class="table table-borderless">
                                <tr>
                                    <th>Status</th>
                                    <td><span class="@if($order->status == 2)text-danger @else @if($order->status == 3)text-success @endif @endif">{{$order->payment_status}}</span></td>
                                </tr>
                                <tr>
                                    <th>Gateway</th>
                                    <td>{{$order->payment_gateway}}</td>
                                </tr>
                                <tr>
                                    <th>Order ID</th>
                                    <td>{{$order->order_id}}</td>
                                </tr>
                                @if($order->status == 3)
                                <tr>
                                    <th>Payment ID</th>
                                    <td>{{$order->payment_id}}</td>
                                </tr>
                                <tr>
                                    <th>Total Amount</th>
                                    <td>${{$order->payment}}</td>
                                </tr>
                                @endif
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col mt-0">
                                    <h5 class="card-title">Shipping Detail</h5>
                                </div>

                                <div class="col-auto">
                                    <div class="stat text-primary">
                                        <i class="align-middle" data-feather="truck"></i>
                                    </div>
                                </div>
                            </div>
                            <table class="table table-borderless">
                                <tr>
                                    <th><i class="fa fa-user" aria-hidden="true"></i></th>
                                    <td>{{$order->name}}</td>
                                </tr>
                                <tr>
                                    <th><i class="fa fa-envelope" aria-hidden="true"></i></th>
                                    <td>{{$order->email}}</td>
                                </tr>
                                <tr>
                                    <th><i class="fa fa-volume-control-phone" aria-hidden="true"></i></th>
                                    <td>{{$order->phone}}</td>
                                </tr>
                                <tr>
                                    <th><i class="fa fa-map-marker" aria-hidden="true"></i></th>
                                    <td>{{$order->street_address}}, {{$order->city}}, {{$order->state_name}}, {{$order->country_name}} ({{$order->postcode}})</td>
                                </tr>
                                @php
                                    $shipping = explode('|', $order->shipping)
                                @endphp
                                <tr>
                                    <th><i class="fa fa-truck" aria-hidden="true"></i></th>
                                    <td>{{$shipping[1]}} Shipping</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-12 col-xxl-12">
        <div class="card flex-fill w-100">
            <div class="card-body py-3">
                <table class="table table-borderless">
                    <tr class="border-bottom">
                        <th>Image</th>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Link</th>
                    </tr>
                   
                   @php
                        $product_data = unserialize($order->product);
                    @endphp

                    @foreach($products as $product)
                        @for($i=0; $i<count($product_data); $i++)
                            @php
                                $product_id = explode('|', $product_data[$i]);
                            @endphp
                            @if($product_id[0] == $product->id)
                                @php
                                    $variation_id = $product_id[1];
                                    $price = $product_id[2];
                                    $qty = $product_id[3];
                                    if(!empty($variation_id)){
                                        $variation_data = DB::table('product_variations as t1')
                                        ->select('t1.name', 't2.name as parent_name')
                                        ->join('product_variations as t2', 't1.parent_id', '=', 't2.id')
                                        ->where('t1.id', $variation_id)
                                        ->first();
                                    }
                                @endphp
                                <tr class="border-bottom">
                                    <td><img src="{{asset('assets/dashboard/images/products/'.$product->featured_image)}}" class="img-table"></td>
                                    <td>{{$product->product_name}}
                                        @if(!empty($variation_data))
                                        <br>
                                        <i><strong>{{$variation_data->parent_name}}: </strong> {{$variation_data->name}}</i>
                                        @endif
                                    </td>
                                    <td>{{$qty}}</td>
                                    <td>${{$price}}</td>
                                    <td><a href="{{url('product/'.$product->product_slug)}}" target="_blank"><i class="fa fa-eye" aria-hidden="true"></i></a></td>
                                </tr>
                                @php
                                    if(empty($subtotal)){
                                        $subtotal = $price * $qty;
                                    }else{
                                        $subtotal = $subtotal + ($price * $qty);
                                    }
                                    $variation_id = null;
                                    if(empty($variation_data)){
                                        unset($variation_data);
                                    }
                                @endphp
                            @endif

                        @endfor
                    @endforeach
                    <tr>
                        <td colspan="2"></td>
                        <th>Subtotal</th>
                        <td colspan="2">${{$subtotal}}</td>
                    </tr>
                    <tr>
                        <td colspan="2"></td>
                        <th>Shipping</th>
                        <td colspan="2">@if(!empty($shipping[0]))+${{$shipping[0]}}@else Free @endif  [{{$shipping[1]}} Shipping] </td>
                    </tr>
                    @if(!empty($order->coupon_amount))
                        <tr>
                            <td colspan="2"></td>
                            <th>Coupon</th>
                            <td colspan="2">-${{$order->coupon_amount}} ({{$order->coupon_name}})</td>
                        </tr>
                    @endif
                    @if($order->status == 3)
                    <tr>
                        <td colspan="2"></td>                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               
                        <th>Total</th>
                        <td colspan="2">${{$order->payment}}</td>
                    </tr>
                    @endif
                </table>
                <table class="table">
                </table>
            </div>
        </div>
    </div>
</div>

<x-admin-footer />