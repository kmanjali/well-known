              <x-admin-header />

<h1 class="h3 mb-3">Edit Product</h1>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"></h5>
            </div>
            <div class="card-body">
                <form action="" id="product-edit" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Product Name <span class="text-danger">*</span></label>
                                <input class="form-control" id="product_name" type="text" value="{{$product->product_name}}" placeholder="Enter Product Name">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Product Model <span class="text-danger">*</span></label>
                                <input class="form-control" id="product_model" type="text" value="{{$product->product_model}}" placeholder="Enter Product Model">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Product Quantity <span class="text-danger">*</span></label>
                                <input class="form-control" id="product_quantity" type="text" value="{{$product->product_quantity}}" placeholder="Enter Available Quantity">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Product Category <span class="text-danger">*</span></label>
                                <select id="product_category" class="form-control select2_demo_1">
                                    <option value="" disabled selected>Select</option>
                                    @foreach($categories as $category)
                                        @if(empty($category->parent_category))
                                            <option value="{{$category->id}}" @if($product->product_category == $category->id) selected @endif>{{$category->category}}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Product Sub Category</label>
                                <select id="product_subcategory" class="form-control select2_demo_1">
                                    <option value="" selected>Select</option>
                                    @foreach($categories as $category)
                                        @if($category->parent_category == $product->product_category)
                                            <option value="{{$category->id}}" @if($product->product_subcategory == $category->id) selected @endif>{{$category->category}}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>


                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label">GST</label>
                            <input class="form-control" id="tax" type="text" value="{{$product->tax}}" placeholder="Tax">
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="regular_product">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Product Price <span class="text-danger">*</span></label>
                                        <input class="form-control" id="product_price" type="text" value="{{$product->product_price}}" placeholder="Enter Product Price">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Sale Price (in case of discount)</label>
                                        <input class="form-control" id="product_sale_price" type="text" value="{{$product->product_sale_price}}" placeholder="Enter Product Sale Price">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                    <div class="row">
                        <div class="col-md-12">
                            <label class="form-label">Product Short Description <span class="text-danger">*</span></label>
                            <textarea id="short_description">{{$product->product_short_description}}</textarea>
                        </div>
                    </div>
                    <p><br></p>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label">Product Description </label>
                                <textarea id="description">{{$product->product_description}}</textarea>
                            </div>
                        </div>
                    </div>
                    @php
                        $images = DB::table('product_images')->where('product_id', $product->id)->get();
                    @endphp
                    <div id="pr_images" class="row">
                        <div class="col-md-3">
                            <img src="{{asset('assets/dashboard/images/products/'.$product->featured_image)}}" class="img-table">
                            <input type="hidden" id="old_image" value="{{$product->featured_image}}">
                        </div>
                        <div class="col-md-9">
                            @if(!empty($images) && count($images) > 0)
                                @foreach ($images as $item)
                                    <span class="pr-img-wrap">
                                        <a href="#" onclick="return imagedelete({{$item->id}}, '{{$item->product_image}}')"><i class="fa fa-times" aria-hidden="true"></i>                                        </a>
                                        <img src="{{asset('assets/dashboard/images/products/'.$item->product_image)}}" class="img-table">
                                    </span>
                                @endforeach
                            @endif
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3"><br>
                            <label class="form-label">Featured image</label>
                        
                            <div class="col-sm-12 imgUp">
                            <div class="imagePreview pr"></div>
                        <label class="btn btn-primary">
                            Upload<input type="file" id="site_image" name="site_image" class="uploadFile img" value="Upload Photo" style="width: 0px;height: 0px;overflow: hidden;">
                                        </label>
                            </div><!-- col-2 -->
                        </div>
                        <div class="col-md-9"><br>
                            <label class="form-label">Additional images</label>
                            <div id="dropBox">
                            <p>Drag & Drop Images Here...</p>
                                <input type="file" id="product_images" class="imgUpload" multiple accept="image/*" onchange="filesManager(this.files)">
                                <label class="button" for="imgUpload">...or Upload From Your Computer</label>
                                <div id="gallery"></div>
                            </div>
                        </div>
                    </div><!-- row -->
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Meta Title</label>
                                <input class="form-control" id="meta_title" type="text" value="{{$product->meta_title}}" placeholder="Enter Meta Title for SEO">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Meta Description</label>
                                <input class="form-control" id="meta_description" type="text" value="{{$product->meta_description}}" placeholder="Enter Meta Description for SEO">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Meta Keyword(s)</label>
                                <input class="form-control" id="meta_keywords" type="text" value="{{$product->mete_keywords}}" placeholder="Enter Meta Keywords for SEO">
                            </div>
                        </div>
                    </div>
                <br>
                    <button type="submit" id="up" class="btn btn-primary btn-lg">Update Product</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editvariation" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Edit Price</h5>
          <button type="button" class="btn-close @if(!empty(request()->cookie('sidebar')) && request()->cookie('sidebar') == 'dark_mode') btn-close-white @endif" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <form id="update_variation_form" action="" method="POST">
                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label class="form-label">Size</label>
                            <select id="update_size" class="form-control">
                                <option value="">Select</option>
                                @foreach($variations as $sub)
                                @if($sub->parent_id == 1)
                                    <option value="{{$sub->id}}">{{$sub->name}}</option>
                                @endif
                            @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label class="form-label">Color</label>
                            <select id="update_color" class="form-control">
                                <option value="">Select</option>
                                @foreach($variations as $sub)
                                @if($sub->parent_id == 2)
                                    <option value="{{$sub->id}}">{{$sub->name}}</option>
                                @endif
                            @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label class="form-label">Price</label>
                            <input class="form-control" id="update_price" type="number" placeholder="Enter price for variation">
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label class="form-label">Sale Price</label>
                            <input class="form-control" id="update_sale_price" type="number" placeholder="Enter sale price">
                        </div>
                    </div>
                    <input type="hidden" id="update_id">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <button type="submit" class="btn btn-primary">Update</button>
                        </div>
                     </div>
                </div>
            </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-danger btn-sm" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

