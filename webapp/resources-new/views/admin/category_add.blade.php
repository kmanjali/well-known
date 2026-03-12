<x-admin-header />

<h1 class="h3 mb-3">Add Category</h1>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"></h5>
            </div>
            <div class="card-body"> 
              <form id="category_form" action="" method="POST" class="form-horizontal">
                <div class="mb-3 row">
                  <label class="col-sm-2 col-form-label">Want to add</label>
                  <div class="col-sm-10">
                    <table>
                      <tr>
                        <td><label class="pointer"><input type="radio" value="1" name="category_type"> Category</label> &nbsp;&nbsp;&nbsp;</td>
                          <td><label class="pointer"><input type="radio" value="2" name="category_type"> Sub Category</label> &nbsp;&nbsp;&nbsp;</td>
                            <td><label class="pointer"><input type="radio" value="3" name="category_type"> Sub Sub Category</label> &nbsp;&nbsp;&nbsp;</td>
                      </tr>
                    </table>
                  </div>
              </div>
                <div class="mb-3 row">
                    <label class="col-sm-2 col-form-label">Category <span class="text-danger">*</span></label>
                    <div class="col-sm-10">
                        <input class="form-control" id="single-category" type="text" placeholder="Name of the category">
                    </div>
                </div>
                <div class="mb-3 row">
                  <label class="col-sm-2 col-form-label">Category Slug <span class="text-danger">*</span></label>
                  <div class="col-sm-10">
                      <input class="form-control" id="category-slug" type="text" placeholder="Slug/URL of category">
                      <div id="slug-suggest"></div>
                  </div>
              </div>
              <div class="mb-3 row">
                <label class="col-sm-2 col-form-label">Image (optional)</label>
                <div class="col-sm-10">
                    <input class="form-control" id="category_image" type="file">
                </div>
            </div>
              <div id="sel_category">
                <div class="mb-3 row">
                    <label class="col-sm-2 col-form-label">Parent Category <span class="text-danger">*</span></label>
                    <div class="col-sm-10">
                      <select id="single-parent_category" class="form-control select2_demo_1">
                        <option value="" selected>Select</option>
                        @foreach($categories as $category)
                            <option value="{{$category->id}}">{{$category->category}}</option>
                        @endforeach
                    </select>
                    <span class="p_error"></span>
                    </div>
                </div>
              </div>
              <div id="sel_subcategory">
                <div class="mb-3 row">
                  <label class="col-sm-2 col-form-label">Sub Parent Category <span class="text-danger">*</span></label>
                  <div class="col-sm-10">
                    <select id="single-sub_category" class="form-control select2_demo_1">
                      <option value="" selected>Select</option>
                  </select>
                  <span class="s_error"></span>
                  </div>
              </div>
              </div>
                <div class="mb-3 row">
                    <div class="col-sm-10 ml-sm-auto">
                        <button class="btn btn-info" type="submit">Submit</button>
                    </div>
                </div>
            </form>
                <br>
                <div id="single-existed"></div>
                <div id="single-success"></div>
            </div>
        </div>
    </div>
  </div>

  <h1 class="h3 mb-3">Add Multiple Categories</h1>
  <div class="row">
      <div class="col-12">
          <div class="card">
              <div class="card-header">
                  <h5 class="card-title mb-0"></h5>
              </div>
              <div class="card-body">
                    <form id="multiple-category-add" action="" method="POST" novalidate>
                        <h5>Add multiple categories saperated by comma (,)</h5>
                        <p class="text-sub"><strong>Example:</strong> Category one, Category two</p>
                        <div class="mb-3">
                          <table>
                            <tr>
                              <th class="pr-2"><label class="">Want to add</label></th>
                              <td><label class="pointer"><input type="radio" value="1" name="mul_category_type"> Category</label> &nbsp;&nbsp;&nbsp;</td>
                                <td><label class="pointer"><input type="radio" value="2" name="mul_category_type"> Sub Category</label> &nbsp;&nbsp;&nbsp;</td>
                                  <td><label class="pointer"><input type="radio" value="3" name="mul_category_type"> Sub Sub Category</label> &nbsp;&nbsp;&nbsp;</td>
                            </tr>
                          </table>
                      </div>
                        <div id="mul_category" class="mb-3">
                            <label>Select Parent Category <span class="text-danger">*</span></label>
                            <select id="parent_category" class="form-control select2_demo_1" required>
                                <option value="" disabled selected>Select</option>
                                @foreach($categories as $category)
                                    <option value="{{$category->id}}">{{$category->category}}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div id="mul_subcategory" class="mb-3">
                          <label>Select Sub Parent Category <span class="text-danger">*</span></label>
                          <select id="parent_subcategory" class="form-control select2_demo_1" required>
                              <option value="" disabled selected>Select</option>
                          </select>
                      </div>

                        <div class="mb-3">
                            <textarea id="sub-categories" rows="5" class="form-control" required></textarea>
                        </div>
                        <div class="mb-3">
                        <div class="mul_p_error"></div>
                        <div class="mul_s_error"></div>
                        </div>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </form>
                    <div id="sub-success"></div>
                    <div id="sub-existed"></div>
                </div>
            </div>
        </div>
    </div>
