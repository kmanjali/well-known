<x-admin-header />

<h1 class="h3 mb-3">Edit Sub-Category</h1>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"></h5>
            </div>
            <div class="card-body">
                <form id="category-update" class="form-horizontal">
                  <div class="mb-3 row">
                      <label class="col-sm-2 col-form-label">Category</label>
                      <div class="col-sm-10">
                          <input class="form-control" id="single-category" type="text" value="{{$category->category}}" placeholder="Name of the category">
                          <input type="hidden" id="category-id" value="{{$category->id}}">
                      </div>
                  </div>
                  <div class="mb-3 row">
                    <label class="col-sm-2 col-form-label">Category Slug</label>
                    <div class="col-sm-10">
                      <div class="input-group">
                          <input class="form-control" id="category-slug" type="text" value="{{$category->category_slug}}" placeholder="Slug/URL of category">
                          <div class="input-group-btn">
                              <button class="btn btn-info" id="update_slug" type="button">Update Slug</button>
                          </div>
                      </div>
                      <div id="slug-suggest"></div>
                    </div>
                </div>
                <input type="hidden" id="old-category" value="{{$category->category}}">
                <input type="hidden" id="old-slug" value="{{$category->category_slug}}">
                  <div class="mb-3 row">
                      <div class="col-sm-10 ml-sm-auto">
                          <button class="btn btn-info" type="submit">Update</button>
                      </div>
                  </div>
              </form>
                <br>
                <div id="success"></div>
                <div id="existed"></div>
          </div>
      </div>
  </div>
</div>
<script>
  $("#update_slug").click(function(e){
    e.preventDefault();

    var category = $("#single-category").val();
    var oldcategory = $("#old-category").val();
    if(category == oldcategory){
        return false;
    }else{
        if(confirm('Are you sure you want to update slug as per new name, this might effect your seo ranking.')){

        }else{
            return false;
        }
    }

    $("#overlay").fadeIn(300);
        $.ajax({
           type:'POST',
           url:"{{ route('slug.post') }}",
           data:{_token: "{{ csrf_token() }}",category:category},
           dataType:'json',
           success:function(data){
            
            $("#overlay").fadeOut(300);
            
            if(data.slug != ''){
                $('#category-slug').val(data.slug);
            }
           }
        });
});
</script>
<script>
  $("#category-slug").focusout(function(e){
    e.preventDefault();
    var category = $("#single-category").val();
    var slug = $("#category-slug").val();
    var oldslug = $("#old-slug").val();

    if(slug == oldslug){
        return false;
    }else{
        if(category == ''){
            return false;
        }else{
            if(confirm('Are you sure you want to update slug as per new name, this might effect your seo ranking.')){

            }else{
                $("#category-slug").val(oldslug)
                return false;
            }
        }
    }

    $("#overlay").fadeIn(300);
        $.ajax({
           type:'POST',
           url:"{{ route('slugverify.post') }}",
           data:{_token: "{{ csrf_token() }}",category:category,slug:slug},
           dataType:'json',
           success:function(data){
            
            $("#overlay").fadeOut(300);
            
            if(data.exist){
                $('#category-slug').val('');
                $('#slug-suggest').html('<div class="alert alert-danger">slug <strong>" <i>'+data.slug+'</i> "</strong> already exist.</div>');
                var suggest = "'"+data.suggestion+"'";
                $('#slug-suggest').append('<div class="alert alert-info">Suggested slug: &nbsp;&nbsp;<strong>" <i>'+data.suggestion+'</i> "</strong>. <button type="button" onclick="return use('+suggest+')" class="btn btn-primary btn-sm inline">User this</button> </div>');
            }else{
              $('#slug-suggest').empty();
            }
           }
        });
});

function use(slug){
  $('#category-slug').val(slug);
  $('#slug-suggest').empty();
}
</script>
<script type="text/javascript">

    $("#category-add").submit(function(e){
  
        e.preventDefault();
  
        var categories = $("#categories").val();

        if(categories == ''){
            $('#categories').css('border-color', 'red');
            return false;
          }else{
            $('#categories').css('border-color', '#cccccc');
          }
  
        $("#overlay").fadeIn(300);
        $.ajax({
           type:'POST',
           url:"{{ route('categoryupate.post') }}",	
           data:{_token: "{{ csrf_token() }}",categories:categories},
           dataType:'json',
           success:function(data){
            
            $("#overlay").fadeOut(300);
            
            if(data.existed){
                $('#existed').html('<br><div class="alert alert-danger"><a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>Following Category(s) already existed.<ul>'+data.existed+'</ul></div>');
                $('#categories').val('');
            }else{
                $('#sub-existed').empty();
            }

            if(data.success){
              $('#success').html('<div class="alert alert-success"><a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>category(s) has been added successfully.</a></span>');
                $('#categories').val('');
            }
           }
        });
  
    });
  </script>
<script type="text/javascript">    
    $("#sub-category-add").submit(function(e){
  
        e.preventDefault();
  
        var parent_category_id = $("#parent_category").val();
        var categories = $("#sub-categories").val();
  
          if(parent_category_id == ''){
            $('#parent_category').css('border-color', 'red');
            return false;
          }else{
            $('#parent_category').css('border-color', '#cccccc');
          }
  
        if(categories == ''){
            $('#sub-categories').css('border-color', 'red');
            return false;
          }else{
            $('#sub-categories').css('border-color', '#cccccc');
          }
  
        $("#overlay").fadeIn(300);
        $.ajax({
           type:'POST',
           url:"{{ route('categoryupate.post') }}",	
           data:{_token: "{{ csrf_token() }}",parent_category_id:parent_category_id,categories:categories},
           dataType:'json',
           success:function(data){
            $("#overlay").fadeOut(300);
            if(data.existed){
              $('#sub-existed').html('<br><div class="alert alert-danger"><a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>Following Sub Category(s) already exist under your selected Category<ul>'+data.existed+'</ul></div>');
              $("#parent_category").val('');
                $('#parent_category').trigger('change');
                $('#sub-categories').val('');
            }else{
              $('#sub-existed').empty();
            }
             if(data.success){
              $('#sub-success').html('<br><div class="alert alert-success"><a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>Sub Category(s) has been added successfully.</a></span>');
                $("#parent_category").val('');
                $('#parent_category').trigger('change');
                $('#sub-categories').val('');
             }
           }
        });
  
    });
  </script>
  <script>
      $('#category-update').submit(function(e){
        e.preventDefault();
          var category = $('#single-category').val();
          var newslug = $('#category-slug').val();
          var oldslug = $('#old-slug').val();
          if(newslug == oldslug){
              var slug = null;
          }else{
              var slug = newslug;
          }
          var id = $('#category-id').val();

          $("#overlay").fadeIn(300);
        $.ajax({
           type:'POST',
           url:"{{ route('categoryupate.post') }}",	
           data:{_token: "{{ csrf_token() }}",category:category,slug:slug,id:id},
           dataType:'json',
           success:function(data){
            $("#overlay").fadeOut(300);
             if(data.success){
              createAlert('','Success!','Category has been updated successfully.','success',true,false,'alert_messages');
             }else{
              createAlert('Opps!','Something went wrong','Category could not be updated!','danger',true,false,'alert_messages');
             }
           }
        });
      })
</script>
<x-admin-footer />