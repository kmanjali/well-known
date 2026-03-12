@extends('layout')
@section('content')

<!-- Breadcrumb Section Start -->
<section class="breadcrumb-section text-white d-flex align-items-center">
  <div class="container text-center">
    <h1 class="display-5 mb-3">{{ $product->name }}</h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb justify-content-center mb-0">
        <li class="breadcrumb-item"><a href="{{url('/')}}" class="text-white-50 text-decoration-none">Home</a></li>
        <li class="breadcrumb-item active text-white" aria-current="page">{{ $product->name }}</li>
      </ol>
    </nav>
  </div>
</section>
<!-- Breadcrumb Section End -->

<div class="container py-5">
    <div class="row">
        <!-- Product Images -->
        <div class="col-md-6">
            <div class="mb-3">
                @php
                    if(!empty($product->photo_path)){
                        $image_path = asset('webapp/storage/app/public/' . $product->photo_path);
                    }else{
                        $image_path = asset('webapp/storage/app/public/' . $product->featured_image);
                    }
                @endphp
                <img src="{{ $image_path }}" class="img-fluid rounded shadow" alt="{{ $product->name }}">
            </div>

            @if($additionalImages->count())
            <div class="d-flex flex-wrap gap-2">
                @foreach ($additionalImages as $image)
                <div style="width: 100px;">
                    <img src="{{ asset('webapp/storage/app/public/' . $image->product_image) }}" class="img-fluid border rounded" alt="Additional Image">
                </div>
                @endforeach
            </div>
            @endif
        </div>

        <!-- Product Details -->
        <div class="col-md-6">
            <h2>{{ $product->name }}</h2>
            <h4 class="text-primary">${{ $product->price }}</h4>

            <p class="text-muted mt-3">{!! $product->short_description !!}</p>

            <div class="mb-3">
                <strong>Availability:</strong>
                @if($product->quantity > 0)
                    <span class="text-success">In Stock ({{ $product->quantity }})</span>
                @else
                    <span class="text-danger">Out of Stock</span>
                @endif
            </div>
            @if(!empty($product->quantity > 0))
                <a href="javascript:void(0)" data-id="{{ $product->id }}" class="btn btn-primary btn-lg {{$product->quantity > 0?'add-to-cart-btn':''}}">{{$product->quantity > 0?'Add to cart':'Out of stock'}}</a>
            @endif
        </div>
    </div>

    <!-- Full Description -->
    @if($product->description)
    <div class="row mt-5">
        <div class="col">
            <h4>Description</h4>
            <div>{!! $product->description !!}</div>
        </div>
    </div>
    @endif
</div>
@endsection
