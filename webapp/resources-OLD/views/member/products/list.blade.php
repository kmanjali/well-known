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
                        <div class="row">
                            <!-- Product Item -->
                            @forelse ($products as $item)
                                <div class="col-md-4 mb-4">
                                    <div class="card border-0 shadow-sm h-100">
                                        @php
                                            if(!empty($item->photo_path)){
                                                $image_path = asset('webapp/storage/app/public/' . $item->photo_path);
                                            }else{
                                                $image_path = asset('webapp/storage/app/public/' . $item->featured_image);
                                            }
                                        @endphp
                                        <img src="{{ $image_path }}" class="card-img-top" alt="Product">
                                        <div class="card-body">
                                            <h5 class="card-title">{{$item->name}}</h5>
                                            <p class="text-muted small">Listed: {{date('d M Y', strtotime($item->created_at))}}15 Jun 2023</p>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="fw-bold">${{$item->price}}</span>
                                                <span class="badge bg-{{$item->status=='Active'?'success':'danger'}}">{{$item->status}}</span>
                                            </div>
                                        </div>
                                        <div class="card-footer bg-white border-top-0">
                                            <div class="d-flex justify-content-between">
                                                {{--<a href="{{route('member.product.edit', base64_encode($item->id))}}" class="btn btn-sm btn-outline-secondary">Edit</a>--}}
                                                <a href="#" class="btn btn-sm btn-outline-danger">Delete</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-12">
                                    <div class="alert alert-warning text-center">No products found.</div>
                                </div>
                            @endforelse

                            <!-- Repeat product items as needed -->
                        </div>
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

        var short_description = tinyMCE.get('short_description').getContent();
        var description = tinyMCE.get('description').getContent();

        let FormRequest = new FormData(this);

        FormRequest.append("short_description", short_description);
        FormRequest.append("description", description);
        console.log('Description:', description);

        // Append hidden ID (for update)
        let productId = $("input[name='id']").val();
        if (productId) {
            FormRequest.append("id", productId);
        }

        // Featured image
        if ($('#featured_image')[0]?.files.length) {
            FormRequest.append('featured_image', $('#featured_image')[0].files[0]);
        }

        // Additional images
        var images = $('#product_images')[0]?.files;
        if (images) {
            for (var i = 0; i < images.length; i++) {
                FormRequest.append('additional_images[]', images[i]);
            }
        }

        // Add other fields dynamically
        $("#product-add").serializeArray().forEach(function (item) {
            FormRequest.append(item.name, item.value);
        });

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
                if (data.required) {
                    createAlert('', 'Submission stopped', 'Please fill all required fields', 'danger', true, false, 'alert_messages');
                } else if (data.success) {
                    @if(empty($product->id))
                        $("#productForm").trigger('reset');
                        $('#category').val('').trigger('change');
                        $('#subcategory').val('').trigger('change');
                    @endif
                    $("#gallery").empty();
                    $(".imagePreview").css('background-image', 'url(../images/no-image.png)');
                    createAlert('', 'Success!', 'Product has been saved.', 'success', true, true, 'alert_messages');
                } else {
                    createAlert('Oops!', 'Something went wrong', 'Failed to save product.', 'danger', true, false, 'alert_messages');
                }
            }
        });
    });
</script>

@endsection
