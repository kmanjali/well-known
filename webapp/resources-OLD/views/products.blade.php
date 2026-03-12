@extends('layout')
@section('content')

<style>
    /* Main Filter Container */
#filterAccordion {
    font-family: 'Segoe UI', Roboto, 'Helvetica Neue', sans-serif;
}

/* Accordion Items */
.accordion-item {
    border-radius: 10px !important;
    overflow: hidden;
    margin-bottom: 1rem !important;
    border: 1px solid #e0e0e0 !important;
    transition: all 0.3s ease;
}

.accordion-item:hover {
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
}

/* Accordion Header Buttons */
.accordion-button {
    font-weight: 600;
    letter-spacing: 0.5px;
    padding: 1rem 1.25rem;
    background: #111111 !important;
    box-shadow: none !important;
}

.accordion-button:not(.collapsed) {
    color: white;
    background: #l111111 !important;
}

.accordion-button::after {
    filter: brightness(0) invert(1);
}

/* Accordion Body */
.accordion-body {
    padding: 1rem 1.25rem;
    background-color: #f9f9f9;
}

/* List Items */
.list-group-item {
    transition: all 0.2s ease;
}

.list-group-item:hover {
    background-color: #f1f1f1;
}

/* Category Links */
.list-group-item a {
    padding: 0.75rem 1.25rem;
    display: flex;
    align-items: center;
    color: #333;
    font-weight: 500;
    transition: all 0.2s ease;
    border-left: 3px solid transparent;
}

.list-group-item a:hover {
    background-color: #f0f7ff;
    color: #785c4a;
    border-left-color: #785c4a;
}

.list-group-item a.text-white.bg-primary {
    background: #785c4a !important;
    border-left-color: #111;
}

/* Checkbox Styles */
.form-check-input {
    width: 1.1em;
    height: 1.1em;
    margin-top: 0.15em;
    border: 2px solid #adb5bd;
}

.form-check-input:checked {
    background-color: #785c4a;
    border-color: #785c4a;
}

.form-check-input:focus {
    box-shadow: 0 0 0 0.25rem rgba(0, 102, 204, 0.25);
}

/* Price Filter Inputs */
.form-control-sm {
    border-radius: 6px;
    border: 1px solid #ced4da;
    padding: 0.375rem 0.75rem;
}

