@extends('layout')
@section('content')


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
            {{--<div class="col-lg-3 pe-lg-0">
                <x-member-sidebar />
            </div>--}}

            <!-- Main Content Area -->
            <div class="col-lg-12 ps-lg-0">
                <div class="text-end text-dark">
                    Not sure? <a href="{{route('member.product.add')}}"><u>Request a manual quote</u></a>
                </div>

                <div class="multistep-container">
                        <div class="progress-bar">
                            <div class="progress-bar-fill" style="width: 16.66%"></div>
                        </div>
                        <form id="productForm" enctype="multipart/form-data">
                            @csrf
                            <!-- Step 1: Category -->
                            <div class="step active" data-step="1">
                                <div class="step-card">
                                    <h2 class="step-title">Step 1: Select Category</h2>
                                    <div class="mb-3">
                                        <label for="category_id" class="form-label">Category</label>
                                        <div class="mb-3" id="category_options">
                                            @foreach ($categories as $category)
                                                @php
                                                $imageUrl = $category->image ? asset('webapp/storage/app/public/' . $category->image) : asset('assets/images/no_image.jpg');
                                                @endphp
                                                <div class="image-option" data-value="{{ $category->id }}">
                                                <img src="{{ $imageUrl }}" alt="{{ $category->name }}">
                                                <span>{{ $category->name }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                        <input type="hidden" id="category_id" name="category_id" required>
                                        <div class="error-message" id="category_id_error"></div>
                                    </div>
                                    <button type="button" class="btn btn-primary btn-nav next-step">Next</button>
                                </div>
                            </div>

                            <!-- Step 2: Brand -->
                            <div class="step" data-step="2">
                                <div class="step-card">
                                    <h2 class="step-title">Step 2: Select Brand</h2>
                                    <div class="mb-3">
                                        <label for="brand_id" class="form-label">Brand</label>
                                        <!-- Search box for filtering brands -->
                                        <input type="text" id="brand_search" class="form-control mb-2" placeholder="Search Brand...">
                                        <!-- Image Options Container - will be filled by JS -->
                                        <div class="mb-3" id="brand_options"></div>
                                        <!-- Hidden brand_id input for form submission -->
                                        <input type="hidden" id="brand_id" name="brand_id" required>
                                        <div class="error-message" id="brand_id_error"></div>
                                    </div>
                                    <button type="button" class="btn btn-secondary btn-nav prev-step">Previous</button>
                                    <button type="button" class="btn btn-primary btn-nav next-step">Next</button>
                                </div>
                            </div>

                            <!-- Step 3: Model -->
                            <div class="step" data-step="3">
                                <div class="step-card">
                                    <h2 class="step-title">Step 3: Select Model</h2>
                                     <!-- Search box for filtering models -->
                                    <input type="text" id="model_search" class="form-control mb-2" placeholder="Search Model...">
                                    <div class="mb-3" id="model_options">
                                        <select class="form-select d-none" id="product_model_id" name="product_model_id" required>
                                            <option value="">Select a model</option>
                                        </select>
                                        <div class="error-message" id="product_model_id_error"></div>
                                    </div>
                                    <button type="button" class="btn btn-secondary btn-nav prev-step">Previous</button>
                                    <button type="button" class="btn btn-primary btn-nav next-step">Next</button>
                                </div>
                            </div>

                            <!-- Step 4: Style -->
                            <div class="step" data-step="4">
                                <div class="step-card">
                                    <h2 class="step-title">Step 4: Select Style</h2>
                                    <input type="text" id="style_search" class="form-control mb-2" placeholder="Search Style...">
                                    <div class="mb-3" id="style_options">
                                        <select class="form-select d-none" id="style_id" name="style_id" required>
                                            <option value="">Select a style</option>
                                        </select>
                                        <div class="error-message" id="style_id_error"></div>
                                    </div>
                                    <button type="button" class="btn btn-secondary btn-nav prev-step">Previous</button>
                                    <button type="button" class="btn btn-primary btn-nav next-step">Next</button>
                                </div>
                            </div>

                            <!-- Step 5: Size -->
                            <div class="step" data-step="5">
                                <div class="step-card">
                                    <h2 class="step-title">Step 5: Select Size</h2>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                @if(!empty($size_image))
                                                    <img src="{{asset('webapp/storage/app/public/'.$size_image)}}">
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="size_id" class="form-label">Size</label>
                                                <select class="form-select" id="size_id" name="size_id" required>
                                                    <option value="">Select a size</option>
                                                </select>
                                                <div class="error-message" id="size_id_error"></div>
                                            </div>
                                            <div class="mb-3 size_id_input_wrap" style="display: none;">
                                                <label for="size_id" class="form-label">Specify Size</label>
                                                <input type="text" id="size_id_input" name="other_size" class="form-control">
                                            </div>
                                        </div>
                                    </div>


                                    <button type="button" class="btn btn-secondary btn-nav prev-step">Previous</button>
                                    <button type="button" class="btn btn-primary btn-nav next-step">Next</button>
                                </div>
                            </div>

                            <!-- Step 6: Condition, Accessories, Photos, Details -->
                            <div class="step" data-step="6">
                                <div class="step-card">
                                    <h2 class="step-title">Step 6: Product Details</h2>
                                    <div class="mb-3">
                                        <label class="form-label">Condition</label>
                                        <div style="font-size:13px;color:#a6a6a6;margin-bottom:7px;">Select one</div>
                                        <div class="condition-group" id="condition_id">
                                            @foreach ($conditions as $item)
                                                <input class="condition-radio" type="radio"
                                                    id="cond_{{ $item->id }}"
                                                    name="condition_id"
                                                    value="{{ $item->id }}"
                                                    required>
                                                <label class="condition-label" for="cond_{{ $item->id }}">
                                                    {{ $item->name }}
                                                </label>
                                            @endforeach
                                        </div>
                                        <div class="error-message" id="condition_id_error"></div>
                                    </div>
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
                                    <input type="hidden" name="input_model_id" value="">
                                    <input type="hidden" name="input_style_id" value="">
                                    <div class="mb-3">
                                        <label for="additional_details" class="form-label">Additional Details</label>
                                        <textarea class="form-control" id="additional_details" name="additional_details" rows="4"></textarea>
                                        <div class="error-message" id="additional_details_error"></div>
                                    </div>
                                    <button type="button" class="btn btn-secondary btn-nav prev-step">Previous</button>
                                    <button type="button" class="btn btn-success btn-nav" id="submitForm">Submit</button>
                                </div>
                            </div>
                        </form>
                    </div>
            </div>
        </div>
    </div>




<script>
$(document).ready(function () {
    let currentStep = 1;
    const totalSteps = 6;
    let selectedModelId = null;
    let selectedStyleId = null;

    // Category image-option click
    $('#category_options .image-option').click(function () {
        $('#category_options .image-option').removeClass('bg-primary text-white');
        $(this).addClass('bg-primary text-white');
        let value = $(this).data('value');
        $('#category_id').val(value).trigger('change');
        if (value) {
            setTimeout(function () {
                $('.step[data-step="1"] .next-step').trigger('click');
            }, 200);
        }
    });

    // Update progress bar
    function updateProgressBar() {
        const progress = (currentStep / totalSteps) * 100;
        $('.progress-bar-fill').css('width', `${progress}%`);
    }

    // Show step
    function showStep(step) {
        $('.step').removeClass('active');
        $(`.step[data-step="${step}"]`).addClass('active');
        currentStep = step;
        updateProgressBar();
    }

    // Validate step
    function validateStep(step) {
        let isValid = true;
        $(`.step[data-step="${step}"]`).find('[required]').each(function () {
            const $input = $(this);
            const errorId = `${$input.attr('id')}_error`;
            if (!$input.val()) {
                $(`#${errorId}`).text('This field is required.');
                isValid = false;
            } else {
                $(`#${errorId}`).text('');
            }
        });
        return isValid;
    }

    // Next step
    $('.next-step').click(function () {
        if (validateStep(currentStep)) {
            if (currentStep === 1) {
                loadBrands($('#category_id').val());
            } else if (currentStep === 2) {
                loadModels($('#brand_id').val());
            } else if (currentStep === 3) {
                // Use selectedModelId (from image or select)
                let modelId = selectedModelId || $('#product_model_id').val();
                loadStyles(modelId);
            } else if (currentStep === 4) {
                loadSizes($('#category_id').val());
            } else if (currentStep === 5) {
                loadConditionsAndAccessories($('#category_id').val());
            }
            if (currentStep < totalSteps) {
                showStep(currentStep + 1);
            }
        }
    });

    // Previous step
    $('.prev-step').click(function () {
        if (currentStep > 1) {
            showStep(currentStep - 1);
        }
    });

    let selectedBrandId = null;

    // Load brands
    function loadBrands(categoryId) {
        selectedBrandId = null;
        const url = "{{ route('product.brand', ':id') }}".replace(':id', categoryId);
        const storageBaseUrl = "{{ asset('webapp/storage/app/public') }}";
        $.get(url, function (data) {
            const $brandContainer = $('#brand_options');
            $brandContainer.html('');
            // Populate brand image tiles
            data.forEach(brand => {
                const image = brand.image
                    ? `${storageBaseUrl}/${brand.image}`
                    : "{{asset('assets/images/no_image.jpg')}}";
                $brandContainer.append(`
                    <div class="image-option" data-value="${brand.id}">
                        <img src="${image}" alt="${brand.name}">
                        <span>${brand.name}</span>
                    </div>
                `);
            });
        });
    }

    // Handle brand image tile click globally
    $(document).on('click', '#brand_options .image-option', function () {
        $('#brand_options .image-option').removeClass('bg-primary text-white');
        $(this).addClass('bg-primary text-white');
        let value = $(this).data('value');
        $('#brand_id').val(value).trigger('change');
        selectedBrandId = value;
        if (value) {
            setTimeout(function () {
                $('.step[data-step="2"] .next-step').trigger('click');
            }, 200);
        }
    });

    // If you keep a select dropdown (optional, hidden)
    $('#brand_id').on('change', function() {
        selectedBrandId = $(this).val();
        $('#brand_options .image-option').removeClass('bg-primary text-white');
        $('#brand_options .image-option[data-value="'+selectedBrandId+'"]').addClass('bg-primary text-white');
    });

    // Load models with images
    function loadModels(brandId) {
        selectedModelId = null;
        const url = "{{ route('product.model', ':id') }}".replace(':id', brandId);
        const storageBaseUrl = "{{ asset('webapp/storage/app/public') }}";
        $.get(url, function (data) {
            const $modelContainer = $('#model_options');
            $modelContainer.html('');
            const $select = $('#product_model_id').removeClass('d-none');
            $select.html('<option value="">Select a model</option>');
            data.forEach(model => {
                $select.append(`<option value="${model.id}">${model.name}</option>`);
                const image = model.image
                    ? `${storageBaseUrl}/${model.image}`
                    : "{{asset('assets/images/no_image.jpg')}}";
                $modelContainer.append(`
                    <div class="image-option" data-value="${model.id}">
                        <img src="${image}" alt="${model.name}">
                        <span>${model.name}</span>
                    </div>
                `);
            });
        });
    }

    // Globally handle model image clicks (syncs to select and sets global)
    $(document).on('click', '#model_options .image-option', function () {
        $('#model_options .image-option').removeClass('bg-primary text-white');
        $(this).addClass('bg-primary text-white');
        let value = $(this).data('value');
        $('#product_model_id').val(value).trigger('change');
        selectedModelId = value;
        $('input[name=input_model_id]').val(selectedModelId);
        if (value) {
            setTimeout(function () {
                $('.step[data-step="3"] .next-step').trigger('click');
            }, 200);
        }
    });

    // Select change sets global as well
    $('#product_model_id').on('change', function() {
        selectedModelId = $(this).val();
        // Also visually highlight the matching image-option (optional):
        $('#model_options .image-option').removeClass('bg-primary text-white');
        $('#model_options .image-option[data-value="'+selectedModelId+'"]').addClass('bg-primary text-white');
        if (selectedModelId) {
            setTimeout(function () {
                $('.step[data-step="3"] .next-step').trigger('click');
            }, 200);
        }
    });

    // Load styles with images
    function loadStyles(modelId) {
        selectedStyleId = null;
        if(!modelId) return; // Prevent undefined call
        const url = "{{ route('product.style', ':id') }}".replace(':id', modelId);
        const storageBaseUrl = "{{ asset('webapp/storage/app/public') }}";
        $.get(url, function (data) {
            const $styleContainer = $('#style_options');
            $styleContainer.html('');
            const $select = $('#style_id').removeClass('d-none');
            $select.html('<option value="">Select a style</option>');
            data.forEach(style => {
                $select.append(`<option value="${style.id}">${style.name}</option>`);
                const image = style.image
                    ? `${storageBaseUrl}/${style.image}`
                    : "{{asset('assets/images/no_image.jpg')}}";
                $styleContainer.append(`
                    <div class="image-option" data-value="${style.id}">
                        <img src="${image}" alt="${style.name}">
                        <span>${style.name}</span>
                    </div>
                `);
            });
        });
    }

    // Globally handle style image clicks (syncs select and sets global)
    $(document).on('click', '#style_options .image-option', function () {
        $('#style_options .image-option').removeClass('bg-primary text-white');
        $(this).addClass('bg-primary text-white');
        let value = $(this).data('value');
        $('#style_id').val(value).trigger('change');
        selectedStyleId = value;
        $('input[name=input_style_id]').val(selectedStyleId);
        if (value) {
            setTimeout(function () {
                $('.step[data-step="4"] .next-step').trigger('click');
            }, 200);
        }
    });

    $('#style_id').on('change', function() {
        selectedStyleId = $(this).val();
        $('#style_options .image-option').removeClass('bg-primary text-white');
        $('#style_options .image-option[data-value="'+selectedStyleId+'"]').addClass('bg-primary text-white');
        if (selectedStyleId) {
            setTimeout(function () {
                $('.step[data-step="4"] .next-step').trigger('click');
            }, 200);
        }
    });

    // Load sizes
    function loadSizes(categoryId) {
        const url = "{{ route('product.size', ':id') }}".replace(':id', categoryId);
        $.get(url, function (data) {
            const $sizeSelect = $('#size_id');
            $sizeSelect.html('<option value="">Select a size</option>');
            data.forEach(size => {
                $sizeSelect.append(`<option value="${size.id}">${size.name}</option>`);
            });
            $sizeSelect.append(`<option value="Other">Other</option>`);

        });
    }

    // Load conditions and accessories
    function loadConditionsAndAccessories(categoryId) {
        const url = "{{ route('product.condition', ':id') }}".replace(':id', categoryId);
        /*$.get(url, function (data) {
            const $conditionSelect = $('#condition_id');
            $conditionSelect.html('<option value="">Select a condition</option>');
            data.forEach(condition => {
                $conditionSelect.append(`<option value="${condition.id}">${condition.name}</option>`);
            });
        });*/
        const url_two = "{{ route('product.accessary', ':id') }}".replace(':id', categoryId);
        $.get(url_two, function (data) {
            /*const $accessoryContainer = $('#accessory_options');
            $accessoryContainer.html('');
            data.forEach(accessory => {
                $accessoryContainer.append(`
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="accessory_ids[]" value="${accessory.id}" id="accessory_${accessory.id}">
                        <label class="form-check-label" for="accessory_${accessory.id}">${accessory.name}</label>
                    </div>
                `);
            });*/
        });
    }

    // Photo preview
    $('input[type="file"]').change(function () {
        const input = this;
        // Remove "photo_" from the beginning of the id to get the whole type, e.g. "right_side"
        const idSuffix = input.id.replace('photo_', '');
        const $preview = $(`#preview_${idSuffix}`);
        $preview.html('');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function (e) {
                $preview.append(`<img src="${e.target.result}" alt="Preview">`);
            };
            reader.readAsDataURL(input.files[0]);
        }
    });

    // Brand filter functionality
    $(document).on('keyup', '#brand_search', function() {
        let searchTerm = $(this).val().toLowerCase();
        $('#brand_options .image-option').each(function() {
            let brandName = $(this).find('span').text().toLowerCase();
            $(this).toggle(brandName.includes(searchTerm));
        });
    });

    // Model filter functionality
    $(document).on('keyup', '#model_search', function() {
        let searchTerm = $(this).val().toLowerCase();
        $('#model_options .image-option').each(function() {
            let modelName = $(this).find('span').text().toLowerCase();
            $(this).toggle(modelName.includes(searchTerm));
        });
    });

    // Style filter functionality
    $(document).on('keyup', '#style_search', function() {
        let searchTerm = $(this).val().toLowerCase();
        $('#style_options .image-option').each(function() {
            let styleName = $(this).find('span').text().toLowerCase();
            $(this).toggle(styleName.includes(searchTerm));
        });
    });

    $('#size_id').change(function(){
        var size_value = $(this).val();
        if(size_value == 'Other'){
            $('.size_id_input_wrap').show();
            $('#size_id_input').prop('required', true);
        }else{
            $('.size_id_input_wrap').hide();
            $('#size_id_input').prop('required', false);
        }
    });


    // Submit form
    $('#submitForm').click(function () {
        if (validateStep(currentStep)) {
            const formData = new FormData($('#productForm')[0]);
            $("#overlay").fadeIn(300);
            $.ajax({
                url: '{{ route("products.store") }}',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function (response) {
                    $("#overlay").fadeOut(300);
                    createAlert('', 'Success!', response.message, 'success', true, true, 'alert_messages');
                    window.location.href = "{{route('product.success')}}";
                },
                error: function (xhr) {
                    $("#overlay").fadeOut(300);
                    const errors = xhr.responseJSON.errors;
                    for (const [field, messages] of Object.entries(errors)) {
                        createAlert('', 'Error!', messages[0], 'warning', true, true, 'alert_messages');
                        $(`#${field}_error`).text(messages[0]);
                    }
                }
            });
        }
    });
});

</script>

@endsection
