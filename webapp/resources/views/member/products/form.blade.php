@extends('layout')
@section('content')

<style>
    .dashboard-card {
        background: white;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0,0,0,0.05);
        padding: 25px;
        margin-bottom: 30px;
    }

    #featured-image-preview img, #additional-images-preview img {
        max-width: 100%;
        max-height: 200px;
        object-fit: contain;
    }

    .is-invalid {
        border-color: #dc3545;
    }
</style>

<!-- Breadcrumb Section Start -->
<section class="breadcrumb-section text-white d-flex align-items-center">
  <div class="container text-center">
    <h1 class="display-5 mb-3">{{$title}}</h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb justify-content-center mb-0">
        <li class="breadcrumb-item"><a href="{{url('/')}}" class="text-white-50 text-decoration-none">Home</a></li>
        <li class="breadcrumb-item active text-white" aria-current="page">{{$title}}</li>
      </ol>
    </nav>
  </div>
</section>
<!-- Breadcrumb Section End -->

    <div class="container-fluid py-4">
        <div class="row">
            <!-- Sidebar Navigation -->
            <div class="col-lg-3 pe-lg-0">
                <x-member-sidebar />
            </div>

            <!-- Main Content Area -->
            <div class="col-lg-9 ps-lg-0">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white border-bottom-0 py-3">
                        <h4 class="mb-0" id="formTitle">{{ isset($product) ? 'Edit Product' : 'Add New Product' }}</h4>
                        <p class="text-muted mb-0">Fill in the details of your product</p>
                    </div>

                    <div class="card-body">
                        <form id="productForm" method="POST" enctype="multipart/form-data">
                            @csrf
                            @if(isset($product))
                                <input type="hidden" name="id" value="{{ $product->id }}">
                            @endif

                            <!-- Basic Information Section -->
                            <div class="mb-4">

                                <div class="row">

                                    <!-- Category -->
                                    <div class="col-md-6 mb-3">
                                        <label for="category" class="form-label">Category <span class="text-danger">*</span></label>
                                        <select id="category" name="category" class="form-control select2_demo_1" required>
                                            <option value="" disabled selected>Select</option>
                                            @foreach($categories as $category)
                                                <option value="{{ $category->id }}" {{ (old('category', $product->category ?? '') == $category->id) ? 'selected' : '' }}>
                                                    {{ $category->category }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback" id="category-error"></div>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="model" class="form-label">Brand <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="brand"
                                            value="{{ isset($product) ? $product->brand : '' }}" required>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="model" class="form-label">Model <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="model"
                                            value="{{ isset($product) ? $product->model : '' }}" required>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="model" class="form-label">Style</label>
                                        <input type="text" class="form-control" name="style"
                                            value="{{ isset($product) ? $product->style : '' }}">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="subcategory" class="form-label">Size <span class="text-danger">*</span></label>
                                        <select name="size_id" class="form-control" required>
                                            <option value="">Select</option>
                                                @foreach($sizes as $item)
                                                    <option value="{{ $item->id }}" {{ (old('size_id', $product->size_id ?? '') == $item->id) ? 'selected' : '' }}>
                                                        {{ $item->name }}
                                                    </option>
                                                @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="subcategory" class="form-label">Condition <span class="text-danger">*</span></label>
                                        <select name="condition_id" class="form-control" required>
                                            <option value="">Select</option>
                                                @foreach($conditions as $item)
                                                    <option value="{{ $item->id }}" {{ (old('condition_id', $product->condition_id ?? '') == $item->id) ? 'selected' : '' }}>
                                                        {{ $item->name }}
                                                    </option>
                                                @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label class="form-label">Accessories</label>
                                            <div id="accessory_options">
                                                @foreach ($accessories as $accessory)
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" name="accessory_ids[]" value="{{ $accessory->id }}" id="accessory_{{ $accessory->id }}">
                                                        <label class="form-check-label" for="accessory_{{ $accessory->id }}">{{ $accessory->name }}</label>
                                                    </div>
                                                @endforeach
                                            </div>
                                            <div class="error-message" id="accessory_ids_error"></div>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label class="form-label">Photos</label>
                                            <div class="row">
                                                @foreach (['front', 'back', 'bottom', 'right_side', 'left_side', 'interior', 'serial_number_or_proof_of_authenticity', 'included_accessories'] as $type)
                                                    <div class="col-md-4 mb-3">
                                                        <label for="photo_{{ $type }}" class="form-label">{{ ucfirst(str_replace('_', ' ', $type)) }}</label>
                                                        <input type="file" class="form-control" id="photo_{{ $type }}" name="photos[{{ $type }}]" accept="image/*">
                                                        <div class="photo-preview mt-2" id="preview_{{ $type }}"></div>
                                                        <div class="error-message" id="photo_{{ $type }}_error"></div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="additional_details" class="form-label">Additional Details</label>
                                            <textarea class="form-control" id="additional_details" name="additional_details" rows="4"></textarea>
                                            <div class="error-message" id="additional_details_error"></div>
                                        </div>
                                    </div>

                                </div>
                            </div>


                            <!-- Form Actions -->
                            <div class="d-flex justify-content-between">
                                <button type="button" class="btn btn-outline-secondary" id="resetBtn">Reset Form</button>
                                <button type="submit" class="btn btn-primary" id="submitBtn">
                                    <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                                    {{ isset($product) ? 'Update Product' : 'Submit Product' }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Image Preview Template (Hidden) -->
<div class="d-none" id="imagePreviewTemplate">
    <div class="position-relative d-inline-block me-2 mb-2">
        <img src="#" class="img-thumbnail" style="width: 120px; height: 120px; object-fit: cover;">
        <button type="button" class="btn-close position-absolute top-0 end-0 bg-white p-1" aria-label="Remove"></button>
    </div>
</div>

@include('scripts.script_text_editor')

<script>
$("#productForm").submit(function(e){
        e.preventDefault();

        let FormRequest = new FormData(this);

        $("#overlay").fadeIn(300);
        $.ajax({
            type: 'POST',
            url: "{{ route('member.product.save') }}",
            data: FormRequest,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function (data) {
                $("#overlay").fadeOut(300);
                if (data.success) {
                    createAlert('', 'Success!', 'Product has been saved.', 'success', true, true, 'alert_messages');
                    window.location.href = "{{route('product.success')}}";
                } else {
                    createAlert('Oops!', 'Something went wrong', 'Failed to save product.', 'danger', true, false, 'alert_messages');
                }
            }
        });
    });
</script>

@endsection
