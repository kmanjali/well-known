<x-admin-header />

<h1 class="h3 mb-3">Add Blog</h1>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"></h5>
            </div>
            <div class="card-body">
                <form id="blog-add" action="" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Blog Title</label>
                        <input type="text" id="blog-title" class="form-control" name="title" placeholder="Type blog title here" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Blog Slug</label>
                        <div class="input-group mb-3">
                            <span class="input-group-text" id="basic-addon1">blog/</span>
                            <input class="form-control" type="text" id="slug" name="url" placeholder="Type blog url">
                          </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Blog Author Name</label>
                        <input type="text" class="form-control" id="author" placeholder="Type blog author name here">
                    </div>
                    <div id="category-wrap" class="mb-3">
                        <div class="row">
                            <div class="col-md-6">
                                <label class="form-label">Category</label>
                                <select name="category" id="category" class="form-control">
                                    <option value="">Select</option>
                                    @foreach($categories as $category)
                                        <option value="{{$category->id}}">{{$category->category}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 d-grid">
                                <button type="button" class="btn btn-success mt-3" data-bs-toggle="modal" data-bs-target="#add_category">Add New Category</button>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Blog Description</label>
                        <textarea id="description" name="description"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Featured Image</label>
                        <input type="file" id="featured_image" class="form-control">
                    </div>
                    <h5>Blog Metas</h5>
                    <div class="mb-3">
                        <label class="form-label">Meta Title</label>
                        <input type="text" class="form-control" id="meta_title" placeholder="Type blog meta title here">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Meta Description</label>
                        <input type="text" class="form-control" id="meta_description" placeholder="Type blog meta discription here">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Meta Keywords</label>
                        <input type="text" class="form-control" id="meta_keywords" placeholder="Type blog meta keywords here">
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg">Submit Blog</button>
                </form>
            </div>
        </div>
    </div>
  </div>

  <div class="modal fade" id="add_category" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Add Category</h5>
          <button type="button" class="btn-close @if(!empty(request()->cookie('sidebar')) && request()->cookie('sidebar') == 'dark_mode') btn-close-white @endif" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <form id="category-form" action="" method="POST">
                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label class="form-label">Category Name <span class="text-danger">*</span></label>
                            <input type="text" id="category_name" class="form-control" placeholder="Enter category name" autocomplete="off" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Meta Title</label>
                            <input type="text" id="category_meta_title" class="form-control" placeholder="Meta title for seo" autocomplete="off">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Meta Keywords</label>
                            <input type="text" id="category_meta_keywords" class="form-control" placeholder="Meta keywords for seo" autocomplete="off">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Meta Description</label>
                            <textarea name="" id="category_meta_desc" rows="2" class="form-control" placeholder="Meta description for seo"></textarea>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="mb-3">
                            <button type="submit" class="btn btn-primary">Add Category</button>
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

<script>
        $("#category-form").submit(function(e){
      e.preventDefault();
      var category = $("#category_name").val();
      var meta_title = $("#category_meta_title").val();
      var meta_keywords = $("#category_meta_keywords").val();
      var meta_description = $("#category_meta_desc").val();
  
      $("#overlay").fadeIn(300);
          $.ajax({
             type:'POST',
             url:"{{ route('blogcategory.post') }}",
             data:{_token: "{{ csrf_token() }}",category:category,meta_title:meta_title,meta_keywords:meta_keywords,meta_description:meta_description},
             dataType:'json',
             success:function(data){
              
              $("#overlay").fadeOut(300);
              if(data.success){
                $("#category-wrap").load(location.href + " #category-wrap");
                $("#category-form").trigger('reset');
                createAlert('','Success!','New Category Has been added.','success',true,true,'alert_messages');
                $( "#category" ).load(window.location.href + " #category" );
              }else if(data.exist){
                createAlert('Opps!','Category already exists','Please select different category name.','danger',true,false,'alert_messages');
            }else{
                createAlert('Opps!','Something went wrong','Failed to add category','danger',true,false,'alert_messages');
            }
             }
          });
  });
    $("#blog-title").focusout(function(e){
      e.preventDefault();
      var slug = $("#slug").val();
      var title = $("#blog-title").val();
  
      $("#overlay").fadeIn(300);
          $.ajax({
             type:'POST',
             url:"{{ route('blogslug.post') }}",
             data:{_token: "{{ csrf_token() }}",slug:slug,title:title},
             dataType:'json',
             success:function(data){
              
              $("#overlay").fadeOut(300);
              
              if(data.exist){
                $('#slug').val('');
                $('#slug-suggest').html('<div class="alert alert-danger">slug <strong>" <i>'+data.slug+'</i> "</strong> already exist.</div>');
            }else{
                $('#slug').val(data.slug);
              $('#slug-suggest').empty();
            }
             }
          });
  });
  $("#slug").focusout(function(e){
      e.preventDefault();
      var slug = $("#slug").val();
      var title = $("#blog-title").val();
  
      $("#overlay").fadeIn(300);
          $.ajax({
             type:'POST',
             url:"{{ route('blogslug.post') }}",
             data:{_token: "{{ csrf_token() }}",slug:slug,title:title},
             dataType:'json',
             success:function(data){
              
              $("#overlay").fadeOut(300);
              
              if(data.exist){
                $('#slug').val('');
                $('#slug-suggest').html('<div class="alert alert-danger">slug <strong>" <i>'+data.slug+'</i> "</strong> already exist.</div>');
            }else{
                $('#slug').val(data.slug);
              $('#slug-suggest').empty();
            }
             }
          });
  });
  </script>

<script>
    $('#blog-add').submit(function(e){
        e.preventDefault();

        var blog_description =tinyMCE.editors[$('#description').attr('id')].getContent();
        FormRequest = new FormData();
        FormRequest.append("title", $('#blog-title').val());
        FormRequest.append("url", $('#slug').val());
        FormRequest.append("author", $('#author').val());
        FormRequest.append("category", $('#category').val());
        FormRequest.append("description", blog_description);
        FormRequest.append("meta_title", $('#meta_title').val());
        FormRequest.append("meta_description", $('#meta_description').val());
        FormRequest.append("meta_keywords", $('#meta_keywords').val());
        FormRequest.append( 'featured_image', $( '#featured_image' )[0].files[0] );
        FormRequest.append("_token", "{{ csrf_token() }}");
        $("#overlay").fadeIn(300);
        
        $.ajax({
           type:'POST',
           url:"{{ route('blog_add.post') }}",	
           data:FormRequest,
           processData: false,
           contentType: false,
           dataType:'json',
           success:function(data){
            $("#overlay").fadeOut(300);

            if(data.required){
                createAlert('','Submission stopped','Please fill all required fields','danger',true,false,'alert_messages');
            }else if(data.success){
                $('#blog-add').trigger('reset');
                createAlert('','Success!','Blog has been submitted','success',true,true,'alert_messages');
             }else{
                createAlert('Opps!','Something went wrong','Blog failed to submit.','danger',true,false,'alert_messages');
             }
           }
        });
        
    })
    </script>

@include('scripts.script_text_editor')
<x-admin-footer />