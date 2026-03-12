<x-admin-header />

<h1 class="h3 mb-3">Add Product</h1>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="product-add-wrap">
                    <form action="" id="product-add" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Product Name <span class="text-danger">*</span></label>
                                    <input class="form-control" id="product_name" type="text" placeholder="Enter Product Name">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Product Model <span class="text-danger">*</span></label>
                                    <input class="form-control" id="product_model" type="text" placeholder="Enter Product Price">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Product Quantity <span class="text-danger">*</span></label>
                                    <input class="form-control" id="product_quantity" type="text" placeholder="Enter Available Quantity">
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
                                            <option value="{{$category->id}}">{{$category->category}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Product Sub Category</label>
                                    <select id="product_subcategory" class="form-control select2_demo_1">
                                        <option value="" disabled selected>Select</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">GST</label>
                                    <input class="form-control" id="tax" type="text" placeholder="Tax">
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="regular_product">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Product Price <span class="text-danger">*</span></label>
                                                <input class="form-control" id="product_price" type="text" placeholder="Enter Product Price">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Sale Price (in case of discount)</label>
                                                <input class="form-control" id="product_sale_price" type="text" placeholder="Enter Product Sale Price">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-12">
                                <label class="form-label">Product Short Description <span class="text-danger">*</span></label>
                                <textarea name="product_short_description" id="short_description"></textarea>
                            </div>
                        </div>
                        <p><br></p>
                        <div class="row">
                            <div class="col-md-12">
                                <label class="form-label">Product Description </label>
                                <textarea name="product_description" id="description"></textarea>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3"><br>
                                <label class="form-label">Featured image <span class="text-danger">*</span></label>
                            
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
                        <br>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Meta Title</label>
                                    <input class="form-control" id="meta_title" type="text" placeholder="Enter Meta Title for SEO">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Meta Description</label>
                                    <input class="form-control" id="meta_description" type="text" placeholder="Enter Meta Description for SEO">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Meta Keyword(s)</label>
                                    <input class="form-control" id="meta_keywords" type="text" placeholder="Enter Meta Keywords for SEO">
                                </div>
                            </div>
                        </div>
                        <div class="mb-3"><br>
                        <button type="submit" class="btn btn-primary btn-lg">Submit</button>
                        </div>
                    </form>
                </div>
                <div class="variation-add-wrap" style="display: none;">
                    <h4>Final step</h4>
                    <table id="price_table" class="table" style="display: none;">
                        <thead>
                        <tr>
                            <th>Size</th>
                            <th>Color</th>
                            <th>Price</th>
                            <th>Sale price</th>
                        </tr>
                        <thead>
                        <tbody>
                        </tbody>
                    </table>
                    <form id="form-variation-add">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label">Size</label>
                                    <select id="variation_size" class="form-control">
                                        <option value="">---</option>
                                        @foreach($variations as $sub)
                                            @if($sub->parent_id == 1)
                                                <option value="{{$sub->id}}">{{$sub->name}}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label">Color</label>
                                    <select id="variation_color" class="form-control">
                                        <option value="">---</option>
                                        @foreach($variations as $sub)
                                            @if($sub->parent_id == 2)
                                                <option value="{{$sub->id}}">{{$sub->name}}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label">Regular Price <span class="text-danger">*</span></label>
                                    <input class="form-control" id="variation_regular_price" type="number" placeholder="Enter price for variation">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label">Sale Price</label>
                                    <input class="form-control" id="variation_sale_price" type="number" placeholder="Enter sale price">
                                </div>
                            </div>
                        </div>
                        <input type="hidden" id="product_id" value="250">
                        <div class="row">
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-success btn-sm">Add variation</button>
                            </div>
                        </div>
                    </form>
                    <p class="mt-5">After adding variatin, click on finish button to complete the process</p>
                    <button type="button" id="finish" class="btn btn-primary btn-lg">Finish</button>
                </div>
            </div>
        </div>
    </div>
</div>



<script type="text/javascript">
    $("#finish").click(function(){
        if(!confirm('Complete the Submission?')){
            return false;
        }
        $('.product-add-wrap').show();
        $('.variation-add-wrap').hide();
        $("#price_table").hide();
        $("#price_table tbody").empty();
        createAlert('','Success!','Product has been added.','success',true,true,'alert_messages');
    })
</script>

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





<script>
    $("#product-add").submit(function(e){
        e.preventDefault();

        var short_description =tinyMCE.editors[$('#short_description').attr('id')].getContent();
        var description =tinyMCE.editors[$('#description').attr('id')].getContent();

        FormRequest = new FormData();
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

        FormRequest.append( 'featured_image', $( '#site_image' )[0].files[0] );
        
        var images = $('#product_images')[0].files;
        for(var i = 0;i<images.length;i++){
            FormRequest.append( 'additional_images[]', $( '#product_images' )[0].files[i] );
        }

        FormRequest.append("_token", "{{ csrf_token() }}");
  
        $("#overlay").fadeIn(300);
          $.ajax({
             type:'POST',
             url:"{{ route('product_add.post') }}",	
             data:FormRequest,
             processData: false,
             contentType: false,
             dataType:'json',
             success:function(data){
              $("#overlay").fadeOut(300);
                if(data.required){
                    createAlert('','Submission stopped','Please fill all required fields','danger',true,false,'alert_messages');
                }else if(data.success){
                    $("#product-add").trigger('reset');
                    $('#product_category').val('');
                    $('#product_category').trigger('change');
                    $('#product_subcategory').val('');
                    $('#product_subcategory').trigger('change');
                    $('.variable_product').hide();
                    $('.regular_product').html(`<div class="row">
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Product Price <span class="text-danger">*</span></label>
                                        <input class="form-control" name="product_price" type="text" placeholder="Enter Product Price">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Sale Price (in case of discount)</label>
                                        <input class="form-control" name="product_sale_price" type="text" placeholder="Enter Product Sale Price">
                                    </div>
                                </div>
                            </div>`);
                    $("#gallery").empty();
                    $(".imagePreview").css('background-image', 'url(../images/no-image.png)');
                    
                        createAlert('','Success!','Product has been added.','success',true,true,'alert_messages');
                    
               }else{
                    createAlert('Opps!','Something went wrong','Failed to add product.','danger',true,false,'alert_messages');
               }
             }
          });
    })
  </script>

<x-admin-footer />