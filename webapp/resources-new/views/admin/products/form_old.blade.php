<x-admin-header />

<h1 class="h3 mb-3">Add Product</h1>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="product-add-wrap">
                    <form action="" id="product-add" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="id" value="{{ $product->id ?? '' }}">

                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Product Name <span class="text-danger">*</span></label>
                                    <input class="form-control" name="name" type="text" placeholder="Enter Product Name" value="{{ old('name', $product->name ?? '') }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Quantity</label>
                                    <input class="form-control" name="quantity" type="text" placeholder="Enter Quantity" value="{{ old('quantity', $product->quantity ?? '') }}">
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Category <span class="text-danger">*</span></label>
                                    <select id="category" name="category" class="form-control select2_demo_1" required>
                                        <option value="" disabled selected>Select</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" {{ (old('category', $product->category ?? '') == $category->id) ? 'selected' : '' }}>
                                                {{ $category->category }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>


                            <!-- Brand Selection (filtered by selected category) -->
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Brand</label>
                                    <select id="brand" name="brand_id" class="form-control select2_demo_1">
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

                            <!-- Product Model Selection (filtered by selected brand) -->
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Product Model</label>
                                    <select id="product_model" name="product_model_id" class="form-control select2_demo_1">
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

                            <!-- Style Selection (filtered by selected product model) -->
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Style</label>
                                    <select id="style" name="style_id" class="form-control select2_demo_1">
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
                                <div class="mb-3">
                                    <label class="form-label">Size</label>
                                    <select name="size_id" class="form-control">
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
                                <div class="mb-3">
                                    <label class="form-label">GST</label>
                                    <input class="form-control" name="tax" type="text" placeholder="Tax" value="{{ old('tax', $product->tax ?? '') }}">
                                </div>
                            </div>

                            {{--<div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">min. Price <span class="text-danger">*</span></label>
                                    <input class="form-control" name="min_price" type="text" placeholder="Enter min. Price" value="{{ old('min_price', $product->min_price ?? '') }}">
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Price <span class="text-danger">*</span></label>
                                    <input class="form-control" name="price" type="text" placeholder="Enter Price" value="{{ old('price', $product->price ?? '') }}">
                                </div>
                            </div>--}}

                            <div class="mb-3">
                                <label>Base Price</label>
                                <input type="number" name="base_price" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label>Condition</label>
                                <select name="condition" class="form-control">
                                    <option value="new_unused">New / Unused</option>
                                    <option value="excellent">Excellent</option>
                                    <option value="very_good">Very Good</option>
                                    <option value="good">Good</option>
                                    <option value="fair">Fair</option>
                                    <option value="bad">Bad</option>
                                </select>
                            </div>

                            <h5>Documentation</h5>
                            <label><input type="checkbox" name="has_original_bill" value="1"> Original Bill</label>
                            <label><input type="checkbox" name="has_auth_card" value="1"> Auth Card</label>
                            <label><input type="checkbox" name="has_dust_bag" value="1"> Dust Bag</label>
                            <label><input type="checkbox" name="has_box" value="1"> Box</label>
                            <label>
                                <input type="checkbox" name="serial_missing" value="1">
                                Serial Missing
                            </label>

                            <h5>Accessories</h5>
                            <label><input type="checkbox" name="strap_missing" value="1"> Strap Missing</label>
                            <label><input type="checkbox" name="hardware_broken" value="1"> Hardware Broken</label>
                            <label><input type="checkbox" name="interior_stain" value="1"> Interior Stain</label>

                            <div class="mb-3">
                                <label>Odor Damage</label>
                                <select name="odor_damage" class="form-control">
                                    <option value="none">None</option>
                                    <option value="minor">Minor</option>
                                    <option value="severe">Severe</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label>Age</label>
                                <select name="age_group" class="form-control">
                                    <option value="0_1">0–1 year</option>
                                    <option value="1_3">1–3 years</option>
                                    <option value="3_5">3–5 years</option>
                                    <option value="5_10">5–10 years</option>
                                    <option value="10_plus">10+ years</option>
                                </select>
                            </div>

                            <div class="alert alert-info mt-3" id="pricePreview">
                                <strong>Estimated Price:</strong>
                                <br>
                                <span id="priceText">—</span>
                            </div>

                            {{--<div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Sale Price</label>
                                    <input class="form-control" name="sale_price" type="text" placeholder="Enter Sale Price" value="{{ old('sale_price', $product->sale_price ?? '') }}">
                                </div>
                            </div>--}}

                        </div>

                        @if(!empty($user_product))
                        <table class="table table-bordered">
                            <tr>
                                <th>Brand</th>
                                <th>Size</th>
                                <th>Condition</th>
                            </tr>
                            <tr>
                                <td>{{$user_product->brand_name}}</td>
                                <td>{{$user_product->size_name}}</td>
                                <td>{{$user_product->condition_name}}</td>
                            </tr>
                        </table>

                        @if(count($accessaries) > 1)
                            <h4>Accessories</h4>
                        @endif
                        <ul>
                            @forelse ($accessaries as $item)
                                <li>{{$item->name}}</li>
                            @empty

                            @endforelse
                        </ul>

                        <div class="row">
                            @if(!empty($user_product->model_name))
                                <div class="col-md-3">
                                    <div class="card">
                                        <img src="{{asset('webapp/storage/app/public/' . $user_product->model_image)}}" class="card-img-top">
                                        <div class="card-body">
                                            <h5 class="card-title">Model: {{$user_product->model_name}}</h5>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if(!empty($user_product->style_name))
                                <div class="col-md-3">
                                    <div class="card">
                                        <img src="{{asset('webapp/storage/app/public/' . $user_product->style_image)}}" class="card-img-top">
                                        <div class="card-body">
                                            <h5 class="card-title">Style: {{$user_product->style_name}}</h5>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @foreach ($photos as $item)
                                <div class="col-md-3">
                                    <div class="card">
                                        <img src="{{asset('webapp/storage/app/public/' . $item->photo_path)}}" class="card-img-top">
                                        <div class="card-body">
                                            <h5 class="card-title">{{ ucfirst(str_replace('_', ' ', $item->photo_type)) }}</h5>
                                        </div>
                                    </div>
                                </div>
                            @endforeach

                        </div>
                        @endif

                        <div class="row">
                            <div class="col-md-12">
                                <label class="form-label">Short Description <span class="text-danger">*</span></label>
                                <textarea id="short_description">{!! old('short_description', $product->short_description ?? '') !!}</textarea>
                            </div>
                        </div>

                        <br>
                        <div class="row">
                            <div class="col-md-12">
                                <label class="form-label">Description</label>
                                <textarea id="description">{!! old('description', $product->description ?? '') !!}</textarea>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-3"><br>
                                <label class="form-label">Featured Image <span class="text-danger">*</span></label>
                                <div class="imgUp">
                                    <div class="imagePreview pr" style="background-image: url('{{ isset($product->featured_image) ? asset('storage/'.$product->featured_image) : asset('images/no-image.png') }}');"></div>
                                    <label class="btn btn-primary">
                                        Upload <input type="file" id="featured_image" name="featured_image" class="uploadFile img" style="width:0;height:0;overflow:hidden;">
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-9"><br>
                                <label class="form-label">Additional Images</label>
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

                        <br>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Meta Title</label>
                                    <input class="form-control" name="meta_title" type="text" placeholder="Meta Title" value="{{ old('meta_title', $product->meta_title ?? '') }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Meta Description</label>
                                    <input class="form-control" name="meta_description" type="text" placeholder="Meta Description" value="{{ old('meta_description', $product->meta_description ?? '') }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Meta Keywords</label>
                                    <input class="form-control" name="meta_keywords" type="text" placeholder="Meta Keywords" value="{{ old('meta_keywords', $product->meta_keywords ?? '') }}">
                                </div>
                            </div>
                        </div>

                        <div class="mb-3"><br>
                            <button type="submit" class="btn btn-primary btn-lg">
                                {{ isset($product->id) ? 'Update Product' : 'Add Product' }}
                            </button>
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
                        '₹ ' + res.min_price + ' – ₹ ' + res.price
                    );
                }
            },
            error: function () {
                $('#priceText').html(
                    '<span class="text-warning">Fill required fields</span>'
                );
            }
        });
    });

  </script>

<x-admin-footer />