<script>
  $('#parent_category').on("select2:select", function(e) { 
  e.preventDefault();
  var category = $("#parent_category").val();

  $("#overlay").fadeIn(300);
      $.ajax({
         type:'POST',
         url:"{{ route('getsubcategory.post') }}",
         data:{_token: "{{ csrf_token() }}",category:category},
         dataType:'json',
         success:function(data){
          
          $("#overlay").fadeOut(300);
          
          if(data.sucategories != ''){
              $('#parent_subcategory').html(data.sucategories);
              $('#parent_subcategory').trigger('change');
          }
         }
      });
});
</script>
<script>
    $('#single-parent_category').on("select2:select", function(e) { 
    e.preventDefault();
    var category = $("#single-parent_category").val();

    $("#overlay").fadeIn(300);
        $.ajax({
           type:'POST',
           url:"{{ route('getsubcategory.post') }}",
           data:{_token: "{{ csrf_token() }}",category:category},
           dataType:'json',
           success:function(data){
            
            $("#overlay").fadeOut(300);
            
            if(data.sucategories != ''){
                $('#single-sub_category').html(data.sucategories);
                $('#single-sub_category').trigger('change');
            }
           }
        });
});
</script>
<script>
  $(document).ready(function(){
    setTimeout(function() {
        $('#sel_category').hide();
        $('#sel_subcategory').hide();
        $('#mul_category').hide();
        $('#mul_subcategory').hide();
     }, 500);
  });
 $("input[name='category_type']").click(function(e){
  var check = $("input[name='category_type']:checked").val();
  if(check == 1){
    $('#sel_category').hide();
    $('#sel_subcategory').hide();
  }else if(check == 2){
    $('#sel_category').show();
    $('#sel_subcategory').hide();
  }else if(check == 3){
    $('#sel_category').show();
    $('#sel_subcategory').show();
  }
});
$("input[name='mul_category_type']").click(function(e){
  var check = $("input[name='mul_category_type']:checked").val();
  if(check == 1){
    $('#mul_category').hide();
    $('#mul_subcategory').hide();
  }else if(check == 2){
    $('#mul_category').show();
    $('#mul_subcategory').hide();
  }else if(check == 3){
    $('#mul_category').show();
    $('#mul_subcategory').show();
  }
});
</script>
<script>
  $("#single-category").focusout(function(e){
    e.preventDefault();
    var category = $("#single-category").val();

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
    if(category == ''){
      return false;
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
              $('#category-slug').val(data.req_slug);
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
    $("#multiple-category-add").submit(function(e){
  
        e.preventDefault();
  
        var newcategory = $("#sub-categories").val();
        var parentcategory = $("#parent_category").val();
        var subcategory = $("#parent_subcategory").val();

        
        if(newcategory == ''){
          return false;
        }

        var check = $("input[name='mul_category_type']:checked").val();
        var cat_type = 1;
        if(check == 1){
          
          parentcategory = '';
          subcategory = '';
        }else if(check == 2){
         
          if(parentcategory == null){
            $('.mul_p_error').html('<span class="text-danger">Please select parent category to add sub category.</span>');
            return false;
          }else{
            $('.mul_p_error').empty();
          }

          subcategory = '';
          cat_type = 2;
        }else if(check == 3){

          if(parentcategory == null){
            $('.mul_p_error').html('<span class="text-danger">Please select parent category to add sub category.</span>');
            return false;
          }else{
            $('.mul_p_error').empty();
          }
          if(subcategory == ''){
            $('.mul_s_error').html('<span class="text-danger">Please select sub category to add sub sub category.</span>');
            return false;
          }else{
            $('.mul_s_error').empty();
          }
          cat_type = 3;
        }
  
        $("#overlay").fadeIn(300);
        $.ajax({
           type:'POST',
           url:"{{ route('multiplecategoryadd.post') }}",	
           data:{_token: "{{ csrf_token() }}",newcategory:newcategory,parentcategory:parentcategory,subcategory:subcategory,cat_type:cat_type},
           dataType:'json',
           success:function(data){
            $("#overlay").fadeOut(300);
            if(data.existed){
              $('#sub-existed').html('<br><div class="alert alert-danger"><a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>Following Sub Category(s) already exist under your selected Category<ul>'+data.existed+'</ul></div>');
              $("#parent_category").val('');
                $('#parent_category').trigger('change');
                $('#sub-categories').val('');
                $('#multiple-category-add').trigger('reset');
            }else{
              $('#sub-existed').empty();
            }
             if(data.success){
                createAlert('','Success!','Category(s) has been added successfully.','success',true,false,'alert_messages');
                $("#parent_category").val('');
                $('#parent_category').trigger('change');
                $('#sub-categories').val('');
                $('#parent-categories').trigger('change');
                $('#multiple-category-add').trigger('reset');
             }
           }
        });
  
    });
  </script>
  <script type="text/javascript">    
    $("#category_form").submit(function(e){
  
        e.preventDefault();
  
        var newcategory = $("#single-category").val();
        var parentcategory = $("#single-parent_category").val();
        var subcategory = $("#single-sub_category").val();

        var check = $("input[name='category_type']:checked").val();
        var cat_type = 1;
        if(check == 1){
          
          parentcategory = '';
          subcategory = '';
        }else if(check == 2){
          if(parentcategory == ''){
            $('.p_error').html('<span class="text-danger">Please select parent category to add sub category.</span>');
            return false;
          }else{
            $('.p_error').empty();
          }

          subcategory = '';
          cat_type = 2;

        }else if(check == 3){

          if(parentcategory == ''){
            $('.p_error').html('<span class="text-danger">Please select parent category to add sub category.</span>');
            return false;
          }else{
            $('.p_error').empty();
          }
          if(subcategory == ''){
            $('.s_error').html('<span class="text-danger">Please select sub category to add sub sub category.</span>');
            return false;
          }else{
            $('.s_error').empty();
          }
          cat_type = 3;
        }

        FormRequest = new FormData();
        FormRequest.append( 'category_image', $( '#category_image' )[0].files[0] );
        FormRequest.append("newcategory", newcategory);
        FormRequest.append("parentcategory", parentcategory);
        FormRequest.append("subcategory", subcategory);
        FormRequest.append("cat_type", cat_type);
        FormRequest.append("_token", "{{ csrf_token() }}");
        
        $("#overlay").fadeIn(300);
        $.ajax({
           type:'POST',
           url:"{{ route('singlecategoryadd.post') }}",	
           data:FormRequest,
           processData: false,
           contentType: false,
           dataType:'json',
           success:function(data){
            $("#overlay").fadeOut(300);
            if(data.existed){
              $('#single-existed').html('<br><div class="alert alert-danger"><a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>Following Category already exist under your selected Category<ul>'+data.existed+'</ul></div>');
              $('#category_form').trigger('reset');
              $("#single-parent_category").val('');
              $('#single-parent_category').trigger('change');
              $("#single-sub_category").val('');
              $('#single-sub_category').trigger('change');
            }else{
              $('#single-existed').empty();
            }
             if(data.success){
                createAlert('','Success!','Category has been added successfully.','success',true,false,'alert_messages');
                $('#category_form').trigger('reset');
              $("#single-parent_category").val('');
              $('#single-parent_category').trigger('change');
              $("#single-sub_category").val('');
              $('#single-sub_category').trigger('change');
             }
           }
        });
  
    });
  </script>
<x-admin-footer />