<x-admin-header />
@include('scripts.script_datatable')

<h1 class="h3 mb-3">Manage Blog Category(s)</h1>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"></h5>
            </div>
            <div class="card-body">
                <table class="table table-striped table-bordered table-hover dataTable" cellspacing="0" width="100%" style="width: 100%;">
                    <thead>
                        <tr>
                            <th>Category</th>
                            <th>Last Updated</th>
                            <th>Created at</th>
                            <th>Action</th>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editcategory" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Edit Category</h5>
          <button type="button" class="btn-close @if(!empty(request()->cookie('sidebar')) && request()->cookie('sidebar') == 'dark_mode') btn-close-white @endif" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <form id="update_category_form" action="" method="POST">
                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label class="form-label">Category <span class="text-danger">*</span></label>
                            <input type="text" id="update_category" class="form-control" autocomplete="off" required>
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
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="update_slug">
                                <label class="form-check-label" for="update_slug">Update slug as per new category name</label>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" id="update_id">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <button type="submit" class="btn btn-primary">Update Category</button>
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

<script type="text/javascript">
    $(document).ready(function() {
    $('.dataTable').DataTable( {
          processing: true,
          serverSide: true,
          ajax: "{{ route('blogcategory.index') }}",
          columns: [
{data: 'category', name: 'category'},
{data: 'last_update', name: 'last_update'},
{data: 'date', name: 'date'},
{data: 'action', name: 'action', orderable: false, searchable: false},
          ]
      });
      
    });
  </script>

<script>
    function editblogcategory(id, category){
        var title = $('#meta_title_'+id).val();
        var description = $('#meta_description_'+id).val();
        var keywords = $('#meta_keywords_'+id).val();
        $('#category_meta_title').val(title);
        $('#category_meta_keywords').val(keywords);
        $('#category_meta_desc').val(description);
        $('#update_id').val(id);
        $('#update_category').val(category);
        $('#update_slug').prop('checked', false);
    }
</script>

<script>
    $('#update_category_form').submit(function(e) {
        e.preventDefault();
      var id = $('#update_id').val();
      var category = $('#update_category').val();
      var meta_title = $('#category_meta_title').val();
      var meta_keywords = $('#category_meta_keywords').val();
      var meta_description = $('#category_meta_desc').val();
      if($('#update_slug').is(":checked")){
        slug_update = 1;
      }else{
        slug_update = 0;
      }
  
      $("#overlay").fadeIn(300);
          $.ajax({
             type:'POST',
             url:"{{ route('blogcategory.post') }}",
             data:{_token: "{{ csrf_token() }}",id:id,category:category,slug_update:slug_update,meta_title:meta_title,meta_keywords:meta_keywords,meta_description:meta_description},
             dataType:'json',
             success:function(data){
              
              $("#overlay").fadeOut(300);
              
              if(data.success){
                createAlert('','Success!','Blog Category Has been updated.','success',true,true,'alert_messages');
                $('.dataTable').DataTable().ajax.reload();
              }
             }
          });
        })
  </script>

  <script>
    function deleteblogcategory(category_delete){
      
          if(confirm('Are you sure you want to DELETE this category')){
            
          }else{
              return false;
          }
  
      $("#overlay").fadeIn(300);
          $.ajax({
             type:'POST',
             url:"{{ route('blogcategory.post') }}",
             data:{_token: "{{ csrf_token() }}",category_delete:category_delete},
             dataType:'json',
             success:function(data){
              
              $("#overlay").fadeOut(300);
              
              if(data.success){
                createAlert('','Success!','Blog Category Has been deleted.','success',true,true,'alert_messages');
                $('.dataTable').DataTable().ajax.reload();
              }else if(data.exist){
                createAlert('Opps!','This category contains blog(s)','Please transfer blog(s) to another category to delete this one.','warning',true,false,'alert_messages');
              }else{
                createAlert('Opps!','Something went wrong','Failed to delete category','danger',true,false,'alert_messages');
              }
             }
          });
  }
  </script>
<x-admin-footer />