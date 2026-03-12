<x-admin-header />

<style>
    .border-dashed {
        border-style: dashed !important;
    }
    .form-control:focus, .form-select:focus {
        border-color: #86b7fe;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
    }
    .card-header {
        border-radius: 8px 8px 0 0 !important;
    }
    .badge {
        font-size: 0.85em;
        padding: 0.5em 0.8em;
    }
    #dropBox {
        transition: all 0.3s ease;
        cursor: pointer;
    }
    #dropBox:hover {
        border-color: #0d6efd !important;
        background-color: rgba(13, 110, 253, 0.05);
    }
    .imagePreview {
        transition: all 0.3s ease;
    }
    .imagePreview:hover {
        transform: scale(1.02);
    }
</style>

<h1 class="h3 mb-3">Add Product</h1>
<div class="row">
    <div class="col-12">
        <div class="">
            <div class="">
                <div class="product-add-wrap">
                    <form action="" id="product-add" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="id" value="{{ $product->id ?? '' }}">

                        <div class="card shadow-sm mb-4">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0"><i class="fa fa-cube me-2"></i>Basic Information</h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="form-label fw-semibold">Product Name <span class="text-danger">*</span></label>
                                            <input class="form-control border-secondary" name="name" type="text" placeholder="Enter Product Name" value="{{ old('name', $product->name ?? '') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="form-label fw-semibold">Quantity</label>
                                            <input class="form-control border-secondary" name="quantity" type="text" placeholder="Enter Quantity" value="{{ old('quantity', $product->quantity ?? '') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="form-label fw-semibold">Category <span class="text-danger">*</span></label>
                                            <select id="category" name="category" class="form-control select2_demo_1 border-secondary" required>
                                                <option value="" disabled selected>Select Category</option>
                                                @foreach($categories as $category)
                                                    <option value="{{ $category->id }}" {{ (old('category', $product->category ?? '') == $category->id) ? 'selected' : '' }}>
                                                        {{ $category->category }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card shadow-sm mb-4">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0"><i class="fa fa-th-large me-2"></i>Product Specifications</h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="form-label fw-semibold">Brand</label>
                                            <select id="brand" name="brand_id" class="form-control select2_demo_1 border-secondary">
                                                <option value="" disabled selected>Select Brand</option>
                                                @if(!empty($brands))
                                                    @foreach($brands as $brand)
                                                        <option value="{{ $brand->id }}" {{ (old('brand_id', $product->brand_id ?? '') == $brand->id) ? 'selected' : '' }}>
                                                            {{ $brand->name }}
                                                        </option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="form-label fw-semibold">Product Model</label>
                                            <select id="product_model" name="product_model_id" class="form-control select2_demo_1 border-secondary">
                                                <option value="" disabled selected>Select Product Model</option>
                                                @if(!empty($product_models))
                                                    @foreach($product_models as $product_model)
                                                        <option value="{{ $product_model->id }}" {{ (old('product_model_id', $product->product_model_id ?? '') == $product_model->id) ? 'selected' : '' }}>
                                                            {{ $product_model->name }}
                                                        </option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="form-label fw-semibold">Style</label>
                                            <select id="style" name="style_id" class="form-control select2_demo_1 border-secondary">
                                                <option value="" disabled selected>Select Style</option>
                                                @if(!empty($styles))
                                                    @foreach($styles as $style)
                                                        <option value="{{ $style->id }}" {{ (old('style_id', $product->style_id ?? '') == $style->id) ? 'selected' : '' }}>
                                                            {{ $style->name }}
                                                        </option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="form-label fw-semibold">Size</label>
                                            <select name="size_id" class="form-control border-secondary">
                                                <option value="" disabled selected>Select Size</option>
                                                @if(!empty($sizes))
                                                    @foreach($sizes as $size)
                                                        <option value="{{ $size->id }}" {{ (old('size_id', $product->size_id ?? '') == $size->id) ? 'selected' : '' }}>
                                                            {{ $size->name }}
                                                        </option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="form-label fw-semibold">GST</label>
                                            <div class="input-group">
                                                <input class="form-control border-secondary" name="tax" type="text" placeholder="Tax" value="{{ old('tax', $product->tax ?? '') }}">
                                                <span class="input-group-text">%</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card shadow-sm mb-4">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0"><i class="fa fa-tags me-2"></i>Pricing & Condition</h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="form-label fw-semibold">Base Price <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fa fa-usd"></i></span>
                                                <input type="number" name="price" class="form-control border-secondary" required value="{{ old('price', $product->price ?? '') }}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="form-label fw-semibold">Condition</label>
                                            <select name="conditions" class="form-control border-secondary">
                                                <option value="new_unused" {{ (old('conditions', $product->conditions ?? '') == 'new_unused') ? 'selected' : '' }}>New / Unused</option>
                                                <option value="excellent" {{ (old('conditions', $product->conditions ?? '') == 'excellent') ? 'selected' : '' }}>Excellent</option>
                                                <option value="very_good" {{ (old('conditions', $product->conditions ?? '') == 'very_good') ? 'selected' : '' }}>Very Good</option>
                                                <option value="good" {{ (old('conditions', $product->conditions ?? '') == 'good') ? 'selected' : '' }}>Good</option>
                                                <option value="fair" {{ (old('conditions', $product->conditions ?? '') == 'fair') ? 'selected' : '' }}>Fair</option>
                                                <option value="bad" {{ (old('conditions', $product->conditions ?? '') == 'bad') ? 'selected' : '' }}>Bad</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="form-label fw-semibold">Age</label>
                                            <select name="age_group" class="form-control border-secondary">
                                                <option value="0_1" {{ (old('age_group', $product->age_group ?? '') == '0_1') ? 'selected' : '' }}>0–1 year</option>
                                                <option value="1_3" {{ (old('age_group', $product->age_group ?? '') == '1_3') ? 'selected' : '' }}>1–3 years</option>
                                                <option value="3_5" {{ (old('age_group', $product->age_group ?? '') == '3_5') ? 'selected' : '' }}>3–5 years</option>
                                                <option value="5_10" {{ (old('age_group', $product->age_group ?? '') == '5_10') ? 'selected' : '' }}>5–10 years</option>
                                                <option value="10_plus" {{ (old('age_group', $product->age_group ?? '') == '10_plus') ? 'selected' : '' }}>10+ years</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card shadow-sm mb-4">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0"><i class="fa fa-file-alt me-2"></i>Documentation</h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-12">
                                        <div class="d-flex flex-wrap gap-4">
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" name="has_original_bill" value="1" id="originalBill" {{ old('has_original_bill', $product->has_original_bill ?? '') ? 'checked' : '' }}>
                                                <label class="form-check-label fw-semibold" for="originalBill">Original Bill</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" name="has_auth_card" value="1" id="authCard" {{ old('has_auth_card', $product->has_auth_card ?? '') ? 'checked' : '' }}>
                                                <label class="form-check-label fw-semibold" for="authCard">Auth Card</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" name="has_dust_bag" value="1" id="dustBag" {{ old('has_dust_bag', $product->has_dust_bag ?? '') ? 'checked' : '' }}>
                                                <label class="form-check-label fw-semibold" for="dustBag">Dust Bag</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" name="has_box" value="1" id="box" {{ old('has_box', $product->has_box ?? '') ? 'checked' : '' }}>
                                                <label class="form-check-label fw-semibold" for="box">Box</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" name="serial_missing" value="1" id="serialMissing" {{ old('serial_missing', $product->serial_missing ?? '') ? 'checked' : '' }}>
                                                <label class="form-check-label fw-semibold" for="serialMissing">Serial Missing</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card shadow-sm mb-4">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0"><i class="fa fa-wrench me-2"></i>Accessories & Condition Details</h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Accessories</label>
                                            <div class="d-flex flex-wrap gap-4">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="strap_missing" value="1" id="strapMissing" {{ old('strap_missing', $product->strap_missing ?? '') ? 'checked' : '' }}>
                                                    <label class="form-check-label fw-semibold" for="strapMissing">Strap Missing</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="hardware_broken" value="1" id="hardwareBroken" {{ old('hardware_broken', $product->hardware_broken ?? '') ? 'checked' : '' }}>
                                                    <label class="form-check-label fw-semibold" for="hardwareBroken">Hardware Broken</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="interior_stain" value="1" id="interiorStain" {{ old('interior_stain', $product->interior_stain ?? '') ? 'checked' : '' }}>
                                                    <label class="form-check-label fw-semibold" for="interiorStain">Interior Stain</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label fw-semibold">Odor Damage</label>
                                            <select name="odor_damage" class="form-control border-secondary">
                                                <option value="none" {{ (old('odor_damage', $product->odor_damage ?? '') == 'none') ? 'selected' : '' }}>None</option>
                                                <option value="minor" {{ (old('odor_damage', $product->odor_damage ?? '') == 'minor') ? 'selected' : '' }}>Minor</option>
                                                <option value="severe" {{ (old('odor_damage', $product->odor_damage ?? '') == 'severe') ? 'selected' : '' }}>Severe</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card shadow-sm mb-4 border-info">
                            <div class="card-header bg-info text-white">
                                <h5 class="mb-0"><i class="fa fa-calculator me-2"></i>Price Estimation</h5>
                            </div>
                            <div class="card-body">
                                <div class="alert alert-info bg-light border-info" id="pricePreview">
                                    <div class="d-flex align-items-center">
                                        <i class="fa fa-usd fa-2x me-3 text-info"></i>
                                        @php
                                            if(!empty($product->min_price) && !empty($product->max_price)){
                                                $estimate_price = '$ '.$product->min_price.' - $ '.$product->max_price;
                                            }else{
                                                $estimate_price = '-';
                                            }
                                        @endphp
                                        <div>
                                            <h5 class="mb-1 fw-bold">Estimated Price</h5>
                                            <p class="mb-0 fs-4" id="priceText">{{$estimate_price}}</p>
                                            <small class="text-muted">Price will be calculated based on your selections</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if(!empty($user_product))
                        <div class="card shadow-sm mb-4">
                            <div class="card-header bg-warning text-dark">
                                <h5 class="mb-0"><i class="fa fa-info-circle me-2"></i>User Product Details</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Brand</th>
                                                <th>Size</th>
                                                <th>Condition</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td><span class="badge bg-primary">{{$user_product->brand_name}}</span></td>
                                                <td><span class="badge bg-secondary">{{$user_product->size_name}}</span></td>
                                                <td><span class="badge bg-info">{{$user_product->condition_name}}</span></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                @if(count($accessaries) > 0)
                                    <div class="mt-4">
                                        <h6 class="fw-semibold"><i class="fa fa-toolbox me-2"></i>Accessories</h6>
                                        <div class="d-flex flex-wrap gap-2">
                                            @forelse ($accessaries as $item)
                                                <span class="badge bg-success">{{$item->name}}</span>
                                            @empty
                                                <span class="text-muted">No accessories</span>
                                            @endforelse
                                        </div>
                                    </div>
                                @endif

                                <div class="row mt-4">
                                    @if(!empty($user_product->model_name))
                                        <div class="col-md-3 mb-3">
                                            <div class="card border-primary h-100">
                                                <div class="card-img-top d-flex align-items-center justify-content-center bg-light" style="height: 150px; overflow: hidden;">
                                                    <img src="{{asset('webapp/storage/app/public/' . $user_product->model_image)}}" class="img-fluid" style="max-height: 100%; object-fit: contain;">
                                                </div>
                                                <div class="card-body text-center">
                                                    <h6 class="card-title fw-semibold">Model</h6>
                                                    <p class="mb-0">{{$user_product->model_name}}</p>
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    @if(!empty($user_product->style_name))
                                        <div class="col-md-3 mb-3">
                                            <div class="card border-success h-100">
                                                <div class="card-img-top d-flex align-items-center justify-content-center bg-light" style="height: 150px; overflow: hidden;">
                                                    <img src="{{asset('webapp/storage/app/public/' . $user_product->style_image)}}" class="img-fluid" style="max-height: 100%; object-fit: contain;">
                                                </div>
                                                <div class="card-body text-center">
                                                    <h6 class="card-title fw-semibold">Style</h6>
                                                    <p class="mb-0">{{$user_product->style_name}}</p>
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    @foreach ($photos as $item)
                                        <div class="col-md-3 mb-3">
                                            <div class="card border-info h-100">
                                                <div class="card-img-top d-flex align-items-center justify-content-center bg-light" style="height: 150px; overflow: hidden;">
                                                    <img src="{{asset('webapp/storage/app/public/' . $item->photo_path)}}" class="img-fluid" style="max-height: 100%; object-fit: contain;">
                                                </div>
                                                <div class="card-body text-center">
                                                    <h6 class="card-title fw-semibold">{{ ucfirst(str_replace('_', ' ', $item->photo_type)) }}</h6>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        @endif

                        <div class="card shadow-sm mb-4">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0"><i class="fa fa-align-left me-2"></i>Descriptions</h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="form-label fw-semibold">Short Description <span class="text-danger">*</span></label>
                                            <textarea id="short_description" class="form-control border-secondary" rows="3">{!! old('short_description', $product->short_description ?? '') !!}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="form-label fw-semibold">Full Description</label>
                                            <textarea id="description" class="form-control border-secondary" rows="5">{!! old('description', $product->description ?? '') !!}</textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card shadow-sm mb-4">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0"><i class="fa fa-file-image-o me-2"></i>Images</h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-4">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="form-label fw-semibold">Featured Image <span class="text-danger">*</span></label>
                                            <div class="imgUp">
                                                <div class="imagePreview pr" style="background-image: url('{{ isset($product->featured_image) ? asset('storage/'.$product->featured_image) : asset('images/no-image.png') }}');"></div>
                                                <label class="btn btn-primary">
                                                    Upload <input type="file" id="featured_image" name="featured_image" class="uploadFile img" style="width:0;height:0;overflow:hidden;">
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="form-group">
                                            <label class="form-label fw-semibold">Additional Images</label>
                                            <div id="dropBox">
                                                <p>Drag & Drop Images Here...</p>
                                                <input type="file" id="product_images" class="imgUpload" name="additional_images[]" multiple accept="image/*" onchange="filesManager(this.files)">
                                                <label class="button" for="product_images">...or Upload From Your Computer</label>
                                                <div id="gallery">
                                                    @if(!empty($product->images))
                                                        @foreach($product->images as $img)
                                                            <img src="{{ asset('storage/'.$img->product_image) }}" width="100" class="m-1" />
                                                        @endforeach
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card shadow-sm mb-4">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0"><i class="fa fa-search me-2"></i>SEO Settings</h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="form-label fw-semibold">Meta Title</label>
                                            <input class="form-control border-secondary" name="meta_title" type="text" placeholder="Meta Title" value="{{ old('meta_title', $product->meta_title ?? '') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="form-label fw-semibold">Meta Description</label>
                                            <textarea class="form-control border-secondary" name="meta_description" rows="2" placeholder="Meta Description">{{ old('meta_description', $product->meta_description ?? '') }}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="form-label fw-semibold">Meta Keywords</label>
                                            <input class="form-control border-secondary" name="meta_keywords" type="text" placeholder="comma, separated, keywords" value="{{ old('meta_keywords', $product->meta_keywords ?? '') }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card shadow-sm">
                            <div class="card-body text-center">
                                <button type="submit" class="btn btn-primary btn-lg px-5">
                                    <i class="fa {{ isset($product->id) ? 'fa-save' : 'fa-plus' }} me-2"></i>
                                    {{ isset($product->id) ? 'Update Product' : 'Add Product' }}
                                </button>
                                <a href="{{ url()->previous() }}" class="btn btn-outline-secondary btn-lg px-5 ms-2">
                                    <i class="fa fa-times me-2"></i> Cancel
                                </a>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>



@include('scripts.script_text_editor')
@include('scripts.script_image_upload')
@include('scripts.script_multiple_image_upload')
<script type="text/javascript">
$(document).ready(function() {
    // When category changes, fetch brands filtered by category_id
    $('#category').on('change', function() {
        var categoryId = $(this).val();
        if (categoryId) {
            $.ajax({
                url: "{{url('get-brands-by-category')}}", // Your route for fetching brands by category
                type: 'GET',
                data: { category_id: categoryId },
                success: function(brands) {
                    $('#brand').empty().append('<option disabled selected>Select Brand</option>');
                    $('#product_model').empty().append('<option disabled selected>Select Product Model</option>');
                    $('#style').empty().append('<option disabled selected>Select Style</option>');
                    $.each(brands, function(key, brand) {
                        $('#brand').append('<option value="' + brand.id + '">' + brand.name + '</option>');
                    });
                    $('#brand').trigger('change.select2'); // Refresh Select2
                    $('#product_model').trigger('change.select2');
                    $('#style').trigger('change.select2');
                }
            });
        } else {
            // Clear lower-level selects if no category selected
            $('#brand, #product_model, #style').empty().append(function() {
                return '<option disabled selected>Select</option>';
            }).trigger('change.select2');
        }
    });

    // When brand changes, fetch product models filtered by brand_id
    $('#brand').on('change', function() {
        var brandId = $(this).val();
        if (brandId) {
            $.ajax({
                url: "{{url('get-product-models-by-brand')}}", // Your route for fetching product models by brand
                type: 'GET',
                data: { brand_id: brandId },
                success: function(productModels) {
                    $('#product_model').empty().append('<option disabled selected>Select Product Model</option>');
                    $('#style').empty().append('<option disabled selected>Select Style</option>');
                    $.each(productModels, function(key, productModel) {
                        $('#product_model').append('<option value="' + productModel.id + '">' + productModel.name + '</option>');
                    });
                    $('#product_model').trigger('change.select2');
                    $('#style').trigger('change.select2');
                }
            });
        } else {
            // Clear product model and style selects if no brand selected
            $('#product_model, #style').empty().append(function() {
                return '<option disabled selected>Select</option>';
            }).trigger('change.select2');
        }
    });

    // When product model changes, fetch styles filtered by model_id
    $('#product_model').on('change', function() {
        var productModelId = $(this).val();
        if (productModelId) {
            $.ajax({
                url: "{{url('get-styles-by-product-model')}}", // Your route for fetching styles by product model
                type: 'GET',
                data: { product_model_id: productModelId },
                success: function(styles) {
                    $('#style').empty().append('<option disabled selected>Select Style</option>');
                    $.each(styles, function(key, style) {
                        $('#style').append('<option value="' + style.id + '">' + style.name + '</option>');
                    });
                    $('#style').trigger('change.select2');
                }
            });
        } else {
            // Clear style select if no product model selected
            $('#style').empty().append('<option disabled selected>Select Style</option>').trigger('change.select2');
        }
    });
});

    /*$('#product_category').on("select2:select", function(e) {

            e.preventDefault();
            var category = $("#product_category").val();

            $("#overlay").fadeIn(300);
            $.ajax({
               type:'POST',
               url:"{{ route('getsubcategory.post') }}",
               data:{_token: "{{ csrf_token() }}",category:category},
               dataType:'json',
               success:function(data){

                $("#overlay").fadeOut(300);
                if(data.sucategories != ''){
                    $('#product_subcategory').html(data.sucategories);
                    $('#product_subcategory').trigger('change');
                }

               }
            });

        });*/

    $("#product-add").submit(function(e){
        e.preventDefault();

        var short_description = tinyMCE.get('short_description').getContent();
        var description = tinyMCE.get('description').getContent();

        let FormRequest = new FormData();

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
            url: "{{ route('product.save') }}",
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
                        $("#product-add").trigger('reset');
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

    $(document).on('change keyup', '#product-add input, #product-add select', function () {

        let formData = $('#product-add').serialize();

        $.ajax({
            url: "{{ route('admin.products.preview-price') }}",
            method: "POST",
            data: formData,
            headers: {
                'X-CSRF-TOKEN': "{{ csrf_token() }}"
            },
            success: function (res) {

                if (res.status === 'rejected') {
                    $('#priceText').html(
                        '<span class="text-danger">❌ Product will be REJECTED</span>'
                    );
                } else {
                    $('#priceText').html(
                        '$ ' + res.min_price + ' – $ ' + res.price

                    );
                }
            },
            //₹
            error: function () {
                $('#priceText').html(
                    '<span class="text-warning">Fill required fields</span>'
                );
            }
        });
    });

  </script>

<x-admin-footer />