.form-control-sm:focus {
    border-color: #80bdff;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}

/* Buttons */
.btn {
    border-radius: 6px;
    font-weight: 500;
    letter-spacing: 0.5px;
    transition: all 0.3s ease;
    padding: 0.375rem 0.75rem;
}

.btn-primary {
    background: linear-gradient(135deg, #785c4a, #004d99);
    border: none;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #0052a3, #003366);
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

.btn-outline-primary {
    border: 1px solid #785c4a;
    color: #785c4a;
}

.btn-outline-primary:hover {
    background: linear-gradient(135deg, #785c4a, #785c4a);
    color: white;
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

/* Active Filter Indicators */
.brand-check:checked + span,
.condition-check:checked + span {
    font-weight: 600;
    color: #785c4a;
}

/* Responsive Adjustments */
@media (max-width: 768px) {
    .accordion-button {
        padding: 0.75rem 1rem;
        font-size: 0.95rem;
    }

    .accordion-body {
        padding: 0.75rem;
    }

    .list-group-item a {
        padding: 0.5rem 1rem;
    }
}
</style>

<style>
        .coming-soon-section {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 15px;
            padding: 4rem 2rem;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            margin: 2rem 0;
            position: relative;
            overflow: hidden;
        }

        .coming-soon-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #6f42c1, #e83e8c, #fd7e14);
        }

        .coming-soon-icon {
            font-size: 4rem;
            color: #6f42c1;
            margin-bottom: 1.5rem;
            display: inline-block;
            animation: pulse 2s infinite;
        }

        .coming-soon-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: #343a40;
            margin-bottom: 1rem;
        }

        .coming-soon-text {
            font-size: 1.2rem;
            color: #6c757d;
            max-width: 600px;
            margin: 0 auto 2rem;
            line-height: 1.6;
        }

        .countdown-container {
            display: flex;
            justify-content: center;
            gap: 1.5rem;
            margin: 2rem 0;
        }

        .countdown-item {
            background: white;
            border-radius: 10px;
            padding: 1rem;
            min-width: 80px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        .countdown-value {
            font-size: 2rem;
            font-weight: 700;
            color: #6f42c1;
        }

        .countdown-label {
            font-size: 0.9rem;
            color: #6c757d;
            text-transform: uppercase;
            margin-top: 0.5rem;
        }

        .notify-form {
            max-width: 500px;
            margin: 2rem auto 0;
        }

        .btn-notify {
            background: linear-gradient(90deg, #6f42c1, #8a63d2);
            border: none;
            color: white;
            padding: 0.75rem 2rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-notify:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(111, 66, 193, 0.4);
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .coming-soon-section {
                padding: 3rem 1.5rem;
            }

            .coming-soon-title {
                font-size: 2rem;
            }

            .countdown-container {
                gap: 1rem;
            }

            .countdown-item {
                min-width: 70px;
                padding: 0.75rem;
            }

            .countdown-value {
                font-size: 1.75rem;
            }
        }

        @media (max-width: 576px) {
            .coming-soon-section {
                padding: 2.5rem 1rem;
            }

            .coming-soon-title {
                font-size: 1.75rem;
            }

            .countdown-container {
                flex-wrap: wrap;
            }
        }
    </style>

<!-- Breadcrumb Section Start -->
<section class="breadcrumb-section text-white d-flex align-items-center">
  <div class="container text-center">
    <h1 class="display-5 mb-3">Products</h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb justify-content-center mb-0">
        <li class="breadcrumb-item"><a href="{{url('/')}}" class="text-white-50 text-decoration-none">Home</a></li>
        <li class="breadcrumb-item active text-white" aria-current="page">Products</li>
      </ol>
    </nav>
  </div>
</section>
<!-- Breadcrumb Section End -->

 {{--<section class="coming-soon-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="coming-soon-icon">
                        <i class="fas fa-rocket"></i>
                    </div>
                    <h1 class="coming-soon-title">Something Amazing Is Coming Soon</h1>
                    <p class="coming-soon-text">
                        We're working hard to bring you an incredible new product.
                        Stay tuned for updates and be the first to know when we launch!
                    </p>



                </div>
            </div>
        </div>
    </section>--}}

<div class="container py-5">
    <div class="row">
        <!-- Sidebar Filters -->
        <div class="col-md-3">
            <form method="GET" action="{{ route('products') }}">
  <div class="accordion" id="filterAccordion">
    <!-- Categories -->
    <div class="accordion-item mb-3 border-0 shadow-sm">
      <h2 class="accordion-header" id="headingCategories">
        <button class="accordion-button bg-dark text-white fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseCategories" aria-expanded="true" aria-controls="collapseCategories">
          Categories
        </button>
      </h2>
      <div id="collapseCategories" class="accordion-collapse collapse show" aria-labelledby="headingCategories" data-bs-parent="#filterAccordion">
        <div class="accordion-body p-0">
          <ul class="list-group list-group-flush">
            <li class="list-group-item p-0">
              <a href="{{ route('products') }}"
                class="d-block px-3 py-2 text-decoration-none {{ !empty(request()->category) ? 'text-dark' : 'text-white bg-primary' }}">
                All Products
              </a>
            </li>
            @foreach($categories as $category)
            <li class="list-group-item p-0">
              <a href="{{route('category.product', $category->category_slug)}}"
                class="d-block px-3 py-2 text-decoration-none {{ request('category') == $category->category_slug ? 'text-white bg-primary' : 'text-dark' }}">
                {{ $category->category }}
              </a>
            </li>
            @endforeach
          </ul>
          @if(request()->has('category'))
            <input type="hidden" name="category" value="{{ request('category') }}">
          @endif
        </div>
      </div>
    </div>

    <!-- Brands -->
    <div class="accordion-item mb-3 border-0 shadow-sm">
      <h2 class="accordion-header" id="headingBrands">
        <button class="accordion-button bg-dark text-white fw-semibold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseBrands" aria-expanded="false" aria-controls="collapseBrands">
          Brands
        </button>
      </h2>
      <div id="collapseBrands" class="accordion-collapse collapse" aria-labelledby="headingBrands" data-bs-parent="#filterAccordion">
        <div class="accordion-body">
          <ul class="list-group list-group-flush">
            @foreach($brands as $brand)
            <li class="list-group-item p-0 border-0">
              <label class="d-flex align-items-center mb-1">
                <input
                  type="checkbox"
                  name="brands[]"
                  value="{{ $brand->id }}"
                  {{ collect(request('brands'))->contains($brand->id) ? 'checked' : '' }}
                  class="form-check-input me-2 brand-check"
                >
                <span>{{ $brand->name }}</span>
              </label>
            </li>
            @endforeach
          </ul>
          <button type="submit" class="btn btn-outline-primary btn-sm mt-2 w-100">Apply Filter</button>
        </div>
      </div>
    </div>

    <!-- Conditions -->
    <div class="accordion-item mb-3 border-0 shadow-sm">
      <h2 class="accordion-header" id="headingConditions">
        <button class="accordion-button bg-dark text-white fw-semibold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseConditions" aria-expanded="false" aria-controls="collapseConditions">
          Conditions
        </button>
      </h2>
      <div id="collapseConditions" class="accordion-collapse collapse" aria-labelledby="headingConditions" data-bs-parent="#filterAccordion">
        <div class="accordion-body">
          <ul class="list-group list-group-flush">
            @foreach($conditions as $condition)
            <li class="list-group-item p-0 border-0">
              <label class="d-flex align-items-center mb-1">
                <input
                  type="checkbox"
                  name="conditions[]"
                  value="{{ $condition->id }}"
                  {{ collect(request('conditions'))->contains($condition->id) ? 'checked' : '' }}
                  class="form-check-input me-2 condition-check"
                >
                <span>{{ $condition->name }}</span>
              </label>
            </li>
            @endforeach
          </ul>
          <button type="submit" class="btn btn-outline-primary btn-sm mt-2 w-100">Apply Filter</button>
        </div>
      </div>
    </div>

    <!-- Price Filter -->
    <div class="accordion-item border-0 shadow-sm">
      <h2 class="accordion-header" id="headingPrice">
        <button class="accordion-button bg-dark text-white fw-semibold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePrice" aria-expanded="false" aria-controls="collapsePrice">
          Filter by Price
        </button>
      </h2>
      <div id="collapsePrice" class="accordion-collapse collapse" aria-labelledby="headingPrice" data-bs-parent="#filterAccordion">
        <div class="accordion-body">
          <div class="mb-2">
            <input type="number" name="min_price" class="form-control form-control-sm mb-2" placeholder="Min Price" value="{{ request('min_price') }}">
            <input type="number" name="max_price" class="form-control form-control-sm mb-2" placeholder="Max Price" value="{{ request('max_price') }}">
          </div>
          <button type="submit" class="btn btn-outline-primary btn-sm mt-2 w-100">Apply Filter</button>
        </div>
      </div>
    </div>
  </div>
</form>

        </div>

        <!-- Product Grid -->
        <div class="col-md-9">
            <div class="row">
                @forelse ($products as $item)
                <div class="col-md-4 py-3 product-item link-effect bestsellers">
                    <div class="image-holder position-relative m-3">
                    <a href="{{route('product.detail', $item->slug)}}">
                        @php
                            if(!empty($item->photo_path)){
                                $image_path = asset('webapp/storage/app/public/' . $item->photo_path);
                            }else{
                                $image_path = asset('webapp/storage/app/public/' . $item->featured_image);
                            }
                        @endphp
                        <img src="{{$image_path}}" alt="{{$item->name}}" class="product-image img-fluid">
                    </a>
                    <a href="javascript:void(0);" class="btn-icon btn-wishlist rounded-circle add-to-wishlist" data-id="{{ $item->id }}">
                        <svg width="24" height="24" viewBox="0 0 24 24"><use xlink:href="#heart"></use></svg>
                    </a>
                    <div class="product-content">
                        <h5 class="text-uppercase fs-5 mt-3">
                        <a href="{{route('product.detail', $item->slug)}}" class="text-dark">{{$item->name}}</a>
                        </h5>
                        <a href="javascript:void(0)" class="text-decoration-none text-dark {{$item->quantity > 0?'add-to-cart-btn':''}}" data-id="{{ $item->id }}" data-after="{{$item->quantity > 0?'Add to cart':'Out of stock'}}"><span>${{$item->price}}</span></a>
                    </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div class="alert alert-warning text-center">No products found.</div>
                </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $products->withQueryString()->links() }}
            </div>
        </div>
    </div>
</div>

@endsection
