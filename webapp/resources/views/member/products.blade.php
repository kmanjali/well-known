@extends('layout')
@section('content')

<style>
        :root {
            --primary-color: #8a6d3b;
            --primary-light: #f9f5eb;
            --accent-color: #c19a6b;
            --text-dark: #333333;
            --text-light: #666666;
            --border-color: #eaeaea;
            --shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
        }

        .container-custom {
            max-width: 1200px;
            margin: 0 auto;
        }

        .page-header {
            margin-bottom: 2rem;
        }

        .page-header h1 {
            color: var(--primary-color);
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .page-header p {
            color: var(--text-light);
        }

        .search-section {
            background-color: white;
            border-radius: 10px;
            padding: 1.5rem;
            box-shadow: var(--shadow);
            margin-bottom: 2rem;
        }

        .search-box {
            position: relative;
        }

        .search-box input {
            padding-left: 45px;
            height: 50px;
            border-radius: 8px;
            border: 1px solid var(--border-color);
        }

        .search-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-light);
        }

        .filters-panel {
            background-color: white;
            border-radius: 10px;
            padding: 1.5rem;
            box-shadow: var(--shadow);
            margin-bottom: 2rem;
        }

        .filter-group {
            margin-bottom: 1rem;
        }

        .filter-group label {
            font-weight: 600;
            margin-bottom: 0.5rem;
            display: block;
        }

        .filter-select {
            width: 100%;
            padding: 0.5rem;
            border-radius: 6px;
            border: 1px solid var(--border-color);
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-top: 2rem;
        }

        .product-card {
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: transform 0.3s ease;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
        }

        .product-image {
            height: 200px;
            overflow: hidden;
            background-color: var(--primary-light);
            position: relative;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .product-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            background-color: var(--accent-color);
            color: white;
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .product-content {
            padding: 1.5rem;
        }

        .product-name {
            font-weight: 700;
            font-size: 1.1rem;
            color: var(--text-dark);
            margin-bottom: 1rem;
        }

        .product-detail-item {
            display: flex;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }

        .detail-label {
            font-weight: 600;
            color: var(--text-light);
            min-width: 70px;
        }

        .detail-value {
            color: var(--text-dark);
        }

        .product-actions {
            display: flex;
            gap: 0.75rem;
            margin-top: 1.5rem;
        }

        .btn-choose {
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 0.6rem 1rem;
            border-radius: 6px;
            font-weight: 600;
            flex: 1;
            transition: background-color 0.3s;
        }

        .btn-choose:hover {
            background-color: #7a5d2b;
        }

        .btn-detail {
            background-color: white;
            color: var(--primary-color);
            border: 1px solid var(--primary-color);
            padding: 0.6rem 1rem;
            border-radius: 6px;
            font-weight: 600;
            flex: 1;
            transition: background-color 0.3s;
        }

        .btn-detail:hover {
            background-color: var(--primary-light);
        }

        .btn-icon {
            margin-right: 6px;
        }

        .no-results {
            text-align: center;
            padding: 3rem;
            background-color: white;
            border-radius: 10px;
            box-shadow: var(--shadow);
            grid-column: 1 / -1;
        }

        @media (max-width: 768px) {
            .products-grid {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            }

            .product-actions {
                flex-direction: column;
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

<div class="container-custom">
        <!-- Page Header -->
        <div class="page-header">
            <h1>Search Products for Auto-Fill</h1>
            <p>Find a similar product to auto-fill your listing form</p>
        </div>

        <form role="search" method="POST" enctype="multipart/form-data" class="form-group" action="{{ route('product.select') }}">
            @csrf
            <div class="filters-panel">
                <div class="row">
                    <div class="col-md-6">
                        <div class="filter-group">
                            <label for="category">Search by Image</label>
                            <input type="file" class="filter-select" name="search_image" accept="image/*" >
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="filter-group pt-2">
                            <button type="submit" class="btn btn-primary mt-4">Search</button>
                        </div>
                    </div>

                </div>
            </div>
        </form>


        <!-- Products Grid -->
        <div class="products-grid">

            @forelse ($products as $item)
            <div class="product-card">
                @php
                    if(!empty($item->photo_path)){
                        $image_path = asset('webapp/storage/app/public/' . $item->photo_path);
                    }else{
                        $image_path = asset('webapp/storage/app/public/' . $item->featured_image);
                    }
                @endphp
                <div class="product-image">
                    <img src="{{$image_path}}" alt="{{$item->name}}">
                    {{--<div class="product-badge">Like New</div>--}}
                </div>
                <div class="product-content">
                    <h3 class="product-name">{{$item->name}}</h3>
                    <div class="product-detail-item">
                        <span class="detail-label">Category:</span>
                        <span class="detail-value">{{$item->category}}</span>
                    </div>
                    <div class="product-detail-item">
                        <span class="detail-label">Brand:</span>
                        <span class="detail-value">{{$item->brand_name}}</span>
                    </div>
                    <div class="product-detail-item">
                        <span class="detail-label">Model:</span>
                        <span class="detail-value">{{$item->model_name}}</span>
                    </div>
                    {{--<div class="product-detail-item">
                        <span class="detail-label">Price:</span>
                        <span class="detail-value">{{!empty($item->price)?'$'.$item->price:'n/a'}}</span>
                    </div>--}}
                    <div class="product-actions">
                        <a href="{{route('products.create.select', $item->id)}}" class="btn-detail text-center">
                            <i class="fas fa-check btn-icon"></i> Choose This
                        </a>
                        {{--<button class="btn-choose">
                            <i class="fas fa-eye btn-icon"></i> View Detail
                        </button>--}}
                    </div>
                </div>
            </div>
            @empty
                <div class="col-12">
                    @if (request()->hasFile('search_image'))
                        <div class="alert alert-warning text-center">No products found.</div>
                    @endif
                </div>
            @endforelse
        </div>


        <!-- No Results Example (Hidden by default) -->
        <div class="no-results" style="display: none;">
            <i class="fas fa-search fa-3x mb-3" style="color: #ccc;"></i>
            <h3>No products found</h3>
            <p>Try adjusting your search or filters</p>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

@endsection