@include('scripts.script_text_editor')
@include('scripts.script_image_upload')
@include('scripts.script_multiple_image_upload')

<script type="text/javascript">
$('#product_category').on("select2:select", function(e) { 
  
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
  
    });
  </script>



<script type="text/javascript">
    function imagedelete(id, image) { 
        event.preventDefault();
        if(confirm('Are you sure you want to delete this image?')){

        }else{
            return false;
        }
        $("#overlay").fadeIn(300);
        $.ajax({
            type:'POST',
            url:"{{ route('product_image_delete.post') }}",
            data:{_token: "{{ csrf_token() }}",id:id,image:image},
            dataType:'json',
            success:function(data){
            
            $("#overlay").fadeOut(300);
            if(data.success){
                $("#pr_images").load(location.href + " #pr_images");
                //createAlert('','Success!','Image has been deleted.','success',true,true,'alert_messages');
            }else{
                createAlert('','Something went wrong!','Failed to delete image.','success',true,false,'alert_messages');
            }

            }
        });
      
    }
</script>

<script>
    $("#product-edit").submit(function(e){
        e.preventDefault();

        var short_description =tinyMCE.editors[$('#short_description').attr('id')].getContent();
        var description =tinyMCE.editors[$('#description').attr('id')].getContent();

        FormRequest = new FormData();
        FormRequest.append("product_id", "{{$product->id}}");
        FormRequest.append("product_name", $('#product_name').val());
        FormRequest.append("product_model", $('#product_model').val());
        FormRequest.append("product_quantity", $('#product_quantity').val());
        FormRequest.append("product_category", $('#product_category').val());
        FormRequest.append("product_subcategory", $('#product_subcategory').val());
        FormRequest.append("tax", $('#tax').val());
        FormRequest.append("product_price", $('#product_price').val());
        FormRequest.append("product_sale_price", $('#product_sale_price').val());
        FormRequest.append("product_short_description", short_description);
        FormRequest.append("product_description", description);
        FormRequest.append("meta_title", $('#meta_title').val());
        FormRequest.append("meta_description", $('#meta_description').val());
        FormRequest.append("meta_keywords", $('#meta_keywords').val());
        FormRequest.append("old_image", $('#old_image').val());
        
        FormRequest.append( 'featured_image', $( '#site_image' )[0].files[0] );
        
        var images = $('#product_images')[0].files;
        for(var i = 0;i<images.length;i++){
            FormRequest.append( 'additional_images[]', $( '#product_images' )[0].files[i] );
        }

        FormRequest.append("_token", "{{ csrf_token() }}");
  
        $("#overlay").fadeIn(300);
          $.ajax({
             type:'POST',
             url:"{{ route('product_edit.post') }}",	
             data:FormRequest,
             processData: false,
             contentType: false,
             dataType:'json',
             success:function(data){
              $("#overlay").fadeOut(300);
                if(data.required){
                    createAlert('','Updation stopped','Please fill all required fields','danger',true,false,'alert_messages');
                }else if(data.success){
                    $("#gallery").empty();
                    if($( '#site_image' ).val() != ''){
                        $(".imagePreview").css('background-image', 'url(../images/no-image.png)');
                        $('#site_image').val('');
                    }
                    $('#product_images').val('');
                    $("#pr_images").load(location.href + " #pr_images");
                    createAlert('','Success!','Product has been updated.','success',true,true,'alert_messages');
               }else{
                    createAlert('Opps!','Something went wrong','Failed to update product.','danger',true,false,'alert_messages');
               }
             }
          });
    })
  </script>

<x-admin-footer />