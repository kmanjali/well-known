<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Invoice: Ecommerce Shop</title>
    <link rel="stylesheet" href="{{asset('assets/css/pdf.css')}}" media="all" />
    <style>
        body{
            width: 100%;
        }
    </style>
  </head>
  <body>
    <header class="clearfix">
      <div id="logo">
        <img src="{{asset('assets/dashboard/images/banner/'.$logo)}}">
      </div>
      <div id="company">
        <h2 class="name">Ecommerce Shop</h2>
        <div>{{$street_address}}, {{$city}}, {{$state}}</div>
        <div>
            @php
            $phone = explode(',', $phone_data);
          @endphp
          @if(!empty($phone_data))
              @for($i=0; $i<count($phone); $i++)
              @if($i > 0),&nbsp; @endif<a href="tel:{{preg_replace('/[^A-Za-z0-9\-]/', '', str_replace('-', '', filter_var(trim($phone[$i]), FILTER_SANITIZE_NUMBER_INT)))}}">{{trim($phone[$i])}}</a>
              @endfor
          @endif
          </div>
        <div>
            @php
            $email = explode(',', $email_data);
          @endphp
          @if(!empty($email_data))
              @for($i=0; $i<count($email); $i++)
              @if($i > 0),&nbsp; @endif<a href="mailto:{{trim($email[$i])}}">{{trim($email[$i])}}</a>
              @endfor
          @endif
        </div>
      </div>
      </div>
    </header>
    <main>
      <div id="details" class="clearfix">
        <div id="client">
          <div class="to">INVOICE TO:</div>
          <h2 class="name">{{$order_name}}</h2>
          <div class="address">{{$order_street_address}}, {{$order_city}}, {{$order_state_name}}, {{$order_country_name}} ({{$order_postcode}})</div>
          <div class="email"><a href="mailto:{{$order_email}}">{{$order_email}}</a></div>
        </div>
        <div id="invoice">
          <h1>INVOICE 3-2-1</h1>
          <div class="date">Date of Invoice: {{date('d M Y', strtotime($order_created_at))}}</div> 
        </div>
      </div>
      <table border="0" cellspacing="0" cellpadding="0">
        <thead>
          <tr>
            <th class="no">#</th>
            <th class="desc">DESCRIPTION</th>
            <th class="unit">UNIT PRICE</th>
            <th class="qty">QUANTITY</th>
            <th class="total">TOTAL</th>
          </tr>
        </thead>
        <tbody>
          @php
            $product_data = unserialize($order_product);
            $count = 1;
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
          <tr>
            <td class="no">{{sprintf("%02s", $count)}}</td>
            <td class="desc">
              <h3>
                {{$product->product_name}}
                @if(!empty($variation_data))
                <br>
                <span><i><strong>{{$variation_data->parent_name}}: </strong> {{$variation_data->name}}</i></span>
                @endif
              </h3>
            </td>
            <td class="unit">${{$price}}</td>
            <td class="qty">{{$qty}}</td>
            <td class="total">{{$price * $qty}}</td>
            @php
                    if(empty($subtotal)){
                      $subtotal = $price * $qty;
                    }else{
                      $subtotal = $subtotal + ($price * $qty);
                    }
                    $count++;
                    if(empty($variation_data)){
                      unset($variation_data);
                    }
                @endphp
              </tr>
              @endif
            @endfor
          @endforeach
        </tbody>
        <tfoot>
          <tr>
            <td colspan="2"></td>
            <td colspan="2">SUBTOTAL</td>
            <td>${{$subtotal}}</td>
          </tr>
          <tr>
            <td colspan="2"></td>
            <td colspan="2">TAX</td>
            <td>Inclusive</td>
          </tr>
            @if(!empty($shipping))
              @php
                  $shipping_data = explode('|', $shipping);
              @endphp
              <tr>
                <td colspan="2"></td>
                <td colspan="2">Shipping</td>
                <td>+${{$shipping_data[0]}}</td>
              </tr>
           @endif
          @if(!empty($coupon_amount))
            <tr>
              <td colspan="2"></td>
              <td colspan="2">Discount</td>
              <td>-${{$coupon_amount}}</td>
            </tr>
          @endif
          <tr>
            <td colspan="2"></td>
            <td colspan="2">GRAND TOTAL</td>
            <td>${{$order_total}}</td>
          </tr>
        </tfoot>
      </table>

        <div id="notices">
          <p>Order ID: {{$order_id}}</p>
          <p>Payment ID: {{$payment_id}}</p>
          <p>Date: {{date('d M Y', strtotime($order_created_at))}}</p>
        </div>
        <div id="thanks">
          Thank you!</div>
      
    </main>
  </body>
</html>